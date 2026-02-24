<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once('./TCPDF-main/tcpdf.php'); 
include('./conn/conn.php');

// ------------------------------
// GET LEARNER
// ------------------------------
$learnerID = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($learnerID <= 0) {
    die("Invalid learner ID.");
}

$stmt = $conn->prepare("SELECT * FROM tbl_learner WHERE learner_id = ?");
$stmt->execute([$learnerID]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    die("Learner not found.");
}

// ------------------------------
// INIT PDF (A6 Landscape)
// ------------------------------
$pdf = new TCPDF('L', 'mm', 'A6', true, 'UTF-8', false);
$pdf->SetCreator('ID Generator');
$pdf->SetAuthor('DepEd Ozamiz');
$pdf->SetTitle('Learner ID: ' . $row['first_name'] . ' ' . $row['last_name']);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetMargins(2, 2, 2);
$pdf->SetAutoPageBreak(false);
$pdf->SetFont('helvetica', '', 11);
$pdf->AddPage();

set_time_limit(0);
ini_set('memory_limit', '-1');

// ------------------------------
// BACKGROUND IMAGE
$background = K_PATH_IMAGES . 'standard.png';
$pdf->Image($background, 3, 2, 150, '', '', '', '', false, 300, '', false, false, 0);

// ------------------------------
// LEARNER PHOTO (BEHIND THEME)
$photo = '';
$png = 'img/' . $row['lrn'] . '.png';
$jpg = 'img/' . $row['lrn'] . '.jpg';
if (file_exists($png)) {
    $photo = $png;
} elseif (file_exists($jpg)) {
    $photo = $jpg;
}

if ($photo !== '') {
    // Draw photo first so it stays behind the theme
    $pdf->Image($photo, 80, 33, 0, 32, '', '', '', true);
}

// ------------------------------
// THEME & SCHOOL LOGO
$pdf->Image('./theme/step-up.png', 0, 0, 150, '', '', '', '', false, 300);
$pdf->Image('./school/Ozamiz City CS.png', 121.2, 33.5, 21, 21, '', '', '', false, 150);

// ------------------------------
// QR CODE
$qrStyle = [
    'border' => 0,
    'vpadding' => 0,
    'hpadding' => 0,
    'fgcolor' => [0, 0, 0],
    'bgcolor' => false,
    'module_width' => 1,
    'module_height' => 1
];
$pdf->write2DBarcode($row['lrn'], 'QRCODE,L', 22, 22, 32, 32, $qrStyle, 'N');

// ------------------------------
// BARCODE
$barcodeStyle = [
    'position' => '',
    'align' => 'C',
    'stretchtext' => 4,
    'fgcolor' => [0, 0, 0],
    'bgcolor' => false
];
$pdf->write1DBarcode($row['lrn'], 'C39', 84, 86, 50, 10, '', $barcodeStyle, 'N');
// ------------------------------
// TEXT INFO (on top)
// ------------------------------
$lastName = '<span style="font-size:16px; color:#000000;"><b>' . str_replace('ñ', 'Ñ', strtoupper($row['last_name'])) . ',</b></span>';
$firstName = '<span style="font-size:14px; color:#000000;"><b>'
    . str_replace('ñ', 'Ñ', strtoupper($row['first_name']))
    . (!empty($row['middle_name']) ? ' '.mb_substr($row['middle_name'],0,1).'.' : '')
    . (!empty($row['extension']) ? ' '.$row['extension'] : '')
    . '</b></span>';
$lrnText = '<span style="font-size:12px; color:#fff;"><b>LRN: '.$row['lrn'].'</b></span>';

$guardian  = ($row['guardian_name']);
$contact   = ($row['contact_number']=='0' || empty($row['contact_number'])) ? '' : $row['contact_number'];

// Explicitly set text color
$pdf->SetTextColor(0,0,0); // black
$pdf->SetFont('helvetica','B',11);

$html = '
<table cellpadding="1">
<tr>
        <th width="100%" style="font-size: 145px"></th>
</tr>
<tr>
    <td width="50%" align="center">
        In case of emergency, contact:<br>
        <span style="font-size:10px;">'.$guardian.'</span>
    </td>
    <td width="50%" align="center">'.$lastName.'</td>
</tr>
<tr>
    <td width="50%" align="center"><span style="font-size:10px;">'.$contact.'</span></td>
    <td width="50%" align="center">'.$firstName.'</td>
</tr>
<tr>
        <th width="100%" style="font-size: 30px"></th>
</tr>
<tr>
    <td width="50%"></td>
    <td width="50%" align="center" >'.$lrnText.'</td>
</tr>
</table>
';

// Force position at top so text appears above any background
$pdf->SetXY(0, 2);
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, 'C', true);

// ------------------------------
// OUTPUT PDF
// ------------------------------
$pdf->Output('learner_id.pdf', 'I');
?>
