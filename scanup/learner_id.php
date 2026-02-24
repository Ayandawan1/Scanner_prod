<?php
    $id = $this->uri->segment(3);
    $learners = $this->M_Welcome->get_printid($id);
    foreach ($learners as $row) :

    // create new PDF document
    $pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
    // set document information
    $pdf->SetCreator(PDF_CREATOR);  
    $pdf->SetTitle('Learner ID of : '.$row->firstname.' '.$row->lastname);  
    // set default header data
    $pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING); 
    // set header and footer fonts 
    $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
    $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));  
    // set default monospaced font
    $pdf->SetDefaultMonospacedFont('helvetica');
    // set margins  
    $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);  
    $pdf->SetMargins('2', '2', PDF_MARGIN_RIGHT);  
    $pdf->setPrintHeader(false); 
    $pdf->setPrintFooter(false);   
    $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
    date_default_timezone_get('Asia/Manila');
    // set auto page breaks
    $pdf->SetAutoPageBreak('2','2', PDF_MARGIN_BOTTOM);
    
    $pdf->SetFont('helvetica', '', 11);  
    $pdf->setJPEGQuality(72);

   // $pdf->AddPage();
    $pdf->AddPage('L','A6');
   // $pdf->Cell(0, 0, 'A6 LANDSCAPE', 1, 1, 'C');


    
    set_time_limit(0);
    ini_set('memory_limit', '-1');

   
    $img_file = K_PATH_IMAGES.'standard.png';
    
    $pdf->Image($img_file, 3, 2, '150', '', '', '', '', false, 300, '', false, false, 0);

 // $src = 'uploads/'.$row->control_id.'.jpg';
 // $dest = 'uploads/'.$row->control_id.'_cropped.jpg';
 //  $pdf->Image('uploads/'.$row->control_id.'.png', 78, 30, '', 32, '', '', '', false, 150);

// File path for both PNG and JPG
$pngFile = 'uploads/'.$row->hrid.'/'.$row->hrid.'.png';
$jpgFile = 'uploads/'.$row->hrid.'/'.$row->hrid.'.jpg';

// Check if PNG file exists, if not, check for JPG
if (file_exists($pngFile)) {
    $imageFile = $pngFile;
} elseif (file_exists($jpgFile)) {
    $imageFile = $jpgFile;
} else {
    // Handle the case where neither file exists
    $imageFile = 'No image found.'; // You may want to add an error handler here
}

if (!empty($imageFile)) {
    // Add image to PDF
    $pdf->Image($imageFile, 78, 31, '', 32, '', '', '', false, 150);
} else {
    // Handle case where no image is available
    echo "No image found.";
}

//if (!empty($imageFile)) {
    // Set the width and height to the same value for 1:1 aspect ratio
//    $size = 32; // Example size (you can adjust this as needed)
    
    // Add image to PDF with a 1:1 ratio and prioritize top alignment
//    $pdf->Image($imageFile, 78, 30, $size, $size, '', '', '', false, 150, '', false, false, 0, 'T', false, false, 1, false, false);
//} else {
    // Handle case where no image is available
//    echo "No image found.";
//}


//list($width, $height) = getimagesize($src);

// Determine the size of the square (crop to the smallest dimension)
//$size = min($width, $height);

// Load the image
//$img = imagecreatefromjpeg($src);

// Create a new true color image with a 1:1 ratio
//$cropped = imagecreatetruecolor($size, $size);

// Copy the top part of the original image to the cropped image
//imagecopy($cropped, $img, 0, 0, 0, 0, $size, $size);

// Save the cropped image
//imagejpeg($cropped, $dest);

// Free up memory
//imagedestroy($img);
//imagedestroy($cropped);

