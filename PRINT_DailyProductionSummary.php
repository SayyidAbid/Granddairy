<?php
session_start();
$_SESSION['productionSummaryDate'] = $_REQUEST['date'];
    // get the HTML
    ob_start();
    include('dailyProductionSummary_htmltopdf.php');
    $content = ob_get_clean();

    // convert to PDF
    require_once('html2pdf.class.php');
    try
    {
        $html2pdf = new HTML2PDF('P', 'A4', 'En');
        $html2pdf->writeHTML($content, isset($_GET['vuehtml']));
        $html2pdf->Output();
    }
    catch(HTML2PDF_exception $e) {
        echo $e;
        exit;
    }
?>