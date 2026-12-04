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
                        <h1 class="page-header-title font-weight-light">
                            <div class="page-header-icon"><i class="fas fa-barcode"></i></div>
                            <span>Product Serial Numbers</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card">
                    <div class="card-body p-0 p-2">
                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group mb-1">
                                    <label class="small font-weight-bold">Product*</label>
                                        <select class="form-control form-control-sm" name="product" id="product">
                                            <option value="">Select</option>
                                        </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mt-2" id="emptyCard">
                    <div class="card-body ps-empty">
                        <strong>No product selected</strong>
                        Select a product to see its details and every serial number.
                    </div>
                </div>

                <div id="resultArea" style="display:none">
                    <div class="card mt-2">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h4 class="mb-0 d-inline-block font-weight-bold" id="pName"></h4>
                                    <span id="pStatus" class="ml-2"></span>
                                    <div class="small text-muted mb-3" id="pSub"></div>
                                    <div class="row" id="pFacts"></div>
                                    <div class="border-top mt-3 pt-2 small text-muted" id="pDesc"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-2" id="pStats"></div>

                    <div class="card mt-2">
                        <div class="card-body p-0 p-2">
                            <div class="scrollbar pb-3" id="style-2">
                                <table class="table table-bordered table-striped table-sm nowrap" id="tblserial" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Serial No</th>
                                            <th>GRN</th>
                                            <th class="text-right">Cost Price</th>
                                            <th>Stock Status</th>
                                            <th>Invoice</th>
                                            <th>Sold Date</th>
                                            <th>Warranty End</th>
                                            <th>Warranty</th>
                                            <th>Added</th>
                                            <th class="text-right">Action</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
		</main>
		<?php include "include/footerbar.php"; ?>
    </div>
