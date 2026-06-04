<?php
declare(strict_types=1);

/*
    Author: Nicholas Pickering
    Email: 2nickpick@gmail.com

    generates the 2013 design of the level 1 report

    Access generate_report.php?view=true to view the
    raw HTML output instead of the downloadable PDF

*/

error_reporting(-1);
ini_set('display_errors', true);

// TODO: Replace this manual DOMPDF include with: composer require dompdf/dompdf
// Current bundled version: pre-namespace (circa 2012). Latest stable: check https://packagist.org/packages/dompdf/dompdf
// After upgrading, replace: new DOMPDF() → new \Dompdf\Dompdf()
//   and use $dompdf->getOptions()->setIsRemoteEnabled(true) instead of define() constants.
require_once("dompdf/dompdf_config.inc.php");

$dompdf = new DOMPDF();

//pull together all necessary HTML

ob_start();

$path = '/homepages/40/d309165711/htdocs/wsb5636720101/omnitext5/dompdf/www/';
set_include_path(get_include_path() . PATH_SEPARATOR . $path);
include('report_pages/templates/header.php');

include('report_pages/cover.php');
include('report_pages/overview.php');
include('report_pages/summary.php');

//include('report_pages/unclaimed_money.php');

include('report_pages/templates/footer.php');

$html = ob_get_contents();
ob_end_clean();

//view raw HTML
if( isset($_GET['view']) )
{
    echo $html;
    exit();
}
//generate PDF and offer download
else
{
    $dompdf->load_html($html);

    $dompdf->render();
    $dompdf->stream(date("y-m-d:h-i-s").".pdf");
}


?>
