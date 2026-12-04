<?php
class PorderPrintinfo extends CI_Model{

    /* =====================================================================
       Pre-printed continuous stationery (LQ-310)
       Sheet = 9.5in x 11in = 24.13cm x 27.94cm = 684 x 792 pt
       Field positions are in ARTWORK PIXELS (artwork = 1382 x 1600 px), measured
       from the top-left corner of the sheet. The items-grid COLUMNS are set in cm
       ($colX0 / $colW below, taken from the pen measurements on the real form).
       Only DATA is printed - the form design is already on the paper.

       PRINT SETTINGS (important): paper size 9.5 x 11 in, margins None,
       scale 100% ("Actual size", NOT "Fit to printable area"), Pages = All.

       CALIBRATION (use when the printer shrinks / moves the page):
         ?ruler=1   cm ruler on the top and left edge. Measure it with a real ruler.
                    10cm must be 10cm. If 10cm prints as 8.7cm  ->  sx = 10 / 8.7 = 1.15
         ?guide=1   red outline round every field
         ?sx=1.15   horizontal enlargement   (same as $kx)
         ?sy=1.20   vertical enlargement     (same as $ky)
         ?dx=-4     move left 4mm   (+ right)   (same as $shiftX)
         ?dy=-6     move up 6mm     (+ down)    (same as $shiftY)
       When the numbers are right, write them into $kx $ky $shiftX $shiftY below.
       ===================================================================== */
    private $paperW = 684;     // 9.5in in pt
    private $paperH = 792;     // 11in in pt
    private $artW   = 1382;    // artwork width in px

    // calibration (physical paper units)
    private $kx     = 1.0;     // >1 enlarges the PDF to cancel a printer that shrinks the page
    private $ky     = 1.0;
    private $shiftX = 0;       // mm, + moves right
    private $shiftY = 0;       // mm, + moves down
    private $guide  = false;   // true = red outline around every field (or add ?guide=1)
    private $ruler  = false;   // true = cm ruler on the top / left edge (or add ?ruler=1)

    private $fontSize   = 9;    // pt
    private $lineHeight = 10.5; // pt

    // items grid columns (cm): x of the first column line from the left edge of the sheet, then the width of each column
    // order: Seq. No | Stock Code | Description | Qty | Unit | Unit Price | Value
    private $colX0  = 1.75;
    private $colW   = array(2.3, 3.2, 6.5, 1.9, 1.9, 2.6, 2.3);
    private $colPad = 0.12;     // cm of space kept inside every column

    // items grid rows (body of the form: y 535 - 1416 px)
    private $rowsPerPage = 18;
    private $rowTop      = 545;   // first row y
    private $rowH        = 44;    // row height (2 text lines fit)
    private $totalY      = 1372;  // total / "continued" line, below the last row