</div>
<?php include "include/footerscripts.php"; ?>
<script>
    $(document).ready(function() {
        var editcheck='<?php echo $editcheck; ?>';

        var serialtable=null;
        var productname='';

        $('#product').select2({
            width: '100%',
            placeholder: 'Select',
            allowClear: true,
            minimumInputLength: 0,
            ajax: {
                url: '<?php echo base_url() ?>Productserial/Getproductsearch',
                type: 'POST',
                dataType: 'json',
                delay: 250,
                data: function(params){ return { term: params.term || '' }; },
                processResults: function(data){ return data; }
            }
        });

        function esc(v){ return $('<div>').text(v==null ? '' : v).html(); }
        function money(v){ return Number(v||0).toLocaleString('en-LK',{minimumFractionDigits:2,maximumFractionDigits:2}); }
        function fdate(v){ return (v && v.indexOf('0000')!==0) ? v.substr(0,10) : '-'; }
        function fact(label,value){ return '<div class="col-6 col-md-4 col-lg-3 mb-3 ps-fact"><span>'+label+'</span><b>'+value+'</b></div>'; }
        function badge(cls,text){ return '<span class="badge badge-'+cls+'">'+esc(text)+'</span>'; }
        function stat(label,value,color){ return '<div class="col-6 col-md mb-2"><div class="card ps-stat" style="--c:'+color+'"><div class="card-body py-2"><span>'+label+'</span><b>'+value+'</b></div></div></div>'; }
        function issold(full){ return (full['sold_invoice_id'] && full['sold_invoice_id']!='0') ? true : false; }

        function stockbadge(full) {
            var status = (full['stock_status'] || '').toString().trim();

            switch (status) {
                case '1':
                    return badge('success', 'In Stock');

                case '2':
                    return badge('primary', 'Sold');

                case '3':
                    return badge('warning', 'Returned to Supplier');

                case '4':
                    return badge('danger', 'Damaged');

                case '5':
                    return badge('info', 'Returned by Customer');

                case '6':
                    return badge('dark', 'Display Item');

                case '7':
                    return badge('secondary', 'Defective');

                case '8':
                    return '<span class="badge" style="background:#800080;color:#fff;">Asset</span>';

            //  case '8':
            //     return '<span class="badge" style="background:#800080;color:#fff;">Asset'+(full['asset_code'] ? ' ('+esc(full['asset_code'])+')' : '')+'</span>';

                default:
                    return badge('secondary', 'Unknown Status');
            }
        }
        function warrantybadge(full){
            var w=full['warranty_end'];
            if(!w || w.indexOf('0000')===0){ return '<span class="text-muted">Not started</span>'; }
            var end=new Date(w.substr(0,10)+'T00:00:00');
            var today=new Date(); today.setHours(0,0,0,0);
            var d=Math.round((end-today)/86400000);
            if(d<0){ return badge('danger','Expired'); }
            return badge(d<=30 ? 'warning' : 'success', d+' days left');
        }

        function showproduct(p, sm){
            productname=p.product_name;
            $('#pName').text(p.product_name);
            $('#pStatus').html(p.status==1 ? badge('success','Active') : badge('secondary','Inactive'));
            $('#pSub').text([p.product_code,p.model_no].filter(Boolean).join('  |  '));
            $('#pFacts').html(
                fact('Barcode', esc(p.barcode||'-'))+
                fact('Category', esc(p.category_name||'-'))+
                fact('Brand', esc(p.brand_name||'-'))+
                fact('Unit', esc(p.unit_name||'-'))+
                fact('Cost Price', money(p.cost_price))+
                fact('Selling Price', money(p.selling_price))+
                fact('Reorder Level', esc(p.reorder_level||0))+
                fact('Warranty', (p.warranty_months||0)+' months')+
                fact('Serial Tracking', p.has_serial==1 ? 'Yes' : 'No')+
                fact('Created', esc(fdate(p.insertdatetime)))
            );
            $('#pDesc').text(p.description || 'No description added.');

            var low=parseInt(sm.instock,10)<=parseInt(p.reorder_level||0,10);
            $('#pStats').html(
                stat('Total Serials', sm.total, '#0f766e')+
                stat('In Stock'+(low?' (at/below reorder level)':''), sm.instock, low ? '#b45309' : '#15803d')+
                stat('Sold', sm.sold, '#1d4ed8')+
                stat('Under Warranty', sm.warrantyactive, '#15803d')+
                stat('Warranty Expired', sm.warrantyexpired, '#b91c1c')
            );
        }

        function loadtable(){
            if(serialtable){
                serialtable.ajax.reload();
                return;
            }

            serialtable=$('#tblserial').DataTable({
                "destroy": true,
                "processing": true,
                "serverSide": true,
                dom: "<'row'<'col-sm-5'B><'col-sm-2'l><'col-sm-5'f>>" + "<'row'<'col-sm-12'tr>>" + "<'row'<'col-sm-5'i><'col-sm-7'p>>",
                responsive: true,
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All'],
                ],
                "buttons": [
                    { extend: 'csv', className: 'btn btn-success btn-sm', title: function(){ return 'Serial Numbers - '+productname; }, text: '<i class="fas fa-file-csv mr-2"></i> CSV', },
                    { extend: 'pdf', className: 'btn btn-danger btn-sm', title: function(){ return 'Serial Numbers - '+productname; }, text: '<i class="fas fa-file-pdf mr-2"></i> PDF', },
                    { 
                        extend: 'print', 
                        title: function(){ return 'Serial Numbers - '+productname; },
                        className: 'btn btn-primary btn-sm', 
                        text: '<i class="fas fa-print mr-2"></i> Print',
                        customize: function ( win ) {
                            $(win.document.body).find( 'table' )
                                .addClass( 'compact' )
                                .css( 'font-size', 'inherit' );
                        }, 
                    },
                ],
                ajax: {
                    url: "<?php echo base_url() ?>scripts/productseriallist.php",
                    type: "POST", // you can use GET
                    data: function(d) {
                        d.productID = $('#product').val();
                    }
                },
                "order": [[ 0, "desc" ]],
                "language": { "emptyTable": "No serial numbers yet. They appear after a GRN is saved." },
                "columns": [
                    {
                        "data": null,
                        "render": function(data, type, full, meta) {
                            return meta.settings._iRecordsDisplay - meta.row;
                        }
                    },
                    {
                        "data": "serialno",
                        "render": function(data, type, full) {
                            return '<span class="ps-serial">'+esc(data)+'</span>';
                        }
                    },
                    {
                        "data": "grn_no",
                        "render": function(data, type, full) {
                            return esc(data || full['tbl_grn_idtbl_grn'] || '-');
                        }
                    },
                    {
                        "data": "costunitprice",
                        "className": 'text-right',
                        "render": function(data) {
                            return money(data);
                        }
                    },
                    {
                        "data": null,
                        "orderable": false,
                        "render": function(data, type, full) {
                            return stockbadge(full);
                        }
                    },
                    {
                        "data": "sold_invoice_id",
                        "render": function(data, type, full) {
                            return issold(full) ? esc(data) : '-';
                        }
                    },
                    {
                        "data": "sold_date",
                        "render": function(data) {
                            return fdate(data);
                        }
                    },
                    {
                        "data": "warranty_end",
                        "render": function(data) {
                            return fdate(data);
                        }
                    },
                    {
                        "data": null,
                        "orderable": false,
                        "render": function(data, type, full) {
                            return warrantybadge(full);
                        }
                    },
                    {
                        "data": "insertdatetime",
                        "render": function(data) {
                            return fdate(data);
                        }
                    },
                    {
                        "data": null,
                        "orderable": false,
                        "className": 'text-right text-nowrap',
                        "render": function(data, type, full) {
                            var button='';
                            if((full['stock_status']||'').toString().trim()=='1'){
                                var hide = (editcheck!=1) ? ' d-none' : '';
                                var attrs = ' data-serial="'+esc(full['serialno'])+'" id="'+full['idtbl_product_serial']+'"';

                                button+='<button data-toggle="tooltip" data-placement="bottom" title="Mark as Display Item" class="btn btn-dark btn-sm btnMark'+hide+'" data-action="Serialdisplay" data-label="Display Item"'+attrs+'><i class="fas fa-tv"></i></button> ';
                                button+='<button data-toggle="tooltip" data-placement="bottom" title="Mark as Damaged" class="btn btn-danger btn-sm btnMark'+hide+'" data-action="Serialdamaged" data-label="Damaged"'+attrs+'><i class="fas fa-heart-broken"></i></button> ';
                                button+='<button data-toggle="tooltip" data-placement="bottom" title="Mark as Defective" class="btn btn-secondary btn-sm btnMark'+hide+'" data-action="Serialdefective" data-label="Defective"'+attrs+'><i class="fas fa-tools"></i></button> ';
                                button+='<button data-toggle="tooltip" data-placement="bottom" title="Mark as Asset" class="btn btn-sm btnMark'+hide+'" style="background:#800080;color:#fff;" data-action="Serialasset" data-label="Asset"'+attrs+'><i class="fas fa-building"></i></button>';

                                // FUTURE (Asset Registry): replace the line above with this one
                                // button+='<button data-toggle="tooltip" data-placement="bottom" title="Mark as Asset" class="btn btn-sm btnAsset'+hide+'" style="background:#800080;color:#fff;"'+attrs+'><i class="fas fa-building"></i></button>';
                            }
                            return button;
                        }
                    }
                ],
                drawCallback: function() {
                    $('[data-toggle="tooltip"]').tooltip();
                },
            });
        }

        $('#tblserial').on('click', '.btnMark', function() {
            var id = $(this).attr('id');
            var serial = $(this).data('serial');
            var action = $(this).data('action');
            var label = $(this).data('label');

            Swal.fire({
                title: 'Mark as '+label+'?',
                html: 'Serial number <b>'+serial+'</b> will be marked as <b>'+label+'</b>.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Mark',
                cancelButtonText: 'Cancel',
                showLoaderOnConfirm: true,
                preConfirm: function() {
                    return $.ajax({
                        type: 'POST',
                        url: '<?php echo base_url() ?>Productserial/'+action,
                        data: { serialID: id },
                        dataType: 'json'
                    }).then(function(res) {
                        if (!res.success) {
                            Swal.showValidationMessage(res.message);
                            return false;
                        }
                        return res;
                    }).catch(function() {
                        Swal.showValidationMessage('Request failed');
                        return false;
                    });
                }
            }).then(function(result) {
                if (result.isConfirmed && result.value) {
                    Swal.fire({ icon: 'success', title: 'Done', text: result.value.message, timer: 1500, showConfirmButton: false });
                    serialtable.ajax.reload(null, false);
                }
            });
        });

        /* =====================================================================
        FUTURE ENHANCEMENT: Asset Registry pop-up form
        Uncomment together with the model/controller code and the btnAsset button.
        ===================================================================== */
        /*
        var assetBase='<?php echo base_url() ?>Productserial/';

        $('#tblserial').on('click', '.btnAsset', function() {
            var id = $(this).attr('id');
            var serial = $(this).data('serial');

            Swal.fire({ title: 'Loading...', allowOutsideClick: false, didOpen: function(){ Swal.showLoading(); } });

            $.ajax({ type: 'POST', url: assetBase+'Getassetschema', dataType: 'json' })
            .done(function(schema){ openassetform(id, serial, schema); })
            .fail(function(xhr){
                var m = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'Could not load asset types from the registry';
                Swal.fire({ icon: 'error', title: 'Error', text: m });
            });
        });

        function openassetform(id, serial, schema){
            var types = schema.asset_types || schema.types || (schema.data && schema.data.asset_types) || [];
            function subsof(t){ return t.sub_types || t.subtypes || []; }

            var typeopts = '<option value="">Select</option>';
            $.each(types, function(i, t){
                typeopts += '<option value="'+esc(t.code)+'">'+esc(t.code+' - '+(t.name||''))+'</option>';
            });

            var html =
                '<div class="text-left">'+
                '<div class="form-group mb-2"><label class="small font-weight-bold">Asset Type*</label><select id="swType" class="form-control form-control-sm">'+typeopts+'</select></div>'+
                '<div class="form-group mb-2"><label class="small font-weight-bold">Sub Type*</label><select id="swSub" class="form-control form-control-sm"><option value="">Select type first</option></select></div>'+
                '<div class="form-group mb-2"><label class="small font-weight-bold">Useful Life (months)*</label><input type="number" id="swLife" class="form-control form-control-sm" min="1" max="600" value="48"></div>'+
                '<div class="form-group mb-0"><label class="small font-weight-bold">Location</label><input type="text" id="swLoc" class="form-control form-control-sm" maxlength="150"></div>'+
                '</div>';

            Swal.fire({
                title: 'Mark as Asset',
                html: '<div class="small mb-2">Serial <b>'+esc(serial)+'</b> will be marked as an asset and registered in the Asset Registry.</div>'+html,
                showCancelButton: true,
                confirmButtonText: 'Mark & Register',
                showLoaderOnConfirm: true,
                didOpen: function(){
                    $('#swType').on('change', function(){
                        var code = $(this).val(), opts = '<option value="">Select</option>';
                        $.each(types, function(i, t){
                            if(t.code == code){
                                $.each(subsof(t), function(j, s){
                                    opts += '<option value="'+esc(s.code)+'">'+esc(s.code+' - '+(s.name||''))+'</option>';
                                });
                            }
                        });
                        $('#swSub').html(opts);
                    });
                },
                preConfirm: function(){
                    var type = $('#swType').val(), sub = $('#swSub').val(), life = $('#swLife').val(), loc = $('#swLoc').val();
                    if(!type || !sub){ Swal.showValidationMessage('Select the asset type and sub type'); return false; }
                    if(!life || life < 1 || life > 600){ Swal.showValidationMessage('Useful life must be 1 - 600 months'); return false; }

                    return $.ajax({
                        type: 'POST',
                        url: assetBase+'Serialasset',
                        data: { serialID: id, assettype: type, assetsubtype: sub, usefullife: life, location: loc },
                        dataType: 'json'
                    }).then(function(res){
                        if(!res.success){ Swal.showValidationMessage(res.message); return false; }
                        return res;
                    }).catch(function(){
                        Swal.showValidationMessage('Request failed');
                        return false;
                    });
                }
            }).then(function(result){
                if(result.isConfirmed && result.value){
                    Swal.fire({ icon: 'success', title: 'Done', text: result.value.message, timer: 2500, showConfirmButton: false });
                    serialtable.ajax.reload(null, false);
                }
            });
        }
        */

        $('#product').on('change', function() {
            var id = $(this).val();
            if(!id){
                $('#resultArea').hide();
                $('#emptyCard').show();
                return;
            }
            $.ajax({
                type: "POST",
                data: {
                    productID: id
                },
                url: '<?php echo base_url() ?>Productserial/Getproductdetail',
                success: function(result) { //alert(result);
                    var obj = JSON.parse(result);
                    if(obj.status!=true){
                        alert('Product not found');
                        return;
                    }
                    showproduct(obj.product, obj.summary);
                    $('#emptyCard').hide();
                    $('#resultArea').show();
                    loadtable();
                }
            });
        });
    });
</script>
<?php include "include/footer.php"; ?>