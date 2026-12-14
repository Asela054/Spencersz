<?php class Goodreceiveinfo extends CI_Model {

	public function Getlocation() {
		$this->db->select('`idtbl_location`, `location`');
		$this->db->from('tbl_location');
		$this->db->where('status', 1);

		return $respond=$this->db->get();
	}

	public function Getcompany() {
		$this->db->select('`idtbl_company`, `company`');
		$this->db->from('tbl_company');
		$this->db->where('status', 1);

		return $respond=$this->db->get();
	}

	public function Getcompanybranch() {
		$this->db->select('`idtbl_company_branch`, `branch`');
		$this->db->from('tbl_company_branch');
		$this->db->where('status', 1);

		return $respond=$this->db->get();
	}

	public function Getmeasuretype() {
		$this->db->select('`idtbl_unit`, `unit`, `unit_short`');
		$this->db->from('tbl_unit');
		$this->db->where('status', 1);

		return $respond=$this->db->get();
	}
	
	public function Getporder($searchTerm = null) {
		$companyID = $_SESSION['company_id'];

		$this->db->select('idtbl_porder, porder_no');
		$this->db->from('tbl_porder');
		$this->db->where('status', 1);
		$this->db->where('confirmstatus', 1);
		$this->db->where_in('grnconfirm', [0, 2]);
		$this->db->where('tbl_company_idtbl_company', $companyID);
		$this->db->order_by('idtbl_porder', 'DESC');
		$this->db->limit(5);

		if (!empty($searchTerm)) {
			$this->db->like('porder_no', $searchTerm, 'both');
		}

		return $this->db->get();
	}

	/* ================= ACTUAL COST (incl. FREE ISSUE ITEMS) =================
	   tbl_grndetail.unitprice          = invoice price of the line
	   tbl_grndetail.costunitprice      = invoice price (kept as it is)
	   tbl_grndetail.actualcostunitprice= real cost of one unit

	   Without free items:
	     actual = (line total x header discount share) / qty
	     (header discount share = GRN subtotal / sum of the line totals)

	   With free items (tbl_grn_free_item) and ticked lines (tbl_grndetail.free_issue = 1):
	     factor = amount paid for the ticked lines / (list value of the ticked lines + list value of the free items)
	     actual = unit price x factor                      (the method in the free issue calculation PDF)
	   Lines that are not ticked keep the normal actual cost.
	   Called after the GRN is created, after the prices are edited and after the free issue is saved. */
	public function Recalcgrnactualcost($grnID) {
		$this->db->select('subtotal');
		$this->db->from('tbl_grn');
		$this->db->where('idtbl_grn', $grnID);
		$header = $this->db->get()->row();
		if (!$header) { return; }

		$this->db->select('idtbl_grndetail, qty, unitprice, total, free_issue');
		$this->db->from('tbl_grndetail');
		$this->db->where('tbl_grn_idtbl_grn', $grnID);
		$this->db->where('status', 1);
		$lines = $this->db->get()->result();

		$this->db->select_sum('total');
		$this->db->where('tbl_grn_idtbl_grn', $grnID);
		$this->db->where('status', 1);
		$freerow = $this->db->get('tbl_grn_free_item')->row();
		$freetotal = ($freerow && $freerow->total) ? floatval($freerow->total) : 0;

		// paid lines only (free_issue = 2 is a free item line, its total is 0)
		$linesum = 0;
		foreach ($lines as $l) {
			if ($l->free_issue == 2) { continue; }
			$linesum += floatval($l->total);
		}
		$ratio = ($linesum > 0) ? (floatval($header->subtotal) / $linesum) : 1;

		$sellist = 0;
		$selnet = 0;
		$hassel = false;
		foreach ($lines as $l) {
			if ($l->free_issue == 1) {
				$sellist += floatval($l->qty) * floatval($l->unitprice);
				$selnet += floatval($l->total) * $ratio;
				$hassel = true;
			}
		}

		$factor = null;
		if ($hassel && $freetotal > 0 && ($sellist + $freetotal) > 0) {
			$factor = $selnet / ($sellist + $freetotal);
		}

		foreach ($lines as $l) {
			$qty = floatval($l->qty);
			$unitprice = floatval($l->unitprice);

			if ($l->free_issue == 2) {
				// free item line: list price x factor
				$actual = ($factor !== null) ? ($unitprice * $factor) : 0;
			} elseif ($factor !== null && $l->free_issue == 1) {
				$actual = $unitprice * $factor;
			} else {
				$actual = ($qty > 0) ? ((floatval($l->total) * $ratio) / $qty) : $unitprice;
			}

			$this->db->where('idtbl_grndetail', $l->idtbl_grndetail);
			$this->db->update('tbl_grndetail', array('actualcostunitprice' => round($actual, 4)));
		}
	}
	/* ======================================================================== */

	public function Getproductaccosupplier() {
		$recordID=$this->input->post('recordID');

		$this->db->select('`idtbl_product`, `model_no`, `product_name`');
		$this->db->from('tbl_product');
		$this->db->where('status', 1);

		$respond=$this->db->get();

		echo json_encode($respond->result());
	}

	public function Getgoodreceiveid() {
		$recordID=$this->input->post('recordID');

		$sql="SELECT `idtbl_grn` FROM `tbl_grn` WHERE `idtbl_grn`=? AND `status`=1";
		$respond=$this->db->query($sql, array($recordID));

		echo json_encode($respond->result());
	}

	public function Goodreceiveinsertupdate() {
		$this->db->trans_begin();

		$userID=$_SESSION['userid'];
		$companyID=$_SESSION['company_id'];

		$tableData=$this->input->post('tableData');
		$grndate=$this->input->post('grndate');
		$total=$this->input->post('total');
		$vatamount=$this->input->post('vatamount');
		$remark=$this->input->post('remark');
		$supplier=$this->input->post('supplier');
		$location=$this->input->post('location');
		$warehouse=$this->input->post('warehouse');
		$company_id=$this->input->post('company_id');
		$branch_id=$this->input->post('branch_id');
		$porder=$this->input->post('porder');
		$batchno=$this->input->post('batchno');
		$invoice=$this->input->post('invoice');
		$invoicedate=$this->input->post('invoicedate');
		$discount=$this->input->post('discount');
		$discount_type = $this->input->post('discount_type');  
		$vat_type=$this->input->post('vat_type');
		$subtotal=$this->input->post('subtotal');
		$vat=$this->input->post('vat');

		$updatedatetime=date('Y-m-d H:i:s');

		// ---------- lines: totals are worked out here, not trusted from the screen ----------
		$lines = array();
		$lineserials = array();     // serial numbers typed in the Create GRN screen, same index as $lines
		$seenserials = array();     // duplicate check across all lines of this GRN
		$linesum = 0;
		$lineerror = '';

		if (empty($tableData) || !is_array($tableData)) {
			$lineerror = 'Please add at least one product';
		} else {
			foreach ($tableData as $rowtabledata) {
				$materialID    = $rowtabledata['col_3'];
				$unitprice     = floatval(str_replace(',', '', $rowtabledata['col_4']));
				$qty           = floatval(str_replace(',', '', $rowtabledata['col_5']));
				$unit_discount = floatval(str_replace(',', '', $rowtabledata['col_8']));
				$comment       = $rowtabledata['col_2'];

				if ($qty <= 0) { $lineerror = 'Qty must be more than 0'; break; }

				// ---------- optional serial numbers of this line ----------
				$serialrows = isset($rowtabledata['serials']) ? $rowtabledata['serials'] : array();
				if (is_string($serialrows)) { $serialrows = json_decode($serialrows, true); }
				if (!is_array($serialrows)) { $serialrows = array(); }

				$cleanserials = array();
				foreach ($serialrows as $item) {
					$serial = isset($item['serial']) ? trim($item['serial']) : '';
					if ($serial === '') { continue; }

					// sale price must be a number >= 0
					$saleprice = isset($item['saleprice']) ? $item['saleprice'] : '';
					if ($saleprice === '' || !is_numeric($saleprice) || floatval($saleprice) < 0) {
						$lineerror = 'Invalid sale price for serial number: ' . htmlspecialchars($serial);
						break 2;
					}

					$key = strtolower($serial);
					if (isset($seenserials[$key])) {
						$lineerror = 'Duplicate serial number: ' . htmlspecialchars($serial);
						break 2;
					}
					$seenserials[$key] = true;

					// serial must be unique across all stock
					$this->db->where('serialno', $serial);
					$this->db->where('status', 1);
					if ($this->db->count_all_results('tbl_product_serial') > 0) {
						$lineerror = 'Serial number already exists: ' . htmlspecialchars($serial);
						break 2;
					}

					$cleanserials[] = array('serial' => $serial, 'saleprice' => floatval($saleprice));
				}

				// do not exceed the line qty
				if (count($cleanserials) > floor($qty)) {
					$lineerror = 'Serial numbers exceed the qty of a product';
					break;
				}

				$total   = round(($unitprice * $qty) - $unit_discount, 2);
				$linesum += $total;

				$lineserials[] = $cleanserials;
				$lines[] = array(
					'date'=> $grndate,
					'qty'=> $qty,
					'free_qty'=> 0,
					'paid_qty'=> $qty,
					'unitprice'=> $unitprice,
					'costunitprice'=> $unitprice,
					'actualcostunitprice'=> $unitprice,   // worked out properly by Recalcgrnactualcost() below
					'free_issue'=> 0,
					'saleprice'=> 0,
					'total'=> $total,
					'comment'=> $comment,
					'unit_discount'=> $unit_discount,
					'status'=> '1',
					'insertdatetime'=> $updatedatetime,
					'tbl_user_idtbl_user'=> $userID,
					'tbl_product_idtbl_product'=> $materialID
				);
			}
		}

		if ($lineerror != '') {
			$this->db->trans_rollback();

			$actionObj=new stdClass();
			$actionObj->icon='fas fa-exclamation-triangle';
			$actionObj->title='';
			$actionObj->message=$lineerror;
			$actionObj->url='';
			$actionObj->target='_blank';
			$actionObj->type='danger';

			$obj=new stdClass();
			$obj->status=0;
			$obj->action=json_encode($actionObj);

			echo json_encode($obj);
			return;
		}

		// header totals from the lines (same formula as finaltotalcalculate() on the screen)
		$discountinput = floatval($discount);

		if ($discount_type == 2) {
			if ($discountinput < 0 || $discountinput > 100) {
				$this->db->trans_rollback();
				$actionObj = new stdClass();
				$actionObj->icon = 'fas fa-exclamation-triangle';
				$actionObj->title = '';
				$actionObj->message = 'Discount percentage must be between 0 and 100';
				$actionObj->url = '';
				$actionObj->target = '_blank';
				$actionObj->type = 'danger';
				echo json_encode(array('status' => 0, 'action' => json_encode($actionObj)));
				return;
			}
			$discount = round(($linesum * $discountinput) / 100, 2);   // percent -> amount
		} else {
			$discount = $discountinput;                                 // already an amount
		}
		$vat       = floatval($vat);
		$subtotal  = round($linesum - $discount, 2);
		$vatamount = ($vat_type == 1) ? round(($subtotal * $vat) / 100, 2) : 0;
		$total     = round($subtotal + $vatamount, 2);

		$data=array(
			'batchno'=> $batchno,
			'grndate'=> $grndate,
			'total'=> $total,
			'invoicenum'=> $invoice,
			'invoicedate'=> $invoicedate,
			'discount'=> $discount,
			'approvestatus'=> '0',
			'subtotal'=> $subtotal, 
			'vatamount'=> $vatamount, 
			'remark'=> $remark, 
			'vat'=> $vat, 
			'vat_type'=> $vat_type, 
			'tbl_company_idtbl_company'=> $company_id, 
			'tbl_company_branch_idtbl_company_branch'=> $branch_id, 
			'subtotalcost'=> $subtotal, 
			'discountcost'=> $discount, 
			'vatamountcost'=> $vatamount, 
			'totalcost'=> $total, 
			'status'=> '1',
			'insertdatetime'=> $updatedatetime,
			'tbl_user_idtbl_user'=> $userID,
			'tbl_supplier_idtbl_supplier'=> $supplier,
			'tbl_location_idtbl_location'=> $location,
			'tbl_porder_idtbl_porder'=> $porder);

		$this->db->insert('tbl_grn', $data);

		$grnID=$this->db->insert_id();

		$detailids = array();   // GRN detail id of each line, same index as $lines
		foreach($lines as $idx => $dataone) {
			$dataone['tbl_grn_idtbl_grn'] = $grnID;
			$this->db->insert('tbl_grndetail', $dataone);
			$detailids[$idx] = $this->db->insert_id();
		}

		// actual cost of each line (header discount share)
		$this->Recalcgrnactualcost($grnID);

		// Generate the GRN NO
		$currentYear = date("Y", strtotime($grndate));
		$currentMonth = date("m", strtotime($grndate));
	
		if ($currentMonth < 4) {
			$startDate = $currentYear."-04-01";
			$startDate = date('Y-m-d',  strtotime($startDate.'-1 year'));
			$endDate = $currentYear."-03-31";
		} else {
			$startDate = $currentYear."-04-01";
			$endDate = $currentYear."-03-31";
			$endDate = date('Y-m-d',  strtotime($endDate.'+1 year'));
		}
	
		$fromyear = date("Y-m-d", strtotime($startDate));
		$toyear = date("Y-m-d", strtotime($endDate));

		$this->db->select('grn_no');
		$this->db->from('tbl_grn');
		$this->db->where('tbl_company_idtbl_company', $companyID);
        $this->db->where("DATE(grndate) >=", $fromyear);
        $this->db->where("DATE(grndate) <=", $toyear);
		$this->db->order_by('grn_no', 'DESC');
		$this->db->limit(1);
		$respond = $this->db->get();
		
		if ($respond->num_rows() > 0) {
			$last_grn_no = $respond->row()->grn_no;
			$grn_number = intval(substr($last_grn_no, -4));
			$count = $grn_number;
		} else {
			$count = 0;
		}

		$count++; 
		$countPrefix = sprintf('%04d', $count);

		$yearDigit = substr(date("Y", strtotime($fromyear)), -2);

		$reqno = 'GRN' . $yearDigit . $countPrefix;

		$datadetail = array(
			'grn_no'=> $reqno, 
			'updatedatetime'=> $updatedatetime
		);

		$this->db->where('idtbl_grn', $grnID);
		$this->db->update('tbl_grn', $datadetail);

		// ---------- serial numbers typed in the Create GRN screen ----------
		// done after Recalcgrnactualcost() so the serial cost is the actual unit cost
		$serialcount = 0;
		$serialbranchID = $_SESSION['branch_id'];

		foreach ($lineserials as $idx => $serialist) {
			if (empty($serialist)) { continue; }

			$detailID = $detailids[$idx];

			$this->db->select('costunitprice, actualcostunitprice, tbl_product_idtbl_product');
			$this->db->from('tbl_grndetail');
			$this->db->where('idtbl_grndetail', $detailID);
			$detailrow = $this->db->get()->row();
			if (!$detailrow) { continue; }

			// serial cost = actual unit cost; falls back to the invoice price
			$serialcost = ($detailrow->actualcostunitprice > 0) ? $detailrow->actualcostunitprice : $detailrow->costunitprice;

			foreach ($serialist as $s) {
				$this->db->insert('tbl_product_serial', array(
					'serialno' => $s['serial'],
					'batchno' => $batchno,
					'tbl_grn_idtbl_grn' => $grnID,
					'tbl_grndetail_idtbl_grndetail' => $detailID,
					'costunitprice' => $serialcost,
					'saleprice' => $s['saleprice'],
					'tbl_product_idtbl_product' => $detailrow->tbl_product_idtbl_product,
					'stock_status' => 1,
					'status' => 1,
					'insertdatetime' => $updatedatetime,
					'tbl_user_idtbl_user' => $userID,
					'tbl_company_idtbl_company' => $companyID,
					'tbl_company_branch_idtbl_company_branch' => $serialbranchID
				));
				$serialID = $this->db->insert_id();

				$this->db->insert('tbl_serial_movement', array(
					'movement_type' => 1,
					'from_status' => NULL,
					'to_status' => 1,
					'doc_type' => 'GRN',
					'doc_id' => $grnID,
					'doc_detail_id' => $detailID,
					'branch_id' => $serialbranchID,
					'remark' => 'Serial added from ' . $reqno,
					'insertdatetime' => $updatedatetime,
					'tbl_user_idtbl_user' => $userID,
					'tbl_product_serial_idtbl_product_serial' => $serialID
				));
				$serialcount++;
			}
		}

		if ($this->db->trans_status()===TRUE) {
			$this->db->trans_commit();

			$actionObj=new stdClass();
			$actionObj->icon='fas fa-save';
			$actionObj->title='';
			$actionObj->message='Record Added Successfully' . ($serialcount > 0 ? ' (' . $serialcount . ' Serial Number(s) Added)' : '');
			$actionObj->url='';
			$actionObj->target='_blank';
			$actionObj->type='success';

			$actionJSON=json_encode($actionObj);

			$obj=new stdClass();
			$obj->status=1;
			$obj->action=$actionJSON;

			echo json_encode($obj);
		}

		else {
			$this->db->trans_rollback();

			$actionObj=new stdClass();
			$actionObj->icon='fas fa-exclamation-triangle';
			$actionObj->title='';
			$actionObj->message='Record Error';
			$actionObj->url='';
			$actionObj->target='_blank';
			$actionObj->type='danger';

			$actionJSON=json_encode($actionObj);

			$obj=new stdClass();
			$obj->status=0;
			$obj->action=$actionJSON;

			echo json_encode($obj);
		}
	}

	public function Goodreceiveview() {
		$recordID=$this->input->post('recordID');

		$sql="SELECT `u`.*, `ua`.`suppliername`, `ua`.`telephone_no`, `ua`.`address_line1`, `ub`.`branch`, `ub`.`phone`, `ub`.`address1`, `ub`.`address2`, `ub`.`mobile`, `ub`.`email` AS `locemail`, `uc`.`company` FROM `tbl_grn` AS `u` LEFT JOIN `tbl_supplier` AS `ua` ON (`ua`.`idtbl_supplier` = `u`.`tbl_supplier_idtbl_supplier`) LEFT JOIN `tbl_company_branch` AS `ub` ON (`ub`.`idtbl_company_branch` = `u`.`tbl_company_branch_idtbl_company_branch`) LEFT JOIN `tbl_company` AS `uc` ON (`uc`.`idtbl_company` = `u`.`tbl_company_idtbl_company`) WHERE `u`.`status`=? AND `u`.`idtbl_grn`=?";
		$respond=$this->db->query($sql, array(1, $recordID));

		$this->db->select('tbl_grndetail.*,tbl_grn.invoicenum,tbl_grn.invoicedate,tbl_grn.grndate,tbl_grn.grn_no, tbl_product.product_name, tbl_product.product_code, tbl_unit.unit');
		$this->db->from('tbl_grndetail');
		$this->db->join('tbl_product', 'tbl_product.idtbl_product = tbl_grndetail.tbl_product_idtbl_product', 'left');
		$this->db->join('tbl_grn', 'tbl_grn.idtbl_grn = tbl_grndetail.tbl_grn_idtbl_grn', 'left');
		$this->db->join('tbl_unit', 'tbl_unit.idtbl_unit = tbl_product.tbl_unit_idtbl_unit', 'left');
		$this->db->where('tbl_grndetail.tbl_grn_idtbl_grn', $recordID);
		$this->db->where('tbl_grndetail.status', 1);

		$responddetail=$this->db->get();

		$html='';

		$html.='
		<div class="row">
            <div class="col-6 small"><label class="small font-weight-bold text-dark mb-1">Date:</label> '.$responddetail->row(0)->grndate.'<br><label class="small font-weight-bold text-dark mb-1">GRN No:</label> '.$responddetail->row(0)->grn_no.'<br><label class="small font-weight-bold text-dark mb-1">Customer:</label> '.$respond->row(0)->suppliername.'</div>
            <div class="col-6 small"><label class="small font-weight-bold text-dark mb-1">Company:</label> '.$respond->row(0)->company.'<br><label class="small font-weight-bold text-dark mb-1">Branch:</label> '.$respond->row(0)->branch.'<br><label class="small font-weight-bold text-dark mb-1">Invoice No:</label> '.$respond->row(0)->invoicenum.'<br><label class="small font-weight-bold text-dark mb-1">Invoice Date:</label> '.$respond->row(0)->invoicedate.'</div>
        </div>
        <hr class="border-dark"> <table class="table table-striped table-bordered table-sm"> <thead> <tr> <th>Product</th> <th>Unit Price</th> <th class="text-center">Qty</th> <th class="text-center">Uom</th> <th class="text-center">Discount</th> <th class="text-right">Actual Unit Cost</th> <th class="text-right">Total</th> </tr> </thead> <tbody>';

		foreach($responddetail->result() as $roworderinfo) {
			$productInfo = $roworderinfo->product_name;
			if (!empty($roworderinfo->product_code)) {
				$productInfo .= ' / ' . $roworderinfo->product_code;
			}

			if ($roworderinfo->free_issue == 2) {
				$freebadge = ' <span class="badge badge-warning" title="Free issue item"><i class="fas fa-gift"></i> Free</span>';
			} elseif ($roworderinfo->free_issue == 1) {
				$freebadge = ' <span class="badge badge-success" title="Free issue items cost included"><i class="fas fa-gift"></i></span>';
			} else {
				$freebadge = '';
			}

			$html .= '<tr>
				<td>' . $productInfo . '</td>
				<td>' . number_format($roworderinfo->unitprice, 2, '.', ',') . '</td>
				<td class="text-center">' . floatval($roworderinfo->qty) . '</td>
				<td class="text-center">' . $roworderinfo->unit . '</td>
				<td class="text-center">' . $roworderinfo->unit_discount . '</td>
				<td class="text-right">' . number_format($roworderinfo->actualcostunitprice, 2, '.', ',') . $freebadge . '</td>
				<td class="text-right">' . number_format($roworderinfo->total, 2, '.', ',') . '</td>
			</tr>';					
		}

		$html .= '</tbody>
					</table>
				</div>
			</div>
			<!DOCTYPE html>
			<html lang="en">
			<head>
			<style>
				table { border-collapse: collapse; }
				td { padding: 5px; }
			</style>
			</head>
			<body>
			<table border="0" width="100%">
				<tbody>';

		$html .= '
			<tr>
				<td width="80%" style="text-align: right; font-weight: bold;">Sub Total</td>
				<td width="20%" style="text-align: right; font-weight: bold;">Rs. ' . number_format(($respond->row(0)->subtotalcost), 2) . '</td>
			</tr>
			<tr>
				<td width="80%" style="text-align: right; font-weight: bold;">Discount</td>
				<td width="20%" style="text-align: right; font-weight: bold;">Rs. ' . number_format(($respond->row(0)->discountcost), 2) . '</td>
			</tr>
			<tr>
				<td width="80%" style="text-align: right; font-weight: bold;">Vat (' . floatval($respond->row(0)->vat) . '%)</td>
				<td width="20%" style="text-align: right; font-weight: bold;">Rs. ' . number_format(($respond->row(0)->vatamount), 2) . '</td>
			</tr>
			<tr>
				<td width="80%" style="text-align: right; font-weight: bold;"><strong><span style="color: black; font-size: 18px;">Final Price</span></strong></td>
				<td width="20%" style="text-align: right; font-weight: bold;"><span style="color: black; font-size: 18px;">Rs. ' . number_format(($respond->row(0)->totalcost), 2) . '</span></td>
			</tr>
			</tbody>
			</table>
			<p><b>Remark:</b> ' . (!empty($respond->row(0)->remark) ? nl2br($respond->row(0)->remark) : '') . '</p>
			</body>
			</html>';

		$this->db->select('tbl_company.company AS companyname,tbl_company.address1 As companyaddress,tbl_company.mobile AS companymobile,
			tbl_company.phone companyphone,tbl_company.email AS companyemail,
			tbl_company_branch.branch AS branchname');
		$this->db->from('tbl_grn');
		$this->db->join('tbl_company', 'tbl_company.idtbl_company = tbl_grn.tbl_company_idtbl_company', 'left');
		$this->db->join('tbl_company_branch', 'tbl_company_branch.idtbl_company_branch = tbl_grn.tbl_company_branch_idtbl_company_branch', 'left');
		$this->db->where('tbl_grn.idtbl_grn', $recordID);
		$companydetails = $this->db->get();

		$obj=new stdClass();
		$obj->companyname=$companydetails->row(0)->companyname;
		$obj->companyaddress=$companydetails->row(0)->companyaddress;
		$obj->companymobile=$companydetails->row(0)->companymobile;
		$obj->companyphone=$companydetails->row(0)->companyphone;
		$obj->companyemail=$companydetails->row(0)->companyemail;
		$obj->branchname=$companydetails->row(0)->branchname;

		// saved free items, used by the Approve confirmation
		$this->db->select('p.product_name, p.product_code, f.qty, f.unitprice');
		$this->db->from('tbl_grn_free_item f');
		$this->db->join('tbl_product p', 'p.idtbl_product = f.tbl_product_idtbl_product', 'left');
		$this->db->where('f.tbl_grn_idtbl_grn', $recordID);
		$this->db->where('f.status', 1);
		$freeitems = $this->db->get()->result();

		$response = [
			'html' => $html,
			'details' => $obj,
			'freeitems' => $freeitems
		];
		$this->output->set_content_type('application/json')->set_output(json_encode($response));
	}

	public function Approvestatus() {
		$this->db->trans_begin();
		$userID = $_SESSION['userid'];
		$updatedatetime = date('Y-m-d H:i:s');
		$approveID = $this->input->post('grnid');
		$confirmnot = $this->input->post('confirmnot');

		$this->db->select('tbl_porder_idtbl_porder, approvestatus');
		$this->db->where('idtbl_grn', $approveID);
		$grn = $this->db->get('tbl_grn')->row();

		if (!$grn || intval($grn->approvestatus) !== 0) {
			$this->db->trans_rollback();

			$actionObj = new stdClass();
			$actionObj->icon = 'fas fa-exclamation-triangle';
			$actionObj->title = '';
			$actionObj->message = !$grn ? 'GRN not found' : 'This GRN is already approved or rejected';
			$actionObj->url = '';
			$actionObj->target = '_blank';
			$actionObj->type = 'danger';

			echo json_encode(array('status' => 0, 'action' => json_encode($actionObj)));
			return;
		}

		$porderID = $grn->tbl_porder_idtbl_porder;

		$data = array(
			'approvestatus' => $confirmnot,
			'approve_by' => $userID,
			'updatedatetime' => $updatedatetime
		);
		$this->db->where('idtbl_grn', $approveID);
		$this->db->update('tbl_grn', $data);

		if ($confirmnot == 1) {
			// received qty of the PO (free item lines are not part of the PO qty)
			$this->db->select('SUM(d.qty) as grn_total_qty');
			$this->db->from('tbl_grndetail d');
			$this->db->join('tbl_grn g', 'g.idtbl_grn = d.tbl_grn_idtbl_grn', 'left');
			$this->db->where('g.tbl_porder_idtbl_porder', $porderID);
			$this->db->where('g.approvestatus', 1);
			$this->db->where('g.status', 1);
			$this->db->where('d.status', 1);
			$this->db->where('(d.free_issue IS NULL OR d.free_issue <> 2)', null, false);
			$receivedResult = $this->db->get()->row();
			$total_received = $receivedResult ? $receivedResult->grn_total_qty : 0;

			$this->db->select('SUM(qty) as po_total_qty');
			$this->db->from('tbl_porder_detail');
			$this->db->where('tbl_porder_idtbl_porder', $porderID);
			$this->db->where('status', 1);
			$poResult = $this->db->get()->row();
			$total_ordered = $poResult ? $poResult->po_total_qty : 0;

			if ($total_received >= $total_ordered) {
				$dataporder = array(
					'grnconfirm' => '1',
					'updateuser' => $userID,
					'updatedatetime' => $updatedatetime
				);
				$this->db->where('idtbl_porder', $porderID);
				$this->db->update('tbl_porder', $dataporder);
			}

			// ALL active GRN lines (paid lines + free item lines) go to stock
			$this->db->select('tbl_grn.batchno, tbl_grn.tbl_company_idtbl_company, tbl_grn.tbl_company_branch_idtbl_company_branch, tbl_grn.tbl_location_idtbl_location, tbl_grn.tbl_supplier_idtbl_supplier, tbl_grn.grndate, tbl_grndetail.qty, tbl_grndetail.total, tbl_grndetail.unitprice, tbl_grndetail.costunitprice, tbl_grndetail.actualcostunitprice, tbl_grndetail.tbl_product_idtbl_product, tbl_grn.tbl_porder_idtbl_porder');
			$this->db->from('tbl_grn');
			$this->db->join('tbl_grndetail', 'tbl_grn.idtbl_grn = tbl_grndetail.tbl_grn_idtbl_grn', 'left');
			$this->db->where('tbl_grn.status', 1);
			$this->db->where('tbl_grndetail.status', 1);
			$this->db->where('tbl_grn.idtbl_grn', $approveID);
			$respond = $this->db->get();

			if ($respond->num_rows() > 0) {
				foreach ($respond->result() as $row) {
					$batchno = $row->batchno;
					$location = $row->tbl_location_idtbl_location;
					$qty = $row->qty;
					// stock cost = actual unit cost (discount + free issue items); falls back to the invoice price
					if ($row->actualcostunitprice > 0) {
						$unitprice = $row->actualcostunitprice;
					} elseif ($row->costunitprice > 0) {
						$unitprice = $row->costunitprice;
					} else {
						$unitprice = $row->unitprice;
					}
					$materialID = $row->tbl_product_idtbl_product;
					$companyid = $row->tbl_company_idtbl_company;
					$branchid = $row->tbl_company_branch_idtbl_company_branch;

					if (!empty($materialID)) {
						$stockData = array(
							'batchno' => $batchno,
							'grnqty' => $qty,
							'qty' => $qty,
							'costunitprice' => $unitprice,
							'stock_status' => 1,
							'status' => '1',
							'insertdatetime' => $updatedatetime,
							'tbl_user_idtbl_user' => $userID,
							'tbl_product_idtbl_product' => $materialID,
							'tbl_grn_idtbl_grn' => $approveID,
							'tbl_grndetail_idtbl_grndetail' => 0,
							'tbl_location_idtbl_location' => $location,
							'tbl_company_idtbl_company' => $companyid,
							'tbl_company_branch_idtbl_company_branch' => $branchid
						);

						$this->db->insert('tbl_stock', $stockData);
					}
				}
			}
		}

		$this->db->trans_complete();

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();

			$actionObj = new stdClass();
			$actionObj->icon = 'fas fa-check';
			$actionObj->title = '';
			$actionObj->message = ($confirmnot == 1) ? 'Record Approved Successfully' : 'Record Rejected Successfully';
			$actionObj->url = '';
			$actionObj->target = '_blank';
			$actionObj->type = 'success';

			echo json_encode(array('status' => 1, 'action' => json_encode($actionObj)));
		} else {
			$this->db->trans_rollback();

			$actionObj = new stdClass();
			$actionObj->icon = 'fas fa-exclamation-triangle';
			$actionObj->title = '';
			$actionObj->message = 'Transaction failed. Please try again.';
			$actionObj->url = '';
			$actionObj->target = '_blank';
			$actionObj->type = 'danger';

			echo json_encode(array('status' => 0, 'action' => json_encode($actionObj)));
		}
	}

	public function Getsupplier() {
		$recordID = $this->input->post('recordID');

		$this->db->select('tbl_supplier.idtbl_supplier, tbl_supplier.suppliername');
		$this->db->from('tbl_porder');
		$this->db->join('tbl_supplier', 'tbl_supplier.idtbl_supplier = tbl_porder.tbl_supplier_idtbl_supplier');
		$this->db->where('tbl_porder.status', 1);
		$this->db->where('tbl_porder.idtbl_porder', $recordID);
	
		$response = $this->db->get();
	
		if ($response->num_rows() > 0) {
			$supplier = $response->row();
			echo json_encode([
				'id' => $supplier->idtbl_supplier,
				'name' => $supplier->suppliername
			]);
		} else {
			echo json_encode([]);
		}
	}

	public function Getvattype() {
		$recordID = $this->input->post('recordID');

		$this->db->select('idtbl_grn, vat_type');
		$this->db->from('tbl_grn');
		$this->db->where('tbl_grn.status', 1);
		$this->db->where('tbl_grn.idtbl_grn', $recordID);

		$response = $this->db->get();

		if ($response->num_rows() > 0) {
			$row = $response->row();
			echo json_encode([
				'id' => $row->idtbl_grn,
				'vat_type' => $row->vat_type
			]);
		} else {
			echo json_encode([]);
		}
	}

	public function Goodreceivevattype() {
		$this->db->trans_begin();

		$vattype = $this->input->post('vattype');
		$hiddenID = $this->input->post('hiddenID');

		$data = array('vat_type' => $vattype);

		$this->db->where('idtbl_grn', $hiddenID);
		$this->db->update('tbl_grn', $data);

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();

			$actionObj = new stdClass();
			$actionObj->icon = 'fas fa-check';
			$actionObj->title = 'Success';
			$actionObj->message = 'VAT Type Updated Successfully';
			$actionObj->type = 'success';

			echo json_encode([
				'status' => 1,
				'action' => json_encode($actionObj)
			]);
		} else {
			$this->db->trans_rollback();

			$actionObj = new stdClass();
			$actionObj->icon = 'fas fa-warning';
			$actionObj->title = 'Error';
			$actionObj->message = 'Record Error';
			$actionObj->type = 'error';

			echo json_encode([
				'status' => 2,
				'action' => json_encode($actionObj)
			]);
		}
	}

	public function Getporderdetails() {
		$recordID = $this->input->post('recordID');

		$this->db->select('p.product_name, d.qty, u.unit, d.unitprice, d.discount, d.vat, d.vatamount, d.grossprice, d.netprice, d.comment, po.remark');
		$this->db->from('tbl_porder_detail d');
		$this->db->join('tbl_porder po', 'po.idtbl_porder = d.tbl_porder_idtbl_porder', 'left');
		$this->db->join('tbl_product p', 'p.idtbl_product = d.tbl_product_idtbl_product', 'left');
		$this->db->join('tbl_unit u', 'u.idtbl_unit = p.tbl_unit_idtbl_unit', 'left');
		$this->db->where('d.status', 1);
		$this->db->where('d.tbl_porder_idtbl_porder', $recordID);

		$response = $this->db->get();

		if ($response->num_rows() > 0) {
			echo json_encode($response->result());
		} else {
			echo json_encode([]);
		}
	}

	public function Getsupplieraccoporder() {
		$recordID = $this->input->post('recordID');
	
		$this->db->select('tbl_supplier_idtbl_supplier');
		$this->db->from('tbl_porder');
		$this->db->where('status', 1);
		$this->db->where('idtbl_porder', $recordID);
	
		$response = $this->db->get();
	
		if ($response->num_rows() > 0) {
			echo $response->row(0)->tbl_supplier_idtbl_supplier;
		} else {
			echo '';
		}
	}

	public function Getcompanyaccoporder() {
		$recordID=$this->input->post('recordID');

		$this->db->select('`tbl_company_idtbl_company`');
		$this->db->from('tbl_porder');
		$this->db->where('status', 1);
		$this->db->where('idtbl_porder', $recordID);

		$respond=$this->db->get();

		echo $respond->row(0)->tbl_company_idtbl_company;
	}

	public function Getbranchaccoporder() {
		$recordID=$this->input->post('recordID');

		$this->db->select('`tbl_company_branch_idtbl_company_branch`');
		$this->db->from('tbl_porder');
		$this->db->where('status', 1);
		$this->db->where('idtbl_porder', $recordID);

		$respond=$this->db->get();

		echo $respond->row(0)->tbl_company_branch_idtbl_company_branch;
	}

	public function Getproductaccoporder() {
		$recordID=$this->input->post('recordID');

		$this->db->select('`tbl_product`.`idtbl_product`, `tbl_product`.`model_no`, `tbl_product`.`product_name`');
		$this->db->from('tbl_porder_detail');
		$this->db->join('tbl_product', 'tbl_product.idtbl_product = tbl_porder_detail.tbl_product_idtbl_product', 'left');
		$this->db->where('tbl_product.status', 1);
		$this->db->where('tbl_porder_detail.tbl_porder_idtbl_porder', $recordID);
		$this->db->group_by('tbl_product.idtbl_product');

		$respond=$this->db->get();

		echo json_encode($respond->result());
	}

	public function Getproductinfoaccoproduct() {
		$recordID = $this->input->post('recordID');
		$grn_id = $this->input->post('grn_id');

		$this->db->select('qty, unitprice, comment, tbl_product_idtbl_product, idtbl_porder_detail');
		$this->db->from('tbl_porder_detail');
		$this->db->where('status', 1);
		$this->db->where('tbl_porder_idtbl_porder', $grn_id);
		$this->db->where('tbl_product_idtbl_product', $recordID);
		$respond = $this->db->get();

		if($respond->num_rows() > 0) {
			$row = $respond->row(0);

			$this->db->select('tbl_unit_idtbl_unit');
			$this->db->from('tbl_product');
			$this->db->where('idtbl_product', $recordID);
			$productQuery = $this->db->get();
			$uom = $productQuery->num_rows() > 0 ? $productQuery->row()->tbl_unit_idtbl_unit : '';

			$obj = new stdClass();
			$obj->qty = $row->qty;
			$obj->uom = $uom;
			$obj->unitprice = $row->unitprice;
			$obj->comment = $row->comment;
			$obj->detailsid = $row->idtbl_porder_detail;
		}
		else {
			$obj = new stdClass();
			$obj->qty = 0;
			$obj->uom = '';
			$obj->unitprice = 0;
			$obj->comment = '';
			$obj->detailsid = 0;
		}

		echo json_encode($obj);
	}

	public function Getbatchnoaccosupplier() {
		$recordID=$this->input->post('recordID');

		if( !empty($recordID)) {
			$this->db->select('tbl_supplier.`idtbl_supplier`');
			$this->db->from('tbl_supplier');
			$this->db->where('tbl_supplier.idtbl_supplier', $recordID);
			$this->db->where('tbl_supplier.status', 1);

			$responddetail=$this->db->get();

			$supplierid=$responddetail->row(0)->idtbl_supplier;

			$sql="SELECT COUNT(*) AS `count` FROM `tbl_grn`";
			$respond=$this->db->query($sql);

			if($respond->row(0)->count==0) {
				$batchno=date('dmY').'001';
			}
			else {
				$count='000'.($respond->row(0)->count+1);
				$count=substr($count, -3);
				$batchno=date('dmY').$count;
			}

			echo $supplierid.$batchno;
		}
		else {
			echo '';
		}
	}

	public function Getvatpresentage() {
		$date = $this->input->post('currentDate');
		if (empty($date) || !strtotime($date)) {
			$date = date('Y-m-d');
		}
		$date = date('Y-m-d', strtotime($date));

		echo json_encode($this->Fetchvatpercentage($date));
	}

	public function Fetchvatpercentage($date) {
		$this->db->select('percentage');
		$this->db->from('tbl_tax_control');
		$this->db->where('status', 1);
		$this->db->where('effective_from <=', $date);
		$this->db->group_start();
			$this->db->where('effective_to IS NULL', null, false);
			$this->db->or_where('effective_to', '0000-00-00');
			$this->db->or_where('effective_to >=', $date);
		$this->db->group_end();
		$this->db->order_by('effective_from', 'DESC');
		$this->db->limit(1);

		$query = $this->db->get();

		return $query->num_rows() > 0 ? floatval($query->row()->percentage) : 0;
	}

	public function Goodreceivecheckstatus() {
		$this->db->trans_begin();

        $recordID=$this->input->post('requestid');
		$confirmnot=$this->input->post('confirmnot');
		$userID=$_SESSION['userid'];
		$updatedatetime=date('Y-m-d H:i:s');

		$data=array('check_by'=> $userID);

		$this->db->where('idtbl_grn', $recordID);
		$this->db->update('tbl_grn', $data);

		$this->db->trans_complete();

		if ($this->db->trans_status()===TRUE) {
			$this->db->trans_commit();

			$actionObj=new stdClass();
			$actionObj->icon='fas fa-check';
			$actionObj->title='';
			if($confirmnot==1){$actionObj->message='Record Checked Successfully';}
			else{$actionObj->message='Record Rejected Successfully';}
			$actionObj->url='';
			$actionObj->target='_blank';
			$actionObj->type='success';

			$actionJSON=json_encode($actionObj);

			$obj=new stdClass();
			$obj->status=1;
			$obj->action=$actionJSON;

			echo json_encode($obj);
		}
		else {
			$this->db->trans_rollback();

			$actionObj=new stdClass();
			$actionObj->icon='fas fa-warning';
			$actionObj->title='';
			$actionObj->message='Record Error';
			$actionObj->url='';
			$actionObj->target='_blank';
			$actionObj->type='danger';

			$actionJSON=json_encode($actionObj);

			$obj=new stdClass();
			$obj->status=2;
			$obj->action=$actionJSON;

			echo json_encode($obj);
		}
	}

	public function Geteditgrn() {
		$recordID = $this->input->post('recordID');

		$this->db->select('idtbl_grn, grn_no, grndate, batchno, invoicenum, vat_type, vat, discount, subtotal, vatamount, total, remark, tbl_supplier_idtbl_supplier, approvestatus');
		$this->db->from('tbl_grn');
		$this->db->where('idtbl_grn', $recordID);
		$this->db->where('status', 1);
		$header = $this->db->get()->row();

		$suppliername = '';
		if ($header) {
			$this->db->select('suppliername');
			$this->db->from('tbl_supplier');
			$this->db->where('idtbl_supplier', $header->tbl_supplier_idtbl_supplier);
			$sup = $this->db->get()->row();
			$suppliername = $sup ? $sup->suppliername : '';
		}

		$this->db->select('
			tbl_grndetail.idtbl_grndetail,
			tbl_grndetail.qty,
			tbl_grndetail.unitprice,
			tbl_grndetail.unit_discount,
			tbl_grndetail.total,
			tbl_grndetail.comment,
			tbl_product.product_name,
			tbl_product.product_code,
			tbl_unit.unit
		', FALSE);
		$this->db->from('tbl_grndetail');
		$this->db->join('tbl_product', 'tbl_product.idtbl_product = tbl_grndetail.tbl_product_idtbl_product', 'left');
		$this->db->join('tbl_unit', 'tbl_unit.idtbl_unit = tbl_product.tbl_unit_idtbl_unit', 'left');
		$this->db->where('tbl_grndetail.tbl_grn_idtbl_grn', $recordID);
		$this->db->where('tbl_grndetail.status', 1);
		$this->db->where('(tbl_grndetail.free_issue IS NULL OR tbl_grndetail.free_issue <> 2)', null, false);
		$details = $this->db->get()->result();

		$response = array(
			'header'       => $header,
			'suppliername' => $suppliername,
			'details'      => $details
		);

		$this->output->set_content_type('application/json')->set_output(json_encode($response));
	}

	public function Goodreceiveeditupdate() {
		$this->db->trans_begin();

		$userID        = $_SESSION['userid'];
		$updatedatetime = date('Y-m-d H:i:s');

		$grnID     = $this->input->post('grnID');
		$tableData = $this->input->post('tableData');
		$discount  = floatval($this->input->post('discount'));
		$vat       = floatval($this->input->post('vat'));
		$vat_type  = $this->input->post('vat_type');

		$sum = 0;

		if (!empty($tableData)) {
			foreach ($tableData as $row) {
				$detailID  = $row['detailid'];
				$unitprice = floatval($row['unitprice']);

				// qty and discount are read from the saved line, only the price is changed here
				$this->db->select('qty, unit_discount');
				$this->db->from('tbl_grndetail');
				$this->db->where('idtbl_grndetail', $detailID);
				$this->db->where('tbl_grn_idtbl_grn', $grnID);
				$saved = $this->db->get()->row();
				if (!$saved) { continue; }

				$qty           = floatval($saved->qty);
				$unit_discount = floatval($saved->unit_discount);

				$total = round(($unitprice * $qty) - $unit_discount, 2);

				$datadetail = array(
					'unitprice'      => $unitprice,
					'paid_qty'       => $qty,
					'costunitprice'  => $unitprice,
					'total'          => $total,
					'updatedatetime' => $updatedatetime
				);

				$this->db->where('idtbl_grndetail', $detailID);
				$this->db->update('tbl_grndetail', $datadetail);

				$sum += $total;
			}
		}

		$subTotal = $sum - $discount;

		if ($vat_type == 1) {
			$vatAmount = ($subTotal * $vat) / 100;
			$finalTotal = $subTotal + $vatAmount;
		} else {
			$vatAmount  = 0;
			$finalTotal = $subTotal;
		}

		$dataheader = array(
			'subtotal'       => $subTotal,
			'vatamount'      => $vatAmount,
			'total'          => $finalTotal,
			'subtotalcost'   => $subTotal,
			'vatamountcost'  => $vatAmount,
			'totalcost'      => $finalTotal,
			'updatedatetime' => $updatedatetime,
			'updateuser'     => $userID
		);

		$this->db->where('idtbl_grn', $grnID);
		$this->db->update('tbl_grn', $dataheader);

		// prices changed: actual cost (and the free issue share, if applied) must follow
		$this->Recalcgrnactualcost($grnID);

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();

			$actionObj = new stdClass();
			$actionObj->icon = 'fas fa-check';
			$actionObj->title = '';
			$actionObj->message = 'GRN Prices Updated Successfully';
			$actionObj->url = '';
			$actionObj->target = '_blank';
			$actionObj->type = 'success';

			echo json_encode(array('status' => 1, 'action' => json_encode($actionObj)));
		} else {
			$this->db->trans_rollback();

			$actionObj = new stdClass();
			$actionObj->icon = 'fas fa-warning';
			$actionObj->title = '';
			$actionObj->message = 'Record Error';
			$actionObj->url = '';
			$actionObj->target = '_blank';
			$actionObj->type = 'danger';

			echo json_encode(array('status' => 2, 'action' => json_encode($actionObj)));
		}
	}


	public function Getgrnserials()
	{
		$recordID = $this->input->post('recordID');

		$this->db->select('
			d.idtbl_grndetail,
			d.qty,
			d.costunitprice,
			d.tbl_product_idtbl_product,
			p.product_name,
			p.product_code,
			g.batchno
		');
		$this->db->from('tbl_grndetail d');
		$this->db->join(
			'tbl_product p',
			'p.idtbl_product = d.tbl_product_idtbl_product',
			'left'
		);
		$this->db->join(
			'tbl_grn g',
			'g.idtbl_grn = d.tbl_grn_idtbl_grn',
			'left'
		);
		$this->db->where('d.tbl_grn_idtbl_grn', $recordID);
		$this->db->where('d.status', 1);

		$details = $this->db->get()->result();

		$this->db->select('
			serialno,
			saleprice,
			batchno,
			tbl_grndetail_idtbl_grndetail
		');
		$this->db->from('tbl_product_serial');
		$this->db->where('tbl_grn_idtbl_grn', $recordID);
		$this->db->where('status', 1);
		$this->db->order_by('idtbl_product_serial', 'ASC');

		$serialrows = $this->db->get()->result();

		$map = array();

		foreach ($serialrows as $s) {
			$map[$s->tbl_grndetail_idtbl_grndetail][] = array(
				'serialno'  => $s->serialno,
				'saleprice' => $s->saleprice,
				'batchno'   => $s->batchno
			);
		}

		foreach ($details as $d) {
			$d->serials = isset($map[$d->idtbl_grndetail])
				? $map[$d->idtbl_grndetail]
				: array();
		}

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode(array(
				'details' => $details
			)));
	}

	public function Goodreceiveserialinsert() {
		$this->db->trans_begin();

		$userID = $_SESSION['userid'];
		$companyID = $_SESSION['company_id'];
		$branchID = $_SESSION['branch_id'];
		$updatedatetime = date('Y-m-d H:i:s');

		$grnID = $this->input->post('grnID');
		$tableData = $this->input->post('tableData');

		if (is_string($tableData)) {
			$tableData = json_decode($tableData, true);
		}

		$error = '';
		$inserts = array();
		$seen = array();

		$this->db->select('idtbl_grn, grn_no, approvestatus');
		$this->db->from('tbl_grn');
		$this->db->where('idtbl_grn', $grnID);
		$this->db->where('status', 1);
		$grn = $this->db->get()->row();

		if (!$grn) {
			$error = 'GRN not found';
		} elseif ($grn->approvestatus == 2) {
			$error = 'Cannot add serial numbers to a rejected GRN';
		} elseif (empty($tableData) || !is_array($tableData)) {
			$error = 'No serial numbers to save';
		}

		if ($error == '') {
			foreach ($tableData as $row) {
				$detailID = $row['detailid'];
				$batchno = isset($row['batchno']) ? trim($row['batchno']) : '';
				$serials = isset($row['serials']) ? $row['serials'] : array();

				// detail must belong to this GRN
				$this->db->select('idtbl_grndetail, qty, costunitprice, actualcostunitprice, tbl_product_idtbl_product');
				$this->db->from('tbl_grndetail');
				$this->db->where('idtbl_grndetail', $detailID);
				$this->db->where('tbl_grn_idtbl_grn', $grnID);
				$this->db->where('status', 1);
				$detail = $this->db->get()->row();

				if (!$detail) {
					$error = 'Invalid GRN detail';
					break;
				}

				// serial cost = actual unit cost; falls back to the invoice price
				$serialcost = ($detail->actualcostunitprice > 0) ? $detail->actualcostunitprice : $detail->costunitprice;

				// do not exceed the GRN qty
				$this->db->where('tbl_grndetail_idtbl_grndetail', $detailID);
				$this->db->where('status', 1);
				$existing = $this->db->count_all_results('tbl_product_serial');

				$remaining = floor($detail->qty) - $existing;
				if (count($serials) > $remaining) {
					$error = 'Serial numbers exceed the GRN qty';
					break;
				}

				foreach ($serials as $item) {
					$serial = isset($item['serial']) ? trim($item['serial']) : '';
					if ($serial === '') { continue; }

					// sale price must be a number >= 0
					$saleprice = isset($item['saleprice']) ? $item['saleprice'] : '';
					if ($saleprice === '' || !is_numeric($saleprice) || floatval($saleprice) < 0) {
						$error = 'Invalid sale price for serial number: ' . htmlspecialchars($serial);
						break 2;
					}
					$saleprice = floatval($saleprice);

					$key = strtolower($serial);
					if (isset($seen[$key])) {
						$error = 'Duplicate serial number: ' . htmlspecialchars($serial);
						break 2;
					}
					$seen[$key] = true;

					// serial must be unique across all stock
					$this->db->where('serialno', $serial);
					$this->db->where('status', 1);
					if ($this->db->count_all_results('tbl_product_serial') > 0) {
						$error = 'Serial number already exists: ' . htmlspecialchars($serial);
						break 2;
					}

					$inserts[] = array(
						'serialno' => $serial,
						'batchno' => $batchno,
						'tbl_grn_idtbl_grn' => $grnID,
						'tbl_grndetail_idtbl_grndetail' => $detailID,
						'costunitprice' => $serialcost,
						'saleprice' => $saleprice,
						'tbl_product_idtbl_product' => $detail->tbl_product_idtbl_product,
						'stock_status' => 1,
						'status' => 1,
						'insertdatetime' => $updatedatetime,
						'tbl_user_idtbl_user' => $userID,
						'tbl_company_idtbl_company' => $companyID,
						'tbl_company_branch_idtbl_company_branch' => $branchID
					);
				}
			}
		}

		if ($error == '' && !empty($inserts)) {
			foreach ($inserts as $serialRow) {

				$this->db->insert('tbl_product_serial', $serialRow);
				$serialID = $this->db->insert_id();
				$branchID=$_SESSION['branch_id'];

				$movement = array(
					'movement_type' => 1,                    
					'from_status' => NULL,                     
					'to_status' => 1,                           
					'doc_type' => 'GRN',
					'doc_id' => $grnID,
					'doc_detail_id' => $serialRow['tbl_grndetail_idtbl_grndetail'],
					'branch_id' => $branchID,
					'remark' => 'Serial added from ' . $grn->grn_no,
					'insertdatetime' => $updatedatetime,
					'tbl_user_idtbl_user' => $userID,
					'tbl_product_serial_idtbl_product_serial' => $serialID
				);
				$this->db->insert('tbl_serial_movement', $movement);
			}
		}

		if ($error == '' && $this->db->trans_status() === TRUE) {
			$this->db->trans_commit();

			$actionObj = new stdClass();
			$actionObj->icon = 'fas fa-save';
			$actionObj->title = '';
			$actionObj->message = count($inserts) . ' Serial Number(s) Added Successfully';
			$actionObj->url = '';
			$actionObj->target = '_blank';
			$actionObj->type = 'success';

			echo json_encode(array('status' => 1, 'action' => json_encode($actionObj)));
		} else {
			$this->db->trans_rollback();

			$actionObj = new stdClass();
			$actionObj->icon = 'fas fa-exclamation-triangle';
			$actionObj->title = '';
			$actionObj->message = ($error != '') ? $error : 'Record Error';
			$actionObj->url = '';
			$actionObj->target = '_blank';
			$actionObj->type = 'danger';

			echo json_encode(array('status' => 2, 'action' => json_encode($actionObj)));
		}
	}
	public function Getgrnbarcodes()
	{
		$recordID = $this->input->post('recordID');

		$this->db->select('d.idtbl_grndetail, d.qty, d.tbl_product_idtbl_product, p.product_name, p.product_code, g.batchno');
		$this->db->from('tbl_grndetail d');
		$this->db->join('tbl_product p', 'p.idtbl_product = d.tbl_product_idtbl_product', 'left');
		$this->db->join('tbl_grn g', 'g.idtbl_grn = d.tbl_grn_idtbl_grn', 'left');
		$this->db->where('d.tbl_grn_idtbl_grn', $recordID);
		$this->db->where('d.status', 1);
		$details = $this->db->get()->result();

		$this->db->select('barcode, qty, tbl_grndetail_idtbl_grndetail');
		$this->db->from('tbl_product_barcode');
		$this->db->where('tbl_grn_idtbl_grn', $recordID);
		$this->db->where('status', 1);
		$this->db->order_by('idtbl_product_barcode', 'ASC');
		$rows = $this->db->get()->result();

		$map = array();
		foreach ($rows as $r) {
			$map[$r->tbl_grndetail_idtbl_grndetail][] = array(
				'barcode' => $r->barcode,
				'qty'     => $r->qty
			);
		}

		foreach ($details as $d) {
			$d->barcodes = isset($map[$d->idtbl_grndetail]) ? $map[$d->idtbl_grndetail] : array();
		}

		$this->output->set_content_type('application/json')
			->set_output(json_encode(array('details' => $details)));
	}

	public function Goodreceivebarcodeinsert()
	{
		$this->db->trans_begin();

		$userID    = $_SESSION['userid'];
		$companyID = $_SESSION['company_id'];
		$branchID  = $_SESSION['branch_id'];
		$now       = date('Y-m-d H:i:s');

		$grnID     = $this->input->post('grnID');
		$tableData = $this->input->post('tableData');
		if (is_string($tableData)) {
			$tableData = json_decode($tableData, true);
		}

		$error = '';
		$count = 0;

		$this->db->select('idtbl_grn, approvestatus');
		$this->db->from('tbl_grn');
		$this->db->where('idtbl_grn', $grnID);
		$this->db->where('status', 1);
		$grn = $this->db->get()->row();

		if (!$grn) {
			$error = 'GRN not found';
		} elseif ($grn->approvestatus == 2) {
			$error = 'Cannot add barcodes to a rejected GRN';
		} elseif (empty($tableData) || !is_array($tableData)) {
			$error = 'No barcodes to save';
		}

		if ($error == '') {
			foreach ($tableData as $row) {
				$detailID = $row['detailid'];
				$batchno  = isset($row['batchno']) ? trim($row['batchno']) : '';
				$barcodes = isset($row['barcodes']) ? $row['barcodes'] : array();

				$this->db->select('idtbl_grndetail, qty, tbl_product_idtbl_product');
				$this->db->from('tbl_grndetail');
				$this->db->where('idtbl_grndetail', $detailID);
				$this->db->where('tbl_grn_idtbl_grn', $grnID);
				$this->db->where('status', 1);
				$detail = $this->db->get()->row();

				if (!$detail) { $error = 'Invalid GRN detail'; break; }

				// merge same barcode inside the request and total the qty
				$merged = array();
				$newTotal = 0;
				foreach ($barcodes as $b) {
					$code = isset($b['barcode']) ? trim($b['barcode']) : '';
					$qty  = isset($b['qty']) ? $b['qty'] : '';
					if ($code === '') { continue; }
					if (!is_numeric($qty) || floatval($qty) <= 0 || floor($qty) != $qty) {
						$error = 'Invalid qty for barcode: ' . htmlspecialchars($code);
						break 2;
					}
					$merged[$code] = (isset($merged[$code]) ? $merged[$code] : 0) + floatval($qty);
					$newTotal += floatval($qty);
				}

				// do not exceed the GRN qty
				$this->db->select_sum('qty');
				$this->db->where('tbl_grndetail_idtbl_grndetail', $detailID);
				$this->db->where('status', 1);
				$sum = $this->db->get('tbl_product_barcode')->row();
				$existing = $sum && $sum->qty ? floatval($sum->qty) : 0;

				if ($existing + $newTotal > floatval($detail->qty)) {
					$error = 'Barcode qty exceeds the GRN qty';
					break;
				}

				foreach ($merged as $code => $qty) {
					$this->db->where('tbl_grndetail_idtbl_grndetail', $detailID);
					$this->db->where('barcode', $code);
					$this->db->where('status', 1);
					$old = $this->db->get('tbl_product_barcode')->row();

					if ($old) {
						$this->db->where('idtbl_product_barcode', $old->idtbl_product_barcode);
						$this->db->update('tbl_product_barcode', array(
							'qty'            => $old->qty + $qty,
							'updateuser'     => $userID,
							'updatedatetime' => $now
						));
					} else {
						$this->db->insert('tbl_product_barcode', array(
							'barcode'                       => $code,
							'qty'                           => $qty,
							'batchno'                       => $batchno,
							'tbl_grn_idtbl_grn'             => $grnID,
							'tbl_grndetail_idtbl_grndetail' => $detailID,
							'tbl_product_idtbl_product'     => $detail->tbl_product_idtbl_product,
							'status'                        => 1,
							'insertdatetime'                => $now,
							'tbl_user_idtbl_user'           => $userID,
							'tbl_company_idtbl_company'     => $companyID,
							'tbl_company_branch_idtbl_company_branch' => $branchID
						));
					}
					$count++;
				}
			}
		}

		if ($error == '' && $this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			$actionObj = new stdClass();
			$actionObj->icon = 'fas fa-save';
			$actionObj->title = '';
			$actionObj->message = $count . ' Barcode(s) Added Successfully';
			$actionObj->url = '';
			$actionObj->target = '_blank';
			$actionObj->type = 'success';
			echo json_encode(array('status' => 1, 'action' => json_encode($actionObj)));
		} else {
			$this->db->trans_rollback();
			$actionObj = new stdClass();
			$actionObj->icon = 'fas fa-exclamation-triangle';
			$actionObj->title = '';
			$actionObj->message = ($error != '') ? $error : 'Record Error';
			$actionObj->url = '';
			$actionObj->target = '_blank';
			$actionObj->type = 'danger';
			echo json_encode(array('status' => 2, 'action' => json_encode($actionObj)));
		}
	}

	// Products of a GRN with the barcode from tbl_product, for label printing
	public function Getgrnprintbarcodes()
	{
		$recordID = $this->input->post('recordID');

		$this->db->select('grn_no, batchno');
		$this->db->from('tbl_grn');
		$this->db->where('idtbl_grn', $recordID);
		$this->db->where('status', 1);
		$grn = $this->db->get()->row();

		$this->db->select('p.idtbl_product, p.product_name, p.product_code, p.barcode, p.selling_price, SUM(d.qty) AS qty');
		$this->db->from('tbl_grndetail d');
		$this->db->join('tbl_product p', 'p.idtbl_product = d.tbl_product_idtbl_product', 'inner');
		$this->db->where('d.tbl_grn_idtbl_grn', $recordID);
		$this->db->where('d.status', 1);
		$this->db->group_by('p.idtbl_product');
		$this->db->order_by('p.product_name', 'ASC');
		$rows = $this->db->get()->result();

		foreach ($rows as $r) {
			// fall back to product code when the product has no barcode
			$r->barcode = trim((string)$r->barcode) !== '' ? trim($r->barcode) : trim($r->product_code);
			$r->qty = (int)floor($r->qty);
		}

		$this->output->set_content_type('application/json')
			->set_output(json_encode(array(
				'grn_no'   => $grn ? $grn->grn_no : '',
				'batchno'  => $grn ? $grn->batchno : '',
				'products' => $rows
			)));
	}

	/* ===================== FREE ISSUE ITEMS ===================== */

	// product search for the free item form; the unit price comes from tbl_product.cost_price
	public function Getfreeproducts($searchTerm = null) {
		$this->db->select('idtbl_product, product_name, product_code, model_no, cost_price');
		$this->db->from('tbl_product');
		$this->db->where('status', 1);

		if (!empty($searchTerm)) {
			$this->db->group_start();
			$this->db->like('product_name', $searchTerm, 'both');
			$this->db->or_like('product_code', $searchTerm, 'both');
			$this->db->or_like('model_no', $searchTerm, 'both');
			$this->db->group_end();
		}

		$this->db->order_by('product_name', 'ASC');
		$this->db->limit(30);

		return $this->db->get();
	}

	// data for the Free Issue modal: GRN lines, saved free items and the header discount ratio
	public function Getgrnfreeissue() {
		$recordID = $this->input->post('recordID');

		$this->db->select('idtbl_grn, grn_no, batchno, invoicenum, subtotal, approvestatus');
		$this->db->from('tbl_grn');
		$this->db->where('idtbl_grn', $recordID);
		$this->db->where('status', 1);
		$header = $this->db->get()->row();

		if (!$header) {
			$this->output->set_content_type('application/json')->set_output(json_encode(array('lines' => array(), 'freeitems' => array(), 'ratio' => 1)));
			return;
		}

		$this->db->select('d.idtbl_grndetail, d.qty, d.unitprice, d.unit_discount, d.total, d.actualcostunitprice, d.free_issue, p.product_name, p.product_code');
		$this->db->from('tbl_grndetail d');
		$this->db->join('tbl_product p', 'p.idtbl_product = d.tbl_product_idtbl_product', 'left');
		$this->db->where('d.tbl_grn_idtbl_grn', $recordID);
		$this->db->where('d.status', 1);
		$this->db->where('(d.free_issue IS NULL OR d.free_issue <> 2)', null, false);   // paid lines only
		$this->db->order_by('d.idtbl_grndetail', 'ASC');
		$lines = $this->db->get()->result();

		$linesum = 0;
		foreach ($lines as $l) { $linesum += floatval($l->total); }
		$ratio = ($linesum > 0) ? (floatval($header->subtotal) / $linesum) : 1;

		$this->db->select('f.tbl_product_idtbl_product AS productid, f.qty, f.unitprice, f.total, p.product_name, p.product_code');
		$this->db->from('tbl_grn_free_item f');
		$this->db->join('tbl_product p', 'p.idtbl_product = f.tbl_product_idtbl_product', 'left');
		$this->db->where('f.tbl_grn_idtbl_grn', $recordID);
		$this->db->where('f.status', 1);
		$this->db->order_by('f.idtbl_grn_free_item', 'ASC');
		$freeitems = $this->db->get()->result();

		$this->output->set_content_type('application/json')->set_output(json_encode(array(
			'grn'       => $header,
			'ratio'     => $ratio,
			'lines'     => $lines,
			'freeitems' => $freeitems
		)));
	}

	// saves the free items of a GRN, marks the GRN lines that take their cost and recalculates actualcostunitprice
	public function Goodreceivefreeissuesave() {
		$this->db->trans_begin();

		$userID = $_SESSION['userid'];
		$now = date('Y-m-d H:i:s');

		$grnID = $this->input->post('grnID');
		$freeItems = $this->input->post('freeItems');
		$detailIds = $this->input->post('detailIds');

		if (is_string($freeItems)) { $freeItems = json_decode($freeItems, true); }
		if (is_string($detailIds)) { $detailIds = json_decode($detailIds, true); }
		if (!is_array($freeItems)) { $freeItems = array(); }
		if (!is_array($detailIds)) { $detailIds = array(); }

		$error = '';
		$inserts = array();

		$this->db->select('idtbl_grn, grndate, approvestatus');
		$this->db->from('tbl_grn');
		$this->db->where('idtbl_grn', $grnID);
		$this->db->where('status', 1);
		$grn = $this->db->get()->row();

		if (!$grn) {
			$error = 'GRN not found';
		} elseif ($grn->approvestatus == 2) {
			$error = 'Cannot change the free issue of a rejected GRN';
		} elseif ($grn->approvestatus == 1) {
			$error = 'Cannot change the free issue of an approved GRN';
		}

		// free items
		if ($error == '') {
			foreach ($freeItems as $item) {
				$productID = isset($item['productid']) ? $item['productid'] : '';
				$qty       = isset($item['qty']) ? $item['qty'] : '';
				$unitprice = isset($item['unitprice']) ? $item['unitprice'] : '';

				if (!is_numeric($qty) || floatval($qty) <= 0) { $error = 'Invalid qty for a free item'; break; }
				if (!is_numeric($unitprice) || floatval($unitprice) < 0) { $error = 'Invalid unit price for a free item'; break; }

				$this->db->select('idtbl_product');
				$this->db->from('tbl_product');
				$this->db->where('idtbl_product', $productID);
				$this->db->where('status', 1);
				if (!$this->db->get()->row()) { $error = 'Free item product not found'; break; }

				$qty = floatval($qty);
				$unitprice = floatval($unitprice);

				$inserts[] = array(
					'qty' => $qty,
					'unitprice' => $unitprice,
					'total' => round($qty * $unitprice, 2),
					'status' => 1,
					'insertdatetime' => $now,
					'tbl_user_idtbl_user' => $userID,
					'tbl_grn_idtbl_grn' => $grnID,
					'tbl_product_idtbl_product' => $productID
				);
			}
		}

		// ticked GRN lines (must be paid lines of this GRN)
		$validIds = array();
		if ($error == '' && !empty($inserts)) {
			if (empty($detailIds)) {
				$error = 'Please tick at least one GRN product to take the free items cost';
			} else {
				foreach ($detailIds as $detailID) {
					$this->db->select('idtbl_grndetail');
					$this->db->from('tbl_grndetail');
					$this->db->where('idtbl_grndetail', $detailID);
					$this->db->where('tbl_grn_idtbl_grn', $grnID);
					$this->db->where('status', 1);
					$this->db->where('(free_issue IS NULL OR free_issue <> 2)', null, false);
					if (!$this->db->get()->row()) { $error = 'Invalid GRN product'; break; }
					$validIds[] = $detailID;
				}
			}
		}

		// the old free item lines are replaced: stop if serial numbers are already added to them
		if ($error == '') {
			$this->db->select('idtbl_grndetail');
			$this->db->from('tbl_grndetail');
			$this->db->where('tbl_grn_idtbl_grn', $grnID);
			$this->db->where('free_issue', 2);
			$this->db->where('status', 1);
			$oldfree = $this->db->get()->result();

			if (!empty($oldfree)) {
				$oldIds = array();
				foreach ($oldfree as $o) { $oldIds[] = $o->idtbl_grndetail; }

				$this->db->where_in('tbl_grndetail_idtbl_grndetail', $oldIds);
				$this->db->where('status', 1);
				if ($this->db->count_all_results('tbl_product_serial') > 0) {
					$error = 'Serial numbers are already added to the free items of this GRN, so they cannot be changed';
				}
			}
		}

		if ($error == '') {
			// old free items out (status 3 = removed)
			$this->db->where('tbl_grn_idtbl_grn', $grnID);
			$this->db->where('status', 1);
			$this->db->update('tbl_grn_free_item', array(
				'status' => 3,
				'updateuser' => $userID,
				'updatedatetime' => $now
			));

			// old free item lines out of the GRN details
			$this->db->where('tbl_grn_idtbl_grn', $grnID);
			$this->db->where('free_issue', 2);
			$this->db->where('status', 1);
			$this->db->update('tbl_grndetail', array(
				'status' => 3,
				'updateuser' => $userID,
				'updatedatetime' => $now
			));

			foreach ($inserts as $row) {
				// free item record
				$this->db->insert('tbl_grn_free_item', $row);

				// the same free item as a GRN line (free_issue = 2) so it goes to stock on approve
				$this->db->insert('tbl_grndetail', array(
					'date' => $grn->grndate,
					'qty' => $row['qty'],
					'free_qty' => $row['qty'],
					'paid_qty' => 0,
					'unitprice' => $row['unitprice'],
					'costunitprice' => 0,
					'actualcostunitprice' => 0,      // worked out by Recalcgrnactualcost() below
					'free_issue' => 2,
					'saleprice' => 0,
					'total' => 0,
					'comment' => 'Free issue item',
					'unit_discount' => 0,
					'status' => '1',
					'insertdatetime' => $now,
					'tbl_user_idtbl_user' => $userID,
					'tbl_product_idtbl_product' => $row['tbl_product_idtbl_product'],
					'tbl_grn_idtbl_grn' => $grnID
				));
			}

			// untick the paid lines, then tick the selected ones (free item lines are not touched)
			$this->db->where('tbl_grn_idtbl_grn', $grnID);
			$this->db->where('free_issue', 1);
			$this->db->update('tbl_grndetail', array('free_issue' => 0));

			if (!empty($validIds)) {
				$this->db->where('tbl_grn_idtbl_grn', $grnID);
				$this->db->where_in('idtbl_grndetail', $validIds);
				$this->db->update('tbl_grndetail', array('free_issue' => 1, 'updateuser' => $userID, 'updatedatetime' => $now));
			}

			$this->Recalcgrnactualcost($grnID);
		}

		if ($error == '' && $this->db->trans_status() === TRUE) {
			$this->db->trans_commit();

			$actionObj = new stdClass();
			$actionObj->icon = 'fas fa-gift';
			$actionObj->title = '';
			$actionObj->message = empty($inserts) ? 'Free Issue Removed, Actual Cost Updated' : 'Free Issue Applied, Actual Cost Updated';
			$actionObj->url = '';
			$actionObj->target = '_blank';
			$actionObj->type = 'success';

			echo json_encode(array('status' => 1, 'action' => json_encode($actionObj)));
		} else {
			$this->db->trans_rollback();

			$actionObj = new stdClass();
			$actionObj->icon = 'fas fa-exclamation-triangle';
			$actionObj->title = '';
			$actionObj->message = ($error != '') ? $error : 'Record Error';
			$actionObj->url = '';
			$actionObj->target = '_blank';
			$actionObj->type = 'danger';

			echo json_encode(array('status' => 2, 'action' => json_encode($actionObj)));
		}
	} 
}