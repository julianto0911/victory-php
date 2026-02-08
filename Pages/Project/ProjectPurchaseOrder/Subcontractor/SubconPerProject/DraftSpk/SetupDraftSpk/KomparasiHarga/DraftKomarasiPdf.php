<?php
    session_start();
    ob_start();
    
    $UserId = $_SESSION['UserId'];

    require '../../../../../../../../vendor/autoload.php';
    include('../../../../../../../../Connection/DbaConnection.php');

    // reference the Dompdf namespace
    use Dompdf\Dompdf;

    if(isset($_GET['Filter1'])){
        $IdSubkonKompHd = mysqli_real_escape_string($koneksi, trim($_GET['Filter1'])); 
       
        $NmSupplier = mysqli_real_escape_string($koneksi, trim($_GET['Filter2'])); 
        $NamaVendorDba = str_replace(" ","",$NmSupplier);
        $NamaVendor = strtolower(preg_replace('/[^A-Za-z0-9\-]/', '', $NamaVendorDba));

        $NamaFile = $NamaVendor.'_'.str_replace("/","_",$IdSubkonKompHd);

        //echo 'NamaFile = '.$NamaFile;
       
        require "PdfContentReportVendor.php";
        $page = ob_get_contents();
        ob_end_clean();
    
        // instantiate and use the dompdf class
        $dompdf = new Dompdf();
        $dompdf->loadHtml($page);
    
        // (Optional) Setup the paper size and orientation
        $dompdf->setPaper('A4', 'potrait');
    
        // Render the HTML as PDF
        $dompdf->render();
    
        // Output the generated PDF to Browser
        //$dompdf->stream($IdDoc);
        $dompdf->stream($NamaFile, array("Attachment"=>1));

        //1  = Download
        //0 = Preview



        

    }









    /*
    require "PdfContentReportOpname.php";
    $page = ob_get_contents();
    ob_end_clean();

    // instantiate and use the dompdf class
    $dompdf = new Dompdf();
    $dompdf->loadHtml($page);

    // (Optional) Setup the paper size and orientation
    $dompdf->setPaper('A4', 'potrait');

    // Render the HTML as PDF
    $dompdf->render();

    // Output the generated PDF to Browser
    //$dompdf->stream($IdDoc);
    $dompdf->stream($filename, array("Attachment"=>0));
    */
   

?>

