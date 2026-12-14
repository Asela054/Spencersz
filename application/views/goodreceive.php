<?php 
include "include/header.php";  
include "include/topnavbar.php"; 
?>
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <?php include "include/menubar.php"; ?>
    </div>
    <div id="layoutSidenav_content">
        <main>
            <div class="page-header page-header-light bg-white shadow">
                <div class="container-fluid">
                    <div class="page-header-content py-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-truck"></i></div>
                            <span>Good Receive Note</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card">
                    <div class="card-body p-0 p-2">
                        <div class="row">
                            <div class="col-12 text-right">
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                    data-target="#staticBackdrop" onclick="getVat();"
                                    <?php if($addcheck==0){echo 'disabled';} ?>><i class="fas fa-plus mr-2"></i>Create
                                    Good Receive Note</button>
                                <hr>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="scrollbar pb-3" id="style-2">
                                    <table class="table table-bordered table-striped table-sm nowrap" id="dataTable">
                                        <thead>
                                            <tr>
                                                <th>GRN No</th>
                                                <th>GRN Date</th>
                                                <th>Batch No</th>
                                                <th>Supplier</th>
                                                <th>Total</th>
                                                <th>Porder No</th>
                                                <th>Approved Status</th>
                                                <th>Approved By</th>
                                                <th class="text-right">Actions</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Create Good Receive Note</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-4 col-xl-4">
                        <form id="createorderform" autocomplete="off">
                            <div class="form-row mb-1">
                                <div class="col-6">
                                    <label class="small font-weight-bold text-dark">Order Date*</label>
                                    <input type="date" class="form-control form-control-sm" placeholder=""
                                        name="grndate" id="grndate" onchange="getVat();"
                                        value="<?php echo date('Y-m-d') ?>" required>
                                </div>
                                <div class="col-6">
                                    <label class="small font-weight-bold text-dark">Purchase Order*</label>
                                    <select class="form-control form-control-sm selecter2 px-0" name="porder" id="porder" required>
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row mb-1">
                            <div class="col-12">
                                    <label class="small font-weight-bold text-dark">Supplier*</label>
                                    <select class="form-control form-control-sm selecter2 px-0" name="supplier"
                                        id="supplier" required readonly>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group mb-1">
                                <label class="small font-weight-bold text-dark d-none">Company*</label>
                                <input type="text" id="f_company_name" name="f_company_name"
                                    class="form-control form-control-sm d-none" required readonly>
                            </div>

                            <div class="form-group mb-1">
                                <label class="small font-weight-bold text-dark d-none">Company Branch*</label>
                                <input type="text" id="f_branch_name" name="f_branch_name"
                                    class="form-control form-control-sm d-none" required readonly>
                            </div>
                            <input type="hidden" name="f_company_id" id="f_company_id">
                            <input type="hidden" name="f_branch_id" id="f_branch_id">

                            <div class="form-group mb-1 d-none">
                                <label class="small font-weight-bold text-dark">Location*</label>
                                <select class="form-control form-control-sm" name="location" id="location" required>
                                    <option value="">Select</option>
                                    <?php foreach($locationlist->result() as $rowlocationlist){ ?>
                                    <option value="<?php echo $rowlocationlist->idtbl_location ?>" selected>
                                        <?php echo $rowlocationlist->location ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group mb-1">
                                <label class="small font-weight-bold text-dark">Products*</label>
                                <select class="form-control form-control-sm selecter2 px-0" name="product"
                                    id="product" required>
                                    <option value="">Select</option>
                                </select>
                            </div>

                            <div class="form-group mb-1">
                                <label class="small font-weight-bold text-dark">UOM*</label>
                                <select class="form-control form-control-sm" style="pointer-events: none;"
                                    name="uom" id="uom">
                                    <option value="">Select</option>
                                    <?php foreach($measurelist->result() as $rowmeasurelist){ ?>
                                    <option value="<?php echo $rowmeasurelist->idtbl_unit ?>">
                                        <?php echo $rowmeasurelist->unit ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-row mb-1">
                                <div class="col">
                                    <label class="small font-weight-bold text-dark" hidden>MF Date*</label>
                                    <input type="date" id="mfdate" name="mfdate" class="form-control form-control-sm"
                                        value="<?php echo date('Y-m-d') ?>" required hidden>
                                </div>
                            </div>

                            <div class="form-row mb-1">
                                <div class="col">
                                    <label class="small font-weight-bold text-dark">Qty*</label>
                                    <label class="small font-weight-bold text-danger" id="qtylabel"></label>
                                    <input type="text" id="newqty" name="newqty" class="form-control form-control-sm"
                                        required >
                                </div>
                            </div>

                            <div class="form-row mb-1">
                                <div class="col">
                                    <label class="small font-weight-bold text-dark">Unit Price</label>
                                    <input type="text" id="unitprice" name="unitprice"
                                        class="form-control form-control-sm"
                                        value="0">
                                </div>
                                <div class="col">
                                    <label class="small font-weight-bold text-dark">Discount</label>
                                    <input type="text" id="unitdiscount" name="unitdiscount"
                                        class="form-control form-control-sm"
                                        value="0">
                                </div>
                            </div>

                            <input type="hidden" id="porderdetailsid" name="porderdetailsid"
                            class="form-control form-control-sm" />
                            
                            <div class="form-group mb-1">
                                <label class="small font-weight-bold text-dark">Comment</label>
                                <textarea name="comment" id="comment" class="form-control form-control-sm"
                                   ></textarea>
                            </div>
                            <div class="form-group mb-1">
                                <label class="small font-weight-bold text-dark">Batch No</label>
                                <input type="text" id="batchno" name="batchno" class="form-control form-control-sm"
                                    required readonly>
                            </div>
                            <div class="form-row mb-1">
                                <div class="col">
                                <label class="small font-weight-bold text-dark">Vat Type*</label>
                                <select class="form-control form-control-sm" name="vat_type" id="vat_type" required>
                                    <option value="">Select Vat Type</option>
                                    <option value="1" selected>VAT Seperated</option>
                                    <option value="2" >Non VAT</option>
                                </select>
                                </div>
                                <div class="col">
                                    <label class="small font-weight-bold text-dark">Invoice No*</label>
                                    <input type="text" id="invoice" name="invoice" class="form-control form-control-sm"
                                        required>
                                </div>
                            </div>
                            <div class="form-row mb-1">
                                <div class="col-12">
                                    <label class="small font-weight-bold text-dark">Invoice Date*</label>
                                    <input type="date" class="form-control form-control-sm" placeholder=""
                                        name="invoicedate" id="invoicedate"
                                        value="<?php echo date('Y-m-d') ?>" required>
                                </div>
                            </div>
                            <div class="form-group mb-1">

                            </div>
                            <div class="form-group mt-3 text-right">
                                <button type="button" id="formsubmit" class="btn btn-warning btn-sm font-weight-bold px-4"
                                    <?php if($addcheck==0){echo 'disabled';} ?>><i class="fas fa-plus"></i>&nbsp;Add to
                                    list</button>
                                <input name="submitBtn" type="submit" value="Save" id="submitBtn" class="d-none">
                            </div>
                            <input type="hidden" name="refillprice" id="refillprice" value="">
                        </form>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-8 col-xl-8">
                        <div class="scrollbar pb-3" id="style-3">
                            <table class="table table-striped table-bordered table-sm small" id="tableorder">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Comment</th>
                                        <th class="d-none">ProductID</th>
                                        <th class="text-center">Unitprice</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-center">Uom</th>
                                        <th class="text-center">Price</th>
                                        <th class="text-center">Discount</th>
                                        <th class="d-none">UomID</th>
                                        <th class="d-none">HideTotal</th>
                                        <th class="text-right">Total</th>
                                        <th class="d-none">PODetailID</th>
                                        <th class="text-right" style="width:100px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <small class="text-muted">Optional: use the <i class="fas fa-barcode"></i> button on a product row to add its serial numbers and sale prices now. They are saved together with the GRN.</small>

                        <div class="row">
                            <div class="col text-right">
                                <h4 class="font-weight-600" id="divtotal">Rs. 0.00</h4>
                            </div>
                            <input type="hidden" id="hidetotalorder" value="0">
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <label class="small font-weight-bold text-dark">Discount*</label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <select class="form-control form-control-sm" id="discount_type" name="discount_type"
                                            style="width:75px;" onchange="finaltotalcalculate();">
                                            <option value="1">Rs.</option>
                                            <option value="2">%</option>
                                        </select>
                                    </div>
                                    <input type="text" class="form-control form-control-sm" id="discount" value="0"
                                        onkeyup="finaltotalcalculate();" required>
                                </div>
                                <small class="text-muted">Discount amount: Rs. <span id="discountamountlabel" class="font-weight-bold">0.00</span></small>
                            </div>
                            <div class="col-6">
                                <label class="small font-weight-bold text-dark">Sub Total </label>
                                <input type="number" step="any" name="hiddenfulltotal"
                                    class="form-control form-control-sm" id="hiddenfulltotal" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <label class="small font-weight-bold text-dark">Vat (%)*</label>
                                <input type="number" id="vat" name="vat" class="form-control form-control-sm" value="0"
                                    onkeyup="finaltotalcalculate();" required>
                            </div>
                            <div class="col-3">
                                                <label class="small font-weight-bold text-dark">Vat Amount*</label>
                                                <input type="number" id="vatamount" name="vatamount"
                                                    class="form-control form-control-sm" value="0" required readonly>
                                            </div>

                            <div class="col-6">
                                <label class="small font-weight-bold text-dark"><b>Total Payment</b></label>
                                <input type="number" step="any" name="modeltotalpayment"
                                    class="form-control form-control-sm small font-weight-bold text-dark"
                                    id="modeltotalpayment" readonly>
                            </div>
                        </div>

                        <hr>
                        <div class="form-group">
                            <label class="small font-weight-bold text-dark">Remark</label>
                            <textarea name="remark" id="remark" class="form-control form-control-sm"></textarea>
                        </div>
                        <div class="form-group mt-2">
                            <button type="button" id="btncreateorder"
                                class="btn btn-primary btn-sm fa-pull-right"><i
                                    class="fas fa-save"></i>&nbsp;Create
                                Good Receive Note</button>
                        </div>
                        <div class="row mt-5 col-12">
                        	<div class="form-row mb-1">
                        		<div class="col-12">
                        			<div class="form-group mb-1">
                        				<label class="small font-weight-bold text-dark">PO Details</label>
                        				<ul id="requestitem" class="list-group">
                        				</ul>
                        			</div>
                        		</div>
                        	</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="viewmodal" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">View Good Recieve Note</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="GRNView">

                <div id="viewhtml"></div>

            </div>
            <div class="modal-footer">
                <div class="col-12 text-right">
                    <hr>
                <?php if($approvecheck==1){ ?>
                <button id="btnapprovereject" class="btn btn-primary btn-sm px-3 mb-2"><i class="fas fa-check mr-2"></i>Approve or Reject</button>
                <?php } ?>
                <?php if($checkstatus==1){ ?>
                <button id="btncheck" class="btn btn-success btn-sm px-3 mb-2"><i class="fas fa-user-check mr-2"></i>Check By</button>
                <?php } ?>
                    <input type="hidden" name="grnid" id="grnid">
                </div>
                <div class="col-12 text-center">
                    <div id="alertdiv"></div>
                </div>
                <div class="col-12 text-center">
                    <div id="checkalertdiv"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Add Remarks -->
<div class="modal fade" id="updatevattypemodal" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="staticBackdropLabel"><i class="fas fa-marker"></i> Change VAT Type</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <form id="addvattypeform" autocomplete="off">
                            <div class="form-group mb-1">
                                <input type="hidden" class="form-control form-control-sm" id="hiddengrnid" name="hiddengrnid">
                            </div>
                            <div class="form-group mb-1">
                                <label class="small font-weight-bold text-dark">Vat Type*</label>
                                <select class="form-control form-control-sm" name="vattype" id="vattype" required>
                                    <option value="">Select Vat Type</option>
                                    <option value="1">VAT</option>
                                    <option value="2">Non VAT</option>
                                </select>
                            </div>
                            <div class="form-group mt-2 text-right">
                                <button type="button" id="submitBtnVatType" class="btn btn-primary btn-sm px-4"><i class="far fa-save"></i>&nbsp;Update</button>
                                <input type="submit" class="d-none" id="hidesubmitvattype" value="">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="editgrnmodal" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="editgrnmodalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Edit GRN Prices</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-2">
                    <div class="col-3">
                        <label class="small font-weight-bold text-dark">GRN No</label>
                        <input type="text" class="form-control form-control-sm" id="editgrnno" readonly>
                    </div>
                    <div class="col-3">
                        <label class="small font-weight-bold text-dark">GRN Date</label>
                        <input type="text" class="form-control form-control-sm" id="editgrndate" readonly>
                    </div>
                    <div class="col-3">
                        <label class="small font-weight-bold text-dark">Supplier</label>
                        <input type="text" class="form-control form-control-sm" id="editsupplier" readonly>
                    </div>
                    <div class="col-3">
                        <label class="small font-weight-bold text-dark">Invoice No</label>
                        <input type="text" class="form-control form-control-sm" id="editinvoice" readonly>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-sm" id="tableeditgrn">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-center">Qty</th>
                                <th class="text-center">Uom</th>
                                <th class="text-right" width="150">Unit Price</th>
                                <th class="text-right">Discount</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <div class="row mt-3">
                    <div class="col-5 offset-7">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td class="text-right font-weight-bold">Discount</td>
                                <td class="text-right" id="editdiscountdisplay">0.00</td>
                            </tr>
                            <tr>
                                <td class="text-right font-weight-bold">Sub Total</td>
                                <td class="text-right" id="editsubtotaldisplay">0.00</td>
                            </tr>
                            <tr id="editvatrow">
                                <td class="text-right font-weight-bold">Vat (<span id="editvatpercent">0</span>%)</td>
                                <td class="text-right" id="editvatamountdisplay">0.00</td>
                            </tr>
                            <tr>
                                <td class="text-right font-weight-bold"><strong>Total Payment</strong></td>
                                <td class="text-right"><strong id="edittotalpaymentdisplay">0.00</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <input type="hidden" id="editgrnid">
                <input type="hidden" id="editheaderdiscount">
                <input type="hidden" id="editheadervat">
                <input type="hidden" id="editheadervattype">
            </div>
            <div class="modal-footer">
                <button type="button" id="btnsaveeditgrn" class="btn btn-primary btn-sm"><i
                        class="fas fa-save"></i>&nbsp;Update Prices</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="serialmodal" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-barcode mr-2"></i>Add Serial Numbers -
                    <span id="serialgrnno"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="serialgrnid">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm" id="tableserial">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Batch Number</th>
                                <th class="text-center">GRN Qty</th>
                                <th class="text-center">Added</th>
                                <th class="text-center">Remaining</th>
                                <th width="42%">Scan / Enter Serial Number &amp; Sale Price</th>
                                <th>Already Added</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnsaveserial" class="btn btn-primary btn-sm">
                    <i class="fas fa-save"></i>&nbsp;Save Serial Numbers</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="barcodemodal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-qrcode mr-2"></i>Add Product Barcodes -
                    <span id="barcodegrnno"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="barcodegrnid">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm" id="tablebarcode">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Batch Number</th>
                                <th class="text-center">GRN Qty</th>
                                <th class="text-center">Added</th>
                                <th class="text-center">Remaining</th>
                                <th width="42%">Scan / Enter Barcode &amp; Qty</th>
                                <th>Already Added</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnsavebarcode" class="btn btn-primary btn-sm">
                    <i class="fas fa-save"></i>&nbsp;Save Barcodes</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="printbarcodemodal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-print mr-2"></i>Print Barcodes -
                    <span id="printbarcodegrnno"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center mb-2 small">
                    <div>
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input type="checkbox" class="custom-control-input" id="pbshowname" checked>
                            <label class="custom-control-label" for="pbshowname">Show product name</label>
                        </div>
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input type="checkbox" class="custom-control-input" id="pbshowprice" checked>
                            <label class="custom-control-label" for="pbshowprice">Show price</label>
                        </div>
                    </div>
                    <div class="text-muted">Label size: 34mm &times; 25mm</div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-sm small" id="tableprintbarcode">
                        <thead>
                            <tr>
                                <th width="30" class="text-center">
                                    <input type="checkbox" id="pbcheckall" checked>
                                </th>
                                <th>Product</th>
                                <th>Barcode</th>
                                <th class="text-right">Price</th>
                                <th class="text-center">GRN Qty</th>
                                <th class="text-center" width="110">Print Qty</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <span class="mr-auto small font-weight-bold">Total labels: <span id="pbtotal">0</span></span>
                <button type="button" id="btnprintbarcodes" class="btn btn-primary btn-sm">
                    <i class="fas fa-print"></i>&nbsp;Print Barcodes</button>
            </div>
        </div>
    </div>
</div>

<!-- ===================== FREE ISSUE ITEMS MODAL ===================== -->
<div class="modal fade" id="freeissuemodal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-gift mr-2"></i>Free Issue Items -
                    <span id="freeissuegrnno"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="freeissuegrnid">
                <input type="hidden" id="freeissueratio" value="1">

                <!-- 1. free items given by the supplier -->
                <div class="card mb-3">
                    <div class="card-header py-2 font-weight-bold small">1. Free items given by the supplier</div>
                    <div class="card-body py-2">
                        <div class="form-row align-items-end">
                            <div class="col-md-5">
                                <label class="small font-weight-bold text-dark mb-1">Free Product*</label>
                                <select class="form-control form-control-sm px-0" id="freeproduct"></select>
                            </div>
                            <div class="col-md-2">
                                <label class="small font-weight-bold text-dark mb-1">Qty*</label>
                                <input type="number" min="0" step="any" class="form-control form-control-sm text-right"
                                    id="freeitemqty" value="1">
                            </div>
                            <div class="col-md-2">
                                <label class="small font-weight-bold text-dark mb-1">Unit Price</label>
                                <input type="number" min="0" step="any" class="form-control form-control-sm text-right"
                                    id="freeitemprice" value="0">
                            </div>
                            <div class="col-md-2">
                                <label class="small font-weight-bold text-dark mb-1">Total</label>
                                <input type="text" class="form-control form-control-sm text-right font-weight-bold"
                                    id="freeitemtotal" value="0.00" readonly>
                            </div>
                            <div class="col-md-1">
                                <button type="button" id="btnaddfreeitem" class="btn btn-warning btn-sm btn-block">
                                    <i class="fas fa-plus"></i> Add</button>
                            </div>
                        </div>
                        <small class="text-danger" id="freeitemmsg"></small>

                        <div class="table-responsive mt-2">
                            <table class="table table-bordered table-striped table-sm small mb-0" id="tablefreeitems">
                                <thead>
                                    <tr>
                                        <th>Free Product</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-right">Unit Price</th>
                                        <th class="text-right">Total</th>
                                        <th width="50"></th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-right">Free Items Total</th>
                                        <th class="text-right" id="freeitemsgrandtotal">0.00</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- 2. GRN products that take the cost of the free items -->
                <div class="card">
                    <div class="card-header py-2 font-weight-bold small">2. Tick the GRN products that take the free items cost</div>
                    <div class="card-body py-2">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm small" id="tablefreegrn">
                                <thead>
                                    <tr>
                                        <th width="30" class="text-center"><input type="checkbox" id="freecheckall"></th>
                                        <th>Product</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-right">Unit Price</th>
                                        <th class="text-right">Line Total</th>
                                        <th class="text-right">Actual Unit Cost</th>
                                        <th class="text-right">New Actual Unit Cost</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>

                        <div class="alert alert-light border small mb-0" id="freeissuesummary">
                            Add the free items and tick the GRN products to see the new actual cost.
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <span class="mr-auto small text-muted">New Actual Unit Cost is a preview. It is saved to the GRN only when you press Apply.</span>
                <button type="button" id="btnsavefreeissue" class="btn btn-primary btn-sm">
                    <i class="fas fa-save"></i>&nbsp;Apply Free Issue</button>
            </div>
        </div>
    </div>
</div>
<!-- ================================================================== -->

<!-- ===================== SERIAL NUMBERS WHILE CREATING A GRN ===================== -->
<div class="modal fade" id="createserialmodal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-barcode mr-2"></i>Add Serial Numbers -
                    <span id="csproduct"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="small mb-2">
                    Qty: <b id="csqty">0</b> &nbsp;|&nbsp; Serials ready: <b id="cscount">0</b> &nbsp;|&nbsp; Remaining: <b id="csremaining">0</b>
                </div>
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control" id="csserial" placeholder="Scan or type serial, then Enter" autocomplete="off">
                    <input type="number" min="0" step="any" class="form-control text-right" id="csprice"
                        style="max-width: 150px;" placeholder="Sale price" autocomplete="off">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-warning" id="btnaddcreateserial"><i class="fas fa-plus"></i> Add</button>
                    </div>
                </div>
                <small class="text-danger" id="csmsg"></small>
                <div id="cslist" class="mt-2"></div>
            </div>
            <div class="modal-footer">
                <span class="mr-auto small text-muted">The serial numbers are saved when you press Create Good Receive Note.</span>
                <button type="button" id="btnclosecreateserial" class="btn btn-primary btn-sm">
                    <i class="fas fa-check"></i>&nbsp;Done</button>
            </div>
        </div>
    </div>
</div>
<!-- ================================================================================ -->

<!-- Print option modal -->
<div class="modal fade" id="printgrnmodal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-print mr-2"></i>Print GRN</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <input type="hidden" id="printgrnid">
                <button type="button" id="btnGrnWithHeadings" class="btn btn-primary btn-block mb-2">
                    <i class="fas fa-file-alt mr-2"></i>With Printed Headings (A4)
                </button>
                <button type="button" id="btnGrnWithoutHeadings" class="btn btn-secondary btn-block">
                    <i class="fas fa-file mr-2"></i>Without Printed Headings
                </button>
            </div>
        </div>
    </div>
</div>
<?php include "include/footerscripts.php"; ?>

<script>
$(document).ready(function() {

        $('#f_company_id').val('<?php echo ($_SESSION['company_id']); ?>');
        $('#f_company_name').val('<?php echo ($_SESSION['companyname']); ?>');
        $('#f_branch_id').val('<?php echo ($_SESSION['branch_id']); ?>');
        $('#f_branch_name').val('<?php echo ($_SESSION['branchname']); ?>');
});
</script>

<script>
$(document).ready(function() {
    $('#printgrn').click(function() {
        printJS({
            printable: 'GRNView',
            type: 'html',
            css: 'assets/css/styles.css'
        });
    });
});

$(document).ready(function() {

    $('#vat_type').on('change', finaltotalcalculate);

    $('#supplier').select2({
        dropdownParent: $('#staticBackdrop'),
        width: '100%',
    });

    $('#porder').select2({
        dropdownParent: $('#staticBackdrop'),
        placeholder: "Select Purchase Order",
        width: '100%',
        ajax: {
            url: '<?= base_url("Goodreceive/getPorderList") ?>',
            type: 'post',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    searchTerm: params.term 
                };
            },
            processResults: function (response) {
                return {
                    results: response
                };
            },
            cache: true
        }
    });

    var addcheck = '<?php echo $addcheck; ?>';
    var editcheck = '<?php echo $editcheck; ?>';
    var statuscheck = '<?php echo $statuscheck; ?>';
    var deletecheck = '<?php echo $deletecheck; ?>';

    $('#dataTable').DataTable({
        "destroy": true,
        "processing": true,
        "serverSide": true,
        dom: "<'row'<'col-sm-5'B><'col-sm-2'l><'col-sm-5'f>>" + "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        responsive: true,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, 'All'],
        ],
        "buttons": [{
                extend: 'csv',
                className: 'btn btn-success btn-sm',
                title: 'Good Receive Note Information',
                text: '<i class="fas fa-file-csv mr-2"></i> CSV',
            },
            {
                extend: 'pdf',
                className: 'btn btn-danger btn-sm',
                title: 'Good Receive Note Information',
                text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
            },
            {
                extend: 'print',
                title: 'Good Receive Note Information',
                className: 'btn btn-primary btn-sm',
                text: '<i class="fas fa-print mr-2"></i> Print',
                customize: function(win) {
                    $(win.document.body).find('table')
                        .addClass('compact')
                        .css('font-size', 'inherit');
                },
            },
        ],
        ajax: {
            url: "<?php echo base_url() ?>scripts/goodreceivelist.php",
            type: "POST",
            "data": function(d) {
                return $.extend({}, d, {
                    "branch_id": '<?php echo ($_SESSION['branch_id']); ?>',
                });
            }
        },
        "order": [
            [0, "desc"]
        ],
        "columns": [
            {
            	"data": "grn_no"
            },
            {
                "data": "grndate"
            },
            {
                "data": "batchno"
            },
            {
                "data": "suppliername"
            },
            {
                "targets": -1,
                "className": 'text-right',
                "data": null,
                "render": function(data, type, full) {
                    return addCommas(parseFloat(full['totalcost']).toFixed(2));
                }
            },
            {
                "data": "porder_no"
            },
            {
                "targets": -1,
                "className": '',
                "data": "approvestatus_display",
                "render": function(data, type, row) {
                    return data;
                }
            }, 
            {
                "data": "name"
            },
            {
                "targets": -1,
                "className": 'text-right',
                "data": null,
                "render": function(data, type, full) {

                    var button = '';

                    if (full['approvestatus'] != 2) {
                        button += '<button data-toggle="tooltip" data-placement="bottom" ' +
                            'title="Add Serial Numbers" ' +
                            'class="btn btn-secondary btn-sm btnSerial mr-1" ' +
                            'id="' + full['idtbl_grn'] + '" ' +
                            'grn_no="' + full['grn_no'] + '">' +
                            '<i class="fas fa-barcode"></i>' +
                            '</button>';

                        // Old "Add Product Barcodes" button - disabled, replaced by Print Barcode
                        // button += '<button data-toggle="tooltip" data-placement="bottom" ' +
                        //     'title="Add Product Barcodes" ' +
                        //     'class="btn btn-info btn-sm btnBarcode mr-1" ' +
                        //     'id="' + full['idtbl_grn'] + '" ' +
                        //     'grn_no="' + full['grn_no'] + '">' +
                        //     '<i class="fas fa-qrcode"></i>' +
                        //     '</button>';

                        button += '<button data-toggle="tooltip" data-placement="bottom" ' +
                            'title="Print Barcode" ' +
                            'class="btn btn-info btn-sm btnPrintBarcode mr-1" ' +
                            'id="' + full['idtbl_grn'] + '" ' +
                            'grn_no="' + full['grn_no'] + '">' +
                            '<i class="fas fa-print"></i>' +
                            '</button>';
                    }

                    // free issue items can only be changed before the GRN is approved
                    if (full['approvestatus'] == 0) {
                        button += '<button data-toggle="tooltip" data-placement="bottom" ' +
                            'title="Free Issue Items" ' +
                            'class="btn btn-success btn-sm btnFreeIssue mr-1" ' +
                            'id="' + full['idtbl_grn'] + '" ' +
                            'grn_no="' + full['grn_no'] + '">' +
                            '<i class="fas fa-gift"></i>' +
                            '</button>';
                    }

                    if (editcheck == 1) {

                        button += '<div class="btn-group" role="group">';
                        button += '<button class="btn btn-yellow btn-sm btnUpdatevattype mr-1" ' +
                            'id="' + full['idtbl_grn'] + '" ' +
                            'data-toggle="tooltip" data-placement="bottom" ' +
                            'title="Update VAT Type">' +
                            '<i class="fas fa-marker"></i>' +
                            '</button>';
                        button += '<button data-toggle="tooltip" data-placement="bottom" ' +
                            'title="Edit Prices" ' +
                            'class="btn btn-primary btn-sm btnEditGRN mr-1" ' +
                            'id="' + full['idtbl_grn'] + '">' +
                            '<i class="fas fa-edit"></i>' +
                            '</button>';

                        button += '</div>';
                    }

                    button += '<button type="button" data-toggle="tooltip" data-placement="bottom" ' +
                        'title="Print GRN" class="btn btn-danger btn-sm btnPrintGRN mr-1" ' +
                        'data-id="' + full['idtbl_grn'] + '">' +
                        '<i class="fas fa-file-pdf"></i></button>';

                    button += '<button data-toggle="tooltip" data-placement="bottom" ' +
                        'title="View GRN" ' +
                        'class="btn btn-dark btn-sm btnview mr-1" ' +
                        'id="' + full['idtbl_grn'] + '" ' +
                        'aproval_id="' + full['approvestatus'] + '" ' +
                        'check_status="' + full['check_by'] + '" ' +
                        'grn_no="' + full['grn_no'] + '">' +
                        '<i class="fas fa-eye"></i>' +
                        '</button>';

                    return button;
                }
            }
        ],
        drawCallback: function(settings) {
            $('[data-toggle="tooltip"]').tooltip();
        }
    });
    $('#dataTable tbody').on('click', '.btnUpdatevattype', function () {
        var id = $(this).attr('id');
        $("#hiddengrnid").val(id);
        $.ajax({
            type: "POST",
            data: {
                recordID: id
            },
            url: 'Goodreceive/Getvattype',
            success: function (result) {
                $('#updatevattypemodal').modal('show');

                if (result) {
                    var data = JSON.parse(result);
                    $('#vattype').val(data.vat_type);
                }
            }
        });
    });
    $('#dataTable tbody').on('click', '.btnPrintGRN', function () {
        $('#printgrnid').val($(this).attr('data-id'));
        $('#printgrnmodal').modal('show');
    });

    // pre-printed stationery: data only (existing print)
    $('#btnGrnWithoutHeadings').click(function () {
        window.open('<?php echo base_url() ?>Goodreceive/pdfgrnget/' + $('#printgrnid').val(), '_blank');
        $('#printgrnmodal').modal('hide');
    });

    // A4 plain paper: full form design + data
    $('#btnGrnWithHeadings').click(function () {
        window.open('<?php echo base_url() ?>Goodreceive/pdfgrngetHeaded/' + $('#printgrnid').val(), '_blank');
        $('#printgrnmodal').modal('hide');
    });
    $('#submitBtnVatType').click(function () {
        Swal.fire({
            title: '',
            html: '<div class="div-spinner"><div class="custom-loader"></div></div>',
            allowOutsideClick: false,
            showConfirmButton: false,
            backdrop: `
                rgba(255, 255, 255, 0.5) 
            `,
            customClass: {
                popup: 'fullscreen-swal'
            },
            didOpen: () => {
                document.body.style.overflow = 'hidden';

                if (!$("#addvattypeform")[0].checkValidity()) {
                    $("#hidesubmitvattype").click();
                } else {
                    var vattype = $('#vattype').val();
                    var hiddenID = $('#hiddengrnid').val();

                    $.ajax({
                        type: "POST",
                        data: {
                            vattype: vattype,
                            hiddenID: hiddenID

                        },
                        url: '<?php echo base_url() ?>Goodreceive/Goodreceivevattype',
                        success: function (result) {
                            Swal.close();
                            document.body.style.overflow = 'auto';

                            var obj = JSON.parse(result);
                            var action = JSON.parse(obj.action);

                            if (obj.status == 1) {

                                Swal.fire({
                                    icon: action.type,
                                    title: action.message,
                                    showConfirmButton: false,
                                    timer: 3000
                                });

                                setTimeout(function () {
                                    location.reload();
                                }, 3000);

                            } else {

                                Swal.fire({
                                    icon: action.type,
                                    title: action.message,
                                    showConfirmButton: false,
                                    timer: 3000
                                });
                            }
                        },
                        error: function(error) {
                            Swal.close();
                            document.body.style.overflow = 'auto';

                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong. Please try again later.'
                            });
                        }
                    });
                }
            }
        });
    });
    $('#porder').change(function () {
        var porderID = $(this).val();

        $.ajax({
            type: "POST",
            data: {
                recordID: porderID
            },
            url: 'Goodreceive/Getporderdetails',

            success: function (response) {
                var result = JSON.parse(response);
                $('#requestitem').empty();

                if (result.length > 0) {

                    $.each(result, function (index, item) {

                        var listItem = '<li class="list-group-item bg-warning-soft">';
                        listItem += '<strong>' + item.product_name + '</strong><br>';
                        listItem += 'Qty: ' + item.qty + ' ' + item.unit;
                        listItem += '</li>';

                        $('#requestitem').append(listItem);
                        $('#remark').val(item.remark);
                    });

                } else {
                    $('#requestitem').append('<li class="list-group-item">No items found</li>');
                }
            }
        });
    });


    var viewFreeItems = [];
    var viewGrnNo = '';

    $('#dataTable tbody').on('click', '.btnview', function () {
    	var id = $(this).attr('id');
    	var grnno = $(this).attr('grn_no');
    	viewGrnNo = grnno;
    	$('#grncode').html(grnno);
    	$('#grnid').val(id);

    	var approvestatus = $(this).attr('aproval_id');
    	var checkstatus = $(this).attr('check_status');

    	$.ajax({
    		type: "POST",
    		data: {
    			recordID: id
    		},
    		url: '<?php echo base_url() ?>Goodreceive/Goodreceiveview',
    		success: function (result) {
                viewFreeItems = result.freeitems || [];
    			$('#viewmodal').modal('show');
    			$('#viewhtml').html(result.html);
    			$('#viewcompanyname').text(result.details.companyname);
    			$('#viewbranchname').text(result.details.branchname);
    			if (approvestatus > 0) {
    				$('#btnapprovereject').addClass('d-none').prop('disabled', true);
    				if (approvestatus == 1) {
    					$('#alertdiv').html('<div class="alert alert-success" role="alert"><i class="fas fa-check-circle mr-2"></i> GRN approved</div>');
    				} else if (approvestatus == 2) {
    					$('#alertdiv').html('<div class="alert alert-danger" role="alert"><i class="fas fa-times-circle mr-2"></i> GRN rejected</div>');
    				}
    			} else {
    				if (checkstatus == 0) {
    					$('#btnapprovereject').addClass('d-none').prop('disabled', true);
    				} else {
    					$('#btnapprovereject').removeClass('d-none').prop('disabled', false);
    					$('#btncheck').addClass('d-none').prop('disabled', true);
    				}
    			}

    			if (checkstatus > 0) {
    				$('#btncheck').addClass('d-none').prop('disabled', true);
    				if (checkstatus == 1) {
    					$('#checkalertdiv').html('<div class="alert alert-secondary" role="alert"><i class="fas fa-check-circle mr-2"></i> GRN checked</div>');
    				}
    			}
    		}
    	});

    	$('#viewmodal').on('hidden.bs.modal', function (event) {
    		$('#alertdiv').html('');
    		$('#checkalertdiv').html('');
    		$('#btnapprovereject').removeClass('d-none').prop('disabled', false);
    		$('#btncheck').removeClass('d-none').prop('disabled', false);
    	});
    });

    $('#btnapprovereject').click(function(){
        Swal.fire({
            title: "Do you want to approve this Good Receive Note?",
            showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: "Approve",
            denyButtonText: `Reject`
        }).then((result) => {
            if (result.isConfirmed) {

                if (viewFreeItems.length > 0) {
                    // free items are already saved on this GRN: they are GRN lines and go to stock with it
                    var list = '<ul class="text-left small mb-0">';
                    $.each(viewFreeItems, function (i, f) {
                        list += '<li>' + escapeHtml(f.product_name + (f.product_code ? ' / ' + f.product_code : '')) +
                            ' &times; ' + parseFloat(f.qty) + '</li>';
                    });
                    list += '</ul>';

                    Swal.fire({
                        icon: 'info',
                        title: 'Free issue items will go to stock',
                        html: '<div class="mb-2">These free items are on this GRN and will be added to stock with the GRN products:</div>' + list,
                        showCancelButton: true,
                        confirmButtonText: 'Approve GRN'
                    }).then((r2) => {
                        if (r2.isConfirmed) { approvejob(1); }
                    });

                } else {
                    // no free items saved: ask whether the user forgot to add them
                    Swal.fire({
                        icon: 'question',
                        title: 'Free issue items',
                        text: 'Does this GRN have any free issue items?',
                        showDenyButton: true,
                        showCancelButton: true,
                        confirmButtonText: 'Yes, add free items',
                        denyButtonText: 'No, approve GRN'
                    }).then((r2) => {
                        if (r2.isConfirmed) {
                            // close the view modal, open the Free Issue modal; the GRN is approved after Apply
                            var gid = $('#grnid').val();
                            $('#viewmodal').one('hidden.bs.modal', function () {
                                openFreeIssue(gid, viewGrnNo, true);
                            });
                            $('#viewmodal').modal('hide');
                        } else if (r2.isDenied) {
                            approvejob(1);
                        }
                    });
                }

            } else if (result.isDenied) {
                approvejob(2);
            }
        });
    });

    $('#btncheck').click(function () {
        Swal.fire({
            title: "Do you want to check this GRN?",
            showDenyButton: true,
            showCancelButton: false,
            confirmButtonText: "Check",
        }).then((result) => {
            if (result.isConfirmed) {
                var confirmnot = 1;
                checkjob(confirmnot);
            }
        });
    });

    $('#dataTable tbody').on('click', '.btnEditGRN', function () {
        var id = $(this).attr('id');

        $.ajax({
            type: "POST",
            data: { recordID: id },
            url: '<?php echo base_url() ?>Goodreceive/Geteditgrn',
            success: function (result) {
                var obj = result;        
                var header = obj.header;
                var details = obj.details;

                $('#editgrnid').val(header.idtbl_grn);
                $('#editgrnno').val(header.grn_no);
                $('#editgrndate').val(header.grndate);
                $('#editsupplier').val(obj.suppliername);
                $('#editinvoice').val(header.invoicenum);
                $('#editheaderdiscount').val(header.discount);
                $('#editheadervat').val(header.vat);
                $('#editheadervattype').val(header.vat_type);
                $('#editvatpercent').text(header.vat);

                var tbody = $('#tableeditgrn tbody');
                tbody.empty();

                $.each(details, function (i, item) {
                    var productName = item.product_name;
                    if (item.product_code) {
                        productName += ' / ' + item.product_code;
                    }

                    var qtyDisplay = parseFloat(item.qty) || 0;
                    var uomDisplay = item.unit || '';
                    var discount = parseFloat(item.unit_discount) || 0;
                    var rowTotal = (parseFloat(item.unitprice) * qtyDisplay) - discount;

                    var row = '<tr>';
                    row += '<td>' + productName + '</td>';
                    row += '<td class="text-center">' + qtyDisplay + '</td>';
                    row += '<td class="text-center">' + uomDisplay + '</td>';
                    row += '<td class="text-right"><input type="text" class="form-control form-control-sm text-right edit-unitprice" ' +
                        'data-detailid="' + item.idtbl_grndetail + '" data-qty="' + qtyDisplay +
                        '" data-discount="' + discount + '" value="' + parseFloat(item.unitprice) + '"></td>';
                    row += '<td class="text-right">' + discount.toFixed(2) + '</td>';
                    row += '<td class="text-right row-total">' + rowTotal.toFixed(2) + '</td>';
                    row += '</tr>';

                    tbody.append(row);
                });

                calculateEditGRNTotals();
                $('#editgrnmodal').modal('show');
            }
        });
    });

    // ===================== SERIAL NUMBERS + SALE PRICE =====================
    // serialPending[detailid] = [ {serial: 'ABC', saleprice: 1500}, ... ]
    var serialPending = {};
    var serialExisting = {};

    function escapeHtml(s) {
        return $('<div>').text(s).html();
    }

    function formatPrice(v) {
        return addCommas((parseFloat(v) || 0).toFixed(2));
    }

    function renderSerialList(detailid) {
        var $row = $('#serialrow_' + detailid);
        var list = serialPending[detailid] || [];
        var total = parseInt($row.data('remaining')) || 0;

        var html = '';
        $.each(list, function (i, s) {
            html += '<span class="badge badge-primary mr-1 mb-1 p-2">' + escapeHtml(s.serial) +
                ' - Rs. ' + formatPrice(s.saleprice) +
                ' <a href="#" class="text-white ml-1 serial-remove" data-detailid="' + detailid +
                '" data-index="' + i + '">&times;</a></span>';
        });

        $row.find('.serial-list').html(html);
        $row.find('.serial-remaining').text(total - list.length);

        if (total === 0) {
            $row.find('.serial-count').text('All serials added');
        } else {
            $row.find('.serial-count').text(list.length + ' of ' + total + ' ready to save');
        }

        $row.find('.serial-text, .serial-price, .btnaddserial').prop('disabled', list.length >= total);
    }

    function addSerial(detailid) {
        var $row = $('#serialrow_' + detailid);
        var $input = $row.find('.serial-text');
        var $price = $row.find('.serial-price');
        var $msg = $row.find('.serial-msg');
        var serial = $.trim($input.val());
        var priceStr = $.trim($price.val());
        var total = parseInt($row.data('remaining')) || 0;

        $msg.text('');
        if (serial === '') { return; }

        serialPending[detailid] = serialPending[detailid] || [];
        var key = serial.toLowerCase();

        if (serialPending[detailid].length >= total) {
            $msg.text('Qty limit reached');
            return;
        }

        if (priceStr === '' || isNaN(priceStr) || parseFloat(priceStr) < 0) {
            $msg.text('Enter a valid sale price');
            $price.focus().select();
            return;
        }

        if (serialExisting[key]) {
            $msg.text('"' + serial + '" is already added to this GRN');
            $input.select();
            return;
        }

        var dup = false;
        $.each(serialPending, function (id, list) {
            $.each(list, function (i, s) {
                if (s.serial.toLowerCase() === key) { dup = true; return false; }
            });
            if (dup) { return false; }
        });

        if (dup) {
            $msg.text('"' + serial + '" is already in the list');
            $input.select();
            return;
        }

        serialPending[detailid].push({ serial: serial, saleprice: parseFloat(priceStr) });
        $input.val('');   // sale price stays filled for the next serial of the same product
        renderSerialList(detailid);

        if (serialPending[detailid].length >= total) {
            $('#tableserial .serial-text:enabled').first().focus();
        } else {
            $input.focus();
        }
    }

    $('#dataTable tbody').on('click', '.btnSerial', function () {
        var id = $(this).attr('id');
        $('#serialgrnid').val(id);
        $('#serialgrnno').text($(this).attr('grn_no'));

        serialPending = {};
        serialExisting = {};

        $.ajax({
            type: "POST",
            dataType: "json",
            data: { recordID: id },
            url: '<?php echo base_url() ?>Goodreceive/Getgrnserials',
            success: function (obj) {
                var tbody = $('#tableserial tbody').empty();

                $.each(obj.details, function (i, item) {
                    var detailid = item.idtbl_grndetail;
                    var batchno = item.batchno;
                    var qty = Math.floor(parseFloat(item.qty)) || 0;
                    var added = item.serials.length;
                    var remaining = Math.max(qty - added, 0);

                    var productName = item.product_name;
                    if (item.product_code) { productName += ' / ' + item.product_code; }

                    var existing = '';
                    $.each(item.serials, function (j, s) {
                        serialExisting[s.serialno.toLowerCase()] = true;
                        existing += '<span class="badge badge-secondary mr-1 mb-1">' + escapeHtml(s.serialno) +
                            ' - Rs. ' + formatPrice(s.saleprice) + '</span>';
                    });

                    var dis = (remaining == 0) ? 'disabled' : '';

                    var row = '<tr id="serialrow_' + detailid + '" ' +
                        'data-remaining="' + remaining + '" ' +
                        'data-batchno="' + escapeHtml(batchno || '') + '">';
                    row += '<td>' + escapeHtml(productName) + '</td>';
                    row += '<td>' + escapeHtml(batchno) + '</td>';
                    row += '<td class="text-center">' + qty + '</td>';
                    row += '<td class="text-center">' + added + '</td>';
                    row += '<td class="text-center font-weight-bold serial-remaining">' + remaining + '</td>';
                    row += '<td>' +
                        '<div class="input-group input-group-sm">' +
                        '<input type="text" class="form-control serial-text" data-detailid="' + detailid + '" ' +
                        'placeholder="Scan or type serial, then Enter" autocomplete="off" ' + dis + '>' +
                        '<input type="number" min="0" step="any" class="form-control serial-price text-right" ' +
                        'data-detailid="' + detailid + '" style="max-width: 150px;" ' +
                        'placeholder="Sale price" autocomplete="off" ' + dis + '>' +
                        '<div class="input-group-append">' +
                        '<button type="button" class="btn btn-warning btnaddserial" data-detailid="' + detailid + '" ' + dis + '>' +
                        '<i class="fas fa-plus"></i> Add</button></div></div>' +
                        '<small class="text-danger serial-msg"></small>' +
                        '<div class="serial-list mt-2"></div>' +
                        '<small class="text-muted serial-count"></small>' +
                        '</td>';
                    row += '<td>' + existing + '</td>';
                    row += '</tr>';

                    tbody.append(row);
                    renderSerialList(detailid);
                });

                $('#serialmodal').off('shown.bs.modal').on('shown.bs.modal', function () {
                    $('#tableserial .serial-text:enabled').first().focus();
                });
                $('#serialmodal').modal('show');
            }
        });
    });

    // Enter in serial box (scanner): add if price is filled, otherwise jump to price
    $(document).on('keydown', '.serial-text', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            var detailid = $(this).data('detailid');
            var $row = $('#serialrow_' + detailid);

            if ($.trim($(this).val()) === '') { return; }

            if ($.trim($row.find('.serial-price').val()) === '') {
                $row.find('.serial-price').focus();
            } else {
                addSerial(detailid);
            }
        }
    });

    // Enter in price box adds the serial
    $(document).on('keydown', '.serial-price', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            var detailid = $(this).data('detailid');
            if ($.trim($('#serialrow_' + detailid).find('.serial-text').val()) === '') {
                $('#serialrow_' + detailid).find('.serial-text').focus();
                return;
            }
            addSerial(detailid);
        }
    });

    // Add button
    $(document).on('click', '.btnaddserial', function () {
        var detailid = $(this).data('detailid');
        addSerial(detailid);
        $('#serialrow_' + detailid).find('.serial-text:enabled').focus();
    });

    // Remove a serial from the pending list
    $(document).on('click', '.serial-remove', function (e) {
        e.preventDefault();
        var detailid = $(this).data('detailid');
        var index = parseInt($(this).data('index'));

        serialPending[detailid].splice(index, 1);
        renderSerialList(detailid);
        $('#serialrow_' + detailid).find('.serial-text').focus();
    });

    $('#btnsaveserial').click(function () {
        // anything typed but not added yet: try to add it first
        $('#tableserial .serial-text').each(function () {
            if ($.trim($(this).val()) !== '') {
                addSerial($(this).data('detailid'));
            }
        });

        var leftover = false;
        $('#tableserial .serial-text').each(function () {
            if ($.trim($(this).val()) !== '') { leftover = true; }
        });

        if (leftover) {
            Swal.fire({ icon: 'warning', title: 'Check the serial numbers', text: 'One or more serial numbers could not be added. Fix the red message first.' });
            return;
        }

        var jsonObj = [];

        $.each(serialPending, function (detailid, list) {
            if (list.length > 0) {
                var batchno = $('#serialrow_' + detailid).attr('data-batchno') || '';

                jsonObj.push({
                    detailid: detailid,
                    batchno: batchno,
                    serials: list
                });
            }
        });

        if (jsonObj.length === 0) {
            Swal.fire({ icon: 'warning', title: 'Nothing to save', text: 'Please add at least one serial number.' });
            return;
        }

        Swal.fire({
            title: '',
            html: '<div class="div-spinner"><div class="custom-loader"></div></div>',
            allowOutsideClick: false,
            showConfirmButton: false,
            backdrop: "rgba(255, 255, 255, 0.5)",
            customClass: { popup: "fullscreen-swal" },
            didOpen: () => {
                document.body.style.overflow = "hidden";

                $.ajax({
                    type: "POST",
                    data: {
                        grnID: $('#serialgrnid').val(),
                        tableData: JSON.stringify(jsonObj)
                    },
                    url: '<?php echo base_url() ?>Goodreceive/Goodreceiveserialinsert',
                    success: function (result) {
                        Swal.close();
                        document.body.style.overflow = 'auto';

                        var obj = JSON.parse(result);
                        var act = JSON.parse(obj.action);

                        if (obj.status == 1) {
                            $('#serialmodal').modal('hide');

                            Swal.fire({
                                icon: 'success',
                                title: act.message,
                                showConfirmButton: false,
                                timer: 2500
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Could not save',
                                html: act.message
                            });
                        }
                    },
                    error: function () {
                        Swal.close();
                        document.body.style.overflow = 'auto';
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong. Please try again later.' });
                    }
                });
            }
        });
    });
    // =======================================================================

    // ===================== SERIAL NUMBERS WHILE CREATING A GRN =====================
    // createSerials[lineid] = [ {serial: 'ABC', saleprice: 1500}, ... ]   (kept in the browser until Create GRN is pressed)
    var createSerials = {};
    var lineSeq = 0;               // gives every row of the Create GRN list its own id
    var currentSerialLine = null;  // line open in the serial modal

    function createSerialQty(lineid) {
        var $tr = $('#tableorder tbody tr[data-lineid="' + lineid + '"]');
        return Math.floor(parseFloat($tr.attr('data-qty'))) || 0;
    }

    // true when the serial is already in any line of this GRN
    function createSerialExists(key) {
        var found = false;
        $.each(createSerials, function (id, list) {
            $.each(list, function (i, s) {
                if (s.serial.toLowerCase() === key) { found = true; return false; }
            });
            if (found) { return false; }
        });
        return found;
    }

    function renderCreateSerials() {
        var list = createSerials[currentSerialLine] || [];
        var qty = createSerialQty(currentSerialLine);

        var html = '';
        $.each(list, function (i, s) {
            html += '<span class="badge badge-primary mr-1 mb-1 p-2">' + escapeHtml(s.serial) +
                ' - Rs. ' + formatPrice(s.saleprice) +
                ' <a href="#" class="text-white ml-1 createserial-remove" data-index="' + i + '">&times;</a></span>';
        });

        $('#cslist').html(html);
        $('#csqty').text(qty);
        $('#cscount').text(list.length);
        $('#csremaining').text(Math.max(qty - list.length, 0));
        $('#csserial, #csprice, #btnaddcreateserial').prop('disabled', list.length >= qty);
    }

    function addCreateSerial() {
        var $msg = $('#csmsg').text('');
        var serial = $.trim($('#csserial').val());
        var priceStr = $.trim($('#csprice').val());
        var qty = createSerialQty(currentSerialLine);

        if (serial === '') { return; }

        createSerials[currentSerialLine] = createSerials[currentSerialLine] || [];

        if (createSerials[currentSerialLine].length >= qty) {
            $msg.text('Qty limit reached');
            return;
        }

        if (priceStr === '' || isNaN(priceStr) || parseFloat(priceStr) < 0) {
            $msg.text('Enter a valid sale price');
            $('#csprice').focus().select();
            return;
        }

        if (createSerialExists(serial.toLowerCase())) {
            $msg.text('"' + serial + '" is already in the list');
            $('#csserial').select();
            return;
        }

        createSerials[currentSerialLine].push({ serial: serial, saleprice: parseFloat(priceStr) });
        $('#csserial').val('');   // sale price stays filled for the next serial of the same product
        renderCreateSerials();
        $('#csserial').focus();
    }

    // open the serial window of a row
    $('#tableorder').on('click', '.btnlineserial', function () {
        var $tr = $(this).closest('tr');
        currentSerialLine = $tr.attr('data-lineid');

        if (createSerialQty(currentSerialLine) < 1) {
            Swal.fire({ icon: 'warning', title: 'No qty', text: 'Serial numbers can only be added to a product with a whole qty of 1 or more.' });
            return;
        }

        $('#csproduct').text($tr.attr('data-product'));
        $('#csmsg').text('');
        $('#csserial').val('');
        $('#csprice').val('');
        renderCreateSerials();

        $('#createserialmodal').off('shown.bs.modal').on('shown.bs.modal', function () {
            $('#csserial').focus();
        });
        $('#createserialmodal').modal('show');
    });

    // closing the second modal must not break scrolling of the Create GRN modal below it
    $('#createserialmodal').on('hidden.bs.modal', function () {
        if ($('.modal.show').length > 0) { $('body').addClass('modal-open'); }
    });

    // scanner Enter: add when the price is filled, otherwise jump to the price
    $('#csserial').on('keydown', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            if ($.trim($(this).val()) === '') { return; }
            if ($.trim($('#csprice').val()) === '') { $('#csprice').focus(); } else { addCreateSerial(); }
        }
    });
    $('#csprice').on('keydown', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            if ($.trim($('#csserial').val()) === '') { $('#csserial').focus(); return; }
            addCreateSerial();
        }
    });
    $('#btnaddcreateserial').on('click', addCreateSerial);

    $('#cslist').on('click', '.createserial-remove', function (e) {
        e.preventDefault();
        createSerials[currentSerialLine].splice(parseInt($(this).data('index')), 1);
        renderCreateSerials();
        $('#csserial').focus();
    });

    $('#btnclosecreateserial').on('click', function () {
        // a serial typed but not added yet: add it first
        if ($.trim($('#csserial').val()) !== '') {
            addCreateSerial();
            if ($.trim($('#csserial').val()) !== '') { return; }   // could not be added, the red message shows why
        }

        var count = (createSerials[currentSerialLine] || []).length;
        $('#tableorder tbody tr[data-lineid="' + currentSerialLine + '"] .lineserialcount').text(count > 0 ? '(' + count + ')' : '');
        $('#createserialmodal').modal('hide');
    });
    // ==============================================================================

    // ===================== PRODUCT BARCODES (barcode + qty) =====================
    var barcodePending = {};   // barcodePending[detailid] = [ {barcode:'X', qty:3}, ... ]

    function pendingBarcodeSum(detailid) {
        var s = 0;
        $.each(barcodePending[detailid] || [], function (i, b) { s += b.qty; });
        return s;
    }

    function renderBarcodeList(detailid) {
        var $row = $('#barcoderow_' + detailid);
        var base = parseInt($row.data('remaining')) || 0;
        var list = barcodePending[detailid] || [];
        var left = base - pendingBarcodeSum(detailid);

        var html = '';
        $.each(list, function (i, b) {
            html += '<span class="badge badge-info mr-1 mb-1 p-2">' + escapeHtml(b.barcode) +
                ' &times; ' + b.qty +
                ' <a href="#" class="text-white ml-1 barcode-remove" data-detailid="' + detailid +
                '" data-index="' + i + '">&times;</a></span>';
        });

        $row.find('.barcode-list').html(html);
        $row.find('.barcode-remaining').text(left);
        $row.find('.barcode-count').text(base === 0 ? 'All qty has barcodes' : (base - left) + ' of ' + base + ' ready to save');
        $row.find('.barcode-text, .barcode-qty, .btnaddbarcode').prop('disabled', left <= 0);
        $row.find('.barcode-qty').val(left > 0 ? 1 : '');
    }

    function addBarcode(detailid) {
        var $row = $('#barcoderow_' + detailid);
        var $input = $row.find('.barcode-text');
        var $qty = $row.find('.barcode-qty');
        var $msg = $row.find('.barcode-msg');
        var code = $.trim($input.val());
        var qtyStr = $.trim($qty.val());
        var base = parseInt($row.data('remaining')) || 0;

        $msg.text('');
        if (code === '') { return; }

        if (qtyStr === '') { qtyStr = '1'; }
        var qty = Number(qtyStr);
        if (isNaN(qty) || qty <= 0 || Math.floor(qty) !== qty) {
            $msg.text('Enter a valid whole qty');
            $qty.focus().select();
            return;
        }

        barcodePending[detailid] = barcodePending[detailid] || [];
        var left = base - pendingBarcodeSum(detailid);
        if (qty > left) {
            $msg.text('Only ' + left + ' qty remaining');
            $qty.focus().select();
            return;
        }

        // same barcode again -> add to its qty
        var found = false;
        $.each(barcodePending[detailid], function (i, b) {
            if (b.barcode.toLowerCase() === code.toLowerCase()) { b.qty += qty; found = true; return false; }
        });
        if (!found) { barcodePending[detailid].push({ barcode: code, qty: qty }); }

        $input.val('');
        renderBarcodeList(detailid);
        $input.focus();
    }

    $('#dataTable tbody').on('click', '.btnBarcode', function () {
        var id = $(this).attr('id');
        $('#barcodegrnid').val(id);
        $('#barcodegrnno').text($(this).attr('grn_no'));
        barcodePending = {};

        $.ajax({
            type: "POST",
            dataType: "json",
            data: { recordID: id },
            url: '<?php echo base_url() ?>Goodreceive/Getgrnbarcodes',
            success: function (obj) {
                var tbody = $('#tablebarcode tbody').empty();

                $.each(obj.details, function (i, item) {
                    var detailid = item.idtbl_grndetail;
                    var qty = Math.floor(parseFloat(item.qty)) || 0;
                    var added = 0, existing = '';

                    $.each(item.barcodes, function (j, b) {
                        added += parseFloat(b.qty);
                        existing += '<span class="badge badge-secondary mr-1 mb-1">' + escapeHtml(b.barcode) +
                            ' &times; ' + parseFloat(b.qty) + '</span>';
                    });

                    var remaining = Math.max(qty - added, 0);
                    var dis = (remaining == 0) ? 'disabled' : '';
                    var productName = item.product_name + (item.product_code ? ' / ' + item.product_code : '');

                    var row = '<tr id="barcoderow_' + detailid + '" data-remaining="' + remaining + '" ' +
                        'data-batchno="' + escapeHtml(item.batchno || '') + '">';
                    row += '<td>' + escapeHtml(productName) + '</td>';
                    row += '<td>' + escapeHtml(item.batchno || '') + '</td>';
                    row += '<td class="text-center">' + qty + '</td>';
                    row += '<td class="text-center">' + added + '</td>';
                    row += '<td class="text-center font-weight-bold barcode-remaining">' + remaining + '</td>';
                    row += '<td>' +
                        '<div class="input-group input-group-sm">' +
                        '<input type="text" class="form-control barcode-text" data-detailid="' + detailid + '" ' +
                        'placeholder="Scan or type barcode, then Enter" autocomplete="off" ' + dis + '>' +
                        '<input type="number" min="1" step="1" value="1" class="form-control barcode-qty text-right" ' +
                        'data-detailid="' + detailid + '" style="max-width: 100px;" placeholder="Qty" ' + dis + '>' +
                        '<div class="input-group-append">' +
                        '<button type="button" class="btn btn-warning btnaddbarcode" data-detailid="' + detailid + '" ' + dis + '>' +
                        '<i class="fas fa-plus"></i> Add</button></div></div>' +
                        '<small class="text-danger barcode-msg"></small>' +
                        '<div class="barcode-list mt-2"></div>' +
                        '<small class="text-muted barcode-count"></small>' +
                        '</td>';
                    row += '<td>' + existing + '</td>';
                    row += '</tr>';

                    tbody.append(row);
                    renderBarcodeList(detailid);
                });

                $('#barcodemodal').off('shown.bs.modal').on('shown.bs.modal', function () {
                    $('#tablebarcode .barcode-text:enabled').first().focus();
                });
                $('#barcodemodal').modal('show');
            }
        });
    });

    // Scanner Enter -> add with the qty in the box (default 1)
    $(document).on('keydown', '.barcode-text', function (e) {
        if (e.which === 13) { e.preventDefault(); addBarcode($(this).data('detailid')); }
    });
    $(document).on('keydown', '.barcode-qty', function (e) {
        if (e.which === 13) { e.preventDefault(); addBarcode($(this).data('detailid')); }
    });
    $(document).on('click', '.btnaddbarcode', function () {
        addBarcode($(this).data('detailid'));
    });
    $(document).on('click', '.barcode-remove', function (e) {
        e.preventDefault();
        var detailid = $(this).data('detailid');
        barcodePending[detailid].splice(parseInt($(this).data('index')), 1);
        renderBarcodeList(detailid);
        $('#barcoderow_' + detailid).find('.barcode-text').focus();
    });

    $('#btnsavebarcode').click(function () {
        // add anything typed but not yet added
        $('#tablebarcode .barcode-text').each(function () {
            if ($.trim($(this).val()) !== '') { addBarcode($(this).data('detailid')); }
        });

        var leftover = false;
        $('#tablebarcode .barcode-text').each(function () {
            if ($.trim($(this).val()) !== '') { leftover = true; }
        });
        if (leftover) {
            Swal.fire({ icon: 'warning', title: 'Check the barcodes', text: 'One or more barcodes could not be added. Fix the red message first.' });
            return;
        }

        var jsonObj = [];
        $.each(barcodePending, function (detailid, list) {
            if (list.length > 0) {
                jsonObj.push({
                    detailid: detailid,
                    batchno: $('#barcoderow_' + detailid).attr('data-batchno') || '',
                    barcodes: list
                });
            }
        });

        if (jsonObj.length === 0) {
            Swal.fire({ icon: 'warning', title: 'Nothing to save', text: 'Please add at least one barcode.' });
            return;
        }

        Swal.fire({
            title: '',
            html: '<div class="div-spinner"><div class="custom-loader"></div></div>',
            allowOutsideClick: false,
            showConfirmButton: false,
            backdrop: "rgba(255, 255, 255, 0.5)",
            customClass: { popup: "fullscreen-swal" },
            didOpen: () => {
                document.body.style.overflow = "hidden";
                $.ajax({
                    type: "POST",
                    data: {
                        grnID: $('#barcodegrnid').val(),
                        tableData: JSON.stringify(jsonObj)
                    },
                    url: '<?php echo base_url() ?>Goodreceive/Goodreceivebarcodeinsert',
                    success: function (result) {
                        Swal.close();
                        document.body.style.overflow = 'auto';
                        var obj = JSON.parse(result);
                        var act = JSON.parse(obj.action);

                        if (obj.status == 1) {
                            $('#barcodemodal').modal('hide');
                            Swal.fire({ icon: 'success', title: act.message, showConfirmButton: false, timer: 2500 });
                        } else {
                            Swal.fire({ icon: 'error', title: 'Could not save', html: act.message });
                        }
                    },
                    error: function () {
                        Swal.close();
                        document.body.style.overflow = 'auto';
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong. Please try again later.' });
                    }
                });
            }
        });
    });
    // ============================================================================

    // ===================== PRINT BARCODE LABELS (34mm x 25mm) =====================
    // Code 128 (set B) bar/space widths for values 0..106 (106 = stop)
    var C128 = ['212222','222122','222221','121223','121322','131222','122213','122312','132212','221213','221312','231212','112232','122132','122231','113222','123122','123221','223211','221132','221231','213212','223112','312131','311222','321122','321221','312212','322112','322211','212123','212321','232121','111323','131123','131321','112313','132113','132311','211313','231113','231311','112133','112331','132131','113123','113321','133121','313121','211331','231131','213113','213311','213131','311123','311321','331121','312113','312311','332111','314111','221411','431111','111224','111422','121124','121421','141122','141221','112214','112412','122114','122411','142112','142211','241211','221114','413111','241112','134111','111242','121142','121241','114212','124112','124211','411212','421112','421211','212141','214121','412121','111143','111341','131141','114113','114311','411113','411311','113141','114131','311141','411131','211412','211214','211232','2331112'];

    // returns an SVG string of a Code 128B barcode, or '' if the text has unsupported characters
    function code128Svg(text) {
        var codes = [104], sum = 104;
        for (var i = 0; i < text.length; i++) {
            var c = text.charCodeAt(i);
            if (c < 32 || c > 126) { return ''; }
            codes.push(c - 32);
            sum += (c - 32) * (i + 1);
        }
        codes.push(sum % 103);
        codes.push(106);

        var quiet = 10, x = quiet, rects = '';
        $.each(codes, function (i, v) {
            var w = C128[v];
            for (var j = 0; j < w.length; j++) {
                var n = parseInt(w.charAt(j), 10);
                if (j % 2 === 0) { rects += '<rect x="' + x + '" y="0" width="' + n + '" height="50"/>'; }
                x += n;
            }
        });
        var total = x + quiet;
        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + total + ' 50" ' +
            'preserveAspectRatio="none" shape-rendering="crispEdges">' + rects + '</svg>';
    }

    function updatePrintTotal() {
        var t = 0;
        $('#tableprintbarcode tbody tr').each(function () {
            if ($(this).find('.pb-check').prop('checked')) {
                t += parseInt($(this).find('.pb-qty').val(), 10) || 0;
            }
        });
        $('#pbtotal').text(t);
    }

    $('#dataTable tbody').on('click', '.btnPrintBarcode', function () {
        var id = $(this).attr('id');
        $('#printbarcodegrnno').text($(this).attr('grn_no'));
        $('#pbcheckall').prop('checked', true);

        $.ajax({
            type: "POST",
            dataType: "json",
            data: { recordID: id },
            url: '<?php echo base_url() ?>Goodreceive/Getgrnprintbarcodes',
            success: function (obj) {
                var tbody = $('#tableprintbarcode tbody').empty();

                if (!obj.products || obj.products.length === 0) {
                    tbody.append('<tr><td colspan="6" class="text-center">No products found in this GRN</td></tr>');
                }

                $.each(obj.products, function (i, item) {
                    var barcode = item.barcode || '';
                    var ok = barcode !== '' && code128Svg(barcode) !== '';
                    var name = item.product_name + (item.product_code ? ' / ' + item.product_code : '');

                    var row = '<tr data-name="' + escapeHtml(item.product_name) + '" ' +
                        'data-barcode="' + escapeHtml(barcode) + '" ' +
                        'data-price="' + (parseFloat(item.selling_price) || 0) + '">';
                    row += '<td class="text-center"><input type="checkbox" class="pb-check" ' + (ok ? 'checked' : 'disabled') + '></td>';
                    row += '<td>' + escapeHtml(name) + '</td>';
                    row += '<td>' + (ok ? escapeHtml(barcode) : '<span class="text-danger">No valid barcode</span>') + '</td>';
                    row += '<td class="text-right">' + formatPrice(item.selling_price) + '</td>';
                    row += '<td class="text-center">' + item.qty + '</td>';
                    row += '<td><input type="number" min="0" step="1" class="form-control form-control-sm text-center pb-qty" ' +
                        'value="' + (ok ? item.qty : 0) + '" ' + (ok ? '' : 'disabled') + '></td>';
                    row += '</tr>';

                    tbody.append(row);
                });

                updatePrintTotal();
                $('#printbarcodemodal').modal('show');
            }
        });
    });

    $('#pbcheckall').on('change', function () {
        $('#tableprintbarcode .pb-check:enabled').prop('checked', $(this).prop('checked'));
        updatePrintTotal();
    });
    $(document).on('change', '#tableprintbarcode .pb-check', updatePrintTotal);
    $(document).on('input', '#tableprintbarcode .pb-qty', updatePrintTotal);

    $('#btnprintbarcodes').click(function () {
        var showName = $('#pbshowname').prop('checked');
        var showPrice = $('#pbshowprice').prop('checked');
        var labels = '';
        var count = 0;

        $('#tableprintbarcode tbody tr').each(function () {
            var $tr = $(this);
            if (!$tr.find('.pb-check').prop('checked')) { return; }

            var copies = parseInt($tr.find('.pb-qty').val(), 10) || 0;
            if (copies <= 0) { return; }

            var barcode = $tr.attr('data-barcode');
            var svg = code128Svg(barcode);
            if (svg === '') { return; }

            var one = '<div class="label">' +
                (showName ? '<div class="name">' + escapeHtml($tr.attr('data-name')) + '</div>' : '') +
                '<div class="bars">' + svg + '</div>' +
                '<div class="code">' + escapeHtml(barcode) + '</div>' +
                (showPrice ? '<div class="price">Rs. ' + formatPrice($tr.attr('data-price')) + '</div>' : '') +
                '</div>';

            for (var i = 0; i < copies; i++) { labels += one; }
            count += copies;
        });

        if (count === 0) {
            Swal.fire({ icon: 'warning', title: 'Nothing to print', text: 'Select at least one product with a print qty.' });
            return;
        }

        var css =
            '@page { size: 34mm 25mm; margin: 0; }' +
            'html, body { margin: 0; padding: 0; }' +
            'body { font-family: Arial, Helvetica, sans-serif; color: #000; }' +
            '.label { width: 34mm; height: 25mm; box-sizing: border-box; padding: 1mm 1.5mm; overflow: hidden;' +
            '  display: flex; flex-direction: column; justify-content: center; align-items: center;' +
            '  page-break-after: always; break-after: page; }' +
            '.label:last-child { page-break-after: auto; break-after: auto; }' +
            '.name { width: 100%; font-size: 6.5pt; font-weight: bold; text-align: center; line-height: 1.15;' +
            '  white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }' +
            '.bars { width: 31mm; height: 11mm; margin-top: 0.5mm; }' +
            '.bars svg { width: 100%; height: 100%; display: block; }' +
            '.code { font-size: 7pt; letter-spacing: 0.5px; line-height: 1.2; }' +
            '.price { font-size: 8pt; font-weight: bold; line-height: 1.2; }' +
            '@media screen { body { background: #eee; padding: 10px; }' +
            '  .label { background: #fff; margin: 0 0 4px 0; border: 1px dashed #999; } }';

        var win = window.open('', '_blank');
        if (!win) {
            Swal.fire({ icon: 'warning', title: 'Pop-up blocked', text: 'Please allow pop-ups for this site to print barcodes.' });
            return;
        }
        win.document.open();
        win.document.write('<!DOCTYPE html><html><head><meta charset="utf-8"><title>Barcodes - ' +
            escapeHtml($('#printbarcodegrnno').text()) + '</title><style>' + css + '</style></head><body>' +
            labels + '</body></html>');
        win.document.close();
        win.focus();
        setTimeout(function () { win.print(); }, 400);
    });
    // ============================================================================

    // ===================== FREE ISSUE ITEMS =====================
    // Method (same as the free issue calculation PDF):
    //   factor = amount paid for the ticked GRN products / (list value of the ticked products + list value of the free items)
    //   actual unit cost = unit price x factor
    var freeItems = [];            // [ {productid, name, qty, unitprice} ]
    var freeIssueHadSaved = false; // the GRN already has saved free items

    $('#freeproduct').html('<option></option>').select2({
        dropdownParent: $('#freeissuemodal'),
        placeholder: 'Search product',
        width: '100%',
        ajax: {
            url: '<?= base_url("Goodreceive/getFreeProductList") ?>',
            type: 'post',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { searchTerm: params.term };
            },
            processResults: function (response) {
                return { results: response };
            },
            cache: true
        }
    });

    function calcFreeLineTotal() {
        var qty = parseFloat($('#freeitemqty').val()) || 0;
        var price = parseFloat($('#freeitemprice').val()) || 0;
        $('#freeitemtotal').val(formatPrice(qty * price));
    }

    // unit price comes from the product table
    $('#freeproduct').on('select2:select', function (e) {
        $('#freeitemprice').val(parseFloat(e.params.data.price) || 0);
        calcFreeLineTotal();
        $('#freeitemqty').focus().select();
    });
    $('#freeitemqty, #freeitemprice').on('input', calcFreeLineTotal);

    function freeItemsTotal() {
        var t = 0;
        $.each(freeItems, function (i, f) { t += Math.round(f.qty * f.unitprice * 100) / 100; });
        return t;
    }

    function renderFreeItems() {
        var tbody = $('#tablefreeitems tbody').empty();

        if (freeItems.length === 0) {
            tbody.append('<tr><td colspan="5" class="text-center text-muted">No free items added</td></tr>');
        }

        $.each(freeItems, function (i, f) {
            var line = Math.round(f.qty * f.unitprice * 100) / 100;
            tbody.append('<tr><td>' + escapeHtml(f.name) + '</td>' +
                '<td class="text-center">' + f.qty + '</td>' +
                '<td class="text-right">' + formatPrice(f.unitprice) + '</td>' +
                '<td class="text-right">' + formatPrice(line) + '</td>' +
                '<td class="text-center"><a href="#" class="text-danger freeitem-remove" data-index="' + i + '">' +
                '<i class="fas fa-trash-alt"></i></a></td></tr>');
        });

        $('#freeitemsgrandtotal').text(formatPrice(freeItemsTotal()));
        recalcFreeIssuePreview();
    }

    // shows the new actual unit cost of every GRN line (preview only, the server works it out again on Apply)
    function recalcFreeIssuePreview() {
        var ratio = parseFloat($('#freeissueratio').val()) || 1;
        var freeTotal = freeItemsTotal();
        var selList = 0, selNet = 0, selCount = 0;

        $('#tablefreegrn tbody tr').each(function () {
            var $tr = $(this);
            if ($tr.find('.free-check').prop('checked')) {
                selList += (parseFloat($tr.attr('data-qty')) || 0) * (parseFloat($tr.attr('data-unitprice')) || 0);
                selNet += (parseFloat($tr.attr('data-total')) || 0) * ratio;
                selCount++;
            }
        });

        var factor = null;
        if (selCount > 0 && freeTotal > 0 && (selList + freeTotal) > 0) {
            factor = selNet / (selList + freeTotal);
        }

        $('#tablefreegrn tbody tr').each(function () {
            var $tr = $(this);
            var qty = parseFloat($tr.attr('data-qty')) || 0;
            var up = parseFloat($tr.attr('data-unitprice')) || 0;
            var total = parseFloat($tr.attr('data-total')) || 0;
            var val;
            var $cell = $tr.find('.new-cost');

            if (factor !== null && $tr.find('.free-check').prop('checked')) {
                val = up * factor;
                $cell.addClass('text-success font-weight-bold');
            } else {
                val = qty > 0 ? (total * ratio) / qty : up;
                $cell.removeClass('text-success font-weight-bold');
            }
            $cell.text(formatPrice(val));
        });

        if (factor !== null) {
            $('#freeissuesummary').html(
                'Paid for ticked products: <b>Rs. ' + formatPrice(selNet) + '</b> &nbsp;|&nbsp; ' +
                'List value of ticked products: <b>Rs. ' + formatPrice(selList) + '</b> &nbsp;|&nbsp; ' +
                'Free items list value: <b>Rs. ' + formatPrice(freeTotal) + '</b><br>' +
                'Factor = ' + formatPrice(selNet) + ' &divide; (' + formatPrice(selList) + ' + ' + formatPrice(freeTotal) + ') = ' +
                '<b>' + factor.toFixed(6) + '</b> (effective discount ' + ((1 - factor) * 100).toFixed(2) + '%)'
            );
        } else {
            $('#freeissuesummary').text('Add the free items and tick the GRN products to see the new actual cost.');
        }
    }

    $('#btnaddfreeitem').on('click', function () {
        var $msg = $('#freeitemmsg').text('');
        var productID = $('#freeproduct').val();
        var sel = $('#freeproduct').select2('data');
        var qty = parseFloat($('#freeitemqty').val());
        var price = parseFloat($('#freeitemprice').val());

        if (!productID || !sel || !sel[0]) { $msg.text('Select the free product'); return; }
        if (isNaN(qty) || qty <= 0) { $msg.text('Enter a valid qty'); $('#freeitemqty').focus().select(); return; }
        if (isNaN(price) || price < 0) { $msg.text('Enter a valid unit price'); $('#freeitemprice').focus().select(); return; }

        freeItems.push({ productid: productID, name: sel[0].text, qty: qty, unitprice: price });

        $('#freeproduct').val(null).trigger('change');
        $('#freeitemqty').val(1);
        $('#freeitemprice').val(0);
        $('#freeitemtotal').val('0.00');
        renderFreeItems();
    });

    $(document).on('click', '.freeitem-remove', function (e) {
        e.preventDefault();
        freeItems.splice(parseInt($(this).data('index')), 1);
        renderFreeItems();
    });

    $('#freecheckall').on('change', function () {
        $('#tablefreegrn .free-check').prop('checked', $(this).prop('checked'));
        recalcFreeIssuePreview();
    });
    $(document).on('change', '#tablefreegrn .free-check', function () {
        var all = $('#tablefreegrn .free-check').length;
        var ticked = $('#tablefreegrn .free-check:checked').length;
        $('#freecheckall').prop('checked', all > 0 && all === ticked);
        recalcFreeIssuePreview();
    });

    var approveAfterFree = false;   // true when the Free Issue modal was opened from the Approve button

    // opens the Free Issue modal for a GRN (approveMode = approve the GRN right after Apply)
    function openFreeIssue(id, grnno, approveMode) {
        $('#freeissuegrnid').val(id);
        $('#freeissuegrnno').text(grnno);
        approveAfterFree = !!approveMode;

        $('#btnsavefreeissue').html(approveMode
            ? '<i class="fas fa-save"></i>&nbsp;Apply Free Issue &amp; Approve GRN'
            : '<i class="fas fa-save"></i>&nbsp;Apply Free Issue');

        freeItems = [];
        freeIssueHadSaved = false;

        $.ajax({
            type: "POST",
            dataType: "json",
            data: { recordID: id },
            url: '<?php echo base_url() ?>Goodreceive/Getgrnfreeissue',
            success: function (obj) {
                $('#freeissueratio').val(obj.ratio);

                $.each(obj.freeitems, function (i, f) {
                    freeItems.push({
                        productid: f.productid,
                        name: f.product_name + (f.product_code ? ' / ' + f.product_code : ''),
                        qty: parseFloat(f.qty),
                        unitprice: parseFloat(f.unitprice)
                    });
                });
                freeIssueHadSaved = freeItems.length > 0;

                var tbody = $('#tablefreegrn tbody').empty();
                var allTicked = obj.lines.length > 0;

                $.each(obj.lines, function (i, item) {
                    var qty = parseFloat(item.qty) || 0;
                    var productName = item.product_name + (item.product_code ? ' / ' + item.product_code : '');
                    var ticked = (item.free_issue == 1);
                    if (!ticked) { allTicked = false; }

                    var row = '<tr data-detailid="' + item.idtbl_grndetail + '" data-qty="' + qty + '" ' +
                        'data-unitprice="' + (parseFloat(item.unitprice) || 0) + '" ' +
                        'data-total="' + (parseFloat(item.total) || 0) + '">';
                    row += '<td class="text-center"><input type="checkbox" class="free-check" ' + (ticked ? 'checked' : '') + '></td>';
                    row += '<td>' + escapeHtml(productName) + '</td>';
                    row += '<td class="text-center">' + qty + '</td>';
                    row += '<td class="text-right">' + formatPrice(item.unitprice) + '</td>';
                    row += '<td class="text-right">' + formatPrice(item.total) + '</td>';
                    row += '<td class="text-right">' + formatPrice(item.actualcostunitprice) + '</td>';
                    row += '<td class="text-right new-cost"></td>';
                    row += '</tr>';

                    tbody.append(row);
                });

                if (obj.lines.length === 0) {
                    tbody.append('<tr><td colspan="7" class="text-center">No products found in this GRN</td></tr>');
                }

                $('#freecheckall').prop('checked', allTicked);
                $('#freeproduct').val(null).trigger('change');
                $('#freeitemqty').val(1);
                $('#freeitemprice').val(0);
                $('#freeitemtotal').val('0.00');
                $('#freeitemmsg').text('');
                renderFreeItems();

                $('#freeissuemodal').modal('show');
            }
        });
    }

    // closing the modal without applying cancels the "approve after" mode
    $('#freeissuemodal').on('hidden.bs.modal', function () {
        approveAfterFree = false;
    });

    $('#dataTable tbody').on('click', '.btnFreeIssue', function () {
        openFreeIssue($(this).attr('id'), $(this).attr('grn_no'), false);
    });

    function saveFreeIssue() {
        var detailIds = [];
        $('#tablefreegrn .free-check:checked').each(function () {
            detailIds.push($(this).closest('tr').attr('data-detailid'));
        });

        var items = $.map(freeItems, function (f) {
            return { productid: f.productid, qty: f.qty, unitprice: f.unitprice };
        });

        Swal.fire({
            title: '',
            html: '<div class="div-spinner"><div class="custom-loader"></div></div>',
            allowOutsideClick: false,
            showConfirmButton: false,
            backdrop: "rgba(255, 255, 255, 0.5)",
            customClass: { popup: "fullscreen-swal" },
            didOpen: () => {
                document.body.style.overflow = "hidden";

                $.ajax({
                    type: "POST",
                    data: {
                        grnID: $('#freeissuegrnid').val(),
                        freeItems: JSON.stringify(items),
                        detailIds: JSON.stringify(detailIds)
                    },
                    url: '<?php echo base_url() ?>Goodreceive/Goodreceivefreeissuesave',
                    success: function (result) {
                        Swal.close();
                        document.body.style.overflow = 'auto';

                        var obj = JSON.parse(result);
                        var act = JSON.parse(obj.action);

                        if (obj.status == 1) {
                            var doApprove = approveAfterFree;
                            approveAfterFree = false;
                            $('#freeissuemodal').modal('hide');

                            if (doApprove) {
                                // free items are saved as GRN lines, now approve: every line goes to stock
                                $('#grnid').val($('#freeissuegrnid').val());
                                approvejob(1);
                            } else {
                                Swal.fire({ icon: 'success', title: act.message, showConfirmButton: false, timer: 2500 });
                            }
                        } else {
                            Swal.fire({ icon: 'error', title: 'Could not save', html: act.message });
                        }
                    },
                    error: function () {
                        Swal.close();
                        document.body.style.overflow = 'auto';
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong. Please try again later.' });
                    }
                });
            }
        });
    }

    $('#btnsavefreeissue').click(function () {
        var ticked = $('#tablefreegrn .free-check:checked').length;

        if (freeItems.length === 0 && !freeIssueHadSaved) {
            Swal.fire({ icon: 'warning', title: 'Nothing to apply', text: 'Please add at least one free item.' });
            return;
        }

        if (freeItems.length > 0 && ticked === 0) {
            Swal.fire({ icon: 'warning', title: 'Tick the GRN products', text: 'Tick at least one GRN product to take the free items cost.' });
            return;
        }

        if (freeItems.length === 0 && freeIssueHadSaved) {
            Swal.fire({
                title: 'Remove the free issue from this GRN?',
                text: 'The free item lines will be removed and the actual unit cost of all products will go back to normal.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Remove'
            }).then((result) => {
                if (result.isConfirmed) { saveFreeIssue(); }
            });
            return;
        }

        saveFreeIssue();
    });
    // ============================================================

    $(document).on('input', '.edit-unitprice', function () {
        var row = $(this).closest('tr');
        var unitprice = parseFloat($(this).val()) || 0;
        var qty = parseFloat($(this).data('qty')) || 0;
        var discount = parseFloat($(this).data('discount')) || 0;

        var total = (unitprice * qty) - discount;

        row.find('.row-total').text(total.toFixed(2));
        calculateEditGRNTotals();
    });

    function calculateEditGRNTotals() {
        var sum = 0;

        $('#tableeditgrn tbody .row-total').each(function () {
            sum += parseFloat($(this).text()) || 0;
        });

        var headerDiscount = parseFloat($('#editheaderdiscount').val()) || 0;
        var vat = parseFloat($('#editheadervat').val()) || 0;
        var vatType = $('#editheadervattype').val();

        var subTotal = sum - headerDiscount;
        var vatAmount = 0;
        var finalTotal = subTotal;

        var companyId = <?php echo (int)$_SESSION['company_id']; ?>;

        if (companyId != 3 && vatType == 1) {
            vatAmount = (subTotal * vat) / 100;
            finalTotal = subTotal + vatAmount;
            $('#editvatrow').show();
        } else {
            vatAmount = 0;
            finalTotal = subTotal;
            $('#editvatrow').hide();
        }

        $('#editdiscountdisplay').text(addCommas(headerDiscount.toFixed(2)));
        $('#editsubtotaldisplay').text(addCommas(subTotal.toFixed(2)));
        $('#editvatamountdisplay').text(addCommas(vatAmount.toFixed(2)));
        $('#edittotalpaymentdisplay').text(addCommas(finalTotal.toFixed(2)));
    }

    $('#btnsaveeditgrn').click(function () {
        var jsonObj = [];
        var valid = true;

        $('#tableeditgrn tbody tr').each(function () {
            var input = $(this).find('.edit-unitprice');
            var unitprice = input.val();

            if (unitprice === '' || isNaN(unitprice)) {
                valid = false;
            }

            jsonObj.push({
                detailid: input.data('detailid'),
                unitprice: unitprice,
                qty: input.data('qty'),
                discount: input.data('discount')
            });
        });

        if (!valid) {
            Swal.fire({ icon: 'warning', title: 'Invalid Input', text: 'Please enter valid unit prices for all items.' });
            return;
        }

        Swal.fire({
            title: '',
            html: '<div class="div-spinner"><div class="custom-loader"></div></div>',
            allowOutsideClick: false,
            showConfirmButton: false,
            backdrop: "rgba(255, 255, 255, 0.5)",
            customClass: { popup: "fullscreen-swal" },
            didOpen: () => {
                document.body.style.overflow = "hidden";

                $.ajax({
                    type: "POST",
                    data: {
                        grnID: $('#editgrnid').val(),
                        tableData: jsonObj,
                        discount: $('#editheaderdiscount').val(),
                        vat: $('#editheadervat').val(),
                        vat_type: $('#editheadervattype').val()
                    },
                    url: '<?php echo base_url() ?>Goodreceive/Goodreceiveeditupdate',
                    success: function (result) {
                        Swal.close();
                        document.body.style.overflow = 'auto';
                        var obj = JSON.parse(result);

                        if (obj.status == 1) {
                            $('#editgrnmodal').modal('hide');
                            actionreload(obj.action);
                        } else {
                            action(obj.action);
                        }
                    },
                    error: function () {
                        Swal.close();
                        document.body.style.overflow = 'auto';
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong. Please try again later.' });
                    }
                });
            }
        });
    });

    $("#formsubmit").click(function() {
        if (!$("#createorderform")[0].checkValidity()) {
            $("#submitBtn").click();
        } else {
            var productID = $('#product').val();
            var comment = $('#comment').val();
            var product = $("#product option:selected").text();
            var unitprice = parseFloat($('#unitprice').val());
            var newqty = parseFloat($('#newqty').val());
            var discount = $('#unitdiscount').val();
            var uomID = $('#uom').val();
            var uom = $("#uom option:selected").text();
            var porderdetailsid = parseFloat($('#porderdetailsid').val());

            if (isNaN(newqty) || newqty <= 0) {
                Swal.fire({ icon: 'warning', title: 'Invalid qty', text: 'Please enter the received qty.' });
                return;
            }

            var newtotal = (unitprice * newqty) - discount;
            var newprice = 0;

            var total = parseFloat(newtotal);
            var showtotal = addCommas(parseFloat(total).toFixed(2));

            lineSeq++;
            var lineid = 'L' + lineSeq;   // id of this row, its serial numbers are kept under it

            $('#tableorder > tbody:last').append('<tr class="pointer" data-lineid="' + lineid + '" data-qty="' + newqty +
                '" data-product="' + escapeHtml(product) + '"><td>' + product + '</td><td>' +
                comment + '</td><td class="d-none">' + productID +
                '</td><td class="text-center">' + unitprice + '</td><td class="text-center">' +
                newqty +
                '</td><td class="text-center">' + uom +
                '</td><td class="text-center">' + parseFloat(newprice).toFixed(2) +
                '</td><td class="text-center">' + discount + '</td><td class="d-none">' + uomID +
                '</td><td class="total d-none">' + total + '</td><td class="text-right">' +
                showtotal +
                '</td><td name="inquerydetailsid" class="d-none">' + porderdetailsid +
                '</td><td class="text-right text-nowrap">' +
                '<div class="d-flex justify-content-end" style="gap:8px;">' +
                '<button type="button" class="btn btn-secondary btn-sm btnlineserial" title="Add Serial Numbers">' +
                '<i class="fas fa-barcode"></i><span class="lineserialcount ml-1"></span></button>' +
                '<button type="button" onclick= "productDelete(this);" id="btnDeleterow" class="btn btn-danger btn-sm" title="Remove">' +
                '<i class="fas fa-trash-alt"></i></button>' +
                '</div></td></tr>'
            );

            $('#product').val('').trigger('change');
            $('#unitprice').val('0');
            $('#uom').val('');
            $('#comment').val('');
            $('#unitdiscount').val('0');
            $('#newqty').val('');
            $('#qtylabel').text('0');
            $('#porder').prop('readonly', true).css('pointer-events', 'none');

            var sum = 0;
            $(".total").each(function() {
                sum += parseFloat($(this).text());
            });

            var showsum = addCommas(parseFloat(sum).toFixed(2));

            $('#divtotal').html('<strong style="background-color: yellow;"> Rs. <strong>' + showsum);

            $('#hidetotalorder').val(sum);
            $('#product').focus();
        }

        finaltotalcalculate();

    });

    $(document).on("keyup", "#discount", function(event) {
        var checkdiscount = parseFloat($("#discount").val());
        if (!checkdiscount == "") {
            finaltotalcalculate();
        }
    });

    $(document).on("keyup", "#vat", function(event) {
        var checkvat = parseFloat($("#vat").val());
        if (!checkvat == "") {
            finaltotalcalculate();
        }
    });

    $('#tableorder').on('click', 'tr', function (e) {
    	// the Serial button of a row must not start the "remove this product" question
    	if ($(e.target).closest('.btnlineserial').length) { return; }

    	var r = confirm("Are you sure you want to remove this product?");
    	if (r == true) {
    		var removedLine = $(this).attr('data-lineid');
    		if (removedLine) { delete createSerials[removedLine]; }   // its serial numbers go with it

    		$(this).closest('tr').remove();

    		var sum = 0;
    		$(".total").each(function () {
    			sum += parseFloat($(this).text());
    		});

    		var showsum = addCommas(parseFloat(sum).toFixed(2));

    		$('#divtotal').html('Rs. ' + showsum);
    		$('#hidetotalorder').val(sum);

    		finaltotalcalculate();
    		$('#product').focus();
    	}
    });

    $('#tblcost').on('click', 'tr', function() {
        var r = confirm("Are you sure, You want to remove this cost? ");
        if (r == true) {
            $(this).closest('tr').remove();

            var sum = 0;
            $(".totalamount").each(function() {
                sum += parseFloat($(this).text());
            });

            var showsum = addCommas(parseFloat(sum).toFixed(2));

            $('#labelcosttotal').html('Rs. ' + showsum);
            $('#totalcost').val(sum);
        }
    });

    $('#btncreateorder').click(function() {
        $('#btncreateorder').prop('disabled', true).html(
            '<i class="fas fa-circle-notch fa-spin mr-2"></i> Create Good Receive Note')
        var tbody = $("#tableorder tbody");

        if (tbody.children().length > 0) {
            jsonObj = [];
            $("#tableorder tbody tr").each(function() {
                item = {}
                $(this).find('td').each(function(col_idx) {
                    item["col_" + (col_idx + 1)] = $(this).text();
                });
                // serial numbers typed for this row (saved by the server together with the GRN)
                item["serials"] = JSON.stringify(createSerials[$(this).attr('data-lineid')] || []);
                jsonObj.push(item);
            });

            var grndate = $('#grndate').val();
            var remark = $('#remark').val();
            var total = $('#modeltotalpayment').val();
            var vatamount = $('#vatamount').val();
            var location = $('#location').val();
            var porder = $('#porder').val();
            var batchno = $('#batchno').val();
            var supplier = $('#supplier').val();
            var invoice = $('#invoice').val();
            var invoicedate = $('#invoicedate').val();
            var vat_type = $('#vat_type').val();
            var discount = $('#discount').val();
            var discount_type = $('#discount_type').val();  
            var vat = $('#vat').val();
            var subtotal = $('#hiddenfulltotal').val();
            var branch_id = $('#f_branch_id').val();
        	var company_id = $('#f_company_id').val();

            Swal.fire({
    		title: "",
    		html: '<div class="div-spinner"><div class="custom-loader"></div></div>',
    		allowOutsideClick: false,
    		showConfirmButton: false,
    		backdrop: "rgba(255, 255, 255, 0.5)",
    		customClass: {
    			popup: "fullscreen-swal"
    		},
    		didOpen: () => {
    			document.body.style.overflow = "hidden";

                $.ajax({
                    type: "POST",
                    data: {
                        tableData: jsonObj,
                        grndate: grndate,
                        total: total,
                        remark: remark,
                        vatamount: vatamount,
                        location: location,
                        porder: porder,
                        invoice: invoice,
                        invoicedate: invoicedate,
                        subtotal: subtotal,
                        batchno: batchno,
                        supplier: supplier,
                        discount: discount,
                        discount_type: discount_type,
                        vat: vat,
                        company_id: company_id,
                        branch_id: branch_id,
                        vat_type: vat_type
                    },
                    url: 'Goodreceive/Goodreceiveinsertupdate',
                        success: function (result) {
                            Swal.close();
                            document.body.style.overflow = 'auto';

                            var obj = JSON.parse(result);

                            if (obj.status == 1) {
                                actionreload(obj.action);
                            } else {
                                action(obj.action);
                            }
                        },
                        error: function () {
                            Swal.close();
                            document.body.style.overflow = 'auto';

                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong. Please try again later.'
                            });
                        }
    			});
    		},
    	});
        }

    });

    var tempsupplier;
    $('#porder').change(function() {
        var porderID = $(this).val();

        $.ajax({
            type: "POST",
            data: {
                recordID: porderID
            },
            url: 'Goodreceive/Getcompanyaccoporder',
            success: function(result) {
                $('#company_id').val(result).css('pointer-events', 'none');
            }
        });

        $.ajax({
            type: "POST",
            data: {
                recordID: porderID
            },
            url: 'Goodreceive/Getbranchaccoporder',
            success: function(result) {
                $('#branch_id').val(result).css('pointer-events', 'none');
            }
        });

        function getSupplier() {
            return new Promise(function(resolve, reject) {
                $.ajax({
                    type: "POST",
                    data: {
                        recordID: porderID
                    },
                    url: 'Goodreceive/Getsupplieraccoporder',
                    success: function(result) {
                        $('#supplier').val(result).css('pointer-events', 'none');

                        tempsupplier = result;
                        resolve();
                    },
                    error: reject
                });
            });
        }

        getSupplier()
            .then(function() {
                getitems(porderID);
                getbatchno(tempsupplier);
            })
            .catch(function(error) {
                console.error("An error occurred:", error);
            });

    });

    $('#porder').change(function () {
    	var porderID = $(this).val();

    	$.ajax({
    		type: "POST",
    		data: {
    			recordID: porderID
    		},
    		url: 'Goodreceive/Getsupplier',
    		success: function (result) {
    			$('#supplier').empty();

    			if (result) {
    				var data = JSON.parse(result);
    				if (data.id) {
    					$('#supplier').append('<option value="' + data.id + '">' + data.name + '</option>');
    				}
    			}
    		},
    	});
    });

    function getbatchno(supplierID) {

        $.ajax({
            type: "POST",
            data: {
                recordID: supplierID
            },
            url: 'Goodreceive/Getbatchnoaccosupplier',
            success: function(result) {
                $('#batchno').val(result);
            }
        });
    }

    function getitems(porderID) {
        $.ajax({
            type: "POST",
            data: {
                recordID: porderID
            },
            url: 'Goodreceive/Getproductaccoporder',
            success: function(result) {
                var obj = JSON.parse(result);
                var html1 = '';
                html1 += '<option value="">Select</option>';
                $.each(obj, function(i, item) {
                    html1 += '<option value="' + obj[i]
                        .idtbl_product +
                        '">';
                    html1 += obj[i].product_name + ' / ' + obj[i]
                        .model_no;
                    html1 += '</option>';
                });
                $('#product').empty().append(html1);
            }
        });
    };

    $('#product').change(function () {
        var productID = $(this).val();
        var grn_id = $('#porder').val();

        $.ajax({
            type: "POST",
            url: 'Goodreceive/Getproductinfoaccoproduct',
            data: {
                recordID: productID,
                grn_id: grn_id
            },
            success: function (result) {
                try {
                    var obj = JSON.parse(result);
                    var qty = parseFloat(obj.qty) || 0;
                    var newqty = 0,
                        qtyLabel = 0;

                    newqty = qty;          
                    qtyLabel = newqty;
                    $('#newqty').val(newqty);

                    $('#newqty').data('original-qty', qty);
                    $('#qtylabel').html(qtyLabel);
                    $('#uom').val(obj.uom || '');
                    $('#unitprice').val(obj.unitprice || '');
                    $('#porderdetailsid').val(obj.detailsid || '');

                } catch (e) {
                    console.error("Error parsing response:", e);
                    alert("Error processing product information.");
                }
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", status, error);
                alert("Error loading product information. Please try again.");
            }
        });
    });

    $('#dataTable tbody').on('click', '.btnLabel', function() {
        var id = $(this).attr('id');
        $('#lablemodal').modal('show');

        $.ajax({
            type: "POST",
            data: {
                recordID: id
            },
            url: '<?php echo base_url() ?>Goodreceive/Getmateriallistaccogrn',
            success: function(result) {
                var obj = JSON.parse(result);
                var html1 = '';
                html1 += '<option value="">Select</option>';
                $.each(obj, function(i, item) {
                    html1 += '<option value="' + obj[i]
                        .idtbl_product +
                        '">';
                    html1 += obj[i].product_name + ' / ' + obj[i]
                        .product_code;
                    html1 += '</option>';
                });
                $('#materiallist').empty().append(html1);
            }
        });
    });

    $('#btncreatelable').click(function() {
        if (!$("#formlable")[0].checkValidity()) {
            $("#hidesubmitbtn").click();
        } else {
            let mname = $('#mname').val();
            let mcode = $('#mcode').val();
            let grnno = $('#grnno').val();
            let pono = $('#pono').val();
            let mfdate = $('#lmfdate').val();
            let expdate = $('#lexpdate').val();
            let batchno = $('#lbatchno').val();

            var link = '<?php echo base_url() ?>Goodreceive/Createlabel/' + mname + '/' +
                mcode + '/' +
                grnno + '/' + pono + '/' + mfdate + '/' + expdate + '/' + batchno;
            window.open(link, '_blank');
            $('#hideresetbtn').click();
            $('#lablemodal').modal('hide');
        }
    });
});