// Now insert the cropped image into the PDF
//$pdf->Image($dest, 80, 30, 30, 30, '', '', '', false, 150);


    // --- Method (A) ------------------------------------------
    // the Image() method recognizes the alpha channel embedded on the image:
   // $pdf->Image('images/image_with_alpha.png', 50, 50, 100, '', '', 'http://www.tcpdf.org', '', false, 300);


    // first embed mask image (w, h, x and y will be ignored, the image will be scaled to the target image's size)
   // $mask = $pdf->Image('images/alpha.png', 50, 140, 100, '', '', '', '', false, 300, '', true);

    // embed image, masked with previously embedded mask
   // $pdf->Image('images/img.png', 50, 140, 100, '', '', 'http://www.tcpdf.org', '', false, 300, '', false, $mask);


   // $pdf->Image('uploads/school/'.$row->station_code.'.png', 31, 5, 25, '', '', '', '', false, 300);
    $pdf->Image('uploads/theme/'.$row->station_code.'.png', 3, 2, 150, '', '', '', '', false, 300);
   $pdf->Image('uploads/head/'.$row->station_code.'.png', 18, 73, 40, '', '', '', '', false, 150);
    $pdf->Image('uploads/school/'.$row->station_code.'.png', 117.5, 32.5, 21, 21, '', '', '', false, 150);
   // $pdf->Image('uploads/school/'.$row->station_code.'.png', 3, 2, 150, '', '', '', '', false, 300);

  //  $pdf->Image('uploads/sdsoplenaria.png', 140, 36, 30, '', '', '', false, 150);
  //  $pdf->Image('uploads/'.$row->control_id.'/'.$row->control_id.'.png', 135, 130, 40, '', '', '', '', false, 150);

//$pdf->StartTransform();
//$pdf->Rotate(90,90);
//$pdf->Cell(0,0,strtoupper($row['role']));
//$pdf->StopTransform();
    // define barcode style
    $style = array(
    'border' => '',
    'fgcolor' => array(0,0,0),
    'bgcolor' => false, //array(255,255,255)
    'module_width' => 1, // width of a single module in points
    'module_height' => 1 // height of a single module in points
   
    );

    // QRCODE,L : QR-CODE Low error correction
    $pdf->write2DBarcode($row->employee_id,'QRCODE,L' , 22, 22, 32,32, '', '', '', false, 150, $style, 'N');

    // define barcode style
    $barcode_style = array(
    'position' => '',
    'fgcolor' => array(0,0,0),
    'bgcolor' => false, //array(255,255,255),
    'stretchtext' => 4
    );
    $pdf->write1DBarcode($row->employee_id, 'C39',85, 82, 50, 10, '', '', false, 150, $barcode_style); 
      
   // $lastname = '<font style="font-size: calc(18px + 6 * ((100vw - 320px) / 680)); color: black"><b>' . strtoupper($row->lastname) . ',</b></font>';
    $lastname = '<font style="font-size: calc(18px + 6 * ((100vw - 320px) / 680)); color: black"><b>' . 
            str_replace('ñ', 'Ñ', strtoupper($row->lastname)) . 
            ',</b></font>';

       
    $fmname = '<font style="font-size: calc(12px + 6 * ((100vw - 320px) / 680)); color:black;"><b>'
    . str_replace('ñ', 'Ñ',strtoupper($row->firstname)) . ' '
    . (!empty($row->middlename) ? mb_substr($row->middlename, 0, 1) . '. ' : '')
    . strtoupper($row->extension) . '</b></font>';

    $employee_id = '<font style="color: white; font-size: 14px"><b>LRN:'.$row->employee_id.'</b></font>';
    
    $contents ='

     <table>
        <tr>
        <th width="100%" style="font-size: 92px"></th>
        </tr>
    
    <tr>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    
    
    <th width="55%" align="center">
    Incase of emergency, contact:<br>
    <font style="color: black; font-size: calc(10px + 4 * ((100vw - 320px) / 680));">
        '.$row->emergency_name.'
    </font>
    </th>

    
    <th width="55%" align="center">'.$lastname.'</th>
    
    </tr>
    <tr>
    
    
    <th width="50%" align="center">
    <font style="color: '.($row->emergency_num == 0 ? 'white' : 'black').'; font-size: calc(10px + 4 * ((100vw - 320px) / 680));">'.$row->emergency_num.'</font>
    </th>
    <th width="5%" align="center" ></th>
    <th width="55%" align="center">'.$fmname.'</th>
    
    </tr>
    <tr>
<th style="font-size: 45px"></th>
</tr>

<tr>

<th width="55%" align="center" style="font-style: italic; font-size: 10px; color:#fff; " ><br></th>
<th width="10%" align="center"></th>
<th width="35%" align="center">'.$employee_id.'</th>
</tr>


</table>';

    endforeach;


    $pdf->writeHTML($contents);  
    $pdf->Output('learner_id.pdf', 'I');
   
?>