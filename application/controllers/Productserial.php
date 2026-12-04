<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Productserial extends CI_Controller {
	public function index(){
		$this->load->model('Commeninfo');
		$result['menuaccess']=$this->Commeninfo->Getmenuprivilege();
		$this->load->view('productserial',$result);
	}

	public function Getproductsearch(){
		$this->load->model('Productserialinfo');
		$this->Productserialinfo->Getproductsearch();
	}
   
	public function Getproductdetail(){
		$this->load->model('Productserialinfo');
        $result=$this->Productserialinfo->Getproductdetail();
	}

	public function Serialdisplay(){
		$this->load->model('Productserialinfo');
		$this->Productserialinfo->Serialdisplay();
	}
	
	public function Serialdamaged(){
		$this->load->model('Productserialinfo');
		$this->Productserialinfo->Serialdamaged();
	}

	public function Serialdefective(){
		$this->load->model('Productserialinfo');
		$this->Productserialinfo->Serialdefective();
	}

	public function Serialasset(){
		$this->load->model('Productserialinfo');
		$this->Productserialinfo->Serialasset();
	}

	// FUTURE: Asset Registry - loads asset types from the registry
	/*
	public function Getassetschema(){
		$this->load->model('Productserialinfo');
		$this->Productserialinfo->Getassetschema();
	}
	*/
}