function deactive_confirm() {
    return confirm("Are you sure you want to deactive this?");
}

function active_confirm() {
    return confirm("Are you sure you want to approve this good receive note?");
}

function delete_confirm() {
    return confirm("Are you sure you want to reject this good receive note?");
}

function finaltotalcalculate() {
    var vat = parseFloat($("#vat").val()) || 0;
    var discountInput = parseFloat($("#discount").val()) || 0;
    var discountType = $("#discount_type").val();      // 1 = amount, 2 = percent
    var total = parseFloat($("#hidetotalorder").val()) || 0;
    var vatType = $("#vat_type").val();

    if (discountType === "2" && discountInput > 100) {
        discountInput = 100;
        $("#discount").val(100);
    }

    // discount always ends up as an amount
    var discount = (discountType === "2") ? (total * discountInput) / 100 : discountInput;
    discount = Math.round(discount * 100) / 100;
    $('#discountamountlabel').text(addCommas(discount.toFixed(2)));

    var subTotal = total - discount;
    $('#hiddenfulltotal').val(subTotal.toFixed(2));

    var vatAmount = 0;
    var finalTotal;

    if (vatType === "1") {
        vatAmount = (subTotal * vat) / 100;
        $('#vatamount').val(vatAmount.toFixed(2));
        finalTotal = subTotal + vatAmount;
    } else {
        $('#vatamount').val("0.00");
        finalTotal = subTotal;
    }

    $('#modeltotalpayment').val(finalTotal.toFixed(2));
}

