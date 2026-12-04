<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Goodreceive extends CI_Controller {
    public function index(){
        $this->load->model('Commeninfo');
        $this->load->model('Goodreceiveinfo');
		$result['menuaccess']=$this->Commeninfo->Getmenuprivilege();
		$result['companylist']=$this->Goodreceiveinfo->Getcompany();
		$result['locationlist']=$this->Goodreceiveinfo->Getlocation();
		$result['branchlist']=$this->Goodreceiveinfo->Getcompanybranch();
		$result['measurelist']=$this->Goodreceiveinfo->Getmeasuretype();
		$this->load->view('goodreceive', $result);
	}
    public function Goodreceiveinsertupdate(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Goodreceiveinsertupdate();
	}
    public function Goodreceivestatus($x, $y, $z){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Goodreceivestatus($x, $y, $z);
	}
	public function Approvestatus(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Approvestatus();
	}
	public function Goodreceivecheckstatus(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Goodreceivecheckstatus();
	}
	public function Goodreceiverejectstatus(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Goodreceiverejectstatus();
	}
    public function Goodreceiveedit(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Goodreceiveedit();
	}
    public function Getproductaccosupplier(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Getproductaccosupplier();
	}
    public function Goodreceiveview(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Goodreceiveview();
	}
    public function Getsupplieraccoporder(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Getsupplieraccoporder();
	}
	public function Getsupplier(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Getsupplier();
	}
	public function Getcompanyaccoporder(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Getcompanyaccoporder();
	}
	public function Getbranchaccoporder(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Getbranchaccoporder();
	}
    public function Getproductaccoporder(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Getproductaccoporder();
	}
    public function Getproductinfoaccoproduct(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Getproductinfoaccoproduct();
	}
    public function Getbatchnoaccosupplier(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Getbatchnoaccosupplier();
	}
	public function Getgoodreceiveid(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Getgoodreceiveid();
	}
	public function Getvatpresentage(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Getvatpresentage();
	}
	public function getPorderList() {
		$this->load->model('Goodreceiveinfo');

		$searchTerm = $this->input->post('searchTerm');
		$result = $this->Goodreceiveinfo->Getporder($searchTerm);

		$data = array();

		if ($result && $result->num_rows() > 0) {
			foreach ($result->result() as $row) {
				$data[] = array(
					"id" => $row->idtbl_porder,
					"text" => $row->porder_no
				);
			}
		}
		echo json_encode($data);
	}
	public function Getvattype(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Getvattype();
	}
	public function Goodreceivevattype(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Goodreceivevattype();
	}
	public function Getporderdetails(){
		$this->load->model('Goodreceiveinfo');
        $result=$this->Goodreceiveinfo->Getporderdetails();
	}
	public function Geteditgrn(){
		$this->load->model('Goodreceiveinfo');
		$result=$this->Goodreceiveinfo->Geteditgrn();
	}
	public function Goodreceiveeditupdate(){
		$this->load->model('Goodreceiveinfo');
		$result=$this->Goodreceiveinfo->Goodreceiveeditupdate();
	}
	// GRN on pre-printed stationery (without printed headings)
	public function pdfgrnget($x) {
        $this->load->model('PdfGRNinfo');
        $this->PdfGRNinfo->pdfgrnget($x);
    }
	// GRN on plain A4 (with printed headings)
	public function pdfgrngetHeaded($x) {
        $this->load->model('PdfGRNinfo');
        $this->PdfGRNinfo->pdfgrngetHeaded($x);
    }
	public function Getgrnserials(){
		$this->load->model('Goodreceiveinfo');
		$result=$this->Goodreceiveinfo->Getgrnserials();
	}
	public function Goodreceiveserialinsert(){
		$this->load->model('Goodreceiveinfo');
		$result=$this->Goodreceiveinfo->Goodreceiveserialinsert();
	}
	public function Getgrnbarcodes(){
    $this->load->model('Goodreceiveinfo');
    $result=$this->Goodreceiveinfo->Getgrnbarcodes();
	}
	public function Goodreceivebarcodeinsert(){
		$this->load->model('Goodreceiveinfo');
		$result=$this->Goodreceiveinfo->Goodreceivebarcodeinsert();
	}
	public function Getgrnprintbarcodes(){
		$this->load->model('Goodreceiveinfo');
		$result=$this->Goodreceiveinfo->Getgrnprintbarcodes();
	}

	// ===================== FREE ISSUE ITEMS =====================
	// select2 search of the product master for the free item form (unit price comes from tbl_product.cost_price)
	public function getFreeProductList() {
		$this->load->model('Goodreceiveinfo');

		$searchTerm = $this->input->post('searchTerm');
		$result = $this->Goodreceiveinfo->Getfreeproducts($searchTerm);

		$data = array();

		if ($result && $result->num_rows() > 0) {
			foreach ($result->result() as $row) {
				$text = $row->product_name;
				if (!empty($row->product_code)) {
					$text .= ' / ' . $row->product_code;
				}
				$data[] = array(
					"id" => $row->idtbl_product,
					"text" => $text,
					"price" => floatval($row->cost_price)
				);
			}
		}
		echo json_encode($data);
	}
	public function Getgrnfreeissue(){
		$this->load->model('Goodreceiveinfo');
		$result=$this->Goodreceiveinfo->Getgrnfreeissue();
	}
	public function Goodreceivefreeissuesave(){
		$this->load->model('Goodreceiveinfo');
		$result=$this->Goodreceiveinfo->Goodreceivefreeissuesave();
	}
}