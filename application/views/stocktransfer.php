<?php 
include "include/header.php";  
include "include/topnavbar.php"; 
?>
<style id="notecss">
    .tn{font-family:"Segoe UI",Arial,sans-serif;color:#212529;font-size:13px;}
    .tn-head{display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px solid #212529;padding-bottom:10px;margin-bottom:14px;}
    .tn-co{font-size:20px;font-weight:700;}
    .tn-title{font-size:18px;font-weight:700;text-align:right;}
    .tn-grid{display:flex;gap:14px;margin-bottom:14px;}
    .tn-box{flex:1;border:1px solid #ced4da;border-radius:4px;padding:9px 12px;}
    .tn-box small{display:block;color:#6c757d;}
    .tn table{width:100%;border-collapse:collapse;margin-bottom:14px;font-size:12px;}
    .tn th,.tn td{border:1px solid #ced4da;padding:6px 8px;vertical-align:top;text-align:left;font-size:12px;}
    .tn th{background:#f1f3f5;}
    .tn-sign{display:flex;gap:24px;margin-top:50px;}
    .tn-sign div{flex:1;border-top:1px solid #212529;padding-top:4px;text-align:center;font-size:12px;}
</style>
<style>
    .st-picklist .st-batch{flex:0 0 100%;width:100%;font-size:12px;font-weight:600;background:#f1f3f5;border-radius:3px;padding:4px 8px;margin:6px 0 4px}
</style>
<style>
    .st-prod{display:flex;justify-content:space-between;align-items:center}
    .st-prod .st-qty{font-size:11px;font-weight:600;padding:1px 8px;border-radius:10px;background:#d4edda;color:#155724}
    .st-prod.st-low .st-qty{background:#dc3545;color:#fff}
    .select2-results__option .st-prod.st-low{color:#b02a37;font-weight:600}
    .select2-results__option--highlighted .st-prod.st-low{color:#fff}
    .st-prod .st-noser{font-size:10px;color:#6c757d;margin-left:6px;font-weight:400}
</style>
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
                            <div class="page-header-icon"><i class="fas fa-exchange-alt"></i></div>
                            <span>Stock Transfer</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">

                <!-- Summary cards -->
                <div class="row" id="summaryrow"></div>

                <!-- Filters -->
                <div class="card mb-3">
                    <div class="card-body py-3">
                        <div class="form-row align-items-end">
                            <div class="col-12 col-md-3 mb-2">
                                <label class="small font-weight-bold">Transfer Type</label>
                                <select id="f_type" class="form-control form-control-sm">
                                    <option value="">All</option>
                                    <option value="1">Showroom to Showroom</option>
                                    <option value="2">Warehouse to Warehouse</option>
                                    <option value="3">Showroom to Warehouse</option>
                                    <option value="4">Warehouse to Showroom</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-2">
                                <label class="small font-weight-bold">Status</label>
                                <select id="f_status" class="form-control form-control-sm">
                                    <option value="">All</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-6 mb-2 text-md-right">
                                <button type="button" id="btnreset" class="btn btn-light btn-sm border px-3 mr-1"><i class="fas fa-undo mr-1"></i>Reset</button>
                                <button type="button" id="btnnew" class="btn btn-primary btn-sm px-4"><i class="fas fa-plus mr-1"></i>New Transfer</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="card">
                    <div class="card-body p-0 p-2">
                        <div class="scrollbar pb-3" id="style-2">
                            <table class="table table-bordered table-striped table-sm nowrap w-100" id="tbltransfer">
                                <thead>
                                    <tr>
                                        <th>Transfer No</th>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>From / To</th>
                                        <th>Vehicle</th>
                                        <th class="text-right">Qty</th>
                                        <th>Status</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
		</main>
		<?php include "include/footerbar.php"; ?>
    </div>
</div>

<!-- New transfer modal -->
<div class="modal fade" id="newmodal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-exchange-alt mr-2 text-primary"></i>New Stock Transfer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="col-md-3 mb-2">
                        <label class="small font-weight-bold">From* <span class="text-muted font-weight-normal">(showroom or warehouse)</span></label>
                        <select id="n_from" class="form-control form-control-sm"></select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="small font-weight-bold">To* <span class="text-muted font-weight-normal">(showroom or warehouse)</span></label>
                        <select id="n_to" class="form-control form-control-sm"></select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="small font-weight-bold">Date*</label>
                        <input type="date" id="n_date" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="small font-weight-bold">Vehicle No*</label>
                        <input type="text" id="n_vehicle" class="form-control form-control-sm" placeholder="e.g. WP CAB-4521">
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="small font-weight-bold">Driver*</label>
                        <input type="text" id="n_driver" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="form-row">
                    <div class="col-md-3 mb-2">
                        <label class="small font-weight-bold">Driver Contact</label>
                        <input type="text" id="n_contact" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-9 mb-2">
                        <label class="small font-weight-bold">Remark</label>
                        <input type="text" id="n_remark" class="form-control form-control-sm">
                    </div>
                </div>

                <div id="n_fifobanner" class="alert alert-warning py-2 small mt-2 mb-0 d-none">
                    <i class="fas fa-unlock-alt mr-1"></i>FIFO ignored, approved by <b id="n_fifoby"></b>.
                    <a href="#" id="n_fifocancel" class="ml-2">Cancel</a>
                </div>

                <div class="border rounded p-3 mt-2">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label class="small font-weight-bold">Product*</label>
                            <select id="n_product" class="form-control form-control-sm"></select>
                            <div class="small text-muted mt-2" id="n_avail"></div>
                            <button type="button" id="btnadditem" class="btn btn-success btn-sm mt-3 px-3"><i class="fas fa-plus mr-1"></i>Add to transfer</button>
                        </div>
                        <div class="col-md-8 mb-2">
                            <div class="d-flex justify-content-between">
                                <label class="small font-weight-bold" id="n_serlabel">Serial numbers*</label>
                                <a href="#" id="n_selall" class="small">Select all</a>
                            </div>
                            <div class="st-picklist" id="n_serials"></div>
                        </div>
                    </div>
                    <div class="table-responsive mt-2">
                        <table class="table table-bordered table-sm mb-0">
                            <thead class="bg-light">
                                <tr><th>Product</th><th class="text-right" style="width:70px">Qty</th><th>Serial numbers</th><th style="width:50px"></th></tr>
                            </thead>
                            <tbody id="n_items"></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="mr-auto small text-muted"><i class="fas fa-info-circle mr-1"></i>A transfer note is created automatically when the transfer is saved.</div>
                <button type="button" class="btn btn-light btn-sm border px-3" data-dismiss="modal">Cancel</button>
                <button type="button" id="btnsave" class="btn btn-primary btn-sm px-4"><i class="far fa-save mr-1"></i>Save Transfer</button>
            </div>
        </div>
    </div>
</div>

<!-- Tracking modal -->
<div class="modal fade" id="trackmodal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-route mr-2 text-primary"></i><span id="trackTitle"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body" id="trackbody"></div>
            <div class="modal-footer">
                <button type="button" id="btntracknote" class="btn btn-light btn-sm border px-3 mr-auto"><i class="fas fa-print mr-1"></i>Transfer Note</button>
                <button type="button" class="btn btn-primary btn-sm px-4" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Transfer note modal -->
<div class="modal fade" id="notemodal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-file-alt mr-2 text-primary"></i>Transfer Note</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body" id="notebody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm border px-3" data-dismiss="modal">Close</button>
                <button type="button" id="btnprintnote" class="btn btn-primary btn-sm px-4"><i class="fas fa-print mr-1"></i>Print</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="fifomodal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle mr-2 text-warning"></i>Older stock must go first (FIFO)</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body" id="fifobody"></div>
            <div class="modal-footer">
                <button type="button" id="btnfifoignore" class="btn btn-outline-danger btn-sm px-3 mr-auto"><i class="fas fa-unlock-alt mr-1"></i>Ignore FIFO</button>
                <button type="button" class="btn btn-primary btn-sm px-4" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="fifoauthmodal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user-shield mr-2 text-danger"></i>Approve ignoring FIFO</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted">A user with FIFO approval permission must enter their username and password.</p>
                <div class="form-group mb-2">
                    <label class="small font-weight-bold">Username*</label>
                    <input type="text" id="fa_user" class="form-control form-control-sm" autocomplete="off">
                </div>
                <div class="form-group mb-2">
                    <label class="small font-weight-bold">Password*</label>
                    <input type="password" id="fa_pass" class="form-control form-control-sm" autocomplete="new-password">
                </div>
                <div class="form-group mb-0">
                    <label class="small font-weight-bold">Reason*</label>
                    <input type="text" id="fa_reason" class="form-control form-control-sm" maxlength="255">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm border px-3" data-dismiss="modal">Cancel</button>
                <button type="button" id="btnfifoapprove" class="btn btn-danger btn-sm px-4"><i class="fas fa-check mr-1"></i>Approve</button>
            </div>
        </div>
    </div>
</div>
<?php include "include/footerscripts.php"; ?>
<script>
    $(document).ready(function() {
        var STEPS = [
            { key: 1, short: 'Created',        card: 'Created',    label: 'Transfer Created',         icon: 'fa-file-alt',        color: '#6c757d', by: 'from' },
            { key: 2, short: 'Loaded',         card: 'Loaded',     label: 'Loaded to Lorry',          icon: 'fa-dolly',           color: '#fd7e14', by: 'from', action: 'Mark as Loaded',     effect: 'Goods are loaded onto the lorry at the sending location.' },
            { key: 3, short: 'Dispatched',     card: 'In Transit', label: 'Dispatched from Location', icon: 'fa-truck-moving',    color: '#007bff', by: 'from', action: 'Approve & Dispatch', effect: 'The sending location approves the transfer and the lorry leaves. Stock is reduced at the sending location and serial numbers (if any) move to In Transit.' },
            { key: 4, short: 'Lorry Arrived',  card: 'Arrived',    label: 'Lorry Arrived',            icon: 'fa-map-marker-alt',  color: '#17a2b8', by: 'to',   action: 'Mark Lorry Arrived', effect: 'The receiving location confirms the lorry has arrived.' },
            { key: 5, short: 'Unloaded',       card: 'Unloaded',   label: 'Unloaded',                 icon: 'fa-dolly-flatbed',   color: '#6f42c1', by: 'to',   action: 'Mark as Unloaded',   effect: 'Goods are unloaded and checked at the receiving location.' },
            { key: 6, short: 'Added to Stock', card: 'Completed',  label: 'Added to Stock',           icon: 'fa-check-circle',    color: '#28a745', by: 'to',   action: 'Add to Stock',       effect: 'A new stock record is created for the receiving location and any serial numbers now belong to it.' }
        ];

        $('#fifomodal, #fifoauthmodal').on('hidden.bs.modal', function() {
            if ($('#newmodal').hasClass('show')) { $('body').addClass('modal-open'); }
        });

        var BRANCHES = [];
        var MYBRANCH = 0;
        var transfers = [];
        var table = null;
        var draft = [];
        var curid = 0;
        var curnote = null;
        var fifoToken = '';
        var lastPick = [];

        $.each(STEPS, function(i, s) { $('#f_status').append('<option value="' + s.key + '">' + s.short + '</option>'); });

        table = $('#tbltransfer').DataTable({
            "destroy": true,
            data: [],
            dom: "<'row'<'col-sm-5'B><'col-sm-2'l><'col-sm-5'f>>" + "<'row'<'col-sm-12'tr>>" + "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            responsive: true,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, 'All'],
            ],
            "buttons": [
                { extend: 'csv', className: 'btn btn-success btn-sm', title: 'Stock Transfers', text: '<i class="fas fa-file-csv mr-2"></i> CSV', },
                { extend: 'pdf', className: 'btn btn-danger btn-sm', title: 'Stock Transfers', orientation: 'landscape', text: '<i class="fas fa-file-pdf mr-2"></i> PDF', },
                { 
                    extend: 'print', 
                    title: 'Stock Transfers',
                    className: 'btn btn-primary btn-sm', 
                    text: '<i class="fas fa-print mr-2"></i> Print',
                    customize: function ( win ) {
                        $(win.document.body).find( 'table' )
                            .addClass( 'compact' )
                            .css( 'font-size', 'inherit' );
                    }, 
                },
            ],
            "order": [[ 0, "desc" ]],
            "columns": [
                {
                    "data": "no",
                    "render": function(d, t, r) {
                        return t === 'display' ? '<a href="#" class="btntrack font-weight-bold" data-id="' + r.id + '">' + esc(d) + '</a>' : d;
                    }
                },
                { "data": "date" },
                {
                    "data": "type",
                    "render": function(d, t, r) {
                        return t === 'display' ? typeTag(r.from_type, r.to_type) : tname(r.from_type) + ' to ' + tname(r.to_type);
                    }
                },
                {
                    "data": null,
                    "orderable": false,
                    "render": function(d, t, r) {
                        if (t !== 'display') { return r.from_name + ' to ' + r.to_name; }
                        return '<span class="font-weight-bold">' + esc(r.from_name) + '</span><i class="fas fa-long-arrow-alt-right mx-2 text-muted"></i><span class="font-weight-bold">' + esc(r.to_name) + '</span>';
                    }
                },
                {
                    "data": null,
                    "orderable": false,
                    "render": function(d, t, r) {
                        if (t !== 'display') { return r.vehicle + ' / ' + r.driver; }
                        return '<div class="font-weight-bold"><i class="fas fa-truck mr-1 text-muted"></i>' + esc(r.vehicle) + '</div><small class="text-muted">' + esc(r.driver) + '</small>';
                    }
                },
                { "data": "qty", "className": 'text-right', "orderable": false },
                {
                    "data": "status",
                    "render": function(d, t) {
                        return t === 'display' ? statusBadge(d) + mini(d) : STEPS[d - 1].short;
                    }
                },
                {
                    "data": null,
                    "className": 'text-right',
                    "orderable": false,
                    "render": function(d, t, r) {
                        var b = '<button class="btn btn-primary btn-sm btntrack mr-1" data-id="' + r.id + '" data-toggle="tooltip" title="Track"><i class="fas fa-route"></i></button>';
                        b += '<button class="btn btn-light btn-sm border btnnote mr-1" data-id="' + r.id + '" data-toggle="tooltip" title="Transfer note"><i class="fas fa-print"></i></button>';
                        if (r.status < 6) {
                            var n = STEPS[r.status];
                            if (r.can_act) {
                                b += '<button class="btn btn-sm btnnext text-white" style="background:' + n.color + '" data-id="' + r.id + '"><i class="fas ' + n.icon + ' mr-1"></i>' + n.action + '</button>';
                            } else if (r.no_perm) {
                                b += '<span class="text-muted small"><i class="fas fa-lock mr-1"></i>No permission to dispatch</span>';
                            } else {
                                b += '<span class="text-muted small"><i class="far fa-clock mr-1"></i>Waiting for <b>' + esc(r.wait_name) + '</b></span>';
                            }
                        } else {
                            b += '<span class="text-success small font-weight-bold"><i class="fas fa-check mr-1"></i>Completed</span>';
                        }
                        return b;
                    }
                }
            ],
            drawCallback: function(settings) {
                $('[data-toggle="tooltip"]').tooltip();
            }
        });

        function prodTemplate(item){
            if(!item.id){ return item.text; }          // placeholder / "searching…"
            var low = item.free < 3;
            return $('<div class="st-prod' + (low ? ' st-low' : '') + '"><span>' + esc(item.text) +
                    (item.model ? '<small class="d-block">Model: ' + esc(item.model) + '</small>' : '') +
                    (item.tracked ? '' : '<span class="st-noser">no serial</span>') + '</span>' +
                    '<span class="st-qty">' + (low ? 'Low · ' : '') + fq(item.free) + ' available</span></div>');
        }
        function prodSelection(item){
            return item.id ? item.text + ' (' + fq(item.free) + ')' : item.text;
        }

        $('#n_product').select2({
            dropdownParent: $('#newmodal'),          // required inside a modal
            width: '100%',
            placeholder: 'Type to search product',
            ajax: {
                url: '<?php echo base_url() ?>Stocktransfer/Getproducts',
                type: 'POST',
                dataType: 'json',
                delay: 250,
                data: function(p){ return { from: $('#n_from').val(), term: p.term || '' }; },
                processResults: function(rows){
                    return { results: $.map(rows, function(r){
                        return { id: r.id, text: r.code + ' - ' + r.name, code: r.code, name: r.name, model: r.model_no || '',
                            free: parseFloat(r.free) || 0, tracked: parseInt(r.tracked, 10) === 1 };
                    })};
                }
            },
            templateResult: prodTemplate,
            templateSelection: prodSelection
        });

        /* ============ events ============ */
        $('#tbltransfer tbody').on('click', '.btntrack', function(e) { e.preventDefault(); $('[data-toggle="tooltip"]').tooltip('hide'); opentrack($(this).attr('data-id')); });
        $('#tbltransfer tbody').on('click', '.btnnote', function() { $('[data-toggle="tooltip"]').tooltip('hide'); opennote($(this).attr('data-id')); });
        $('#tbltransfer tbody').on('click', '.btnnext', function() { advance($(this).attr('data-id')); });
        $('#trackbody').on('click', '.btnnext', function() { advance($(this).attr('data-id')); });

        $('#summaryrow').on('click', '.st-stat', function() {
            var k = String($(this).attr('data-status'));
            $('#f_status').val(k === '' || String($('#f_status').val()) === k ? '' : k);
            refresh();
        });
        $('#f_type, #f_status').on('change', refresh);
        $('#btnreset').on('click', function() { $('#f_type, #f_status').val(''); refresh(); });

        $('#btnnew').on('click', function() { resetNew(); $('#newmodal').modal('show'); });
        $('#n_from').on('change', function() { draft = []; drawDraft(); loadProducts(); });
        $('#n_product').on('change', showSerials);
        $('#n_selall').on('click', function(e) { e.preventDefault(); $('#n_serials input[type=checkbox]').prop('checked', true); });
        $('#n_serials').on('change', 'input[type=checkbox]', function() { fifoEnforce(); });

        $('#btnadditem').on('click', function() {
            var pid = parseInt($('#n_product').val(), 10), picked = [];
            if (!pid) { notify('Select a product first.', 'warn'); return; }
            var d = $('#n_product').select2('data')[0];

            /* ---- product without serial numbers: quantity ---- */
            if (!d.tracked) {
                var q = parseFloat($('#n_qty').val());
                var rem = plainRemaining(d);
                if (!(q > 0)) { notify('Enter the quantity to transfer.', 'warn'); return; }
                q = Math.round(q * 1000) / 1000;
                if (q > rem + 0.0005) { notify('Only ' + fq(rem) + ' available.', 'warn'); return; }
                var hit = false;
                $.each(draft, function(i, it) {
                    if (it.pid === pid) { it.qty = Math.round((it.qty + q) * 1000) / 1000; hit = true; }
                });
                if (!hit) { draft.push({ pid: pid, code: d.code, name: d.name, tracked: false, serials: [], qty: q, ignored: false }); }
                drawDraft();
                showSerials();
                return;
            }

            /* ---- product with serial numbers ---- */
            if (!fifoEnforce()) { return; }
            $('#n_serials input:checked').each(function() { picked.push({ id: parseInt($(this).val(), 10), no: $(this).attr('data-no') }); });
            if (!picked.length) { notify('Tick at least one serial number.', 'warn'); return; }
            var viol = fifoToken ? fifoViolates() : false;   // added while FIFO is ignored
            var found = false;
            $.each(draft, function(i, it) {
                if (it.pid === pid) { it.serials = it.serials.concat(picked); it.qty = it.serials.length; it.ignored = it.ignored || viol; found = true; }
            });
            if(!found){
                draft.push({ pid: pid, code: d.code, name: d.name, tracked: true, serials: picked, qty: picked.length, ignored: viol });
            }
            drawDraft();
            showSerials();
        });
        $('#n_items').on('click', '.btnremove', function() {
            draft.splice(parseInt($(this).attr('data-index'), 10), 1);
            drawDraft();
            showSerials();
        });

        $('#btnsave').on('click', function() {
            var from = parseInt($('#n_from').val(), 10), to = parseInt($('#n_to').val(), 10);
            if (!from || !to) { notify('Select the from and to locations.', 'warn'); return; }
            if (from === to) { notify('From and To locations must be different.', 'warn'); return; }
            if (!$('#n_date').val() || !$.trim($('#n_vehicle').val()) || !$.trim($('#n_driver').val())) { notify('Enter the date, vehicle number and driver.', 'warn'); return; }
            if (!draft.length) { notify('Add at least one item to the transfer.', 'warn'); return; }

            var items = $.map(draft, function(it) {
                return { pid: it.pid, ignored: it.ignored ? 1 : 0, qty: it.qty, serials: $.map(it.serials, function(s) { return s.id; }) };
            });
            $('#btnsave').prop('disabled', true);
            api('Stocktransferinsert', {
                from: from, to: to, date: $('#n_date').val(),
                vehicle: $.trim($('#n_vehicle').val()), driver: $.trim($('#n_driver').val()),
                contact: $.trim($('#n_contact').val()), remark: $.trim($('#n_remark').val()),
                items: JSON.stringify(items),
                fifotoken: fifoToken
            }, function(res) {
                $('#btnsave').prop('disabled', false);
                if (!res.ok) {
                    if (res.msg && res.msg.indexOf('FIFO approval') === 0) { clearFifo(); }
                    notify(res.msg, 'err'); return;
                }
                clearFifo();
                draft = [];
                loadList();
                $('#newmodal').one('hidden.bs.modal', function() {
                    notify(res.no + ' saved. Transfer note created.', 'ok');
                    opennote(res.id);
                }).modal('hide');
            });
        });

        $('#btntracknote').on('click', function() {
            var id = curid;
            $('#trackmodal').one('hidden.bs.modal', function() { opennote(id); }).modal('hide');
        });

        $('#btnprintnote').on('click', function() {
            var t = curnote;
            if (!t) { return; }
            var w = window.open('', '_blank', 'width=900,height=800');
            if (!w) { notify('Allow pop-ups to print the transfer note.', 'warn'); return; }
            w.document.write('<!DOCTYPE html><html><head><meta charset="utf-8"><title>' + esc(t.note_no) + '</title><style>body{margin:24px}' + $('#notecss').html() + '</style></head><body>' + noteHtml(t) + '</body></html>');
            w.document.close();
            w.focus();
            setTimeout(function() { w.print(); }, 300);
        });

        $('#btnfifoignore').on('click', function() {
            $('#fifomodal').one('hidden.bs.modal', function() {
                $('#fa_user, #fa_pass, #fa_reason').val('');
                $('#fifoauthmodal').modal('show');
            }).modal('hide');
        });

        $('#btnfifoapprove').on('click', function() {
            var u = $.trim($('#fa_user').val()), p = $('#fa_pass').val(), r = $.trim($('#fa_reason').val());
            if (!u || !p || !r) { notify('Enter the username, password and reason.', 'warn'); return; }
            $('#btnfifoapprove').prop('disabled', true);
            api('Fifoignoreverify', { username: u, password: p, reason: r }, function(res) {
                $('#btnfifoapprove').prop('disabled', false);
                $('#fa_pass').val('');
                if (!res.ok) { notify(res.msg, 'err'); return; }
                fifoToken = res.token;
                $('#n_fifoby').text(res.approver);
                $('#n_fifobanner').removeClass('d-none');
                $('#fifoauthmodal').modal('hide');
                // restore what the user originally picked
                $('#n_serials input[type=checkbox]').each(function() {
                    this.checked = $.inArray(parseInt($(this).val(), 10), lastPick) !== -1;
                });
                notify('FIFO ignored. Approved by ' + res.approver + '.', 'ok');
            });
        });

        $('#n_fifocancel').on('click', function(e) {
            e.preventDefault();
            var n = $.grep(draft, function(it) { return it.ignored; }).length;
            if (n && !confirm(n + ' product(s) were added with FIFO ignored. Cancelling the approval will remove them from the transfer. Continue?')) { return; }
            draft = $.grep(draft, function(it) { return !it.ignored; });
            clearFifo();
            drawDraft();
            showSerials();
        });

        /* ============ helpers ============ */
        function esc(s) { return $('<div>').text(s === null || s === undefined ? '' : s).html(); }
        function today() { var d = new Date(); function p(n) { return n < 10 ? '0' + n : n; } return d.getFullYear() + '-' + p(d.getMonth() + 1) + '-' + p(d.getDate()); }
        function find(id) { for (var i = 0; i < transfers.length; i++) { if (parseInt(transfers[i].id, 10) === parseInt(id, 10)) { return transfers[i]; } } return null; }
        function tname(t) { return t === 1 ? 'Showroom' : 'Warehouse'; }
        function num(v) { var n = parseFloat(v); return isNaN(n) ? 0 : n; }
        function fq(v) { return String(Math.round(num(v) * 1000) / 1000); }   // 5 -> "5", 2.5 -> "2.5"

        /* quantity already added to the draft for a product */
        function draftedQty(pid) {
            var q = 0;
            $.each(draft, function(i, it) { if (it.pid === pid) { q += num(it.qty); } });
            return q;
        }
        function plainRemaining(d) { return Math.max(0, num(d.free) - draftedQty(parseInt(d.id, 10))); }

        function api(method, data, cb) {
            $.ajax({
                type: "POST",
                data: data || {},
                url: '<?php echo base_url() ?>Stocktransfer/' + method,
                success: function(result) { cb(JSON.parse(result)); },
                error: function() { notify('Server error. Please try again.', 'err'); }
            });
        }
        function typeTag(ft, tt) {
            ft = parseInt(ft, 10); tt = parseInt(tt, 10);
            function one(t) { var c = t === 1 ? '#6610f2' : '#795548'; return '<span style="color:' + c + '"><i class="fas ' + (t === 1 ? 'fa-store' : 'fa-warehouse') + ' mr-1"></i>' + tname(t) + '</span>'; }
            if (tt === undefined || isNaN(tt)) { return '<span class="st-type">' + one(ft) + '</span>'; }
            return '<span class="st-type">' + one(ft) + '<i class="fas fa-long-arrow-alt-right mx-1 text-muted"></i>' + one(tt) + '</span>';
        }
        function statusBadge(n) {
            var s = STEPS[n - 1];
            return '<span class="st-badge" style="background:' + s.color + '"><i class="fas ' + s.icon + ' mr-1"></i>' + s.short + '</span>';
        }
        function mini(n) {
            var c = STEPS[n - 1].color, h = '<div class="st-mini">';
            for (var i = 1; i <= 6; i++) { h += '<span' + (i <= n ? ' style="background:' + c + '"' : '') + '></span>'; }
            return h + '</div>';
        }
        function notify(msg, kind) {
            var icon = kind === 'err' ? 'fa-times-circle text-danger' : (kind === 'warn' ? 'fa-exclamation-triangle text-warning' : 'fa-check-circle text-success');
            var $n = $('<div class="st-toast ' + (kind || '') + '"><i class="fas ' + icon + ' mr-2"></i>' + esc(msg) + '</div>').appendTo('body');
            setTimeout(function() { $n.addClass('show'); }, 10);
            setTimeout(function() { $n.removeClass('show'); setTimeout(function() { $n.remove(); }, 300); }, 3200);
        }
        function logfor(t, key) { for (var i = 0; i < t.log.length; i++) { if (parseInt(t.log[i].step, 10) === key) { return t.log[i]; } } return null; }

        function actorName(t, step) { var l = logfor(t, step); return l ? l.user : ''; }
        function productCount(t) { return t.items ? t.items.length : 0; }

        function summaryBar(t) {
            var cr = actorName(t, 1), rc = actorName(t, 6);
            return '<div class="row mb-3">' +
                '<div class="col-6 col-md-3 mb-2"><div class="border rounded p-2 h-100"><small class="text-muted d-block">Products</small><b>' + productCount(t) + '</b></div></div>' +
                '<div class="col-6 col-md-3 mb-2"><div class="border rounded p-2 h-100"><small class="text-muted d-block">Total Qty</small><b>' + fq(t.qty) + '</b></div></div>' +
                '<div class="col-6 col-md-3 mb-2"><div class="border rounded p-2 h-100"><small class="text-muted d-block">Created by (' + esc(t.from_name) + ')</small><b>' + (cr ? esc(cr) : '-') + '</b></div></div>' +
                '<div class="col-6 col-md-3 mb-2"><div class="border rounded p-2 h-100"><small class="text-muted d-block">Received by (' + esc(t.to_name) + ')</small><b>' + (rc ? esc(rc) : '<span class="text-muted">Pending</span>') + '</b></div></div>' +
                '</div>';
        }

        function clearFifo() { fifoToken = ''; lastPick = []; $('#n_fifobanner').addClass('d-none'); }

        function fifoViolates() {
            var $all = $('#n_serials input[type=checkbox]'), maxRank = -1, bad = false;
            $all.filter(':checked').each(function() { maxRank = Math.max(maxRank, parseInt($(this).attr('data-rank'), 10)); });
            if (maxRank < 0) { return false; }
            $all.each(function() {
                if (!this.checked && parseInt($(this).attr('data-rank'), 10) < maxRank) { bad = true; }
            });
            return bad;
        }

        /* ============ summary cards ============ */
        function card(label, num, color, icon, key) {
            var active = (key !== '' && String($('#f_status').val()) === String(key)) ? ' active' : '';
            return '<div class="col-6 col-md-4 col-xl mb-3"><div class="card st-stat' + active + '" data-status="' + key + '" style="background:linear-gradient(135deg,' + color + ',' + color + 'bb)">' +
                   '<div class="card-body py-3"><div class="num">' + num + '</div><div class="lbl">' + label + '</div><i class="fas ' + icon + ' ico"></i></div></div></div>';
        }
        function renderSummary() {
            var counts = { 1: 0, 2: 0, 3: 0, 4: 0, 5: 0, 6: 0 };
            $.each(transfers, function(i, t) { counts[t.status]++; });
            var h = card('All transfers', transfers.length, '#343a40', 'fa-list-alt', '');
            $.each(STEPS, function(i, s) { h += card(s.card, counts[s.key], s.color, s.icon, s.key); });
            $('#summaryrow').html(h);
        }

        /* ============ list table ============ */
        function filtered() {
            var ty = $('#f_type').val(), st = $('#f_status').val();
            return $.grep(transfers, function(t) { return (!ty || String(t.type) === ty) && (!st || String(t.status) === st); });
        }
        function drawTable() { table.clear().rows.add(filtered()).draw(false); }
        function refresh() { renderSummary(); drawTable(); }
        function loadList(cb) {
            $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>Stocktransfer/Getlist',
                success: function(result) {
                    var rows = JSON.parse(result);
                    $.each(rows, function(i, r) { r.id = parseInt(r.id, 10); r.status = parseInt(r.status, 10); r.type = parseInt(r.type, 10); r.qty = num(r.qty); r.from_type = parseInt(r.from_type, 10); r.to_type = parseInt(r.to_type, 10); });
                    transfers = rows; refresh(); if (cb) { cb(); }
                },
                error: function() { notify('Could not load transfers.', 'err'); }
            });
        }

        /* ============ tracking modal ============ */
        function logText(t, step) {
            var f = t.from_name, to = t.to_name, q = fq(t.qty);
            if (step === 1) { return 'Transfer created and transfer note ' + t.note_no + ' generated.'; }
            if (step === 2) { return 'Goods loaded onto lorry ' + t.vehicle + ' at ' + f + '.'; }
            if (step === 3) { return 'Approved by ' + f + '. Stock reduced by ' + q + ' and any serial numbers set to In Transit.'; }
            if (step === 4) { return 'Lorry arrived at ' + to + '.'; }
            if (step === 5) { return 'Goods unloaded and checked at ' + to + '.'; }
            return 'Added to stock at ' + to + '. Stock increased by ' + q + ' and any serial numbers now belong to ' + to + '.';
        }
        function stepper(t) {
            var h = '<div class="st-stepper">';
            $.each(STEPS, function(i, s) {
                var done = t.status >= s.key, lg = logfor(t, s.key);
                h += '<div class="st-step' + (done ? ' done' : '') + (t.status === s.key ? ' current' : '') + '">' +
                     '<div class="st-dot" style="' + (done ? 'background:' + s.color + ';border-color:' + s.color : '') + '"><i class="fas ' + s.icon + '"></i></div>' +
                     '<div class="st-lbl">' + s.label + '</div>' +
                     '<div class="st-when">' + (lg ? esc(lg.at.substr(5, 11)) : 'Pending') + '</div></div>';
            });
            return h + '</div>';
        }
        function actionPanel(t) {
            if (t.status >= 6) {
                return '<div class="alert alert-success mb-3"><i class="fas fa-check-circle mr-2"></i>This transfer is complete. The goods are now in stock at <b>' + esc(t.to_name) + '</b>.</div>';
            }
            var n = STEPS[t.status];
            var who = n.by === 'from' ? t.from_name : t.to_name;
            var btn;
            if (t.can_act) {
                btn = '<button type="button" class="btn btn-sm text-white px-4 btnnext" style="background:' + n.color + '" data-id="' + t.id + '"><i class="fas ' + n.icon + ' mr-1"></i>' + n.action + '</button>';
            } else if (t.no_perm) {
                btn = '<span class="text-muted small"><i class="fas fa-lock mr-1"></i>No permission to dispatch</span>';
            } else {
                btn = '<span class="text-muted small"><i class="far fa-clock mr-1"></i>Waiting for <b>' + esc(who) + '</b></span>';
            }
            return '<div class="st-next mb-3 d-flex justify-content-between align-items-center flex-wrap">' +
                '<div class="mr-3"><div class="font-weight-bold"><i class="fas ' + n.icon + ' mr-2" style="color:' + n.color + '"></i>Next step: ' + n.label + '</div>' +
                '<div class="small text-muted">' + n.effect + '</div>' +
                '<div class="small mt-1"><i class="fas fa-user-check mr-1 text-muted"></i>Done by: <b>' + esc(who) + '</b></div></div>' + btn + '</div>';
        }
        function serialState(t) {
            if (t.status < 3) { return { l: 'In stock at ' + t.from_name, c: '#28a745' }; }
            if (t.status < 6) { return { l: 'In transit', c: '#007bff' }; }
            return { l: 'In stock at ' + t.to_name, c: '#28a745' };
        }
        function itemsTab(t) {
            var st = serialState(t), h = '<div class="table-responsive"><table class="table table-bordered table-sm mb-0"><thead class="bg-light"><tr><th>Product</th><th class="text-right">Qty</th><th>Serial numbers</th><th>Status</th></tr></thead><tbody>';
            $.each(t.items, function(i, it) {
                var chips = '';
                $.each(it.serials, function(k, s) { chips += '<span class="st-chip">' + esc(s) + '</span>'; });
                if (!it.serials.length) { chips = '<span class="text-muted small">No serial numbers</span>'; }
                h += '<tr><td><div class="font-weight-bold">' + esc(it.name) + '</div><small class="text-muted">' + esc(it.code) + '</small></td><td class="text-right">' + fq(it.qty) + '</td><td>' + chips + '</td>' +
                     '<td><span class="st-badge" style="background:' + st.c + '">' + esc(st.l) + '</span></td></tr>';
            });
            return h + '</tbody></table></div>';
        }
        function stockTab(t) {
            var f = esc(t.from_name), to = esc(t.to_name);
            var h = '<div class="table-responsive"><table class="table table-bordered table-sm mb-2"><thead class="bg-light"><tr><th>Product</th><th class="text-right">Qty</th><th>' + f + ' (sending)</th><th>' + to + ' (receiving)</th></tr></thead><tbody>';
            $.each(t.items, function(i, it) {
                var q = fq(it.qty);
                h += '<tr><td>' + esc(it.name) + '</td><td class="text-right">' + q + '</td>' +
                     '<td>' + (t.status >= 3 ? '<span class="text-danger font-weight-bold">-' + q + '</span> deducted' : '<span class="text-muted">-' + q + ' on dispatch</span>') + '</td>' +
                     '<td>' + (t.status >= 6 ? '<span class="text-success font-weight-bold">+' + q + '</span> added to stock' : '<span class="text-muted">+' + q + ' when added to stock</span>') + '</td></tr>';
            });
            h += '</tbody></table></div>';
            h += '<div class="small text-muted"><i class="fas fa-barcode mr-1"></i>Items with serial numbers also write a serial number movement record (movement type: Transfer). Items without serial numbers are taken from the oldest stock batch first.</div>';
            return h;
        }
        function logTab(t) {
            var h = '<div class="st-flow">';
            for (var i = t.log.length - 1; i >= 0; i--) {
                var e = t.log[i], step = parseInt(e.step, 10), s = STEPS[step - 1];
                h += '<div class="it" style="--c:' + s.color + '"><div class="font-weight-bold" style="color:' + s.color + '">' + s.label + '</div>' +
                     '<div class="small">' + esc(logText(t, step)) + '</div>' +
                     '<div class="small text-muted"><i class="far fa-clock mr-1"></i>' + esc(e.at) + '<i class="fas fa-map-marker-alt ml-3 mr-1"></i>' + esc(e.branch) + '<i class="far fa-user-circle ml-3 mr-1"></i>' + esc(e.user) + '</div></div>';
            }
            return h + '</div>';
        }
        function prepare(t) {
            t.id = parseInt(t.id, 10); t.status = parseInt(t.status, 10); t.type = parseInt(t.type, 10);
            t.qty = num(t.qty); t.from_type = parseInt(t.from_type, 10); t.to_type = parseInt(t.to_type, 10);
            return t;
        }
        function renderTrack(t) {
            curid = t.id;
            $('#trackTitle').html(esc(t.no) + ' <span class="ml-2">' + statusBadge(t.status) + '</span>');
            var h = '<div class="st-route">' +
                    '<div class="pt"><small>From</small><b>' + esc(t.from_name) + '</b><div>' + typeTag(t.from_type) + '</div></div>' +
                    '<div class="mid"><i class="fas fa-truck fa-lg"></i><div class="small mt-1">' + esc(t.vehicle) + ' &middot; ' + esc(t.driver) + (t.contact ? ' &middot; ' + esc(t.contact) : '') + '</div><div class="ln"></div></div>' +
                    '<div class="pt text-right"><small>To</small><b>' + esc(t.to_name) + '</b><div>' + typeTag(t.to_type) + '</div></div></div>' +
                    summaryBar(t) + stepper(t) + actionPanel(t) +
                    '<ul class="nav nav-tabs" role="tablist">' +
                    '<li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#tabitems" role="tab">Items & serial numbers</a></li>' +
                    '<li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tabstock" role="tab">Stock impact</a></li>' +
                    '<li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tablog" role="tab">Activity log</a></li></ul>' +
                    '<div class="tab-content pt-3">' +
                    '<div class="tab-pane fade show active" id="tabitems" role="tabpanel">' + itemsTab(t) + '</div>' +
                    '<div class="tab-pane fade" id="tabstock" role="tabpanel">' + stockTab(t) + '</div>' +
                    '<div class="tab-pane fade" id="tablog" role="tabpanel">' + logTab(t) + '</div></div>';
            $('#trackbody').html(h);
        }
        function loadTransfer(id, cb) {
            api('Gettransfer', { id: id }, function(res) {
                if (!res.ok) { notify(res.msg, 'err'); return; }
                cb(prepare(res.data));
            });
        }
        function opentrack(id) { loadTransfer(id, function(t) { renderTrack(t); $('#trackmodal').modal('show'); }); }

        function advance(id) {
            var t = find(id);
            var n = t ? STEPS[t.status] : null;
            if (!n || !confirm('Confirm: ' + n.action + ' for ' + t.no + '?')) { return; }
            api('Stocktransferadvance', { id: id }, function(res) {
                if (!res.ok) { notify(res.msg, 'err'); return; }
                loadList(function() {
                    if ($('#trackmodal').hasClass('show')) { loadTransfer(id, renderTrack); }
                });
                notify(t.no + ' updated: ' + n.label, 'ok');
            });
        }

        /* ============ transfer note ============ */
        function noteHtml(t) {
            var rows = '', i = 0, total = 0;
            var cr = actorName(t, 1), rc = actorName(t, 6);
            var fromcode = t.from_code ? ' (' + esc(t.from_code) + ')' : '';
            var tocode = t.to_code ? ' (' + esc(t.to_code) + ')' : '';

            $.each(t.items, function(k, it) {
                i++; total += num(it.qty);
                rows += '<tr><td>' + i + '</td><td>' + esc(it.code) + '</td><td>' + esc(it.name) + '</td><td style="text-align:center">' + fq(it.qty) + '</td><td>' + (it.serials.length ? esc(it.serials.join(', ')) : '-') + '</td></tr>';
            });
            total = Math.round(total * 1000) / 1000;

            return '<div class="tn">' +
                '<div class="tn-head"><div><div class="tn-co">Spencersz Lanka (Pvt) Ltd</div><div>Advice of Despatch (AOD)</div></div>' +
                '<div class="tn-title">' + esc(t.note_no) + '<div style="font-size:12px;font-weight:400">Transfer: ' + esc(t.no) + '</div><div style="font-size:12px;font-weight:400">Date: ' + esc(t.date) + '</div></div></div>' +
                '<div class="tn-grid">' +
                '<div class="tn-box"><small>From (' + tname(t.from_type) + ')</small><b>' + esc(t.from_name) + fromcode + '</b></div>' +
                '<div class="tn-box"><small>To (' + tname(t.to_type) + ')</small><b>' + esc(t.to_name) + tocode + '</b></div>' +
                '<div class="tn-box"><small>Vehicle / Driver</small><b>' + esc(t.vehicle) + '</b><br>' + esc(t.driver) + (t.contact ? ' (' + esc(t.contact) + ')' : '') + '</div></div>' +
                '<div class="tn-grid">' +
                '<div class="tn-box"><small>Created by (' + esc(t.from_name) + ')</small><b>' + (cr ? esc(cr) : '-') + '</b></div>' +
                '<div class="tn-box"><small>Received by (' + esc(t.to_name) + ')</small><b>' + (rc ? esc(rc) : '-') + '</b></div>' +
                '<div class="tn-box"><small>Products / Total Qty</small><b>' + i + ' product(s) / ' + fq(total) + ' qty</b></div></div>' +
                '<table><thead><tr><th style="width:36px">#</th><th style="width:90px">Code</th><th>Product</th><th style="width:60px">Qty</th><th>Serial numbers</th></tr></thead><tbody>' + rows +
                '<tr><td colspan="3" style="text-align:right"><b>Total (' + i + ' product' + (i === 1 ? '' : 's') + ')</b></td><td style="text-align:center"><b>' + fq(total) + '</b></td><td></td></tr></tbody></table>' +
                (t.remark ? '<div style="margin-bottom:6px"><b>Remark:</b> ' + esc(t.remark) + '</div>' : '') +
                '<div style="margin-bottom:10px"><b>Prepared by:</b> ' + (cr ? esc(cr) : '-') + '</div>' +
                '<div class="tn-sign">' +
                    '<div>Approval by</div>' +
                    '<div>Driver</div>' +
                    '<div>' + (rc ? '<b>' + esc(rc) + '</b><br>' : '') + 'Received by</div>' +
                '</div></div>';
        }
        function opennote(id) {
            loadTransfer(id, function(t) {
                curnote = t;
                $('#notebody').html(noteHtml(t));
                $('#notemodal').modal('show');
            });
        }

        /* ============ new transfer ============ */
        function fillBranches() {
            var g = { 1: '', 2: '' };
            $.each(BRANCHES, function(i, b) { g[b.type] += '<option value="' + b.id + '">' + esc(b.name) + '</option>'; });
            var h = '<option value="">Select</option><optgroup label="Showrooms">' + g[1] + '</optgroup><optgroup label="Warehouses">' + g[2] + '</optgroup>';
            $('#n_from').html(h);
            $('#n_to').html(h);
            if (MYBRANCH > 0) { $('#n_from').val(MYBRANCH).prop('disabled', true); } else { $('#n_from').prop('disabled', false); }
        }
        function loadProducts(){
            var from = $('#n_from').val();
            $('#n_product').html('<option></option>').val(null).prop('disabled', !from).trigger('change');
            $('#n_serials').html('<div class="text-muted small p-2">Select a product to continue.</div>');
            $('#n_avail').text('');
        }
        function drafted(pid) {
            var used = [];
            $.each(draft, function(i, it) { if (it.pid === pid) { $.each(it.serials, function(k, s) { used.push(parseInt(s.id, 10)); }); } });
            return used;
        }
        var batchNames = {};   // rank -> label, used in the popup

        function showSerials() {
            var pid = parseInt($('#n_product').val(), 10), from = $('#n_from').val();
            var d = pid ? $('#n_product').select2('data')[0] : null;

            $('#n_selall').show();
            $('#n_serlabel').text('Serial numbers*');

            if (!pid || !from || !d) {
                $('#n_serials').html('<div class="text-muted small p-2">Select a product to continue.</div>');
                $('#n_avail').text('');
                return;
            }

            /* product without serial numbers: ask for the quantity */
            if (!d.tracked) {
                var rem = plainRemaining(d);
                $('#n_selall').hide();
                $('#n_serlabel').text('Quantity*');
                $('#n_serials').html(
                    '<div class="p-2">' +
                    '<div class="small text-muted mb-2">This product has no serial numbers. Enter the quantity to transfer. Stock is taken from the oldest batch first.</div>' +
                    '<div class="form-inline">' +
                    '<input type="number" id="n_qty" class="form-control form-control-sm mr-2" style="width:150px" min="0" max="' + rem + '" step="any" placeholder="Quantity">' +
                    '<span class="small text-muted">' + fq(rem) + ' available</span>' +
                    '</div></div>');
                $('#n_avail').text(fq(rem) + ' in stock (no serial numbers)');
                return;
            }

            /* product with serial numbers: pick the serials */
            api('Getserials', { pid: pid, from: from }, function(rows) {
                var used = drafted(pid), h = '', cnt = {}, last = null, rank = -1;
                var free = $.grep(rows, function(s) { return $.inArray(parseInt(s.id, 10), used) === -1; });
                $.each(free, function(i, s) { cnt[s.grn] = (cnt[s.grn] || 0) + 1; });
                batchNames = {};

                $.each(free, function(i, s) {
                    if (s.grn !== last) {
                        rank++; last = s.grn;
                        batchNames[rank] = (s.batchno || s.grn_no) + ' (' + s.grn_no + ', ' + s.grndate + ')';
                        h += '<div class="st-batch"><i class="fas fa-layer-group mr-1"></i>Batch ' + esc(s.batchno || s.grn_no) +
                            ' &middot; ' + esc(s.grn_no) + ' &middot; ' + esc(s.grndate) +
                            ' <span class="badge badge-secondary ml-1">' + cnt[s.grn] + '</span>' +
                            (rank === 0 ? ' <span class="badge badge-success ml-1">Oldest - use first</span>' : '') + '</div>';
                    }
                    h += '<label class="st-pick"><input type="checkbox" value="' + s.id + '" data-no="' + esc(s.no) + '" data-rank="' + rank + '"><span>' + esc(s.no) + '</span></label>';
                });
                $('#n_serials').html(free.length ? h : '<div class="text-muted small p-2">No free serial numbers for this product.</div>');
                $('#n_avail').text(free.length + ' serial number(s) available');
            });
        }

        /* FIFO (serial products): returns true when the selection is valid. Otherwise it swaps the selection for the older
        serial numbers, shows the popup and returns false. */
        function fifoEnforce() {
            if (fifoToken) { return true; }     // FIFO ignored with approval
            lastPick = [];
            $('#n_serials input:checked').each(function() { lastPick.push(parseInt($(this).val(), 10)); });
            var $all = $('#n_serials input[type=checkbox]'), maxRank = -1;
            $all.filter(':checked').each(function() { maxRank = Math.max(maxRank, parseInt($(this).attr('data-rank'), 10)); });
            if (maxRank < 0) { return true; }

            var missing = {}, total = 0;
            $all.each(function() {
                var r = parseInt($(this).attr('data-rank'), 10);
                if (!this.checked && r < maxRank) { missing[r] = (missing[r] || 0) + 1; total++; }
            });
            if (!total) { return true; }

            var list = '';
            $.each(missing, function(r, n) { list += '<li>Batch ' + esc(batchNames[r]) + ' - <b>' + n + '</b> serial number(s) still in stock</li>'; });

            $all.each(function() {
                var r = parseInt($(this).attr('data-rank'), 10);
                if (r < maxRank) { this.checked = true; }          // load the older serial numbers
                else if (r === maxRank) { this.checked = false; }  // drop the newer batch selection
            });

            $('#fifobody').html('<p>You cannot select batch <b>' + esc(batchNames[maxRank]) + '</b> because older serial numbers of this product are still in stock:</p><ul>' + list +
                                '</ul><p class="mb-0">The older serial numbers have been selected for you. Add them to the transfer first, then pick from the newer batch.</p>');
            $('#fifomodal').modal('show');
            return false;
        }
        function drawDraft() {
            var h = '', total = 0;
            if (!draft.length) {
                h = '<tr><td colspan="4" class="text-center text-muted py-3">No items added yet.</td></tr>';
            }
            $.each(draft, function(i, it) {
                var chips = '';
                total += num(it.qty);
                if (it.tracked) {
                    $.each(it.serials, function(k, s) { chips += '<span class="st-chip">' + esc(s.no) + '</span>'; });
                } else {
                    chips = '<span class="text-muted small">No serial numbers</span>';
                }
                h += '<tr><td><div class="font-weight-bold">' + esc(it.name) +
                     (it.ignored ? ' <span class="badge badge-warning ml-1"><i class="fas fa-unlock-alt mr-1"></i>FIFO ignored</span>' : '') +
                     '</div><small class="text-muted">' + esc(it.code) + '</small></td><td class="text-right">' + fq(it.qty) + '</td><td>' + chips + '</td>' +
                     '<td class="text-center"><button type="button" class="btn btn-danger btn-sm btnremove" data-index="' + i + '"><i class="fas fa-trash-alt"></i></button></td></tr>';
            });
            if (draft.length) { h += '<tr class="bg-light"><td class="text-right font-weight-bold">Total</td><td class="text-right font-weight-bold">' + fq(total) + '</td><td colspan="2"></td></tr>'; }
            $('#n_items').html(h);
        }
        function resetNew() {
            draft = [];
            fillBranches();
            $('#n_date').val(today());
            $('#n_vehicle, #n_driver, #n_contact, #n_remark').val('');
            loadProducts();
            drawDraft();
        }

        /* ============ start ============ */
        $.ajax({
            type: "POST",
            url: '<?php echo base_url() ?>Stocktransfer/Getbootdata',
            success: function(result) {
                var obj = JSON.parse(result);
                BRANCHES = obj.branches;
                MYBRANCH = parseInt(obj.mybranch, 10) || 0;
                loadList();
            },
            error: function() { notify('Could not load locations.', 'err'); }
        });
    });
</script>
<?php include "include/footer.php"; ?>