function addCommas(nStr) {
    nStr += '';
    x = nStr.split('.');
    x1 = x[0];
    x2 = x.length > 1 ? '.' + x[1] : '';
    var rgx = /(\d+)(\d{3})/;
    while (rgx.test(x1)) {
        x1 = x1.replace(rgx, '$1' + ',' + '$2');
    }
    return x1 + x2;
}

function action(data) {
    var obj = JSON.parse(data);
    $.notify({
        icon: obj.icon,
        title: obj.title,
        message: obj.message,
        url: obj.url,
        target: obj.target
    }, {
        element: 'body',
        position: null,
        type: obj.type,
        allow_dismiss: true,
        newest_on_top: false,
        showProgressbar: false,
        placement: {
            from: "top",
            align: "center"
        },
        offset: 100,
        spacing: 10,
        z_index: 1031,
        delay: 5000,
        timer: 1000,
        url_target: '_blank',
        mouse_over: null,
        animate: {
            enter: 'animated fadeInDown',
            exit: 'animated fadeOutUp'
        },
        onShow: null,
        onShown: null,
        onClose: null,
        onClosed: null,
        icon_type: 'class',
        template: '<div data-notify="container" class="col-xs-11 col-sm-3 alert alert-{0}" role="alert">' +
            '<button type="button" aria-hidden="true" class="close" data-notify="dismiss">×</button>' +
            '<span data-notify="icon"></span> ' +
            '<span data-notify="title">{1}</span> ' +
            '<span data-notify="message">{2}</span>' +
            '<div class="progress" data-notify="progressbar">' +
            '<div class="progress-bar progress-bar-{0}" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"></div>' +
            '</div>' +
            '<a href="{3}" target="{4}" data-notify="url"></a>' +
            '</div>'
    });
}
</script>
<script>
function getVat() {
    var currentDate = $('#grndate').val();

    $.ajax({
        type: "POST",
        data: { currentDate: currentDate },
        url: 'Goodreceive/Getvatpresentage',
        success: function(result) {
            var obj = JSON.parse(result);
            $('#vat').val(obj);
            finaltotalcalculate();
        }
    });
}
function approvejob(confirmnot){
    Swal.fire({
        title: '',
        html: '<div class="div-spinner"><div class="custom-loader"></div></div>',
        allowOutsideClick: false,
        showConfirmButton: false,
        backdrop: `
            rgba(255, 255, 255, 0.5) 
        `,
        customClass: {
            popup: 'fullscreen-swal'
        },
        didOpen: () => {
            document.body.style.overflow = 'hidden';

            $.ajax({
                type: "POST",
                data: {
                    grnid: $('#grnid').val(),
                    confirmnot: confirmnot
                },
                url: '<?php echo base_url() ?>Goodreceive/Approvestatus',
                success: function(result) {
                    Swal.close();
                    document.body.style.overflow = 'auto';
                    var obj = JSON.parse(result);
                    if(obj.status==1){
                        actionreload(obj.action);
                    }
                    else{
                        action(obj.action);
                    }
                },
                error: function(error) {
                    Swal.close();
                    document.body.style.overflow = 'auto';
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong. Please try again later.'
                    });
                }
            });
        }
    });
}

