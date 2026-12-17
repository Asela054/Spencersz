<?php
class Stocktransferinfo extends CI_Model{

    private $stepby=array(2 => 'from', 3 => 'from', 4 => 'to', 5 => 'to', 6 => 'to');
    private $permcache=array();

    const SERIAL_INSTOCK=1;
    const SERIAL_TRANSIT=6;
    const MOVE_TRANSFER=6;
    const FIFO_PERMISSION='stocktransfer-check';       // ignore FIFO approval
    const DISPATCH_PERMISSION='stocktransfer-approve'; // Approve & Dispatch button
    const FIFO_GUARD='web-erp';
    const FIFO_TOKEN_MINUTES=15;

    public function Getbootdata(){
        $obj=new stdClass();
        $obj->branches=$this->Getbranches();
        $obj->mybranch=$this->Userbranch();
        echo json_encode($obj);
    }
    public function Getlist(){
        $ub=$this->Userbranch();

        $this->headerquery();
        if($ub>0){   // branch users only see transfers sent from or coming to their branch
            $this->db->group_start();
            $this->db->where('t.from_branch_id', $ub);
            $this->db->or_where('t.to_branch_id', $ub);
            $this->db->group_end();
        }
        $this->db->order_by('t.idtbl_stock_transfer', 'DESC');

        $respond=$this->db->get();
        $rows=$respond->result();

        foreach($rows as $r){
            $this->decorate($r, $ub);
        }
        echo json_encode($rows);
    }
    public function Gettransfer(){
        $id=(int)$this->input->post('id');
        $ub=$this->Userbranch();

        $this->headerquery();
        $this->db->where('t.idtbl_stock_transfer', $id);
        $respond=$this->db->get();
        $t=$respond->row();

        if(!$t || ($ub>0 && $ub!=(int)$t->from_branch_id && $ub!=(int)$t->to_branch_id)){
            return $this->respond(false, 'Transfer not found.');
        }
        $this->decorate($t, $ub);

        $this->db->select('*');
        $this->db->from('tbl_stock_transfer_note');
        $this->db->where('tbl_stock_transfer_idtbl_stock_transfer', $id);
        $respondnote=$this->db->get();
        $n=$respondnote->row();
        $t->note_no=$n ? $n->note_no : '';

        $details=$this->db->query("SELECT d.idtbl_stock_transfer_detail AS did, d.qty AS qty, p.product_code AS code, p.product_name AS name
                                   FROM tbl_stock_transfer_detail d
                                   JOIN tbl_product p ON p.idtbl_product = d.tbl_product_idtbl_product
                                   WHERE d.tbl_stock_transfer_idtbl_stock_transfer = ? AND d.status = 1
                                   ORDER BY d.idtbl_stock_transfer_detail", array($id))->result();
        $ser=$this->db->query("SELECT tbl_stock_transfer_detail_idtbl_stock_transfer_detail AS did, serialno
                               FROM tbl_stock_transfer_serial WHERE tbl_stock_transfer_idtbl_stock_transfer = ?
                               ORDER BY idtbl_stock_transfer_serial", array($id))->result();
        $map=array();
        foreach($ser as $s){
            $map[$s->did][]=$s->serialno;
        }
        foreach($details as $d){
            $d->serials=isset($map[$d->did]) ? $map[$d->did] : array();
        }
        $t->items=$details;

        $t->log=$this->db->query("SELECT tr.step, tr.step_datetime AS at, u.name AS user, b.branch AS branch
                                  FROM tbl_stock_transfer_track tr
                                  JOIN tbl_user u ON u.idtbl_user = tr.tbl_user_idtbl_user
                                  LEFT JOIN tbl_company_branch b ON b.idtbl_company_branch = tr.branch_id
                                  WHERE tr.tbl_stock_transfer_idtbl_stock_transfer = ?
                                  ORDER BY tr.step", array($id))->result();

        $obj=new stdClass();
        $obj->ok=true;
        $obj->data=$t;
        echo json_encode($obj);
    }

    /* All products that have stock at the sending location.
       tracked = 1 -> the product has serial numbers here, free = free serial numbers
       tracked = 0 -> plain stock item, free = tbl_stock qty minus qty reserved by open (not yet dispatched) transfers */
    public function Getproducts(){
        $from=(int)$this->input->post('from');
        $term=trim((string)$this->input->post('term'));

        $params=array($from, $from, $from);   // stock, serial and reserved sub-queries

        $search='';
        if($term!==''){
            $like='%'.addcslashes($term, '%_\\').'%';
            $search=" AND (p.product_name LIKE ? OR p.product_code LIKE ? OR p.barcode LIKE ? OR p.model_no LIKE ?)";
            array_push($params, $like, $like, $like, $like);
        }

            $sql="SELECT x.id, x.code, x.name, x.model_no, x.tracked, x.free FROM (
                SELECT p.idtbl_product AS id, p.product_code AS code, p.product_name AS name, p.model_no,
                       IF(COALESCE(sr.total, 0) > 0, 1, 0) AS tracked,
                       IF(COALESCE(sr.total, 0) > 0, COALESCE(sr.free, 0), COALESCE(sk.qty, 0) - COALESCE(rs.reserved, 0)) AS free
                FROM tbl_product p
                JOIN (SELECT tbl_product_idtbl_product AS pid, SUM(qty) AS qty
                      FROM tbl_stock
                      WHERE status IN (1,2) AND qty > 0 AND tbl_company_branch_idtbl_company_branch = ?
                      GROUP BY tbl_product_idtbl_product) sk ON sk.pid = p.idtbl_product
                LEFT JOIN (SELECT ps.tbl_product_idtbl_product AS pid, COUNT(*) AS total,
                                  SUM(IF(ts.idtbl_stock_transfer_serial IS NULL, 1, 0)) AS free
                           FROM tbl_product_serial ps
                           LEFT JOIN tbl_stock_transfer_serial ts
                                  ON ts.tbl_product_serial_idtbl_product_serial = ps.idtbl_product_serial AND ts.status = 1
                           WHERE ps.status = 1 AND ps.tbl_company_branch_idtbl_company_branch = ?
                             ".$this->transferable()."
                           GROUP BY ps.tbl_product_idtbl_product) sr ON sr.pid = p.idtbl_product
                LEFT JOIN (SELECT d.tbl_product_idtbl_product AS pid, SUM(d.qty) AS reserved
                           FROM tbl_stock_transfer_detail d
                           JOIN tbl_stock_transfer t ON t.idtbl_stock_transfer = d.tbl_stock_transfer_idtbl_stock_transfer
                           WHERE d.status = 1 AND t.status = 1 AND t.transfer_status < 3 AND t.from_branch_id = ?
                             AND NOT EXISTS (SELECT 1 FROM tbl_stock_transfer_serial s2
                                             WHERE s2.tbl_stock_transfer_detail_idtbl_stock_transfer_detail = d.idtbl_stock_transfer_detail)
                           GROUP BY d.tbl_product_idtbl_product) rs ON rs.pid = p.idtbl_product
                WHERE p.status = 1 ".$search."
              ) x
              WHERE x.free > 0
              ORDER BY x.name
              LIMIT ".($term==='' ? 5 : 30);   // 5 on first open, up to 30 while searching

        echo json_encode($this->db->query($sql, $params)->result());
    }
    public function Getserials(){
        $pid=(int)$this->input->post('pid');
        $from=(int)$this->input->post('from');

        $respond=$this->db->query("SELECT ps.idtbl_product_serial AS id, ps.serialno AS no,
                                        ps.tbl_grn_idtbl_grn AS grn, g.grn_no, g.batchno, g.grndate
                                FROM tbl_product_serial ps
                                JOIN tbl_grn g ON g.idtbl_grn = ps.tbl_grn_idtbl_grn
                                WHERE ps.tbl_product_idtbl_product = ? AND ps.status = 1
                                AND ps.tbl_company_branch_idtbl_company_branch = ?
                                AND NOT EXISTS (SELECT 1 FROM tbl_stock_transfer_serial ts
                                                WHERE ts.tbl_product_serial_idtbl_product_serial = ps.idtbl_product_serial AND ts.status = 1)
                                ".$this->transferable()."
                                ORDER BY g.grndate, g.idtbl_grn, ps.idtbl_product_serial", array($pid, $from));
        echo json_encode($respond->result());
    }

    /* Verifies the approver's username/password + permission, and returns a one-time token */
    public function Fifoignoreverify(){
        $userID=(int)$_SESSION['userid'];
        $username=trim($this->input->post('username'));
        $password=(string)$this->input->post('password');
        $reason=trim($this->input->post('reason'));

        if($username==='' || $password===''){ return $this->respond(false, 'Enter the username and password.'); }
        if($reason===''){ return $this->respond(false, 'Enter the reason for ignoring FIFO.'); }

        $u=$this->db->query("SELECT idtbl_user, name, password FROM tbl_user WHERE username = ? AND status = 1", array($username))->row();
        if(!$u || !password_verify($password, $u->password)){
            return $this->respond(false, 'Invalid username or password.');
        }

        if(!$this->haspermission(self::FIFO_PERMISSION, (int)$u->idtbl_user)){
            return $this->respond(false, 'This user does not have permission to approve ignoring FIFO.');
        }

        $token=bin2hex(random_bytes(16));
        $_SESSION['fifo_override']=array(
            'token'=> $token,
            'approved_by'=> (int)$u->idtbl_user,
            'requested_by'=> $userID,
            'reason'=> $reason,
            'expires'=> time()+(self::FIFO_TOKEN_MINUTES*60),
        );

        $obj=new stdClass();
        $obj->ok=true;
        $obj->token=$token;
        $obj->approver=$u->name;
        echo json_encode($obj);
    }
    public function Stocktransferinsert(){
        $userID=(int)$_SESSION['userid'];
        $ub=$this->Userbranch();

        $from=(int)$this->input->post('from');
        $to=(int)$this->input->post('to');
        $date=trim($this->input->post('date'));
        $vehicle=trim($this->input->post('vehicle'));
        $driver=trim($this->input->post('driver'));
        $contact=trim($this->input->post('contact'));
        $remark=trim($this->input->post('remark'));
        $items=json_decode($this->input->post('items'), true);
        $fifotoken=trim((string)$this->input->post('fifotoken'));

        $insertdatetime=date('Y-m-d H:i:s');

        if(!$from || !$to){ return $this->respond(false, 'Select the from and to locations.'); }
        if($from==$to){ return $this->respond(false, 'From and To locations must be different.'); }
        if($date=='' || $vehicle=='' || $driver==''){ return $this->respond(false, 'Enter the date, vehicle number and driver.'); }
        if(empty($items)){ return $this->respond(false, 'Add at least one item to the transfer.'); }
        if($ub>0 && $ub!=$from){ return $this->respond(false, 'You can only create transfers from your own location.'); }
        $override=null;
        if($fifotoken!==''){
            $override=$this->fifooverride($fifotoken);
            if(!$override){ return $this->respond(false, 'FIFO approval has expired. Request the approval again.'); }
        }
        $bypassed=array();

        $fb=$this->branchrow($from);
        $tb=$this->branchrow($to);
        if(!$fb || !$tb || !in_array((int)$fb->type, array(1, 2)) || !in_array((int)$tb->type, array(1, 2))){
            return $this->respond(false, 'Invalid location selected.');
        }

        // 1 showroom>showroom, 2 warehouse>warehouse, 3 showroom>warehouse, 4 warehouse>showroom
        if($fb->type==1 && $tb->type==1){ $transfertype=1; }
        elseif($fb->type==2 && $tb->type==2){ $transfertype=2; }
        elseif($fb->type==1){ $transfertype=3; }
        else{ $transfertype=4; }

        $companyID=isset($_SESSION['company_id']) ? (int)$_SESSION['company_id'] : 0;
        if(!$companyID){ $companyID=$fb->tbl_company_idtbl_company; }

        $this->db->trans_begin();

        $data=array(
            'transfer_no'=> '',
            'transfer_date'=> $date,
            'transfer_type'=> $transfertype,
            'from_branch_id'=> $from,
            'to_branch_id'=> $to,
            'vehicle_no'=> $vehicle,
            'driver_name'=> $driver,
            'driver_contact'=> $contact,
            'remark'=> $remark,
            'total_qty'=> 0,
            'transfer_status'=> 1,
            'status'=> '1',
            'insertdatetime'=> $insertdatetime,
            'tbl_user_idtbl_user'=> $userID,
            'tbl_company_idtbl_company'=> $companyID,
        );
        $this->db->insert('tbl_stock_transfer', $data);

        $transferID=$this->db->insert_id();
        $transferNo='TRF'.date('y').str_pad($transferID, 4, '0', STR_PAD_LEFT);

        $total=0;
        foreach($items as $it){
            $productID=(int)$it['pid'];
            $ids=array_values(array_unique(array_map('intval', (array)(isset($it['serials']) ? $it['serials'] : array()))));
            if(!$productID){ return $this->fail('Invalid item in the transfer.'); }

            /* ---- product without serial numbers: quantity based ---- */
            if(!count($ids)){
                $qty=round((float)(isset($it['qty']) ? $it['qty'] : 0), 3);
                if($qty<=0){ return $this->fail('Enter a quantity for every item.'); }

                $chk=$this->plainavailable($productID, $from);
                if($chk['tracked']){ return $this->fail('This product has serial numbers. Select the serial numbers to transfer.'); }
                if($qty > $chk['available']+0.0005){
                    return $this->fail('Not enough stock at the sending location. Available: '.round($chk['available'], 3).'.');
                }

                $data=array(
                    'tbl_stock_transfer_idtbl_stock_transfer'=> $transferID,
                    'tbl_product_idtbl_product'=> $productID,
                    'qty'=> $qty,
                    'status'=> '1',
                    'insertdatetime'=> $insertdatetime,
                    'tbl_user_idtbl_user'=> $userID,
                );
                $this->db->insert('tbl_stock_transfer_detail', $data);

                $total+=$qty;
                continue;
            }

            /* ---- product with serial numbers ---- */
            $ph=$this->placeholders($ids);
            $rows=$this->db->query("SELECT ps.idtbl_product_serial AS id, ps.serialno FROM tbl_product_serial ps
                                    WHERE ps.tbl_product_idtbl_product = ? AND ps.status = 1
                                        AND ps.tbl_company_branch_idtbl_company_branch = ?
                                        AND ps.idtbl_product_serial IN ($ph)
                                        ".$this->transferable()." FOR UPDATE", array_merge(array($productID, $from), $ids))->result();
            if(count($rows)!=count($ids)){ return $this->fail('One or more serial numbers are not available at the sending location.'); }

            $locked=$this->db->query("SELECT 1 FROM tbl_stock_transfer_serial WHERE status = 1
                                      AND tbl_product_serial_idtbl_product_serial IN ($ph) LIMIT 1", $ids)->row();
            if($locked){ return $this->fail('One or more serial numbers are already in another open transfer.'); }

            $fifonote='';
            $fifo=$this->fifocheck($productID, $from, $ids, $fifonote);
            if($fifo!==true){
                if($override){ $bypassed[]=array('pid'=>$productID, 'msg'=>$fifonote); }
                else { return $this->fail($fifo); }
            }
            elseif($override && !empty($it['ignored'])){
                $bypassed[]=array('pid'=>$productID, 'msg'=>'FIFO ignored with approval.');
            }

            $data=array(
                'tbl_stock_transfer_idtbl_stock_transfer'=> $transferID,
                'tbl_product_idtbl_product'=> $productID,
                'qty'=> count($ids),
                'status'=> '1',
                'insertdatetime'=> $insertdatetime,
                'tbl_user_idtbl_user'=> $userID,
            );
            $this->db->insert('tbl_stock_transfer_detail', $data);

            $detailID=$this->db->insert_id();

            foreach($rows as $r){
                $data=array(
                    'tbl_stock_transfer_idtbl_stock_transfer'=> $transferID,
                    'tbl_stock_transfer_detail_idtbl_stock_transfer_detail'=> $detailID,
                    'tbl_product_serial_idtbl_product_serial'=> $r->id,
                    'serialno'=> $r->serialno,
                    'status'=> '1',
                    'insertdatetime'=> $insertdatetime,
                );
                $this->db->insert('tbl_stock_transfer_serial', $data);
            }
            $total+=count($ids);
        }

        $data=array(
            'transfer_no'=> $transferNo,
            'total_qty'=> $total,
        );
        $this->db->where('idtbl_stock_transfer', $transferID);
        $this->db->update('tbl_stock_transfer', $data);

        // transfer note is created automatically
        $data=array(
            'note_no'=> 'TN'.date('y').str_pad($transferID, 4, '0', STR_PAD_LEFT),
            'tbl_stock_transfer_idtbl_stock_transfer'=> $transferID,
            'status'=> '1',
            'insertdatetime'=> $insertdatetime,
            'tbl_user_idtbl_user'=> $userID,
        );
        $this->db->insert('tbl_stock_transfer_note', $data);

        $this->track($transferID, 1, $from, $userID, 'Transfer created');

        foreach($bypassed as $b){
            $data=array(
                'doc_type'=> 'TRANSFER',
                'doc_id'=> $transferID,
                'tbl_product_idtbl_product'=> $b['pid'],
                'approved_by'=> $override['approved_by'],
                'reason'=> $override['reason'],
                'remark'=> $b['msg'],
                'status'=> 1,
                'insertdatetime'=> $insertdatetime,
                'tbl_user_idtbl_user'=> $userID,
            );
            $this->db->insert('tbl_fifo_ignore_log', $data);
        }

        if($this->db->trans_status()===FALSE){ return $this->fail('Could not save the transfer.'); }
        $this->db->trans_commit();
        if($override){ unset($_SESSION['fifo_override']); }

        $obj=new stdClass();
        $obj->ok=true;
        $obj->id=$transferID;
        $obj->no=$transferNo;
        echo json_encode($obj);
    }
    public function Stocktransferadvance(){
        $userID=(int)$_SESSION['userid'];
        $ub=$this->Userbranch();
        $recordID=(int)$this->input->post('id');
        $updatedatetime=date('Y-m-d H:i:s');

        $this->db->trans_begin();

        $t=$this->db->query("SELECT * FROM tbl_stock_transfer WHERE idtbl_stock_transfer = ? AND status = 1 FOR UPDATE", array($recordID))->row();
        if(!$t){ return $this->fail('Transfer not found.'); }
        if($t->transfer_status>=6){ return $this->fail('This transfer is already completed.'); }

        $next=(int)$t->transfer_status+1;
        if(!$this->canact((int)$t->transfer_status, (int)$t->from_branch_id, (int)$t->to_branch_id, $ub)){
            $who=($this->stepby[$next]=='from') ? 'sending' : 'receiving';
            return $this->fail('This step must be done by the '.$who.' location.');
        }

        // Approve & Dispatch needs the permission
        if($next==3 && !$this->haspermission(self::DISPATCH_PERMISSION)){
            return $this->fail('You do not have permission to approve and dispatch transfers.');
        }

        if($next==3){
            $r=$this->dispatch($t, $userID);
            if($r!==true){ return $this->fail($r); }
        }
        if($next==6){
            $r=$this->receive($t, $userID);
            if($r!==true){ return $this->fail($r); }
        }

        $data=array(
            'transfer_status'=> $next,
            'updateuser'=> $userID,
            'updatedatetime'=> $updatedatetime,
        );
        $this->db->where('idtbl_stock_transfer', $recordID);
        $this->db->update('tbl_stock_transfer', $data);

        $branchID=($this->stepby[$next]=='from') ? $t->from_branch_id : $t->to_branch_id;
        $this->track($recordID, $next, $branchID, $userID);

        if($this->db->trans_status()===FALSE){ return $this->fail('Could not update the transfer.'); }
        $this->db->trans_commit();

        $obj=new stdClass();
        $obj->ok=true;
        $obj->status=$next;
        echo json_encode($obj);
    }

    /* Step 3: stock reduced at sending location.
       Serial products: serials set to In Transit.
       Plain products: stock is taken from the oldest GRN first. */
    private function dispatch($t, $userID){
        $insertdatetime=date('Y-m-d H:i:s');
        $transferID=(int)$t->idtbl_stock_transfer;

        $this->db->select('*');
        $this->db->from('tbl_stock_transfer_detail');
        $this->db->where('tbl_stock_transfer_idtbl_stock_transfer', $transferID);
        $this->db->where('status', 1);
        $respond=$this->db->get();
        $details=$respond->result();

        foreach($details as $d){
            $detailID=(int)$d->idtbl_stock_transfer_detail;
            $serials=$this->db->query("SELECT ts.tbl_product_serial_idtbl_product_serial AS sid, ps.serialno, ps.stock_status,
                                              ps.tbl_company_branch_idtbl_company_branch AS br, ps.tbl_grn_idtbl_grn AS grn
                                       FROM tbl_stock_transfer_serial ts
                                       JOIN tbl_product_serial ps ON ps.idtbl_product_serial = ts.tbl_product_serial_idtbl_product_serial
                                       WHERE ts.tbl_stock_transfer_detail_idtbl_stock_transfer_detail = ? AND ts.status = 1 FOR UPDATE", array($detailID))->result();

            /* ---- plain product (no serial numbers): FIFO by GRN date ---- */
            if(!count($serials)){
                $need=(float)$d->qty;
                $rows=$this->db->query("SELECT s.idtbl_stock, s.qty, s.tbl_grn_idtbl_grn AS grn
                                        FROM tbl_stock s
                                        LEFT JOIN tbl_grn g ON g.idtbl_grn = s.tbl_grn_idtbl_grn
                                        WHERE s.tbl_product_idtbl_product = ? AND s.tbl_company_branch_idtbl_company_branch = ?
                                          AND s.status IN (1,2) AND s.qty > 0
                                        ORDER BY g.grndate, s.tbl_grn_idtbl_grn, s.idtbl_stock FOR UPDATE",
                                        array($d->tbl_product_idtbl_product, $t->from_branch_id))->result();
                foreach($rows as $r){
                    if($need<=0.0005){ break; }
                    $take=min($need, (float)$r->qty);
                    $this->takestock($transferID, $detailID, $r, $take, $userID, $insertdatetime);
                    $need-=$take;
                }
                if($need>0.0005){ return 'Not enough stock at the sending location to dispatch this transfer.'; }
                continue;
            }

            /* ---- serial product ---- */
            $bygrn=array();
            foreach($serials as $s){
                if(!in_array((int)$s->stock_status, array(1, 5, 6)) || (int)$s->br!=(int)$t->from_branch_id){
                    return 'Serial '.$s->serialno.' is no longer available at the sending location.';
                }
                $bygrn[$s->grn]=isset($bygrn[$s->grn]) ? $bygrn[$s->grn]+1 : 1;
            }

            // reduce tbl_stock (by GRN so batch and cost are carried over later)
            foreach($bygrn as $grn => $need){
                $rows=$this->db->query("SELECT idtbl_stock, qty, tbl_grn_idtbl_grn AS grn FROM tbl_stock
                                        WHERE tbl_product_idtbl_product = ? AND tbl_grn_idtbl_grn = ?
                                          AND tbl_company_branch_idtbl_company_branch = ? AND status = 1 AND qty > 0
                                        ORDER BY idtbl_stock FOR UPDATE", array($d->tbl_product_idtbl_product, $grn, $t->from_branch_id))->result();
                foreach($rows as $r){
                    if($need<=0){ break; }
                    $take=min($need, (float)$r->qty);
                    $this->takestock($transferID, $detailID, $r, $take, $userID, $insertdatetime);
                    $need-=$take;
                }
                if($need>0){ return 'Not enough stock at the sending location to dispatch this transfer.'; }
            }

            // serials -> in transit
            foreach($serials as $s){
                $data=array(
                    'stock_status'=> self::SERIAL_TRANSIT,
                    'updatedatetime'=> $insertdatetime,
                    'updateuser'=> $userID,
                );
                $this->db->where('idtbl_product_serial', $s->sid);
                $this->db->update('tbl_product_serial', $data);

                $this->movement($s->sid, (int)$s->stock_status, self::SERIAL_TRANSIT, $transferID, $detailID, $t->from_branch_id,
                                'Dispatched on transfer '.$t->transfer_no, $userID);
            }
        }
        return true;
    }

    /* reduces one stock row and records how much was taken from it */
    private function takestock($transferID, $detailID, $stockRow, $take, $userID, $datetime){
        $this->db->set('qty', 'qty - '.(float)$take, FALSE);
        $this->db->set('updateuser', $userID);
        $this->db->set('updatedatetime', $datetime);
        $this->db->where('idtbl_stock', $stockRow->idtbl_stock);
        $this->db->update('tbl_stock');

        $data=array(
            'tbl_stock_transfer_idtbl_stock_transfer'=> $transferID,
            'tbl_stock_transfer_detail_idtbl_stock_transfer_detail'=> $detailID,
            'tbl_stock_idtbl_stock'=> $stockRow->idtbl_stock,
            'tbl_grn_idtbl_grn'=> $stockRow->grn,
            'qty'=> $take,
            'new_stock_id'=> NULL,
            'status'=> '1',
            'insertdatetime'=> $datetime,
        );
        $this->db->insert('tbl_stock_transfer_detail_stock', $data);
    }

    /* Step 6: new stock records at the receiving location, serials now belong to it */
    private function receive($t, $userID){
        $insertdatetime=date('Y-m-d H:i:s');
        $transferID=(int)$t->idtbl_stock_transfer;

        $tb=$this->branchrow($t->to_branch_id);
        if(!$tb){ return 'Receiving location not found.'; }

        $this->db->select('*');
        $this->db->from('tbl_stock_transfer_detail_stock');
        $this->db->where('tbl_stock_transfer_idtbl_stock_transfer', $transferID);
        $this->db->where('status', 1);
        $respond=$this->db->get();
        $parts=$respond->result();

        foreach($parts as $p){
            $this->db->select('*');
            $this->db->from('tbl_stock');
            $this->db->where('idtbl_stock', $p->tbl_stock_idtbl_stock);
            $respondstock=$this->db->get();
            $src=$respondstock->row();
            if(!$src){ return 'Source stock record missing.'; }

            $data=array(
                'batchno'=> $src->batchno,
                'grnqty'=> $p->qty,
                'qty'=> $p->qty,
                'costunitprice'=> $src->costunitprice,
                'saleprice'=> $src->saleprice,
                'stock_status'=> 1,
                'status'=> '1',
                'insertdatetime'=> $insertdatetime,
                'tbl_user_idtbl_user'=> $userID,
                'tbl_product_idtbl_product'=> $src->tbl_product_idtbl_product,
                'tbl_grn_idtbl_grn'=> $src->tbl_grn_idtbl_grn,
                'tbl_grndetail_idtbl_grndetail'=> $src->tbl_grndetail_idtbl_grndetail,
                'tbl_location_idtbl_location'=> $src->tbl_location_idtbl_location,
                'tbl_company_idtbl_company'=> $tb->tbl_company_idtbl_company,
                'tbl_company_branch_idtbl_company_branch'=> $t->to_branch_id,
            );
            $this->db->insert('tbl_stock', $data);

            $newStockID=$this->db->insert_id();

            $data=array(
                'new_stock_id'=> $newStockID,
            );
            $this->db->where('idtbl_stock_transfer_detail_stock', $p->idtbl_stock_transfer_detail_stock);
            $this->db->update('tbl_stock_transfer_detail_stock', $data);
        }

        $this->db->select('*');
        $this->db->from('tbl_stock_transfer_serial');
        $this->db->where('tbl_stock_transfer_idtbl_stock_transfer', $transferID);
        $this->db->where('status', 1);
        $respondserial=$this->db->get();
        $serials=$respondserial->result();

        foreach($serials as $s){
            $data=array(
                'stock_status'=> self::SERIAL_INSTOCK,
                'tbl_company_branch_idtbl_company_branch'=> $t->to_branch_id,
                'updatedatetime'=> $insertdatetime,
                'updateuser'=> $userID,
            );
            $this->db->where('idtbl_product_serial', $s->tbl_product_serial_idtbl_product_serial);
            $this->db->update('tbl_product_serial', $data);

            $this->movement($s->tbl_product_serial_idtbl_product_serial, self::SERIAL_TRANSIT, self::SERIAL_INSTOCK, $transferID,
                            $s->tbl_stock_transfer_detail_idtbl_stock_transfer_detail, $t->to_branch_id,
                            'Received on transfer '.$t->transfer_no, $userID);

            $data=array(
                'status'=> 2,   // 2 = completed
            );
            $this->db->where('idtbl_stock_transfer_serial', $s->idtbl_stock_transfer_serial);
            $this->db->update('tbl_stock_transfer_serial', $data);
        }
        return true;
    }

    /* ---------------------------------------------------------- common functions */

    /* Does a user have a permission through any active role? (cached per request)
       $userID = null -> the logged-in user */
    private function haspermission($perm, $userID=null){
        $userID=($userID===null) ? (int)$_SESSION['userid'] : (int)$userID;
        $key=$userID.'|'.$perm;

        if(!isset($this->permcache[$key])){
            $row=$this->db->query("SELECT 1
                                   FROM tbl_user_has_tbl_roles ur
                                   JOIN tbl_roles r ON r.idtbl_roles = ur.tbl_roles_idtbl_roles AND r.status = 1
                                   JOIN tbl_roles_has_tbl_permissions rp ON rp.tbl_roles_idtbl_roles = r.idtbl_roles
                                   JOIN tbl_permissions p ON p.idtbl_permissions = rp.tbl_permissions_idtbl_permissions
                                   WHERE ur.tbl_user_idtbl_user = ? AND p.permission = ? AND p.guard_name = ?
                                   LIMIT 1", array($userID, $perm, self::FIFO_GUARD))->row();
            $this->permcache[$key]=$row ? true : false;
        }
        return $this->permcache[$key];
    }

    /* plain (non-serial) product: is it serial tracked at this location, and how much can still be transferred.
       Locks the stock rows (call inside a transaction). */
    private function plainavailable($productID, $branchID){
        $rows=$this->db->query("SELECT qty FROM tbl_stock
                                WHERE tbl_product_idtbl_product = ? AND tbl_company_branch_idtbl_company_branch = ?
                                  AND status IN (1,2) AND qty > 0 FOR UPDATE", array($productID, $branchID))->result();
        $stock=0;
        foreach($rows as $r){ $stock+=(float)$r->qty; }

        $res=$this->db->query("SELECT COALESCE(SUM(d.qty), 0) AS reserved
                               FROM tbl_stock_transfer_detail d
                               JOIN tbl_stock_transfer t ON t.idtbl_stock_transfer = d.tbl_stock_transfer_idtbl_stock_transfer
                               WHERE d.tbl_product_idtbl_product = ? AND d.status = 1 AND t.status = 1
                                 AND t.transfer_status < 3 AND t.from_branch_id = ?
                                 AND NOT EXISTS (SELECT 1 FROM tbl_stock_transfer_serial s2
                                                 WHERE s2.tbl_stock_transfer_detail_idtbl_stock_transfer_detail = d.idtbl_stock_transfer_detail)",
                               array($productID, $branchID))->row();
        $reserved=$res ? (float)$res->reserved : 0;

        $sr=$this->db->query("SELECT COUNT(*) AS c FROM tbl_product_serial ps
                              WHERE ps.tbl_product_idtbl_product = ? AND ps.status = 1
                                AND ps.tbl_company_branch_idtbl_company_branch = ? ".$this->transferable(),
                              array($productID, $branchID))->row();

        return array('tracked'=> ($sr && (int)$sr->c>0), 'available'=> $stock-$reserved);
    }

    private function fifooverride($token){
        $o=isset($_SESSION['fifo_override']) ? $_SESSION['fifo_override'] : null;
        if(!$o || $token==='' || !hash_equals($o['token'], $token)) { return null; }
        if($o['expires']<time() || (int)$o['requested_by']!==(int)$_SESSION['userid']){ return null; }
        return $o;
    }

    /* FIFO: a serial from a newer GRN cannot be sent while serials of an older GRN are still free.
       Returns true, or the error text. $note receives the audit remark (used when FIFO is ignored with approval). */
    private function fifocheck($productID, $from, $ids, &$note=null){
        $rows=$this->db->query("SELECT ps.idtbl_product_serial AS id, ps.tbl_grn_idtbl_grn AS grn, g.grn_no, g.grndate
                                FROM tbl_product_serial ps
                                JOIN tbl_grn g ON g.idtbl_grn = ps.tbl_grn_idtbl_grn
                                WHERE ps.tbl_product_idtbl_product = ? AND ps.status = 1
                                AND ps.tbl_company_branch_idtbl_company_branch = ?
                                AND NOT EXISTS (SELECT 1 FROM tbl_stock_transfer_serial ts
                                                WHERE ts.tbl_product_serial_idtbl_product_serial = ps.idtbl_product_serial AND ts.status = 1)
                                ".$this->transferable()."
                                ORDER BY g.grndate, g.idtbl_grn, ps.idtbl_product_serial", array($productID, $from))->result();

        $rank=-1; $last=null; $ranks=array(); $names=array(); $maxSel=-1;
        foreach($rows as $r){
            if($r->grn!==$last){ $rank++; $last=$r->grn; $names[$rank]=$r->grn_no.' ('.$r->grndate.')'; }
            $ranks[(int)$r->id]=$rank;
            if(in_array((int)$r->id, $ids)){ $maxSel=max($maxSel, $rank); }
        }

        // older serial numbers that were skipped, counted per batch
        $skipped=array();
        foreach($rows as $r){
            $rk=$ranks[(int)$r->id];
            if($rk < $maxSel && !in_array((int)$r->id, $ids)){
                $skipped[$rk]=isset($skipped[$rk]) ? $skipped[$rk]+1 : 1;
            }
        }
        if(!count($skipped)){ return true; }

        ksort($skipped);
        $parts=array();
        foreach($skipped as $rk => $n){ $parts[]=$names[$rk].' - '.$n.' serial number(s)'; }

        $note='FIFO ignored with approval: batch '.$names[$maxSel].' was transferred while older stock was still available ('.implode('; ', $parts).').';

        $first=key($skipped);
        return 'FIFO: batch '.$names[$maxSel].' cannot be selected because older stock from '.$names[$first].' is still available. Transfer the older serial numbers first.';
    }

    /* the logged-in branch comes from the session ($_SESSION['branch_id']).
       If that branch is not a showroom/warehouse (type 1 or 2) it returns 0 = can act for all locations */
    private function Userbranch(){
        $b=isset($_SESSION['branch_id']) ? (int)$_SESSION['branch_id'] : 0;
        $r=$this->branchrow($b);
        return ($r && in_array((int)$r->type, array(1, 2))) ? $b : 0;
    }

    private function Getbranches(){
        $this->db->select('idtbl_company_branch AS id, branch AS name, type');
        $this->db->from('tbl_company_branch');
        $this->db->where('status', 1);
        $this->db->where_in('type', array(1, 2));
        $this->db->order_by('type');
        $this->db->order_by('branch');

        $respond=$this->db->get();
        return $respond->result();
    }

    private function branchrow($id){
        $this->db->select('*');
        $this->db->from('tbl_company_branch');
        $this->db->where('idtbl_company_branch', (int)$id);
        $this->db->where('status', 1);

        $respond=$this->db->get();
        return $respond->row();
    }

    private function headerquery(){
        $this->db->select('t.idtbl_stock_transfer AS id, t.transfer_no AS no, t.transfer_date AS date, t.transfer_type AS type,
                        t.from_branch_id, t.to_branch_id, t.vehicle_no AS vehicle, t.driver_name AS driver,
                        t.driver_contact AS contact, t.remark, t.total_qty AS qty, t.transfer_status AS status,
                        fb.branch AS from_name, fb.code AS from_code, fb.type AS from_type,
                        tb.branch AS to_name, tb.code AS to_code, tb.type AS to_type');
        $this->db->from('tbl_stock_transfer t');
        $this->db->join('tbl_company_branch fb', 'fb.idtbl_company_branch = t.from_branch_id');
        $this->db->join('tbl_company_branch tb', 'tb.idtbl_company_branch = t.to_branch_id');
        $this->db->where('t.status', 1);
    }

    /* adds can_act / no_perm / wait_name to a transfer row.
       can_act = this user may do the next step now (location + permission).
       no_perm = the location is right, but the user lacks the permission for the next step. */
    private function decorate($r, $ub){
        $status=(int)$r->status;

        $r->can_act=$this->canact($status, (int)$r->from_branch_id, (int)$r->to_branch_id, $ub);
        $r->no_perm=false;

        // status 2 (Loaded) -> next step 3 = Approve & Dispatch
        if($r->can_act && $status==2 && !$this->haspermission(self::DISPATCH_PERMISSION)){
            $r->can_act=false;
            $r->no_perm=true;
        }

        $r->wait_name='';
        if($status<6){
            $r->wait_name=($this->stepby[$status+1]=='from') ? $r->from_name : $r->to_name;
        }
        return $r;
    }

    private function canact($status, $from, $to, $ub){
        if($status>=6){ return false; }
        $actor=($this->stepby[$status+1]=='from') ? $from : $to;
        return ($ub==0 || $ub==(int)$actor);
    }

    private function placeholders($arr){
        return implode(',', array_fill(0, count($arr), '?'));
    }

    /* only these serial statuses can be transferred:
       1 = in stock, 5 = returned by customer, 6 = display item
       everything else (2 sold, 3 returned to supplier, 4 damaged, 7 defective) is excluded.
       Uses tbl_product_serial only, no tbl_serial_movement lookup. */
    private function transferable(){
        return " AND ps.stock_status IN (1, 5, 6) ";
    }

    private function movement($serialID, $fromstatus, $tostatus, $transferID, $detailID, $branchID, $remark, $userID){
        $data=array(
            'movement_type'=> self::MOVE_TRANSFER,
            'from_status'=> $fromstatus,
            'to_status'=> $tostatus,
            'doc_type'=> 'TRANSFER',
            'doc_id'=> $transferID,
            'doc_detail_id'=> $detailID,
            'branch_id'=> $branchID,
            'remark'=> $remark,
            'insertdatetime'=> date('Y-m-d H:i:s'),
            'tbl_user_idtbl_user'=> $userID,
            'tbl_product_serial_idtbl_product_serial'=> $serialID,
        );
        $this->db->insert('tbl_serial_movement', $data);
    }

    private function track($transferID, $step, $branchID, $userID, $remark=''){
        $data=array(
            'tbl_stock_transfer_idtbl_stock_transfer'=> $transferID,
            'step'=> $step,
            'branch_id'=> $branchID,
            'step_datetime'=> date('Y-m-d H:i:s'),
            'remark'=> $remark,
            'tbl_user_idtbl_user'=> $userID,
        );
        $this->db->insert('tbl_stock_transfer_track', $data);
    }

    private function respond($ok, $msg){
        $obj=new stdClass();
        $obj->ok=$ok;
        $obj->msg=$msg;
        echo json_encode($obj);
    }

    private function fail($msg){
        $this->db->trans_rollback();
        $this->respond(false, $msg);
    }
}