    /* ------------------------------------------------------------------
     * PO on pre-printed continuous stationery (data only)
     * ------------------------------------------------------------------ */
    public function Printinvoice($x){
        $this->lq_flags();
        $recordID = (int)$x;

        $respond = $this->db->query(
            "SELECT `tbl_porder`.*, `tbl_supplier`.`suppliername`, `tbl_supplier`.`address_line1`,
                    `tbl_supplier`.`address_line2`, `tbl_supplier`.`city`, `tbl_supplier`.`telephone_no`
             FROM `tbl_porder`
             LEFT JOIN `tbl_supplier` ON `tbl_supplier`.`idtbl_supplier` = `tbl_porder`.`tbl_supplier_idtbl_supplier`
             WHERE `tbl_porder`.`idtbl_porder` = ? AND `tbl_porder`.`status` IN (1,2)",
            array($recordID)
        );

        if ($respond->num_rows() == 0) {
            show_404();
            return;
        }

        $po = $respond->row(0);

        $this->db->select('tbl_company.company AS companyname, tbl_company.address1 AS companyaddress, tbl_company.mobile AS companymobile,
                           tbl_company.phone AS companyphone, tbl_company.email AS companyemail,
                           tbl_company_branch.branch AS branchname,
                           tbl_company_branch.address1 AS branchaddress1, tbl_company_branch.address2 AS branchaddress2,
                           tbl_company_branch.mobile AS branchmobile, tbl_company_branch.phone AS branchphone');
        $this->db->from('tbl_porder');
        $this->db->join('tbl_company', 'tbl_company.idtbl_company = tbl_porder.tbl_company_idtbl_company', 'left');
        $this->db->join('tbl_company_branch', 'tbl_company_branch.idtbl_company_branch = tbl_porder.tbl_company_branch_idtbl_company_branch', 'left');
        $this->db->where('tbl_porder.idtbl_porder', $recordID);
        $companydetails = $this->db->get();
        $co = $companydetails->row();

        $net = (float)$po->nettotal;

        $respond2 = $this->db->query(
            "SELECT `tbl_porder_detail`.`qty`, `tbl_porder_detail`.`unitprice`, `tbl_porder_detail`.`netprice`,
                    `tbl_porder_detail`.`comment`,
                    `tbl_product`.`product_code`, `tbl_product`.`product_name`,
                    COALESCE(NULLIF(`tbl_unit`.`unit_short`, ''), `tbl_unit`.`unit`) AS `measure_type`
             FROM `tbl_porder_detail`
             LEFT JOIN `tbl_product` ON `tbl_product`.`idtbl_product` = `tbl_porder_detail`.`tbl_product_idtbl_product`
             LEFT JOIN `tbl_unit` ON `tbl_unit`.`idtbl_unit` = `tbl_product`.`tbl_unit_idtbl_unit`
             WHERE `tbl_porder_detail`.`status` = 1
             AND `tbl_porder_detail`.`tbl_porder_idtbl_porder` = ?
             ORDER BY `tbl_porder_detail`.`idtbl_porder_detail` ASC",
            array($recordID)
        );

        $remark     = trim((string)$po->remark);
        $supplierId = (int)$po->tbl_supplier_idtbl_supplier;

        // ---- "To Messers" : supplier (supplier 65 = one-time supplier, name is typed in the remark)
        $toLines = array($po->suppliername);
        if ($supplierId == 65 && $remark !== '') {
            $toLines[] = $remark;
        }
        $toLines[] = $po->address_line1;
        $toLines[] = $po->address_line2;
        $toLines[] = $po->city;
        if (strlen((string)$po->telephone_no) >= 9) {
            $toLines[] = 'Tel: ' . $po->telephone_no;
        }

        // ---- "Delivery" : receiving branch (falls back to the company address)
        $brTel = trim($co->branchmobile . ' / ' . $co->branchphone, ' /');
        $coTel = trim($co->companymobile . ' / ' . $co->companyphone, ' /');

        $delLines = array($co->branchname);
        $brAddr = array(trim((string)$co->branchaddress1), trim((string)$co->branchaddress2));
        if ($brAddr[0] === '' && $brAddr[1] === '') {
            $delLines[] = $co->companyaddress;
        } else {
            $delLines[] = $brAddr[0];
            $delLines[] = $brAddr[1];
        }
        $delTel = ($brTel !== '') ? $brTel : $coTel;
        if ($delTel !== '') {
            $delLines[] = 'Tel: ' . $delTel;
        }

        // ---- optional fields (left blank for hand writing if the column does not exist)
        $onOrBefore   = $this->lq_pick($po, array('deliverydate', 'delivery_date', 'requireddate', 'required_date', 'duedate', 'due_date'));
        $creditPeriod = $this->lq_pick($po, array('creditperiod', 'credit_period', 'creditdays', 'credit_days'));

        $pages = array_chunk($respond2->result(), $this->rowsPerPage);
        if (empty($pages)) {
            $pages = array(array());
        }
        $totalPages = count($pages);
        $body = '';

        foreach ($pages as $index => $lines) {
            $isLast = ($index == $totalPages - 1);

            $p = '';
            if ($this->ruler && $index == 0) { $p .= $this->lq_ruler(); }

            // ---------- header boxes (single-line boxes are centred vertically) ----------
            $p .= $this->at(1082, 103, 196, 42, $this->lq_e($po->porder_no), 'left', false, true);   // No.
            $p .= $this->at(1082, 155, 196, 41, $this->lq_e($po->orderdate), 'left', false, true);   // Date
            $p .= $this->at(115, 245, 380, 118, $this->lq_lines($delLines, true));                   // Delivery
            $p .= $this->at(910, 245, 369, 118, $this->lq_lines($toLines, true));                    // To Messers
            $p .= $this->at(275, 369, 229, 46, $this->lq_e($onOrBefore), 'left', false, true);       // ON or BEFORE
            $p .= $this->at(1071, 369, 223, 46, $this->lq_e($creditPeriod), 'left', false, true);    // Credit Period

            // ---------- items grid ----------
            $n = $index * $this->rowsPerPage;
            foreach ($lines as $i => $r) {
                $n++;
                $y = $this->rowTop + $i * $this->rowH;

                $desc = (string)$r->product_name;
                if (trim((string)$r->comment) !== '') {
                    $desc .= ' - ' . $r->comment;
                }

                $p .= $this->cell(0, $y, $n, 'center');                                          // Seq. No.
                $p .= $this->cell(1, $y, $this->lq_e($r->product_code));                         // Stock Code
                $p .= $this->cell(2, $y, $this->lq_e($desc));                                    // Description
                $p .= $this->cell(3, $y, $this->lq_e($r->qty), 'center');                        // Qty
                $p .= $this->cell(4, $y, $this->lq_e($r->measure_type), 'center');               // Unit
                $p .= $this->cell(5, $y, number_format((float)$r->unitprice, 2), 'right');       // Unit Price
                $p .= $this->cell(6, $y, number_format((float)$r->netprice, 2), 'right');        // Value
            }

            // ---------- total / continued ----------
            if ($isLast) {
                $p .= $this->cell(5, $this->totalY, 'TOTAL', 'right', true, 28);
                $p .= $this->cell(6, $this->totalY, number_format($net, 2), 'right', true, 28);
            } else {
                $p .= $this->cell(2, $this->totalY, 'Continued on next page...', 'right', true, 28, 6);
            }

            // ---------- bottom-left (free area left of the Director box) ----------
            if ($isLast && $supplierId != 65 && $remark !== '') {
                $p .= $this->at(105, 1432, 790, 44, 'Remark : ' . $this->lq_e($remark));
            }
            if ($totalPages > 1) {
                $p .= $this->at(105, 1546, 300, 22, 'Page ' . ($index + 1) . ' of ' . $totalPages);
            }

            $body .= $this->lq_page($p, $isLast);
        }

        $html = $this->lq_doc('Purchase Order - ' . $po->porder_no, $body);

        $this->load->library('pdf');
        $this->pdf->setPaper(array(0, 0, $this->paperW * $this->kx, $this->paperH * $this->ky));
        $this->pdf->loadHtml($html);
        $this->pdf->render();
        $this->lq_noscale();
        $this->pdf->stream($this->lq_filename(strtoupper($co->companyname) . ' - PURCHASE ORDER - ' . $po->porder_no) . '.pdf', array("Attachment" => 0));
    }

    /* =====================================================================
       A4 PURCHASE ORDER WITH PRINTED HEADINGS (plain A4 paper)
       Draws the form design (logo, boxes, column headings) + the data.
       Every element has a fixed position in pt (page = 595 x 842), so
       nothing can flow onto a second page.
       Logo: images/favicon.jpeg (relative to the folder that holds index.php)
       ===================================================================== */
    private $hdCompany = array(
        'name1' => 'SPENCERSZ',
        'name2' => 'LANKA (PVT) LTD',
        'reg'   => 'Reg. No. PV-106264',
        'addr'  => '295, Negombo Road, Wattala, Sri Lanka.',
        'tel'   => 'Tel: 011 4477491 | Showroom: 011 4477490',
        'sign'  => 'Spencersz Lanka (Pvt) Ltd'
    );
    private $hdLogo        = 'images/favicon.jpeg';   // C:\wamp64\www\Spencersz\images\favicon.jpeg

    private $hdX           = 28;     // left margin
    private $hdW           = 539;    // content width
    private $hdColW        = array(40, 70, 177, 45, 45, 81, 81);   // = 539
    private $hdColAl       = array('center', 'left', 'left', 'center', 'center', 'right', 'right');
    private $hdColHd       = array('Seq. No.', 'Stock Code', 'Description of Materials', 'Qty.', 'Unit', 'Unit Price', 'Value');
    private $hdRowsPerPage = 18;
    private $hdRowH        = 25;     // pt, 2 text lines fit
    private $hdHeadY       = 222;    // items heading box
    private $hdBodyY       = 247;    // items body box top
    private $hdTotH        = 22;     // TOTAL / continued line at the bottom of the body box

    // absolutely positioned block (pt)
    private function hd_at($x, $y, $w, $h, $html, $style = ''){
        return '<div style="position:absolute;left:' . $x . 'pt;top:' . $y . 'pt;width:' . $w . 'pt;height:' . $h . 'pt;overflow:hidden;' . $style . '">' . $html . '</div>';
    }

    // rounded outline box (border is added to the size by Dompdf, so 2 is taken off)
    private function hd_box($x, $y, $w, $h){
        return $this->hd_at($x, $y, $w - 2, $h - 2, '', 'border:1px solid #222;border-radius:6px;');
    }

    private function hd_vline($x, $y, $h){
        return '<div style="position:absolute;left:' . $x . 'pt;top:' . $y . 'pt;width:0;height:' . $h . 'pt;border-left:1px solid #222;"></div>';
    }

    private function hd_hline($x, $y, $w){
        return '<div style="position:absolute;left:' . $x . 'pt;top:' . $y . 'pt;width:' . $w . 'pt;height:0;border-top:1px solid #222;"></div>';
    }

    public function PrintinvoiceHeaded($x){
        $d = $this->hd_podata((int)$x);
        if ($d === null) {
            show_404();
            return;
        }

        $po  = $d['po'];
        $co  = $d['co'];
        $c   = $this->hdCompany;
        $X   = $this->hdX;
        $W   = $this->hdW;
        $red = 'color:#e11d2e;';

        $pages = array_chunk($d['rows'], $this->hdRowsPerPage);
        if (empty($pages)) { $pages = array(array()); }
        $totalPages = count($pages);
        $body = '';

        // logo (image if the file exists, otherwise a red framed "S")
        $logoFile = FCPATH . $this->hdLogo;
        if (is_file($logoFile)) {
            $ext  = strtolower(pathinfo($logoFile, PATHINFO_EXTENSION));
            $mime = ($ext == 'jpg' || $ext == 'jpeg') ? 'image/jpeg' : 'image/png';
            $logoHtml = '<img src="data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoFile)) . '" style="width:56pt;height:56pt;">';
        } else {
            $logoHtml = '<div style="width:52pt;height:52pt;border:2pt solid #e11d2e;text-align:center;line-height:52pt;font-size:26pt;font-weight:bold;color:#e11d2e;">S</div>';
        }

        // column left edges
        $colX = array();
        $acc  = $X;
        foreach ($this->hdColW as $w) { $colX[] = $acc; $acc += $w; }

        $bodyH = $this->hdRowsPerPage * $this->hdRowH + $this->hdTotH;
        $totY  = $this->hdBodyY + $bodyH - $this->hdTotH;      // y of the TOTAL line

        foreach ($pages as $index => $lines) {
            $isLast = ($index == $totalPages - 1);
            $p = '';

            // ---------- letterhead: logo + company text grouped in the middle, No./Date on the right ----------
            $p .= $this->hd_at(171, 24, 58, 58, $logoHtml);
            $p .= $this->hd_at(233, 20, 200, 32, $c['name1'], $red . 'font-size:29pt;font-weight:bold;line-height:32pt;');
            $p .= $this->hd_at(233, 53, 200, 16, $c['name2'], $red . 'font-size:12pt;font-weight:bold;letter-spacing:4pt;line-height:16pt;');
            $p .= $this->hd_at(233, 70, 200, 10, $c['reg'],  $red . 'font-size:7.5pt;line-height:10pt;text-align:center;');
            $p .= $this->hd_at(233, 80, 200, 10, $c['addr'], $red . 'font-size:7.5pt;font-weight:bold;line-height:10pt;');
            $p .= $this->hd_at(233, 90, 200, 10, $c['tel'],  $red . 'font-size:7.5pt;font-weight:bold;line-height:10pt;');

            // ---------- No. / Date ----------
            $p .= $this->hd_at(446, 28, 32, 18, 'No.',  'font-size:9.5pt;font-weight:bold;line-height:18pt;text-align:right;');
            $p .= $this->hd_box(482, 26, 85, 22);
            $p .= $this->hd_at(488, 26, 75, 22, $this->lq_e($po->porder_no), 'font-size:9pt;line-height:22pt;');
            $p .= $this->hd_at(446, 58, 32, 18, 'Date', 'font-size:9.5pt;font-weight:bold;line-height:18pt;text-align:right;');
            $p .= $this->hd_box(482, 56, 85, 22);
            $p .= $this->hd_at(488, 56, 75, 22, $this->lq_e($po->orderdate), 'font-size:9pt;line-height:22pt;');

            // ---------- Delivery | title | To Messers ----------
            $p .= $this->hd_box($X, 108, 208, 72);
            $p .= $this->hd_at($X + 8, 112, 194, 12, 'Delivery', 'font-size:9.5pt;line-height:12pt;');
            $p .= $this->hd_at($X + 8, 126, 194, 52, $this->lq_lines($d['delLines'], true), 'font-size:8.5pt;line-height:10pt;');

            $p .= $this->hd_box(242, 128, 111, 30);
            $p .= $this->hd_at(242, 128, 111, 30, 'PURCHASE ORDER', 'font-size:9.5pt;font-weight:bold;text-align:center;line-height:30pt;');

            $p .= $this->hd_box(359, 108, 208, 72);
            $p .= $this->hd_at(367, 112, 194, 12, 'To Messers', 'font-size:9.5pt;line-height:12pt;');
            $p .= $this->hd_at(367, 126, 194, 52, $this->lq_lines($d['toLines'], true), 'font-size:8.5pt;line-height:10pt;');

            // ---------- ON or BEFORE | Credit Period ----------
            $p .= $this->hd_at($X, 188, 76, 18, 'ON or BEFORE', 'font-size:9.5pt;line-height:18pt;');
            $p .= $this->hd_box(106, 186, 110, 22);
            $p .= $this->hd_at(112, 186, 100, 22, $this->lq_e($d['onOrBefore']), 'font-size:9pt;line-height:22pt;');

            $p .= $this->hd_at(372, 188, 80, 18, 'Credit Period', 'font-size:9.5pt;line-height:18pt;text-align:right;');
            $p .= $this->hd_box(457, 186, 110, 22);
            $p .= $this->hd_at(463, 186, 100, 22, $this->lq_e($d['creditPeriod']), 'font-size:9pt;line-height:22pt;');

            $p .= $this->hd_at($X, 210, 400, 10, 'Please supply the following goods in good order and condition.', 'font-size:7.5pt;line-height:10pt;');

            // ---------- items heading ----------
            $p .= $this->hd_box($X, $this->hdHeadY, $W, 20);
            foreach ($this->hdColHd as $k => $h) {
                $p .= $this->hd_at($colX[$k], $this->hdHeadY, $this->hdColW[$k], 20, $h, 'font-size:8pt;font-weight:bold;text-align:center;line-height:20pt;');
                if ($k > 0) { $p .= $this->hd_vline($colX[$k], $this->hdHeadY + 1, 18); }
            }

            // ---------- items body ----------
            $p .= $this->hd_box($X, $this->hdBodyY, $W, $bodyH);
            for ($k = 1; $k < 7; $k++) {
                $p .= $this->hd_vline($colX[$k], $this->hdBodyY + 1, $bodyH - 2 - $this->hdTotH);
            }

            $n = $index * $this->hdRowsPerPage;
            foreach ($lines as $i => $r) {
                $n++;
                $y = $this->hdBodyY + 1 + $i * $this->hdRowH;

                $desc = (string)$r->product_name;
                if (trim((string)$r->comment) !== '') { $desc .= ' - ' . $r->comment; }

                $vals = array(
                    $n,
                    $this->lq_e($r->product_code),
                    $this->lq_e($desc),
                    $this->lq_e($r->qty),
                    $this->lq_e($r->measure_type),
                    number_format((float)$r->unitprice, 2),
                    number_format((float)$r->netprice, 2)
                );

                foreach ($vals as $k => $v) {
                    $p .= $this->hd_at($colX[$k] + 3, $y + 3, $this->hdColW[$k] - 6, $this->hdRowH - 3, $v,
                        'font-size:8pt;line-height:9.5pt;text-align:' . $this->hdColAl[$k] . ';');
                }
            }

            // ---------- TOTAL / continued ----------
            $p .= $this->hd_hline($X + 1, $totY, $W - 2);
            if ($isLast) {
                $p .= $this->hd_at($X, $totY, $colX[5] - $X - 6, $this->hdTotH, 'TOTAL', 'font-size:9pt;font-weight:bold;text-align:right;line-height:' . $this->hdTotH . 'pt;');
                $p .= $this->hd_vline($colX[5], $totY, $this->hdTotH - 1);
                $p .= $this->hd_at($colX[5] + 3, $totY, $this->hdColW[5] + $this->hdColW[6] - 9, $this->hdTotH,
                        number_format((float)$po->nettotal, 2), 'font-size:9pt;font-weight:bold;text-align:right;line-height:' . $this->hdTotH . 'pt;');
            } else {
                $p .= $this->hd_at($X, $totY, $W - 8, $this->hdTotH, 'Continued on next page...', 'font-size:9pt;font-weight:bold;text-align:right;line-height:' . $this->hdTotH . 'pt;');
            }

            // ---------- remark / page no | director ----------
            if ($isLast && $d['supplierId'] != 65 && $d['remark'] !== '') {
                $p .= $this->hd_at($X, 730, 320, 40, '<b>Remark :</b> ' . $this->lq_e($d['remark']), 'font-size:8.5pt;line-height:10pt;');
            }
            if ($totalPages > 1) {
                $p .= $this->hd_at($X, 774, 200, 10, 'Page ' . ($index + 1) . ' of ' . $totalPages, 'font-size:8pt;line-height:10pt;');
            }

            $p .= $this->hd_box(357, 728, 210, 58);
            $p .= $this->hd_at(365, 732, 196, 12, $c['sign'], 'font-size:9.5pt;font-weight:bold;line-height:12pt;');
            $p .= $this->hd_at(357, 756, 210, 10, '.................................................', 'font-size:9pt;text-align:center;line-height:10pt;');
            $p .= $this->hd_at(357, 768, 210, 12, 'Director', 'font-size:9.5pt;text-align:center;line-height:12pt;');

            // fixed-size page, nothing inside can flow to the next page
            $body .= '<div style="position:relative;width:595pt;height:835pt;'
                . ($isLast ? '' : 'page-break-after:always;') . '">' . $p . '</div>';
        }

        $html = $this->hd_doc('Purchase Order - ' . $po->porder_no, $body);

        $this->load->library('pdf');
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->loadHtml($html);
        $this->pdf->render();
        $this->pdf->stream($this->lq_filename(strtoupper($co->companyname) . ' - PURCHASE ORDER - ' . $po->porder_no) . '.pdf', array("Attachment" => 0));
    }

    // everything the A4 print needs (same data rules as Printinvoice)
    private function hd_podata($recordID){
        $respond = $this->db->query(
            "SELECT `tbl_porder`.*, `tbl_supplier`.`suppliername`, `tbl_supplier`.`address_line1`,
                    `tbl_supplier`.`address_line2`, `tbl_supplier`.`city`, `tbl_supplier`.`telephone_no`
             FROM `tbl_porder`
             LEFT JOIN `tbl_supplier` ON `tbl_supplier`.`idtbl_supplier` = `tbl_porder`.`tbl_supplier_idtbl_supplier`
             WHERE `tbl_porder`.`idtbl_porder` = ? AND `tbl_porder`.`status` IN (1,2)",
            array($recordID)
        );
        if ($respond->num_rows() == 0) { return null; }
        $po = $respond->row(0);

        $this->db->select('tbl_company.company AS companyname, tbl_company.address1 AS companyaddress, tbl_company.mobile AS companymobile,
                           tbl_company.phone AS companyphone, tbl_company.email AS companyemail,
                           tbl_company_branch.branch AS branchname,
                           tbl_company_branch.address1 AS branchaddress1, tbl_company_branch.address2 AS branchaddress2,
                           tbl_company_branch.mobile AS branchmobile, tbl_company_branch.phone AS branchphone');
        $this->db->from('tbl_porder');
        $this->db->join('tbl_company', 'tbl_company.idtbl_company = tbl_porder.tbl_company_idtbl_company', 'left');
        $this->db->join('tbl_company_branch', 'tbl_company_branch.idtbl_company_branch = tbl_porder.tbl_company_branch_idtbl_company_branch', 'left');
        $this->db->where('tbl_porder.idtbl_porder', $recordID);
        $co = $this->db->get()->row();

        $rows = $this->db->query(
            "SELECT `tbl_porder_detail`.`qty`, `tbl_porder_detail`.`unitprice`, `tbl_porder_detail`.`netprice`,
                    `tbl_porder_detail`.`comment`,
                    `tbl_product`.`product_code`, `tbl_product`.`product_name`,
                    COALESCE(NULLIF(`tbl_unit`.`unit_short`, ''), `tbl_unit`.`unit`) AS `measure_type`
             FROM `tbl_porder_detail`
             LEFT JOIN `tbl_product` ON `tbl_product`.`idtbl_product` = `tbl_porder_detail`.`tbl_product_idtbl_product`
             LEFT JOIN `tbl_unit` ON `tbl_unit`.`idtbl_unit` = `tbl_product`.`tbl_unit_idtbl_unit`
             WHERE `tbl_porder_detail`.`status` = 1
             AND `tbl_porder_detail`.`tbl_porder_idtbl_porder` = ?
             ORDER BY `tbl_porder_detail`.`idtbl_porder_detail` ASC",
            array($recordID)
        )->result();

        $remark     = trim((string)$po->remark);
        $supplierId = (int)$po->tbl_supplier_idtbl_supplier;

        // To Messers (supplier 65 = one-time supplier, name typed in the remark)
        $toLines = array($po->suppliername);
        if ($supplierId == 65 && $remark !== '') { $toLines[] = $remark; }
        $toLines[] = $po->address_line1;
        $toLines[] = $po->address_line2;
        $toLines[] = $po->city;
        if (strlen((string)$po->telephone_no) >= 9) { $toLines[] = 'Tel: ' . $po->telephone_no; }

        // Delivery (receiving branch, falls back to the company address)
        $brTel = trim($co->branchmobile . ' / ' . $co->branchphone, ' /');
        $coTel = trim($co->companymobile . ' / ' . $co->companyphone, ' /');
        $delLines = array($co->branchname);
        $brAddr = array(trim((string)$co->branchaddress1), trim((string)$co->branchaddress2));
        if ($brAddr[0] === '' && $brAddr[1] === '') {
            $delLines[] = $co->companyaddress;
        } else {
            $delLines[] = $brAddr[0];
            $delLines[] = $brAddr[1];
        }
        $delTel = ($brTel !== '') ? $brTel : $coTel;
        if ($delTel !== '') { $delLines[] = 'Tel: ' . $delTel; }

        return array(
            'po'           => $po,
            'co'           => $co,
            'rows'         => $rows,
            'remark'       => $remark,
            'supplierId'   => $supplierId,
            'toLines'      => $toLines,
            'delLines'     => $delLines,
            'onOrBefore'   => $this->lq_pick($po, array('deliverydate', 'delivery_date', 'requireddate', 'required_date', 'duedate', 'due_date')),
            'creditPeriod' => $this->lq_pick($po, array('creditperiod', 'credit_period', 'creditdays', 'credit_days'))
        );
    }

    private function hd_doc($title, $body){
        $css = '@page { size: A4 portrait; margin: 0; } '
             . 'html, body { margin: 0; padding: 0; } '
             . 'body { font-family: Helvetica, Arial, sans-serif; font-size: 9pt; color: #000; }';
        return '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>' . $this->lq_e($title) . '</title><style>'
            . $css . '</style></head><body>' . $body . '</body></html>';
    }

    /* ================= data-only print helpers (continuous stationery) ================= */

    // ?guide ?ruler ?sx ?sy ?dx ?dy test / calibration switches
    private function lq_flags(){
        if ($this->input->get('guide')) { $this->guide = true; }
        if ($this->input->get('ruler')) { $this->ruler = true; }
        $v = $this->input->get('sx'); if (is_numeric($v) && $v > 0.5 && $v < 2) { $this->kx = (float)$v; }
        $v = $this->input->get('sy'); if (is_numeric($v) && $v > 0.5 && $v < 2) { $this->ky = (float)$v; }
        $v = $this->input->get('dx'); if (is_numeric($v) && abs($v) < 100) { $this->shiftX = (float)$v; }
        $v = $this->input->get('dy'); if (is_numeric($v) && abs($v) < 100) { $this->shiftY = (float)$v; }
    }

    // ask the PDF viewer to print at 100% (no "Fit to page"); best effort, depends on the Dompdf version
    private function lq_noscale(){
        $c = method_exists($this->pdf, 'getCanvas') ? $this->pdf->getCanvas() : $this->pdf->get_canvas();
        if (method_exists($c, 'get_cpdf') && method_exists($c->get_cpdf(), 'addViewerPreference')) {
            $c->get_cpdf()->addViewerPreference('PrintScaling', 'None');
        }
    }

    // cm ruler along the top and left (print with ?ruler=1 and measure it: 10cm must be 10cm)
    private function lq_ruler(){
        $cm  = 28.3465;
        $out = '';
        for ($i = 0; $i <= 24; $i++) {
            $x   = round(($i * $cm + $this->shiftX * 2.8346) * $this->kx, 2);
            $len = ($i % 5 == 0) ? 16 : 8;
            $out .= '<div style="position:absolute;left:' . $x . 'pt;top:8pt;width:0.7pt;height:' . $len . 'pt;background:#000;"></div>';
            if ($i % 5 == 0) {
                $out .= '<div style="position:absolute;left:' . ($x + 2) . 'pt;top:25pt;font-size:7pt;line-height:8pt;">' . $i . 'cm</div>';
            }
        }
        for ($j = 0; $j <= 27; $j++) {
            $y   = round(($j * $cm + $this->shiftY * 2.8346) * $this->ky, 2);
            $len = ($j % 5 == 0) ? 16 : 8;
            $out .= '<div style="position:absolute;left:30pt;top:' . $y . 'pt;width:' . $len . 'pt;height:0.7pt;background:#000;"></div>';
            if ($j % 5 == 0) {
                $out .= '<div style="position:absolute;left:48pt;top:' . ($y - 4) . 'pt;font-size:7pt;line-height:8pt;">' . $j . 'cm</div>';
            }
        }
        return $out;
    }

    // cm -> artwork px
    private function cm($v){
        return $v * $this->artW / 24.13;
    }

    // artwork px -> pt
    private function px($v){
        return round($v * $this->paperW / $this->artW, 2);
    }

    // one cell of the items grid: columns $i .. $to (widths come from $colW, in cm)
    private function cell($i, $y, $html, $align = 'left', $bold = false, $h = null, $to = null){
        $to   = ($to === null) ? $i : $to;
        $left = $this->colX0 + array_sum(array_slice($this->colW, 0, $i)) + $this->colPad;
        $w    = array_sum(array_slice($this->colW, $i, $to - $i + 1)) - 2 * $this->colPad;
        return $this->at($this->cm($left), $y, $this->cm($w), ($h === null ? $this->rowH : $h), $html, $align, $bold);
    }

    // one absolutely positioned data field; $html must already be escaped; $vc = centre a single line vertically in the box
    private function at($x, $y, $w, $h, $html, $align = 'left', $bold = false, $vc = false){
        $left = round(($this->px($x) + $this->shiftX * 2.8346) * $this->kx, 2);
        $top  = round(($this->px($y) + $this->shiftY * 2.8346) * $this->ky, 2);
        $wpt  = round($this->px($w) * $this->kx, 2);
        $hpt  = round($this->px($h) * $this->ky, 2);
        $st = 'position:absolute;left:' . $left . 'pt;top:' . $top . 'pt;width:' . $wpt . 'pt;height:' . $hpt . 'pt;'
            . 'overflow:hidden;text-align:' . $align . ';';
        if ($bold) { $st .= 'font-weight:bold;'; }
        if ($vc)   { $st .= 'line-height:' . $hpt . 'pt;'; }
        if ($this->guide) { $st .= 'outline:0.4pt solid #f00;'; }
        return '<div style="' . $st . '">' . $html . '</div>';
    }

    private function lq_e($v){
        return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
    }

    // several text lines, empty ones skipped, first line optionally bold
    private function lq_lines($arr, $boldFirst = false){
        $out = array();
        foreach ($arr as $line) {
            $line = trim((string)$line);
            if ($line !== '') { $out[] = $this->lq_e($line); }
        }
        if ($boldFirst && !empty($out)) {
            $out[0] = '<b>' . $out[0] . '</b>';
        }
        return implode('<br>', $out);
    }

    // first non-empty column found on the row ('' when none exists)
    private function lq_pick($row, $names){
        foreach ($names as $n) {
            if (isset($row->$n)) {
                $v = trim((string)$row->$n);
                if ($v !== '' && strpos($v, '0000-00-00') !== 0) { return $v; }
            }
        }
        return '';
    }

    private function lq_page($inner, $isLast){
        return '<div style="position:relative;width:' . round($this->paperW * $this->kx, 2) . 'pt;height:' . round(($this->paperH - 6) * $this->ky, 2) . 'pt;'
            . ($isLast ? '' : 'page-break-after:always;') . '">' . $inner . '</div>';
    }

    private function lq_doc($title, $body){
        $css = '@page { margin: 0; } html, body { margin: 0; padding: 0; } '
             . 'body { font-family: "Courier", monospace; font-size: ' . round($this->fontSize * $this->kx, 2) . 'pt; '
             . 'line-height: ' . round($this->lineHeight * $this->ky, 2) . 'pt; color: #000; }';
        return '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>' . $this->lq_e($title) . '</title><style>'
            . $css . '</style></head><body>' . $body . '</body></html>';
    }

    private function lq_filename($s){
        return trim(preg_replace('/[^A-Za-z0-9 _.\-]+/', '-', $s));
    }
}