function checkjob(confirmnot){
    // spinner first, then the request (the request does not wait for the dialog callback)
    Swal.fire({
        title: '',
        html: '<div class="div-spinner"><div class="custom-loader"></div></div>',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        backdrop: 'rgba(255, 255, 255, 0.5)',
        customClass: {
            popup: 'fullscreen-swal'
        }
    });
    document.body.style.overflow = 'hidden';

    $.ajax({
        type: "POST",
        data: {
            requestid: $('#grnid').val(),
            confirmnot: confirmnot
        },
        url: '<?php echo base_url() ?>Goodreceive/Goodreceivecheckstatus',
        success: function(result) {
            Swal.close();
            document.body.style.overflow = 'auto';

            var obj;
            try {
                obj = (typeof result === 'string') ? JSON.parse(result) : result;
            } catch (e) {
                console.error('Check response is not valid JSON:', result);
                Swal.fire({ icon: 'error', title: 'Error', text: 'Unexpected response from the server.' });
                return;
            }

            if(obj.status==1){
                actionreload(obj.action);
            }
            else{
                action(obj.action);
            }
        },
        error: function(xhr) {
            Swal.close();
            document.body.style.overflow = 'auto';
            console.error('Check request failed:', xhr.status, xhr.responseText);

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Something went wrong. Please try again later.'
            });
        }
    });
}
</script> 
<?php include "include/footer.php"; ?>