<?php
declare(strict_types=1);
session_start();
ini_set("memory_limit","2256M");
//header("Content-type: text/plain");
header("Expires: Mon, 26 Jul 1990 05:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

error_reporting(-1);
ini_set('error_reporting', E_ERROR | E_WARNING | E_PARSE | E_NOTICE);
error_reporting(E_ERROR | E_WARNING | E_PARSE | E_NOTICE);




// TODO: Replace this manual TCPDF bundle (v5.8.032) with: composer require tecnickcom/tcpdf
// After upgrading, update to: require_once 'vendor/autoload.php';
// Verify Output() calls use string destination: 'I', 'D', 'F', or 'S'.
require_once('tcpdf2/config/lang/eng.php');
require_once('tcpdf2/tcpdf.php');
require_once('avery_labels.php');
require_once 'GoogleBankData.php';
require_once 'text_bank_letter.php';
require_once 'text_client_letter.php';


    function format_phone($phone)
    {
    $phone = preg_replace("/[^0-9]/", "", $phone);
     
    if(strlen($phone) == 7)
    return preg_replace("/([0-9]{3})([0-9]{4})/", "$1-$2", $phone);
    elseif(strlen($phone) == 10)
    return preg_replace("/([0-9]{3})([0-9]{3})([0-9]{4})/", "($1) $2-$3", $phone);
    else
    return $phone;
    }

$zip = $_REQUEST["zip"];
$radius = isset($_REQUEST["radius"]) ? $_REQUEST["radius"] : null;
$google = new GoogleBankData($radius);
$output = $google->getBanks($zip);

if (0 == count($output)) {die("No Banks found for this person.");}


$person = $_SESSION["persons"][$_REQUEST["person"]];
$i=1;
//var_dump($person);die();

$report="";






//add Avery 5160 labels
$avery = new CRM_Utils_PDF_Label('5160'); 
$avery->AddPage();
              
              
$label_height = 77;
//$label_width = 120;
$label_table="<table width='100%' style=\"margin:0 0 0 0;padding:0 0 0 0;\"><tr height=\"{$label_height}px\">";
$rows=0;

//print person's address first
$self_label = ucwords(strtolower($person[6]." ". $person[7])). "\n" .
                    $person[8]. "\n" . 
                    $person[9]." ".$person[10]." ".$person[11]. "\n" ;
$label_table .= "<td width=\"171px\" height=\"{$label_height}px\">". $self_label."</td>";

$rows++;
$avery->AddPdfLabel($self_label);

foreach ($output as $address)
{   

    $x="{$address['name']}\n{$address['address']}\nAttention: Bank Manager\n";   
    if ((0 == $rows % 3) && (0 != $rows)) $label_table.="</tr><tr height=\"{$label_height}px\">";
    $label_table .= "<td width=\"171px\"height=\"{$label_height}px\">".nl2br($x)."</td>";
    //$label_table .= "<td width='{$label_width}px'>".nl2br($x)."</td>";
    $rows++;
    $avery->AddPdfLabel($x);
    if (16 == $rows) break;
}

$label_table.="</tr></table>
    <br pagebreak=\"true\"/> ";
//echo $label_table;
//die();
//$report.=$label_table;



if(isset($_REQUEST["labels"])){
    $reportname=$google->genRandomString().".pdf";
    $avery->Output("pdf/".$reportname, 'F');
    header("location: pdf/".$reportname);
    die();
}






$isuranceText = "";
for ($i=23; $i <= 29; $i++){
    if (isset($person[$i]) && $person[$i]!='')
    {
        $isuranceText .= $person[$i]."<br/><br/>";
    }
}

// first add the letter to the client
 $date = date("F j, Y");
 $text_client_letter = nl2br($text_client_letter);
//$text_client_letter=str_replace("[date]", $date, $text_client_letter); 

 $healthy = array("[date]","[fullname]","[firstname]","[street]","[restofaddress]","[deceasedname]","[insurancecompanies]");
 $yummy   = array(  
                    "$date",
                    ucwords(strtolower($person[6]." ". $person[7])),
                    ucwords(strtolower($person[6])) ,
                    $person[8],  
                    $person[9]." ".$person[10]." ".$person[11],
                    $person[0]." ". $person[1]." ".$person[2],
                    $isuranceText
                    );

  $report.= str_replace($healthy, $yummy, $text_client_letter);






//echo count($person);die();
$count = count($person);
for ($j=0;$j<=$count;$j++) { if (!isset($person[$j])) $person[$j] = "";};

//now add a list of banks
$bank_table="<p style=\"text-align:center;\">List of Banks Contacted by Our Attorneys:</p><br/><br/><br/><br/><br/>  <table width='90%'><tr>";
$rows=0;
foreach ($output as $address)
{   
    $x="{$address['name']}\n{$address['address']}\n\n";   
    if ((0 == $rows % 3) && (0 != $rows)) $bank_table.="</tr><tr>";
    $bank_table .= "<td>".nl2br($x)."</td>";
    $rows++;
    if (15 == $rows) break;
}
$bank_table.="</tr></table>
    <br pagebreak=\"true\"/> ";
$report.=$bank_table;










//now add letters to individual banks to the report
foreach ($output as $address)
{   
    $x="{$address['name']}\n{$address['address']}\n\n";  
    
    
    
    $healthy = array("[address]", "[date]","[fullname]","[city]","[social]","[contactname]","[contactaddress]","[contactphone]");
    $yummy   = array(   "$x",
                        "$date",
                         $person[0]." ". $person[1]." ".$person[2],
                         $person[4],
                         substr($person[3],-4), 
                         $person[6]." ". $person[7],  
                         $person[8]." ". $person[9]." ".$person[10]." ".$person[11],
                         format_phone(str_replace("+1", "", $person[12] )) // get rid of +1 in phone
                        );

    $letter_text = str_replace($healthy, $yummy, $text_bank_letter);
    
    
    
    //$letter_text = str_replace("[address]", $x, $text_bank_letter);
    //$letter_text = str_replace("[date]", $date, $letter_text);
    $report.= nl2br($letter_text);
    $i++;
}






		//require_once('tcpdf2/config/lang/eng.php');
		//require_once('tcpdf2/tcpdf.php');
                
                
              
                
             
                
                
		
		
            class MYPDF extends TCPDF {
		
		    public $i=1;
			//Page header
		    public function Header() {
		        // Logo
		        //$image_file = K_PATH_IMAGES.'logo_example.jpg';
		        //$this->Image($image_file, 10, 10, 15, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
		        // Set font
		        //$this->SetFont('helvetica', 'B', 20);
		        // Title
		        //$this->Cell(0, 15, '<< TCPDF Example 003 >>', 0, false, 'C', 0, '', 0, false, 'M', 'M');
		    }
		
		    // Page footer
		    public function Footer() {
		        // Position at 15 mm from bottom
		       //$this->SetY(-15);
		       // $this->Cell(0, 10, 'Page '.$this->getPageNumGroupAlias().' of '.($this->getPageGroupAlias()), 0, false, 'C', 0, '', 0, false, 'T', 'M');
		       // $this->i++;
		    }
		}

	
		
			
		$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true); 
		//$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		
		// set document information
		$pdf->SetCreator(PDF_CREATOR);
		$pdf->SetAuthor('Michael Solomon');
		$pdf->SetTitle('TCPDF Example 006');
		$pdf->SetSubject('TCPDF Tutorial');
		$pdf->SetKeywords('TCPDF, PDF, example, test, guide');
		
		// set default header data
		//$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 006', PDF_HEADER_STRING);
		
		// set header and footer fonts
		//$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
		//$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
		
		// set default monospaced font
		//$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
		
		//set margins
		$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
		$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
		$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
		
		//set auto page breaks
		$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
		
		//set image scale factor
		//$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
		
		//set some language-dependent strings
		$pdf->setLanguageArray($l);
		
		// ---------------------------------------------------------
		
		// set font
		//$pdf->SetFont('dejavusans', '', 10);
		$pdf->SetFont('times', '', 12);
		//$pdf->AliasNbPages();
		// add a page
		//$pdf->startPageGroup();
		$pdf->AddPage();
		
                
                
		$pdf->writeHTML($report,true, false, true, false, '');
		//echo htmlspecialchars($report);
		
		//$pdf->Output('example_029.pdf', 'I');
		//die();
		$reportname=$google->genRandomString().".pdf";
		$pdf->Output("pdf/".$reportname, 'F');
                header("location: pdf/".$reportname);
                /*
                 * header('Content-type: application/pdf'); 
                 * header('Content-disposition: attachment; filename=' . $pdf);
                 */
                die();


?>
