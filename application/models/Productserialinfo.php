<?php
class Productserialinfo extends CI_Model{
    public function Getproductsearch(){
        $term=trim((string)$this->input->post('term'));
        $limit=($term==='') ? 5 : 20; 

        $this->db->select('idtbl_product, product_code, product_name, model_no');
        $this->db->from('tbl_product');
        $this->db->where('status', 1);
        $this->db->where('has_serial', 1);
        if($term!==''){
            $this->db->group_start();
            $this->db->like('product_code', $term);
            $this->db->or_like('product_name', $term);
            $this->db->or_like('model_no', $term);
            $this->db->or_like('barcode', $term);
            $this->db->group_end();
        }
        $this->db->order_by('product_name', 'ASC');
        $this->db->limit($limit);
        $rows=$this->db->get()->result();

        $results=array();
        foreach($rows as $r){
            $results[]=array(
                'id'=>$r->idtbl_product,
                'text'=>$r->product_code.' - '.$r->product_name.(!empty($r->model_no) ? ' ('.$r->model_no.')' : '')
            );
        }
        echo json_encode(array('results'=>$results));
    }
    public function Getproductdetail(){
        $productID=$this->input->post('productID');

        // Product with category, brand and unit names
        // (change c.category / b.brand / u.unit if your name columns differ)
        $this->db->select('p.*, c.category AS category_name, b.brand AS brand_name, u.unit AS unit_name');
        $this->db->from('tbl_product p');
        $this->db->join('tbl_category c', 'c.idtbl_category = p.tbl_category_idtbl_category', 'left');
        $this->db->join('tbl_brand b', 'b.idtbl_brand = p.tbl_brand_idtbl_brand', 'left');
        $this->db->join('tbl_unit u', 'u.idtbl_unit = p.tbl_unit_idtbl_unit', 'left');
        $this->db->where('p.idtbl_product', $productID);
        $product=$this->db->get()->row();

        if(empty($product)){
            $obj=new stdClass();
            $obj->status=false;
            echo json_encode($obj);
            return;
        }

        // Counts for the summary cards
        $this->db->select("COUNT(*) AS total,
            SUM(CASE WHEN sold_invoice_id IS NOT NULL AND sold_invoice_id <> 0 THEN 1 ELSE 0 END) AS sold,
            SUM(CASE WHEN warranty_end IS NOT NULL AND warranty_end <> '0000-00-00' AND warranty_end >= CURDATE() THEN 1 ELSE 0 END) AS warrantyactive,
            SUM(CASE WHEN warranty_end IS NOT NULL AND warranty_end <> '0000-00-00' AND warranty_end < CURDATE() THEN 1 ELSE 0 END) AS warrantyexpired", false);
        $this->db->from('tbl_product_serial');
        $this->db->where('tbl_product_idtbl_product', $productID);
        $this->db->where_in('status', array(1, 2));
        $count=$this->db->get()->row();

        $summary=new stdClass();
        $summary->total=(int)$count->total;
        $summary->sold=(int)$count->sold;
        $summary->instock=(int)$count->total-(int)$count->sold;
        $summary->warrantyactive=(int)$count->warrantyactive;
        $summary->warrantyexpired=(int)$count->warrantyexpired;

        $obj=new stdClass();
        $obj->status=true;
        $obj->product=$product;
        $obj->summary=$summary;
        echo json_encode($obj);
    }

    // Generic: moves an IN-STOCK serial to a new stock_status
    private function Markserial($newstatus, $successmsg, $failmsg){
        $userID=$_SESSION['userid'];
        $serialID=$this->input->post('serialID');
        $updatedatetime=date('Y-m-d H:i:s');

        if(empty($serialID)){
            echo json_encode(array('success'=>false, 'message'=>'Invalid serial'));
            return;
        }

        $this->db->trans_begin();

        $this->db->where('idtbl_product_serial', $serialID);
        $this->db->where('status', 1);
        $this->db->where('stock_status', 1);
        $this->db->update('tbl_product_serial', array(
            'stock_status'=>$newstatus,
            'updateuser'=>$userID,
            'updatedatetime'=>$updatedatetime
        ));
        $affected=$this->db->affected_rows();

        if($this->db->trans_status()===FALSE || $affected==0){
            $this->db->trans_rollback();
            echo json_encode(array('success'=>false, 'message'=>$failmsg));
        } else {
            $this->db->trans_commit();
            echo json_encode(array('success'=>true, 'message'=>$successmsg));
        }
    }

    public function Serialdisplay(){
        $this->Markserial('6', 'Serial number marked as display item', 'Only in-stock serial numbers can be marked as display items');
    }

    public function Serialdamaged(){
        $this->Markserial('4', 'Serial number marked as damaged', 'Only in-stock serial numbers can be marked as damaged');
    }

    public function Serialdefective(){
        $this->Markserial('7', 'Serial number marked as defective', 'Only in-stock serial numbers can be marked as defective');
    }

    // stock_status 8 = Asset (item kept for the company's own use)
    public function Serialasset(){
        $this->Markserial('8', 'Serial number marked as asset', 'Only in-stock serial numbers can be marked as assets');
    }

    /* =====================================================================
       FUTURE ENHANCEMENT: push assets to the Asset Registry (aws2.erav.lk)
       To enable: 1) run the SQL, 2) create config/asset_registry.php,
       3) rename the active Serialasset() above to Serialasset_old(),
       4) uncomment everything in this block, including Serialasset() below.
       ===================================================================== */

    /*
    private function Assetapi($method, $path, $payload=null){
        $this->config->load('asset_registry', TRUE);
        $cfg=$this->config->item('asset_registry');

        $headers=array(
            'Authorization: Bearer '.$cfg['asset_api_key'],
            'Accept: application/json',
            'Content-Type: application/json',
            'X-Source-System: '.$cfg['asset_api_source']
        );

        $ch=curl_init(rtrim($cfg['asset_api_base'],'/').$path);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        if($method==='POST'){
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        }
        $body=curl_exec($ch);
        $err=curl_error($ch);
        $code=(int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return array('code'=>$code, 'body'=>json_decode((string)$body, true), 'error'=>$err);
    }

    private function Assetapierror($res){
        if($res['error']){ return 'Could not reach the Asset Registry: '.$res['error']; }
        if($res['code']==401){ return 'Asset Registry rejected the API key'; }
        if($res['code']==429){ return 'Asset Registry rate limit reached, try again in a minute'; }
        if($res['code']==422 && !empty($res['body']['errors'])){
            $msgs=array();
            foreach($res['body']['errors'] as $field=>$list){
                $msgs[]=$field.': '.implode(', ', (array)$list);
            }
            return 'Asset Registry validation failed - '.implode(' | ', $msgs);
        }
        if(!empty($res['body']['message'])){ return 'Asset Registry: '.$res['body']['message']; }
        return 'Asset Registry error (HTTP '.$res['code'].')';
    }

    public function Getassetschema(){
        $res=$this->Assetapi('GET', '/assets/schema');
        if($res['code']==200 && is_array($res['body'])){
            echo json_encode($res['body']);
        } else {
            http_response_code(502);
            echo json_encode(array('error'=>$this->Assetapierror($res)));
        }
    }

    // stock_status 8 = Asset. Also registers the item in the Asset Registry.
    public function Serialasset(){
        $userID=$_SESSION['userid'];
        $serialID=$this->input->post('serialID');
        $typecode=trim((string)$this->input->post('assettype'));
        $subcode=trim((string)$this->input->post('assetsubtype'));
        $life=(int)$this->input->post('usefullife');
        $location=trim((string)$this->input->post('location'));
        $updatedatetime=date('Y-m-d H:i:s');

        if(empty($serialID)){
            echo json_encode(array('success'=>false, 'message'=>'Invalid serial')); return;
        }
        if($typecode==='' || $subcode===''){
            echo json_encode(array('success'=>false, 'message'=>'Select the asset type and sub type')); return;
        }
        if($life<1 || $life>600){
            echo json_encode(array('success'=>false, 'message'=>'Useful life must be between 1 and 600 months')); return;
        }

        // Load serial + product info (must still be in stock)
        $this->db->select('s.idtbl_product_serial, s.serialno, s.costunitprice, s.insertdatetime, p.product_name, p.model_no, b.brand AS brand_name');
        $this->db->from('tbl_product_serial s');
        $this->db->join('tbl_product p', 'p.idtbl_product = s.tbl_product_idtbl_product');
        $this->db->join('tbl_brand b', 'b.idtbl_brand = p.tbl_brand_idtbl_brand', 'left');
        $this->db->where('s.idtbl_product_serial', $serialID);
        $this->db->where('s.status', 1);
        $this->db->where('s.stock_status', 1);
        $s=$this->db->get()->row();

        if(empty($s)){
            echo json_encode(array('success'=>false, 'message'=>'Only in-stock serial numbers can be marked as assets')); return;
        }

        $cost=round((float)$s->costunitprice, 2);
        // floor so monthly_depreciation x life never exceeds cost
        $monthly=floor(($cost/$life)*100)/100;
        if($monthly<0.01){
            echo json_encode(array('success'=>false, 'message'=>'Cost price is too low for this useful life (monthly depreciation must be at least 0.01)')); return;
        }

        $this->db->trans_begin();

        $this->db->where('idtbl_product_serial', $serialID);
        $this->db->where('status', 1);
        $this->db->where('stock_status', 1);
        $this->db->update('tbl_product_serial', array(
            'stock_status'=>8,
            'updateuser'=>$userID,
            'updatedatetime'=>$updatedatetime
        ));
        $affected=$this->db->affected_rows();

        if($this->db->trans_status()===FALSE || $affected==0){
            $this->db->trans_rollback();
            echo json_encode(array('success'=>false, 'message'=>'Only in-stock serial numbers can be marked as assets')); return;
        }

        $payload=array(
            'external_reference'=>'SERIAL-'.$s->idtbl_product_serial,
            'asset_type_code'=>$typecode,
            'asset_sub_type_code'=>$subcode,
            'cost'=>$cost,
            'useful_life_months'=>$life,
            'monthly_depreciation'=>$monthly,
            'brand_name'=>(string)$s->brand_name,
            'model'=>(string)$s->model_no,
            'comments'=>substr($s->product_name.' | Serial: '.$s->serialno, 0, 1000)
        );
        if(!empty($s->insertdatetime) && strpos($s->insertdatetime,'0000')!==0){
            $payload['purchase_date']=substr($s->insertdatetime, 0, 10); // swap for the GRN date if you have it
        }
        if($location!==''){ $payload['location']=substr($location, 0, 150); }
        $payload=array_filter($payload, function($v){ return $v!=='' && $v!==null; });

        $res=$this->Assetapi('POST', '/assets', $payload);

        if(($res['code']==201 || $res['code']==200) && !empty($res['body']['asset']['asset_code'])){
            $asset=$res['body']['asset'];
            $this->db->where('idtbl_product_serial', $serialID);
            $this->db->update('tbl_product_serial', array(
                'asset_code'=>$asset['asset_code'],
                'asset_registry_id'=>isset($asset['id']) ? $asset['id'] : null
            ));

            if($this->db->trans_status()===FALSE){
                $this->db->trans_rollback();
                echo json_encode(array('success'=>false, 'message'=>'Could not save the asset code, please retry'));
                return;
            }
            $this->db->trans_commit();
            echo json_encode(array('success'=>true, 'assetcode'=>$asset['asset_code'], 'message'=>'Marked as asset. Registry code: '.$asset['asset_code']));
        } else {
            $this->db->trans_rollback();
            echo json_encode(array('success'=>false, 'message'=>$this->Assetapierror($res)));
        }
    }
    */
}