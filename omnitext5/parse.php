<?php
session_start(); //user=omnitext, password=admin, database=omnitext
// ini_set("memory_limit","100M");
ini_set("memory_limit","1000M");
$debug=false;

//$topstyle='font-size:14px;';

//if ($_SESSION['userID']=="") { header("Location: login.php");die(); }

//header("Content-Type: text/plain");

	if (false)//(isset($_REQUEST["submitemail"])) link email -- non-attachment
		{
		
				$message="Your report";
				$from="noreply@estateassetfinder.com";		
				$to = $_REQUEST["Email"];//"crazybike99@yahoo.com";//,$from;
				$subject = "Asset Recovery Report Attached";	
				//$headers = 'From: '.$from. "\r\n" .
				$headers = 'From: '.$from. "\n".
			    'Reply-To:'.$from. "\n".
			    'MIME-Version: 1.0'."\n".
			    'CC: msolomon@estateassetfinder.com, '.$_REQUEST["CCEmail"]."\n".
			    'Content-Type: text/html; charset=us-ascii'."\n".
			    'X-Mailer: PHP/' . phpversion();
			
			
				
				$body="<a href='http://localhost/estateassetfinder.com/omnitext/pdf/".$_REQUEST["pdf"]."' target='_blank'>Here is your report</a>";
				/*
				$exclude=array('x','y','Ext_','__utma','__utmz','PHPSESSID','submit');
				//$text_fields=array('Contact_Name','Telephone_Number');
				
				foreach ($_REQUEST as $k=>$v)
				{
					if (!in_array($k, $exclude)) $body.="\n".strtr($k,"_"," ").": $v \n"; //$body.=strtr($k,"_"," ")." \n";
					//if (in_array($k, $text_fields)) $body.="\n".strtr($k,"_"," ").": $v \n";
				}
				*/
				

				 
				 
			
				
				if (mail($to, $subject, $body, $headers)) //send mail
				{
				  echo("<font color='green'><b>Message successfully sent</b></font><br/>");
				} 
				else 
				{
				  echo("<font color='red'><b>Message delivery failed.</b></font></br/>");
				}
		}





		if (false)//attachment email
		{
//define the receiver of the email
$to = $_REQUEST["Email"];
//define the subject of the email
$subject = 'Asset Recovery Report Attached';
//create a boundary string. It must be unique
//so we use the MD5 algorithm to generate a random hash
$random_hash = md5(date('r', time()));
//define the headers we want passed. Note that they are separated with \r\n
$headers = "From: noreply@estateassetfinder.com\nReply-To: noreply@estateassetfinder.com";
//$headers.="\nCC: ".$_REQUEST["CCEmail"];
$headers.="\nBCC: msolomon@estateassetfinder.com, ".$_REQUEST["CCEmail"];; 
//add boundary string and mime type specification
$headers .= "\nContent-Type: multipart/mixed; boundary=\"PHP-mixed-".$random_hash."\"";
//read the atachment file contents into a string,
//encode it with MIME base64,
//and split it into smaller chunks
$attachment = chunk_split(base64_encode(file_get_contents("pdf/".$_REQUEST["pdf"])));
//define the body of the message.
ob_start(); //Turn on output buffering
?>
--PHP-mixed-<?php echo $random_hash; ?> 
Content-Type: multipart/alternative; boundary="PHP-alt-<?php echo $random_hash; ?>"

--PHP-alt-<?php echo $random_hash; ?> 
Content-Type: text/html; charset="iso-8859-1"
Content-Transfer-Encoding: 7bit


<table style="border:1px solid gray"><tr><td>
            <img src="http://localhost/estateassetfinder.com/omnitext5/logo.gif" />
            <br/>
            <? echo date("F j, Y"); ?>
<p>
Thank you for choosing the services of Estate Asset Finder. Inc., a partner of Dignity Memorial.
Attached, please find a copy of the result of the Asset Recovery Search you requested.
</p>
<p>
In the event that you have any questions or concerns, feel free to contact out Customer Service number at 866-877-7251.
</p>
<p>
    Please do not reply to this email as the inbox is unattended and your response will be automatically deleted.    
</p>
<p>
    Teresa Williams, 
    Senior Director, Customer Service
</p>
</td></tr></table>

--PHP-alt-<?php echo $random_hash; ?>--

--PHP-mixed-<?php echo $random_hash; ?> 
Content-Type: application/pdf; name="AssetRecoveryReport.pdf" 
Content-Transfer-Encoding: base64 
Content-Disposition: attachment 

<?php echo $attachment; ?>
--PHP-mixed-<?php echo $random_hash; ?>--

<?php
//copy current buffer contents into $message variable and delete current output buffer
//echo "headers: \n".$headers;
//die();
$message = ob_get_clean();

//header("Content-Type: text/plain");echo $headers."\n".$message; die();


//send the email
$mail_sent = mail( $to, $subject, $message, $headers );
//if the message is sent successfully print "Mail sent". Otherwise print "Mail failed"
echo $mail_sent ? "<font color='green'><b>Message successfully sent</b></font><br/>" : "<font color='red'><b>Message delivery failed.</b></font></br/>"; 
		}
		
               
                

                
                
                
                
		if (isset($_REQUEST["submitemail"])) ////(isset($_REQUEST["submitemail"]))//attachment email
		{
//define the receiver of the email
$to = $_REQUEST["Email"];
//define the subject of the email
$subject = 'Asset Recovery Report Attached';
//create a boundary string. It must be unique
//so we use the MD5 algorithm to generate a random hash
$random_hash = md5(date('r', time()));
//define the headers we want passed. Note that they are separated with \r\n
$headers = "From: noreply@estateassetfinder.com\nReply-To: noreply@estateassetfinder.com";
//$headers.="\nCC: ".$_REQUEST["CCEmail"];
$headers.="\nBCC: msolomon@estateassetfinder.com, ".$_REQUEST["CCEmail"];; 
$headers.="\nContent-Type: text/html; charset='iso-8859-1'\n";
//add boundary string and mime type specification
//$headers .= "\nContent-Type: multipart/mixed; boundary=\"PHP-mixed-".$random_hash."\"";
//read the atachment file contents into a string,
//encode it with MIME base64,
//and split it into smaller chunks
//$attachment = chunk_split(base64_encode(file_get_contents("pdf/".$_REQUEST["pdf"])));
//define the body of the message.
$report_filename="http://localhost/estateassetfinder/omnitext/pdf/".$_REQUEST["pdf"];
ob_start(); //Turn on output buffering
?>


<table style="border:1px solid gray"><tr><td><br/><br/>
            <img src="http://localhost/estateassetfinder/omnitext5/logo.gif" />
            <br/><br/>
            <? echo date("F j, Y"); ?><br/><br/>

Thank you for choosing the services of Estate Asset Finder. Inc., a partner of Dignity Memorial.
Attached, please find a copy of the result of the Asset Recovery Search you requested.<br/><br/>
<a href="<?=$report_filename?>">Download</a>
<br/><br/>

In the event that you have any questions or concerns, feel free to contact out Customer Service number at 866-877-7251.
<br/><br/>
    Please do not reply to this email as the inbox is unattended and your response will be automatically deleted.    
<br/><br/>
    Teresa Williams, <br/>
    Senior Director, Customer Service
<br/><br/><br/>
</td></tr></table>
<?php
//copy current buffer contents into $message variable and delete current output buffer
//echo "headers: \n".$headers;
//die();
$message = ob_get_clean();

//header("Content-Type: text/plain");echo $headers."\n".$message; die();


//send the email
$mail_sent = mail( $to, $subject, $message, $headers );
//if the message is sent successfully print "Mail sent". Otherwise print "Mail failed"
echo $mail_sent ? "<font color='green'><b>Message successfully sent</b></font><br/>" : "<font color='red'><b>Message delivery failed.</b></font></br/>"; 
		}
		
 else{
			header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Cache-Control: no-cache");
header("Pragma: no-cache");
			}
                
                        
                        







if (isset($_REQUEST["submitGenerateReport"]))//attachment email
{
	//$report=$_SESSION["report"];
	/*foreach ($_POST as $key => $value)
	{
		?>
		<!--
		<b>Name-value Pair Info:</b><br/>
		Field name: <?php echo $key."="; ?><br/>
		Field value: <?php echo $value."<br/>"; ?><br/><br/> -->
		
		<?php
	}*/
	//$ispdf=true;
}
//else $ispdf=false;


ob_start();
include("header.php");

//if (isset($_REQUEST["SearchStates"])) {$ispdf=true;}
//else {$ispdf=false;}


/*
if ($_REQUEST["pdf"]=="yes") $ispdf=true;
else $ispdf=false;


if ($ispdf)
{
	ob_start();
}
else include("header.php");


if (!$ispdf) ob_start();*/

//var_dump($_REQUEST);
//var_dump($ispdf);

//error_reporting(E_ALL);
//error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
//error_reporting( -1);



	
	



foreach ($_POST as $key => $value){
?>
<!--
<b>Name-value Pair Info:</b><br/>
Field name: <?php if ($debug) echo $key; ?><br/>
Field value: <?php if ($debug) echo $value; ?><br/><br/> -->

<?php
}

//$optionalFileName = $_POST['filename'];

if ($_FILES['myFile']['error'] == UPLOAD_ERR_OK)
{
  $fileName = $_FILES['myFile']['name'];
?>

<!--b>Uploaded File Info:</b><br/>
Content type: <?php if ($debug) echo $_FILES['myFile']['type']; ?><br/>
Field name: myFile<br/>
File name: <?php if ($debug) echo $fileName; ?><br/>
File size: <?php if ($debug) echo $_FILES['myFile']['size']; ?><br/><br/-->
<pre>
<?php
  /* Save the uploaded file if its size is greater than 0. */



if(isset($_FILES['level2file']) && is_uploaded_file($_FILES['level2file']['tmp_name'])){

	//upload directory
	$upload_dir = "/csv_dir/";

	//create file name
	$file_path = dirname(__FILE__) .  $upload_dir . $_FILES['level2file']['name'];

	//move uploaded file to upload dir
	$tmp_name = $_FILES['level2file']['tmp_name'];
	if (!move_uploaded_file($tmp_name, $file_path)) {

		//error moving upload file
		echo "Error moving file upload from $tmp_name to $file_path";

	}

	//open the csv file for reading
	$handle = fopen($file_path, 'r');
        $row = 0;
        //$_SESSION = null;
        
        if (($handle = fopen($file_path, "r")) !== FALSE) {
            while (($data = fgetcsv($handle, 20000, ",","\"")) !== FALSE) {
                $num = count($data);
                //echo "<p> $num fields in line $row: <br /></p>\n";
                if (1 == $num) continue; //mostly to skip the last field.
                if (0 == $row) {$row++; continue; } // skip titles
                    
                for ($c=0; $c < $num; $c++) {
                    ////REALLY FUCKING OLD///echo $data[$c] . "<br />\n"; //$str = $data[$c]; //utf8_decode($data[$c]);// mb_convert_encoding($data[$c], "ASCII","UTF-8"); //if (5 == $c) $str = (int)trim($str);
                    $str = $data[$c];
                    //$str = mb_convert_encoding($data[$c], "ASCII","UTF-16");
                    $_SESSION["persons"][$row][$c] = ucwords(strtolower(trim($str,'"')));//$data[$c];
                }
                $row++;
            }
            fclose($handle);
        }
     // echo "<pre>"; var_dump($_SESSION); echo "</pre>"; die();
        //header("location: print_letters.php");
		
	
   // store session content in log file
     $file = $_SERVER['DOCUMENT_ROOT'] . '/banks5/pdf/' . 'testoutputtemplate6.txt';
     $somecontent = print_r($_SESSION, TRUE);
  //   echo $somecontent;// see sample output below
     // open file
     $fp = fopen($file, 'w') or die('Could not open file!');
     // write to file
     fwrite($fp, "$somecontent") or die('Could not write to file');
     // close file
     fclose($fp);		
		
		
		
# maria test
# collect fields needed for banks letters
	  	$_SESSION["d_name"] = $_SESSION["persons"][1][2];
		$_SESSION["d_ssn"] = $_SESSION["persons"][1][3];
		
		$_SESSION["r_contactname"] = $_SESSION["persons"][1][6] . ' ' . $_SESSION["persons"][1][7];
		$_SESSION["r_contactaddress"] = $_SESSION["persons"][1][8] . ' ' . $_SESSION["persons"][1][9] . ' ' . $_SESSION["persons"][1][10] . ' ' . $_SESSION["persons"][1][11] ;
		
        
}







  if ($_FILES['myFile']['size'] > 0){
  	
  	
  	
  	
  	/*
    if ($optionalFileName == "")
      $fileName = basename($fileName);
    else
      $fileName = "";//$optionalFileName;*/
      
     
	 $bas = file_get_contents($_FILES["myFile"]["tmp_name"]); 
    //$bas = file_get_contents($fileName);//('/hsphere/local/home/accountcontrol/ftp-uploads/WEBTRANS');
	//$bas = str_replace('�',' ',$bas);
	//$bas = str_replace('?',' ',$bas);
	//$bas = mb_convert_encoding($bas, "ASCII", "auto");
	//$string = "Remove these characters: ��";
	//$bas = preg_replace('/[^(\x20-\x7F)]*/','', $bas);
	
	
	$bas = str_replace("\r\n","\n",$bas);//get rid of newlines
	$bas = str_replace("\n","NEWLINEadsasdfasg",$bas);
    //$bas = preg_replace('/[^(\x20-\x7F)]*/','X', $bas);
    $bas = preg_replace('/[\x00-\x1F\x80-\xFF]/', ' ', $bas);
	//$bas=preg_replace('/[^A-Za-z0-9 _\-\+\&]/','',$bas); 
    $bas = str_replace("NEWLINEadsasdfasg","\n",$bas);
    $bas = mb_convert_encoding($bas, "ASCII", "auto");
    
    //   $bas = mb_convert_encoding($bas, "ASCII","UTF-16");
    
    //http://stackoverflow.com/questions/1176904/php-how-to-remove-all-non-printable-characters-in-a-string
    
    
    /*
    $ascii = NULL;	
    for ($i = 0; $i < strlen($bas); $i++) 
    { 
    	$ascii += ord($bas[$i]); 
    }    
    $bas=$ascii;
    */

	//echo "<code>".$bas."</code>"; die();
	//$bas = mb_convert_encoding($bas, "UTF-8", "auto");
	//if ($debug) echo nl2br($bas);
	
	
	
	
	
	
	$pos= strpos($bas,"Full Name");
	//if ($debug) echo "pos is $pos<br/>";
	
	if ($pos === false) {
	    if ($debug) echo "'Full Name' section was not found in the data";
	} else {
		$pos2= strpos($bas, "\n",$pos);
		
		$pos3= strpos($bas, "   ",$pos2);
		$name = substr($bas,$pos2,$pos3-$pos2);
		$name=trim($name);
		//if ($debug) echo "pos2 is $pos2<br/>";
		if ($debug) echo "Name:\t\t\t$name<br/>";	
		$_SESSION["name"]=$name;
	    
	}
	
	
	
	
	$p2= strpos($bas,"Phone",$pos);
	$offset=$p2-$pos; //offset of phone from beginning of the string
	//if ($debug) echo "pos is $pos<br/>";
	$p3= strpos($bas,"\n",$p2);
	$p4=$p3+$offset;
	$p5=strpos($bas, "\n",$p4);
	$phone=substr($bas,$p4,$p5-$p4);
	$phone=trim($phone);
	if ($debug) echo "Phone: \t\t\t$phone<br/>";	
	$_SESSION['phone'] = $phone;
	
	
	
	
	
	$nextEmptyLine=strpos($bas,"\n\n",$pos);
	$p2= strpos($bas,"Address",$pos);
	$offset=$p2-$pos; //offset of phone from beginning of the string
	//if ($debug) echo "pos is $pos<br/>";
	$p3= strpos($bas,"\n",$p2);
	$p4=$p3+$offset;
	//if ($debug) echo "p4 is $p4<br/>";
	$p5=strpos($bas, "\n",$p4);
	//if ($debug) echo "p5 is $p5<br/>";
	$address=trim(substr($bas,$p4,$p5-$p4));
	$xx=explode("   ",$address);
	//if ($debug) var_dump($xx);
	$address=$xx[0]."\n";
	while ($p3<$nextEmptyLine){
		
		$p3= strpos($bas,"\n",$p4);
		$p4=$p3+$offset;
		$p5=strpos($bas, "\n",$p4);
		$address.=" ".trim(substr($bas,$p4,$p5-$p4))."\n";
	}

	$address=trim($address);
	if ($debug) echo "Address: \t\t$address<br/>";	
	$_SESSION['address'] = $address;
	
	# collect address for bank letters   maria
	$_SESSION["d_address"] = $address;

	
	$p2= strpos($bas,"ADDITIONAL PERSONAL INFORMATION",$pos);
	if ($p2!==false)
	{
		$p2= strpos($bas,"SSN",$p2);
		if ($p2!==false)
		{
			$offset=0;//$p2-$pos; //offset of phone from beginning of the string
			//if ($debug) echo "pos is $pos<br/>";
			$p3= strpos($bas,"\n",$p2);
			$p4=$p3+$offset;
			$p5=strpos($bas, "  ",$p4);
			$SSN=substr($bas,$p4,$p5-$p4);
			$SSN=trim($SSN);
			if ($debug) echo "SSN: \t\t\t$SSN<br/>";	
			
            $_SESSION['ssn'] = $SSN;
		}
	}
	
	
	
	$p2= strpos($bas,"ADDITIONAL PERSONAL INFORMATION",$pos);
	
	if ($p2!==false)
	{
		$pos= strpos($bas,"SSN",$pos);
		$p2= strpos($bas,"DOB",$p2);
		if ($p2!==false)
		{
			$offset=$p2-$pos; //offset of phone from beginning of the string
			//if ($debug) echo "pos is $pos<br/>";
			$p3= strpos($bas,"\n",$p2);
			$p4=$p3+$offset;
			$p5=strpos($bas, "  ",$p4);
			$DOB=substr($bas,$p4,$p5-$p4);
			$DOB=trim($DOB);
			if ($debug) echo "DOB: \t\t\t$DOB<br/>";	
			
            $_SESSION['dob'] = $DOB;
            $_SESSION['ssn'] = $SSN;
		}
	}
	
	
	
	$pos= strpos($bas,"Name Variations");
	$nextEmptyLine=strpos($bas,"\n\n",$pos);
	
		if ($pos === false) {
	    if ($debug) echo "Name Variations' section was not found in the data";
	} else {
		$p2= strpos($bas, "\n",$pos);
		
		for ($i=1;$i<60;$i++)
		{
			$p3=strpos($bas, "$i: ",$p2);
			if ($p3 === false || $p3>$nextEmptyLine) 
			{
				break;
			}
			
			$p4=strpos($bas, "\n",$p3);
			$nameVariations[$i]=trim(substr($bas,$p3+4,$p4-$p3-4));
			if ($debug) echo "Name Variation $i: \t{$nameVariations[$i]}<br/>";
		}
	
	    
	}
	
	
	
	
	
	
	
	
	
	
	
		$pos= strpos($bas,"Others Using SSN -");
		
	
		if ($pos === false) {
	    if ($debug) echo "'Others Using SSN' section was not found in the data";
	} else {
		$pos= strpos($bas,"\n",$pos);
		$nextEmptyLine=strpos($bas,"\n\n",$pos);
		
		$p2= strpos($bas, "Full Name",$pos);
		$p2=$p2-$pos;
		
		$p3= strpos($bas, "SSN",$pos);
		$p3=$p3-$pos;
		
		$p4= strpos($bas, "DOB",$pos);
		$p4=$p4-$pos;
		
		
		
		for ($i=1;$i<60;$i++)
		{
			$p3x=strpos($bas, "$i:",$pos);
			if ($p3x === false || $p3x>$nextEmptyLine) 
			{
				break;
			}
			$p3y=strpos($bas, "\n",$p3x);
			$offset=$p3y-$p3x;
			if ($offset>$p2+2) $othersSSN[$i]["Full Name"]=trim(substr($bas,$p3x+$p2-1,$p3-$p2));
			if ($offset>$p3+2) $othersSSN[$i]["SSN"]=trim(substr($bas,$p3x+$p3,$p4-$p3-1));
			if ($offset>$p4+2) $othersSSN[$i]["DOB"]=trim(substr($bas,$p3x+$p4-1,($p3y-$p3x)-$p4+1));
		}
	
	    if ($debug) {echo "Others Using SSN";var_dump($othersSSN);}
	}
	
	
	
	
	
	
	
			$pos= strpos($bas,"Person Associates -");
        //$pos= strpos($bas,"Person Associates -");
	//$pos= strpos($bas,"Person Associates");
        
	
		if ($pos === false) {
	    if ($debug) echo "'Person Associates' section was not found in the data";
	} else {
		$pos= strpos($bas,"\n",$pos);
		$nextEmptyLine=strpos($bas,"records found",$pos);
		
		$p2= strpos($bas, "Full Name",$pos);
		$p2=$p2-$pos;
		
		$p3= strpos($bas, "Address",$pos);
		$p3=$p3-$pos;
		
		$p4= strpos($bas, "SSN",$pos);
		$p4=$p4-$pos;
		
		
		$p5= strpos($bas, "Phone",$pos);
		$p5=$p5-$pos;
		
		
		$p6= strpos($bas, "DOB",$pos);
		$p6=$p6-$pos;
		
		
		
		
		for ($i=1;$i<60;$i++)
		{
			$p3x=strpos($bas, "$i:",$pos);
			if ($p3x === false || $p3x>$nextEmptyLine) 
			{
				break; echo "1";
			}
			
			$pnewline=strpos($bas, "\n\n",$p3x);
			$chunk=substr($bas,$p3x,$pnewline-$p3x);
			$pieces=explode("\n", $chunk);

			//$personAssociates[$i] = $pnewline;
			foreach($pieces as $s)
			{
				//$p3x=0;
				//$p3y=strlen($s);//strpos($bas, "\n",$p3x);
				//$offset=$p3y-$p3x;
				$personAssociates[$i]["Full Name"].=trim(substr($s,$p2-1,$p3-$p2))."\n";
				$personAssociates[$i]["Address"].=trim(substr($s,$p3-1,$p4-$p3-1))."\n";
				$personAssociates[$i]["SSN"].=trim(substr($s,$p4,$p5-$p4-1))."\n";
				$personAssociates[$i]["Phone"].=trim(substr($s,$p5,$p6-$p5+2))."\n";
				$personAssociates[$i]["DOB"].=trim(substr($s,$p6+2,strlen($s)-$p6-1))."\n";
				
			}
			
			$personAssociates[$i]["Full Name"]=trim($personAssociates[$i]["Full Name"]);
			$personAssociates[$i]["Address"]=trim($personAssociates[$i]["Address"]);
			$personAssociates[$i]["SSN"]=trim($personAssociates[$i]["SSN"]);
			$personAssociates[$i]["Phone"]=trim($personAssociates[$i]["Phone"]);
			$personAssociates[$i]["DOB"]=trim($personAssociates[$i]["DOB"]);
		}
		
		
	
	    if ($debug) {echo "Person Associates: ";var_dump($personAssociates);}
	}
	//var_dump($personAssociates);
        //die();
	
	
	
	
	
		$pos= strpos($bas,"Address Summary");
		$pos= strpos($bas,"\n",$pos);
		$pos= strpos($bas,"\n",$pos);
		
	$nextEmptyLine=strpos($bas,"\n\n\n",$pos);
	
		if ($pos === false) {
	    if ($debug) echo "'Address Variations' section was not found in the data";
	} else {
		$p2= strpos($bas, "\n",$pos);
		
		for ($i=1;$i<60;$i++)
		{
			$p3=strpos($bas, "$i: ",$p2);
			if ($p3 === false || $p3>$nextEmptyLine) 
			{
				break;
			}
			$p4=strpos($bas, "\n\n",$p3);
			$addressVariations[$i]=trim(substr($bas,$p3+4,$p4-$p3-4));
			$addressVariations[$i]=str_replace("\n", " ", $addressVariations[$i]);
			$addressVariations[$i]=str_replace("  ", " ", $addressVariations[$i]);

			if ($debug) echo "Address $i: \t\t{$addressVariations[$i]}<br/>";
		}
	
	    
	}
	
	
	
	
	
	
	
	
			$pos= strpos($bas,"Address Details");
			if ($debug) echo "<br/><br/><b>Address Details:</b><br/><br/>";
	
		
		if ($pos === false) {
	    if ($debug) echo "'Address Details' section was not found in the data";
	} else {
		
		$pos= strpos($bas,"\n",$pos);
		
		
	$nextEmptyLine=strpos($bas,"records found",$pos);
	
		
		$p2= strpos($bas, "\n",$pos);
		
		for ($i=1;$i<60;$i++)
		{
			$p3=strpos($bas, "$i: ",$p2);
			if ($p3 === false || $p3>$nextEmptyLine) 
			{
				break;
			}
			$pstart=$p3;
			$pstop=strpos($bas, ($i+1).": ",$p2);
			if($pstop===false) $pstop=999999999999;
			
		
		
			$p3=strpos($bas, "Address",$pstart);$dd=strlen("");
			$p10=strpos($bas, "Dates",$p3);
			$offset=$p10-$p3;
			
			$p3=strpos($bas, "\n",$p3);
			$p4=strpos($bas, "Census Data for",$p3);
			if ($p3 !== false && $pstop>$p3) $s1=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p40=strpos($s1, "Household Members");//sometimes may have Household Members instead of Census Data after address
			if($p40!==false) $s1=substr($s1,0,$p40);
			
			
			
			
			$x1=explode("\n",$s1);
			unset($s2);
			foreach ($x1 as $str2)
			{
				if(strlen($str2)>40) $s2[]=trim(substr($str2, 0, 40));//trim off damn phone number
				else $s2[]=trim($str2);
			} 
			$x2=implode("\n", $s2);
			$address_details[$i]["address"]=$x2;
			
			
			$p11=strpos($bas, "\n",$p10);
			$p100=strpos($bas,"\n",$p11+2);
			if ($p100-$p11<40) continue; //there is no date or phone number
			
			$p12=$p11+$offset;
			$p13=strpos($bas,"\n",$p12);
			$s1="";
			//if ($p13-$p12>3) 
			$s1=trim(substr($bas,$p12,$p13-$p12));//$p13-$p12));
			
			if(strlen($s1)>19) $s1=trim(substr($s1, 0, 19));//trim off damn phone number again
				else $s1=trim($s1);
			$address_details[$i]["dates"]=$s1;
			
			
			
			
			
			
			
			$p3=strpos($bas, "Address",$pstart);
			$p10=strpos($bas, "Phone",$p3);
			$offset=$p10-$p3;
			
			$p3=strpos($bas, "\n",$p3);
			$p4=strpos($bas, "\n",$p3+2);
			
			if ($p4-$p3>$offset+4) $s1=trim(substr($bas, $p3+$offset, $p4-($p3+$offset)));
			else $s1="";
			$address_details[$i]["phone"]=$s1;
			
			//$p3=strpos($bas, "VIN:",$pstart);$dd=strlen("VIN:");
			//$p4=strpos($bas, "\n",$p3);
			//if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["VIN"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			
			
			
			/*
			$p3=strpos($bas, "Address:",$pstart);
			$p4=strpos($bas, "                                                  ",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3)
			{
				 $vehicle_regs[$i]["address"]=trim(substr($bas,$p3+8,$p4-$p3-8));
				 //$drive[$i]["address"]=str_replace("\n", " ", $drive[$i]["address"]);
				 //$drive[$i]["address"]=str_replace("\t", " ", $drive[$i]["address"]);
			  	 $vehicle_regs[$i]["address"]=str_replace("  ", "", $vehicle_regs[$i]["address"]);
			}
			*/
			
			
			//$p3=strpos($bas, ":",$pstart);
			//$p4=strpos($bas, "Driver",$p3);
			
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			//if ($p3 !== false  && $pstop>$p3) $vehicle_regs[$i]["state"]=trim(substr($bas,$p3+1,$p4-$p3-1));
		
			//if ($debug) echo "Vehicle Registration registrant $i: \t\t{$vehicle_regs[$i]["registrant"]}<br/>";
			//if ($debug) echo "Vehicle Registration name $i: \t\t{$vehicle_regs[$i]["name"]}<br/>";
			//if ($debug) echo "Vehicle Registration address $i: \n{$vehicle_regs[$i]["address"]}<br/>";
		
			//if ($debug) echo "<br/>";
		}
		if ($debug) var_dump($address_details);
	    $_SESSION["address_details"]=$address_details;
	}
	




	
	    $states_arr = array('AL'=>"Alabama",'AK'=>"Alaska",'AZ'=>"Arizona",'AR'=>"Arkansas",'CA'=>"California",'CO'=>"Colorado",'CT'=>"Connecticut",'DE'=>"Delaware",'DC'=>"District Of Columbia",'FL'=>"Florida",'GA'=>"Georgia",'HI'=>"Hawaii",'ID'=>"Idaho",'IL'=>"Illinois", 'IN'=>"Indiana", 'IA'=>"Iowa",  'KS'=>"Kansas",'KY'=>"Kentucky",'LA'=>"Louisiana",'ME'=>"Maine",'MD'=>"Maryland", 'MA'=>"Massachusetts",'MI'=>"Michigan",'MN'=>"Minnesota",'MS'=>"Mississippi",'MO'=>"Missouri",'MT'=>"Montana",'NE'=>"Nebraska",'NV'=>"Nevada",'NH'=>"New Hampshire",'NJ'=>"New Jersey",'NM'=>"New Mexico",'NY'=>"New York",'NC'=>"North Carolina",'ND'=>"North Dakota",'OH'=>"Ohio",'OK'=>"Oklahoma", 'OR'=>"Oregon",'PA'=>"Pennsylvania",'RI'=>"Rhode Island",'SC'=>"South Carolina",'SD'=>"South Dakota",'TN'=>"Tennessee",'TX'=>"Texas",'UT'=>"Utah",'VT'=>"Vermont",'VA'=>"Virginia",'WA'=>"Washington",'WV'=>"West Virginia",'WI'=>"Wisconsin",'WY'=>"Wyoming");
	
		
		$statesCURL;
		foreach( $address_details as $ss)
		{
			//explode($ss["address"]
			foreach( $states_arr as $k=>$v)
			{
				//$apos = strpos($ss["address"],', '.$k.' ');
				$apos = strpos($ss["address"],' '.$k.' ');
				
				if ($apos!==false)
				{
					$i=$apos-1;
					while($ss["address"][$i]!="\n" && $i>0)
					{
						$i--;
					}
					//$city=trim(substr($ss["address"],$i,$apos-$i));
					$city=trim(trim(substr($ss["address"],$i,$apos-$i),', \n\t'));
					if (!in_array($city,$cities[$k])) $cities[$k][]=$city;
					
					
					
					 if (!in_array($k,$statesCURL)) 
					 {
					 	$statesCURL[]=$k;
					 	//$cities[$k]=$city;
					 }
				 }
			}
		}
	//var_dump($_SESSION);
	
	if ($debug) 
	{echo "CURL: ";var_dump($statesCURL);var_dump($cities);}
	
	
	
	
	
	
	
	
	
	
	
	
	
	if ($debug) echo "<br/><br/><b>Driver Licenses:</b><br/><br/>";
		$pos= strpos($bas,"Driver Licenses");
		
		if ($pos === false) {
	    if ($debug) echo "'Driver Licenses' section was not found in the data";
	} else {
		
		$pos= strpos($bas,"\n",$pos);
		$pos= strpos($bas,"\n",$pos);
		
	$nextEmptyLine=strpos($bas,"records found",$pos);
	
		
		$p2= strpos($bas, "\n",$pos);
		
		for ($i=1;$i<60;$i++)
		{
			$p3=strpos($bas, "$i: ",$p2);
			if ($p3 === false || $p3>$nextEmptyLine) 
			{
				break;
			}
			$pstart=$p3;
			$pstop=strpos($bas, ($i+1).": ",$p2);
			if($pstop===false) $pstop=999999999999;
			
			$p3=strpos($bas, "Name:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3) $drive[$i]["name"]=trim(substr($bas,$p3+5,$p4-$p3-5));

			
			
			$p3=strpos($bas, "SSN:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3) $drive[$i]["ssn"]=trim(substr($bas,$p3+5,$p4-$p3-5));
			
			
			
			$p3=strpos($bas, "Gender:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false) $drive[$i]["gender"]=trim(substr($bas,$p3+8,$p4-$p3-8));
			
			
			$p3=strpos($bas, "Race:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3) $drive[$i]["race"]=trim(substr($bas,$p3+5,$p4-$p3-5));
			
			
			$p3=strpos($bas, "Registration Date:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3) $drive[$i]["regdate"]=trim(substr($bas,$p3+18,$p4-$p3-18));
			
			$p3=strpos($bas, "Height:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3) $drive[$i]["height"]=trim(substr($bas,$p3+7,$p4-$p3-7));
			
			
			$p3=strpos($bas, "Party Affiliation:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3) $drive[$i]["party"]=trim(substr($bas,$p3+18,$p4-$p3-18));
			
			
			
			$p3=strpos($bas, "DOB:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3) $drive[$i]["dob"]=trim(substr($bas,$p3+5,$p4-$p3-5));
			
			
			
			$p3=strpos($bas, "Address:",$pstart);
			$p4=strpos($bas, "Data source:",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3)
			{
				 $drive[$i]["address"]=trim(substr($bas,$p3+8,$p4-$p3-8));
				 //$drive[$i]["address"]=str_replace("\n", " ", $drive[$i]["address"]);
				 //$drive[$i]["address"]=str_replace("\t", " ", $drive[$i]["address"]);
			  	 $drive[$i]["address"]=str_replace("  ", "", $drive[$i]["address"]);
			}
			
			
			$p3=strpos($bas, ":",$pstart);
			$p4=strpos($bas, "Driver",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false  && $pstop>$p3) $drive[$i]["state"]=trim(substr($bas,$p3+1,$p4-$p3-1));
		
			/*
			if ($debug) echo "Drive state $i: \t\t{$drive[$i]["state"]}<br/>";
			if ($debug) echo "Drive name $i: \t\t{$drive[$i]["name"]}<br/>";
			if ($debug) echo "Drive SSN $i: \t\t{$drive[$i]["ssn"]}<br/>";
			if ($debug) echo "Drive gender $i: \t{$drive[$i]["gender"]}<br/>";
			if ($debug) echo "Drive DOB $i: \t\t{$drive[$i]["dob"]}<br/>";
			if ($debug) echo "Drive race $i: \t\t{$drive[$i]["race"]}<br/>";
			if ($debug) echo "Height $i: \t\t{$drive[$i]["height"]}<br/>";
			if ($debug) echo "Registration date $i: \t{$drive[$i]["regdate"]}<br/>";
			if ($debug) echo "Party Affiliation $i: \t{$drive[$i]["party"]}<br/>";
			if ($debug) echo "Drive address $i: \n{$drive[$i]["address"]}<br/>";
			//if ($debug) echo "pstart={$pstart}, pstop={$pstop}, nextEmptyLine=$nextEmptyLine<br/>";
			if ($debug) echo "<br/>";
			*/
			if ($debug) print_r($drive);
		}
	
	    
	}
	
	
	
	
	
	
	
	
	
	
	
	
		
	if ($debug) echo "<br/><br/><b>Motor Vehicle Registrations:</b><br/><br/>";
		$pos= strpos($bas,"Motor Vehicle Registrations");
		
		if ($pos === false) {
	    if ($debug) echo "'Motor Vehicle Registrations' section was not found in the data";
	} else {
		
		$pos= strpos($bas,"\n",$pos);
		$pos= strpos($bas,"\n",$pos);
		
	$nextEmptyLine=strpos($bas,"records found",$pos);
	
		
		$p2= strpos($bas, "\n",$pos);
		
		for ($i=1;$i<60;$i++)
		{
			$p3=strpos($bas, "$i: ",$p2);
			if ($p3 === false || $p3>$nextEmptyLine) 
			{
				break;
			}
			$pstart=$p3;
			$pstop=strpos($bas, ($i+1).": ",$p2);
			if($pstop===false) $pstop=999999999999;
			
			$p3=strpos($bas, "Registrant:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["registrant"]=trim(substr($bas,$p3+11,$p4-$p3-11));
			
			
			$p3=strpos($bas, "DOB:",$pstart);$dd=strlen("DOB:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["dob"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Original Registration Date:",$pstart);$dd=strlen("Original Registration Date:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["OriginalRegistrationDate"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "         Registration Date:",$pstart);$dd=strlen("         Registration Date:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["RegistrationDate"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Registration Expiration Date:",$pstart);
			$dd=strlen("Registration Expiration Date:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["RegistrationExpirationDate"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Decal Number:",$pstart);$dd=strlen("Decal Number:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["DecalNumber"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "VIN:",$pstart);$dd=strlen("VIN:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["VIN"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Class:",$pstart);$dd=strlen("Class:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["Class"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Model Year:",$pstart);$dd=strlen("Model Year:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["ModelYear"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Make:",$pstart);$dd=strlen("Make:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["Make"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Model:",$pstart);$dd=strlen("Model:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["Model"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Series:",$pstart);$dd=strlen("Series:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["Series"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Body Style:",$pstart);$dd=strlen("Body Style:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["BodyStyle"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Color:",$pstart);$dd=strlen("Color:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["Color"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Weight:",$pstart);$dd=strlen("Weight:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["Weight"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "License Plate Type:",$pstart);$dd=strlen("License Plate Type:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["LicensePlateType"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Previous Plate Number:",$pstart);$dd=strlen("Previous Plate Number:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["PreviousPlateNumber"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Previous Plate State:",$pstart);$dd=strlen("Previous Plate State:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["PreviousPlateState"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "License Plate Number:",$pstart);$dd=strlen("License Plate Number:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["LicensePlateNumber"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Plate State:",$pstart);$dd=strlen("Plate State:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $vehicle_regs[$i]["PlateState"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			
			
			
			$p3=strpos($bas, "Address:",$pstart);
			$p4=strpos($bas, "                                                  ",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3)
			{
				 $vehicle_regs[$i]["address"]=trim(substr($bas,$p3+8,$p4-$p3-8));
				 //$drive[$i]["address"]=str_replace("\n", " ", $drive[$i]["address"]);
				 //$drive[$i]["address"]=str_replace("\t", " ", $drive[$i]["address"]);
			  	 $vehicle_regs[$i]["address"]=str_replace("  ", "", $vehicle_regs[$i]["address"]);
			}
			
			
			$p3=strpos($bas, ":",$pstart);
			$p4=strpos($bas, "Driver",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			//if ($p3 !== false  && $pstop>$p3) $vehicle_regs[$i]["state"]=trim(substr($bas,$p3+1,$p4-$p3-1));
		
			//if ($debug) echo "Vehicle Registration registrant $i: \t\t{$vehicle_regs[$i]["registrant"]}<br/>";
			//if ($debug) echo "Vehicle Registration name $i: \t\t{$vehicle_regs[$i]["name"]}<br/>";
			//if ($debug) echo "Vehicle Registration address $i: \n{$vehicle_regs[$i]["address"]}<br/>";
		
			//if ($debug) echo "<br/>";
		}
		if ($debug) var_dump($vehicle_regs);
		$_SESSION['motorVehicles'] = $vehicle_regs;
	    
	}
	
	
	
	
	
	
	
	
	
	
		
	
		
	if ($debug) echo "<br/><br/><b>Boats:</b><br/><br/>";
		$pos= strpos($bas,"Boats -");
		
		if ($pos === false) {
	    if ($debug) echo "'Boat' section was not found in the data";
	} else {
		
		$pos= strpos($bas,"\n",$pos);
		$pos= strpos($bas,"\n",$pos);
		
	$nextEmptyLine=strpos($bas,"records found",$pos);
	
		
		$p2= strpos($bas, "\n",$pos);
		
		for ($i=1;$i<60;$i++)
		{
			$p3=strpos($bas, "$i: ",$p2);
			if ($p3 === false || $p3>$nextEmptyLine) 
			{
				break;
			}
			$pstart=$p3;
			$pstop=strpos($bas, ($i+1).": ",$p2);
			if($pstop===false) $pstop=999999999999;
			
			/*$p3=strpos($bas, "Registrant:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["registrant"]=trim(substr($bas,$p3+11,$p4-$p3-11));*/
			
			
			$p3=strpos($bas, "State:",$pstart);$dd=strlen("State:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["State"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Registration Number:",$pstart);$dd=strlen("Registration Number:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["Registration Number"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Registration Issue Date:",$pstart);$dd=strlen("Registration Issue Date:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["Registration Issue Date"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Registration Expiration Date:",$pstart);
			$dd=strlen("Registration Expiration Date:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["Registration Expiration Date"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Vessel Make:",$pstart);$dd=strlen("Vessel Make:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["Vessel Make"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Hull Type:",$pstart);$dd=strlen("Hull Type:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["Hull Type"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Use:",$pstart);$dd=strlen("Use:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["Use"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Propulsion Type:",$pstart);$dd=strlen("Propulsion Type:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["Propulsion Type"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Vessel Year:",$pstart);$dd=strlen("Vessel Year:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["Vessel Year"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Hull Identification Number:",$pstart);$dd=strlen("Hull Identification Number:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["Hull Identification Number"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Length (Ft-In):",$pstart);$dd=strlen("Length (Ft-In):");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["Length"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Date Last Seen:",$pstart);$dd=strlen("Date Last Seen:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["Date Last Seen"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Name:",$pstart);$dd=strlen("Name:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["Name"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			
			$p3=strpos($bas, "Address:",$pstart);
			$p4=strpos($bas, "Title Information",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3)
			{
				 $boats[$i]["address"]=trim(substr($bas,$p3+8,$p4-$p3-8));
			  	 $boats[$i]["address"]=str_replace("  ", "", $boats[$i]["address"]);
			}
			
			
			$p3=strpos($bas, ":",$pstart);
			$p4=strpos($bas, "Driver",$p3);
			
		}
		if ($debug) var_dump($boats);
		$_SESSION['boats'] = $boats;
	    
	}
	
	
	
	
	
	
	
	
		
		
	if ($debug) echo "<br/><br/><b>Aircraft:</b><br/><br/>";
		$pos= strpos($bas,"Aircraft -");
		
		if ($pos === false) {
	    if ($debug) echo "'Aircraft' section was not found in the data";
	} else {
		
		$pos= strpos($bas,"\n",$pos);
		$pos= strpos($bas,"\n",$pos);
		
	$nextEmptyLine=strpos($bas,"records found",$pos);
	
		
		$p2= strpos($bas, "\n",$pos);
		
		for ($i=1;$i<60;$i++)
		{
			$p3=strpos($bas, "$i: ",$p2);
			if ($p3 === false || $p3>$nextEmptyLine) 
			{
				break;
			}
			$pstart=$p3;
			$pstop=strpos($bas, ($i+1).": ",$p2);
			if($pstop===false) $pstop=999999999999;
			
			/*$p3=strpos($bas, "Registrant:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["registrant"]=trim(substr($bas,$p3+11,$p4-$p3-11));*/
			
			
			$p3=strpos($bas, "Tail Number:",$pstart);$dd=strlen("Tail Number:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Tail Number"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Status:",$pstart);$dd=strlen("Status:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Status"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Date First:",$pstart);$dd=strlen("Date First:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Date First"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Date Last:",$pstart);
			$dd=strlen("Date Last:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Date Last"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Last Action Date:",$pstart);$dd=strlen("Last Action Date:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Last Action Date"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Manufacturer:",$pstart);$dd=strlen("Manufacturer:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Manufacturer"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Model/Series:",$pstart);$dd=strlen("Model/Series:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Model/Series"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Type:",$pstart);$dd=strlen("Type:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Type"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Weight:",$pstart);$dd=strlen("Weight:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Weight"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Number of Seats:",$pstart);$dd=strlen("Number of Seats:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Number of Seats"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Category:",$pstart);$dd=strlen("Category:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Category"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Certification:",$pstart);$dd=strlen("Certification:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Certification"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Number of Engines:",$pstart);$dd=strlen("Number of Engines:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Number of Engines"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Engine Type:",$pstart);$dd=strlen("Engine Type:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Engine Type"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Engine Manufacturer:",$pstart);$dd=strlen("Engine Manufacturer:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Engine Manufacturer"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Engine Model:",$pstart);$dd=strlen("Engine Model:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Engine Model"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Engine Horsepower:",$pstart);$dd=strlen("Engine Horsepower:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Engine Horsepower"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Engine Fuel Consumption:",$pstart);$dd=strlen("Engine Fuel Consumption:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $aircraft[$i]["Engine Fuel Consumption"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
		
			
	
			
			$p3=strpos($bas, ":",$pstart);
			$p4=strpos($bas, "Driver",$p3);
			
		}
		if ($debug) var_dump($aircraft);
		$_SESSION['aircraft'] = $aircraft;
	    
	}
	
	
	
	
	
	
	
	
	
	
	
	
	
	if ($debug) echo "<br/><br/><b>Bankruptcy Information:</b><br/><br/>";
		$pos= strpos($bas,"Bankruptcy Information -");
		
		if ($pos === false) {
	    if ($debug) echo "'Bankruptcy Information' section was not found in the data";
	} else {
		
		$pos= strpos($bas,"\n",$pos);
		$pos= strpos($bas,"\n",$pos);
		
	$nextEmptyLine=strpos($bas,"records found",$pos);
	
		
		$p2= strpos($bas, "\n",$pos);
		
		for ($i=1;$i<60;$i++)
		{
			$p3=strpos($bas, "$i: ",$p2);
			if ($p3 === false || $p3>$nextEmptyLine) 
			{
				break;
			}
			$pstart=$p3;
			$pstop=strpos($bas, ($i+1).": ",$p2);
			if($pstop===false) $pstop=999999999999;
			
			/*$p3=strpos($bas, "Registrant:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["registrant"]=trim(substr($bas,$p3+11,$p4-$p3-11));*/
			
			
			$p3=strpos($bas, "Name:",$pstart);$dd=strlen("Name:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $bankrupcy[$i]["Name"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Address:",$pstart);$dd=strlen("Address:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $bankrupcy[$i]["Address"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "SSN:",$pstart);$dd=strlen("SSN:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $bankrupcy[$i]["SSN"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Type:",$pstart);
			$dd=strlen("Type:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $bankrupcy[$i]["Type"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Case Number:",$pstart);$dd=strlen("Case Number:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $bankrupcy[$i]["Case Number"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Court:",$pstart);$dd=strlen("Court:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $bankrupcy[$i]["Court"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Filing Date:",$pstart);$dd=strlen("Filing Date:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $bankrupcy[$i]["Filing Date"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Filing Type:",$pstart);$dd=strlen("Filing Type:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $bankrupcy[$i]["Filing Type"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Meeting Date:",$pstart);$dd=strlen("Meeting Date:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $bankrupcy[$i]["Meeting Date"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Meeting Time:",$pstart);$dd=strlen("Meeting Time:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $bankrupcy[$i]["Meeting Time"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Status:",$pstart);$dd=strlen("Status:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $bankrupcy[$i]["Status"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Status Date:",$pstart);$dd=strlen("Status Date:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $bankrupcy[$i]["Status Date"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$pstart=strpos($bas, "Trustee Information",$pstart);		
			$p3=strpos($bas, "Name",$pstart);$dd=strlen("Name:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $bankrupcy[$i]["Nametr"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Address:",$pstart);$dd=strlen("Address:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $bankrupcy[$i]["Addresstr"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$pstart=strpos($bas, "Attorney Information",$pstart);
			$p3=strpos($bas, "Name:",$pstart);$dd=strlen("Name:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $bankrupcy[$i]["Namea"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
		
			
		}
		if ($debug) var_dump($bankrupcy);
	    
	}
	
	
	?>


	<?
	
	
	
	
	
	
	
	
		if ($debug) echo "<br/><br/><b>Business Associates:</b><br/><br/>";
		$pos= strpos($bas,"Business Associates -");
		
		if ($pos === false) {
	    if ($debug) echo "'Business Associates' section was not found in the data";
	} else {
		
		$pos= strpos($bas,"\n",$pos);
		$pos= strpos($bas,"\n",$pos);
		
	$nextEmptyLine=strpos($bas,"records found",$pos);
	
		
		$p2= strpos($bas, "\n",$pos);
		
		for ($i=1;$i<60;$i++)
		{
			$p3=strpos($bas, "$i: ",$p2);
			if ($p3 === false || $p3>$nextEmptyLine) 
			{
				break;
			}
			$pstart=$p3;
			$pstop=strpos($bas, ($i+1).": ",$p2);
			if($pstop===false) $pstop=999999999999;
			
			/*$p3=strpos($bas, "Registrant:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["registrant"]=trim(substr($bas,$p3+11,$p4-$p3-11));*/
			
			
			$p3=strpos($bas, "Name:",$pstart);$dd=strlen("Name:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $businessAssociates[$i]["Name"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Address:",$pstart);$dd=strlen("Address:");
			$p4=strpos($bas, "Status:",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3)
			{
				 $businessAssociates[$i]["Address"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			  	 $businessAssociates[$i]["Address"]=str_replace("  ", "", $businessAssociates[$i]["Address"]);
			}
			
			
			
			$p3=strpos($bas, "Status:",$pstart);$dd=strlen("Status:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $businessAssociates[$i]["Status"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "State:",$pstart);$dd=strlen("State:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $businessAssociates[$i]["State"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Corporation Number:",$pstart);$dd=strlen("Corporation Number:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $businessAssociates[$i]["Corporation Number"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Descriptive Status:",$pstart);$dd=strlen("Descriptive Status:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $businessAssociates[$i]["Descriptive Status"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Title:",$pstart);$dd=strlen("Title:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $businessAssociates[$i]["Title"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Record Type:",$pstart);$dd=strlen("Record Type:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $businessAssociates[$i]["Record Type"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Record Date:",$pstart);$dd=strlen("Record Date:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $businessAssociates[$i]["Record Date"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Filing Date:",$pstart);$dd=strlen("Filing Date:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $businessAssociates[$i]["Filing Date"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
		
		
			
		}
		if ($debug) var_dump($businessAssociates);
	    
	}
	
	
	
	
	
	
	
	
	
	
	
	
	
	if ($debug) echo "<br/><br/><b>UCC Liens:</b><br/><br/>";
		$pos= strpos($bas,"UCC Liens -");
		
		if ($pos === false) {
	    if ($debug) echo "'UCC Liens' section was not found in the data";
	} else {
		
		$pos= strpos($bas,"\n",$pos);
		$pos= strpos($bas,"\n",$pos);
		
	$nextEmptyLine=strpos($bas,"records found",$pos);
	
		
		$p2= strpos($bas, "\n",$pos);
		
		for ($i=1;$i<60;$i++)
		{
			$p3=strpos($bas, "$i:",$p2);
			if ($p3 === false || $p3>$nextEmptyLine) 
			{
				break;
			}
			$pstart=$p3;
			$pstop=strpos($bas, ($i+1).": ",$p2);
			if($pstop===false) $pstop=999999999999;
			
			/*$p3=strpos($bas, "Registrant:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["registrant"]=trim(substr($bas,$p3+11,$p4-$p3-11));*/
			
			
			$p3=strpos($bas, "Name:",$pstart);$dd=strlen("Name:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $UCCliens[$i]["Name"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "SSN:",$pstart);$dd=strlen("SSN:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $UCCliens[$i]["SSN"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Address:",$pstart);$dd=strlen("Address:");
			//$p4=strpos($bas, "Secured Party Information",$p3);
			$p4=strpos($bas, "Information",$p3);
			$p4-=28;
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3)
			{
				 $UCCliens[$i]["Address"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			  	 $UCCliens[$i]["Address"]=str_replace("  ", "", $UCCliens[$i]["Address"]);
			}
			
			
			
			//$pstart=strpos($bas, "Secured Party Information",$p3);
			$pstart=strpos($bas, "Information",$p3);
			$pstart-=28;
			
			$p3=strpos($bas, "Name:",$pstart);$dd=strlen("Name:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $UCCliens[$i]["NameSecured"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Address:",$pstart);$dd=strlen("Address:");
			
			//$p4=strpos($bas, "Filing Information",$p3);
			$p4=strpos($bas, "Information",$p3);
			$p4-=20;
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3)
			{
				 $UCCliens[$i]["AddressSecured"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			  	 $UCCliens[$i]["AddressSecured"]=str_replace("  ", "", $UCCliens[$i]["AddressSecured"]);
			}
			
		//	$pstart=strpos($bas, "Information",$p3);
				$pstart=strpos($bas, "Information",$p3);
			$pstart-=20;
			
			$p3=strpos($bas, "Filing Jurisdiction:",$pstart);$dd=strlen("Filing Jurisdiction:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $UCCliens[$i]["Filing Jurisdiction"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Original Filing Number:",$pstart);$dd=strlen("Original Filing Number:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $UCCliens[$i]["Original Filing Number"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Original Filing Date:",$pstart);
			$dd=strlen("Original Filing Date:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $UCCliens[$i]["Original Filing Date"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Type",$pstart);$dd=strlen("Type:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $UCCliens[$i]["Type"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
		
			
					
			$p3=strpos($bas, "Date",$pstart);$dd=strlen("Date:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $UCCliens[$i]["Date"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
		
			$p3=strpos($bas, "Number",$pstart);$dd=strlen("Number:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $UCCliens[$i]["Number"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Filing Agency",$pstart);$dd=strlen("Filing Agency:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $UCCliens[$i]["Filing Agency"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Address:",$pstart);$dd=strlen("Address:");
			//$p4=strpos($bas, "Collateral Information",$p3);
			$p4=strpos($bas, "Information",$p3);
			$p4-=20;
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3)
			{
				 $UCCliens[$i]["AddressFiling"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			  	 $UCCliens[$i]["AddressFiling"]=str_replace("  ", "", $UCCliens[$i]["AddressFiling"]);
			}
			
			
			$p3=strpos($bas, "Description:",$pstart);$dd=strlen("Description:");
			$p4=strpos($bas, "\n",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3)
			{
				 $UCCliens[$i]["Description"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			  	 $UCCliens[$i]["Description"]=str_replace("  ", "", $UCCliens[$i]["Description"]);
			}
			
		
			
		}
		if ($debug) {echo "UCC Liens: ";var_dump($UCCliens);};
		$_SESSION['ucc'] = $UCCliens;
	    
	}
	
	
	


	
		if ($debug) echo "<br/><br/><b>Fictitious Businesses:</b><br/><br/>";
		$pos= strpos($bas,"Fictitious Businesses -");
		
		if ($pos === false) {
	    if ($debug) echo "'Fictitious Businesses' section was not found in the data";
	} else {
		
		$pos= strpos($bas,"\n",$pos);
		$pos= strpos($bas,"\n",$pos);
		
	$nextEmptyLine=strpos($bas,"records found",$pos);
	
		
		$p2= strpos($bas, "\n",$pos);
		
		for ($i=1;$i<60;$i++)
		{
			$p3=strpos($bas, "$i: ",$p2);
			if ($p3 === false || $p3>$nextEmptyLine) 
			{
				break;
			}
			$pstart=$p3;
			$pstop=strpos($bas, ($i+1).": ",$p2);
			if($pstop===false) $pstop=999999999999;
			
			/*$p3=strpos($bas, "Registrant:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["registrant"]=trim(substr($bas,$p3+11,$p4-$p3-11));*/
			
			
			$p3=strpos($bas, "Name:",$pstart);$dd=strlen("Name:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $fictBusiness[$i]["Name"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Office Address:",$pstart);$dd=strlen("Office Address:");
			$p4=strpos($bas, "Jurisdiction:",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3)
			{
				 $fictBusiness[$i]["Office Address"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			  	 $fictBusiness[$i]["Office Address"]=str_replace("  ", "", $fictBusiness[$i]["Office Address"]);
			}
			
			
			
			$p3=strpos($bas, "Jurisdiction:",$pstart);$dd=strlen("Jurisdiction:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $fictBusiness[$i]["Jurisdiction"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Type:",$pstart);$dd=strlen("Type:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $fictBusiness[$i]["Type"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Filing Number:",$pstart);
			$dd=strlen("Filing Number:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $fictBusiness[$i]["Filing Number"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Filing Date:",$pstart);$dd=strlen("Filing Date:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $fictBusiness[$i]["Filing Date"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
		
			
			
			$pstart=strpos($bas, "Contact Information",$pstart);		
			$p3=strpos($bas, "Name",$pstart);$dd=strlen("Name:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $fictBusiness[$i]["Namec"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Address:",$pstart);
			$p4=strpos($bas, "Contact Type:",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3)
			{
				 $fictBusiness[$i]["Address"]=trim(substr($bas,$p3+8,$p4-$p3-8));
			  	 $fictBusiness[$i]["Address"]=str_replace("  ", "", $fictBusiness[$i]["Address"]);
			}
			
			
		
			$pstart=strpos($bas, "Contact Type",$pstart);
			$p3=strpos($bas, "Contact Type:",$pstart);$dd=strlen("Contact Type:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $fictBusiness[$i]["Contact Type"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
		
			
		}
		if ($debug) var_dump($fictBusiness);
	    
	}
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	if ($debug) echo "<br/><br/><b>Judgments/Liens:</b><br/><br/>";
		$pos= strpos($bas,"Judgments/Liens -");
		
		if ($pos === false) {
	    if ($debug) echo "'Judgments/Liens' section was not found in the data";
	} else {
		
		$pos= strpos($bas,"\n",$pos);
		$pos= strpos($bas,"\n",$pos);
		
	$nextEmptyLine=strpos($bas,"records found",$pos);
	
		
		$p2= strpos($bas, "\n",$pos);
		
		for ($i=1;$i<60;$i++)
		{
			$p3=strpos($bas, "$i: ",$p2);
			if ($p3 === false || $p3>$nextEmptyLine) 
			{
				break;
			}
			$pstart=$p3;
			$pstop=strpos($bas, ($i+1).": ",$p2);
			if($pstop===false) $pstop=999999999999;
			
			/*$p3=strpos($bas, "Registrant:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["registrant"]=trim(substr($bas,$p3+11,$p4-$p3-11));*/
			
			
			$p3=strpos($bas, "Name:",$pstart);$dd=strlen("Name:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $judgementLiens[$i]["Name1"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "SSN:",$pstart);$dd=strlen("SSN:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $judgementLiens[$i]["SSN1"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Address:",$pstart);$dd=strlen("Address:");
			$p4=strpos($bas, "                                                    ",$p3);
			//$p4=strpos($bas, "Debtor 2",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3)
			{
				 $judgementLiens[$i]["Address1"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			  	 $judgementLiens[$i]["Address1"]=str_replace("  ", "", $judgementLiens[$i]["Address1"]);
			}
			
			$pstart=strpos($bas, "Debtor 2",$pstart);
			if ($pstart !== false && $pstop>$pstart)
			{
				
						$p3=strpos($bas, "Name:",$pstart);$dd=strlen("Name:");
					$p4=strpos($bas, "\n",$p3);
					if ($p3 !== false && $pstop>$p3) $judgementLiens[$i]["Name2"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
					
					$p3=strpos($bas, "SSN:",$pstart);$dd=strlen("SSN:");
					$p4=strpos($bas, "\n",$p3);
					if ($p3 !== false && $pstop>$p3) $judgementLiens[$i]["SSN2"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
					
					
					$p3=strpos($bas, "Address:",$pstart);$dd=strlen("Address:");
					$p4=strpos($bas, "                                                    ",$p3);
					//$p4=strpos($bas, "Creditor Information",$p3);
					//if ($debug) echo "p3=$p3,p4=$p4<br/>";
					if ($p3 !== false && $pstop>$p3)
					{
						 $judgementLiens[$i]["Address2"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
					  	 $judgementLiens[$i]["Address2"]=str_replace("  ", "", $judgementLiens[$i]["Address2"]);
					}
				
			}
			
			$pstart=strpos($bas, "Creditor Information",$pstart);
			
			$p3=strpos($bas, "Name:",$pstart);$dd=strlen("Name:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $judgementLiens[$i]["Namec"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Amount:",$pstart);$dd=strlen("Amount:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $judgementLiens[$i]["Amount"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Filing Date:",$pstart);$dd=strlen("Filing Date:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $judgementLiens[$i]["Filing Date"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Case Number:",$pstart);$dd=strlen("Case Number:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $judgementLiens[$i]["Case Number"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Filing Status:",$pstart);$dd=strlen("Filing Status:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $judgementLiens[$i]["Filing Status"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
		
			$p3=strpos($bas, "Date:",$pstart);$dd=strlen("Date:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $judgementLiens[$i]["Date"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Type:",$pstart);$dd=strlen("Type:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $judgementLiens[$i]["Type"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Agency State:",$pstart);$dd=strlen("Agency State:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $judgementLiens[$i]["Agency State"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			
		
			
		}
		if ($debug) var_dump($judgementLiens);
		$_SESSION['judgementLiens'] = $judgementLiens;
	    
	}
	
	
	
	
	
	
	
	
	
	
	
		if ($debug) echo "<br/><br/><b>Real Property:</b><br/><br/>";
		$pos= strpos($bas,"Real Property -");
		
		if ($pos === false) {
	    if ($debug) echo "'Real Property' section was not found in the data";
	} else {
		
		$pos= strpos($bas,"\n",$pos);
	//	$pos= strpos($bas,"\n",$pos);
	
	$p2=$pos;// strpos($bas, "\n",$pos);
		
	$nextEmptyLine=strpos($bas,"records found",$pos);
	
		
		
		
		for ($i=1;$i<60;$i++)
		{
			$p3=strpos($bas, "$i: ",$p2);
			if ($p3 === false || $p3>$nextEmptyLine) 
			{
				break;
			}
			$p3+=3;
			$pstart=$p3;
			$pstop=strpos($bas, ($i+1).": ",$p2);
			if($pstop===false || $pstop>$nextEmptyLine) $pstop=$nextEmptyLine-32;
			
			/*$p3=strpos($bas, "Registrant:",$pstart);
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $boats[$i]["registrant"]=trim(substr($bas,$p3+11,$p4-$p3-11));*/
			
			$realProperty[$i]=trim(substr($bas,$pstart,$pstop-$pstart));
			
		
			
		}
		if ($debug) var_dump($realProperty);
		$_SESSION['realProperty'] = serialize($realProperty);
	    
	}
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
			
	if ($debug) echo "<br/><br/><b>Employment:</b><br/><br/>";
		$pos= strpos($bas,"\nEmployment   "); 
		
		if ($pos === false) {
	    if ($debug) echo "'Employment' section was not found in the data";
	} else {
		
		$pos= strpos($bas,"\n",$pos+1);
		//if ($debug) var_dump($pos);
		
	$nextEmptyLine=strpos($bas,"records found",$pos);
	//if ($debug) var_dump($nextEmptyLine);
		
		$p2= $pos; 
		
		for ($i=1;$i<60;$i++)
		{
			//if ($debug) echo "xxxxxxxxxxxxx";
			$p3=strpos($bas, "$i:",$p2);//if ($debug) var_dump($p3); if ($debug) var_dump($nextEmptyLine); 
			if ($p3 === false || $p3>$nextEmptyLine) 
			{
				//if ($debug) echo "z";
				break;
			}
			$pstart=$p3;
			$pstop=strpos($bas, ($i+1).": ",$p2);
			if($pstop===false) $pstop=999999999999;
	
			
			$p3=strpos($bas, "Company Name:",$pstart);$dd=strlen("Company Name:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $employment[$i]["CompanyName"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "   Name:",$pstart);$dd=strlen("   Name:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $employment[$i]["Name"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Title:",$pstart);$dd=strlen("Title:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $employment[$i]["Title"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "SSN:",$pstart);$dd=strlen("SSN:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $employment[$i]["SSN"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
                        
                        $p3=strpos($bas, "Phone:",$pstart);$dd=strlen("Phone:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $employment[$i]["Phone"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
                        
                        $p3=strpos($bas, "Address:",$pstart);$dd=strlen("Address:");
			$p4=strpos($bas, "\n",$p3);
                        $p4=strpos($bas, "\n",$p4+1);
			if ($p3 !== false && $pstop>$p3) $employment[$i]["Address"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			$p3=strpos($bas, "Confidence:",$pstart);$dd=strlen("Confidence:");
			$p4=strpos($bas, "\n",$p3);
			if ($p3 !== false && $pstop>$p3) $employment[$i]["Confidence"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			/*
			$p3=strpos($bas, "Address:",$pstart);
			$p4=strpos($bas, "                                                  ",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3)
			{
				 $vehicle_regs[$i]["address"]=trim(substr($bas,$p3+8,$p4-$p3-8));
				 //$drive[$i]["address"]=str_replace("\n", " ", $drive[$i]["address"]);
				 //$drive[$i]["address"]=str_replace("\t", " ", $drive[$i]["address"]);
			  	 $vehicle_regs[$i]["address"]=str_replace("  ", "", $vehicle_regs[$i]["address"]);
			}
			*/
			
	
		}
		if ($debug) var_dump($employment);
		$_SESSION['employers'] = $employment;
	    //var_dump($employment);die();
	}
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
			
	if ($debug) echo "<br/><br/><b>Potential Relatives:</b><br/><br/>";
		$pos= strpos($bas,"Potential Relatives");
		
		if ($pos === false) {
	    if ($debug) echo "'Potential Relatives' section was not found in the data";
	} else {
		
		$pp1=strpos($bas, "No. ",$pos);
			$pp2=strpos($bas, "Full Name",$pp1);
			$offsetFullName=$pp2-$pp1;
			$pp3=strpos($bas, "Address/Phone",$pp1);
			$offsetAddress=$pp3-$pp1;  //how many symbols from start of the line for Address/Phone
		
			$nextEmptyLine=strpos($bas,"records found",$pp3);
	
		
		//$p2= strpos($bas, "\n",$pos);
                $p2= strpos($bas, "Address/Ph",$pos);
                $p_begin = $p3 = $p2;
		
		for ($i=1;$i<60;$i++)
		{
			//$p3=strpos($bas, "$i. ",$p2);
                        //$p3=strpos($bas, "\n\n",$p3);
                        $p_begin=strpos($bas, "\n\n",$p_begin+1);
                        $p3 = $p_begin;
			//if ($debug) echo "p3=$p3,nextEmptyLine=$nextEmptyLine<br/>";
			if ($p3 === false || $p3+85>$nextEmptyLine) 
			{
				break;
			}
                        $p3=$p3+1;
			$pstart=$p3; //where 3: is
			//$pstop=strpos($bas, ($i+1).". ",$p2);//if we are doing 3: and DOB is missing prevent getting DOB from #4 
			$pstop=strpos($bas, "\n\n",$p3+2);
                        if($pstop===false) $pstop=999999999999;//if 3: exists but 4: does not
			
			//echo "$p3 $pstop";die();
			
			
			
			
			$p3=$pstart+$offsetFullName;
			$p4=strpos($bas, "  ",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3) $PotentialRelatives[$i]["fullname"]=trim(substr($bas,$p3,$p4-$p3));
			
		
			
			
			$p3=strpos($bas, "SSN:",$pstart);$dd=strlen("SSN:");
			$p4=strpos($bas, "  ",$p3);
			if ($p3 !== false && $pstop>$p3) $PotentialRelatives[$i]["SSN"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "DOB:",$pstart);$dd=strlen("DOB:");
			$p4=strpos($bas, "  ",$p3);
			if ($p3 !== false && $pstop>$p3) $PotentialRelatives[$i]["DOB"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			$p3=strpos($bas, "Age:",$pstart);$dd=strlen("Age:");
			$p4=strpos($bas, ")",$p3);
			if ($p3 !== false && $pstop>$p3) $PotentialRelatives[$i]["Age"]=trim(substr($bas,$p3+$dd,$p4-$p3-$dd));
			
			
			/*$p3=strpos($bas, "Deceased",$pstart);
			if ($p3 !== false && $pstop>$p3) $PotentialRelatives[$i]["deceased"]="yes";
			else $PotentialRelatives[$i]["deceased"]="no";*/
			
			/*$j=$pstart+2;$prevline=$pstart;
			while ($j<$pstop && $j<$nextEmptyLine)
			{
				if ($debug) echo "$j,";
				if ($t !== false) {$prevline=$t;$t=strpos($bas, "\n",$j);}
				else break;
				//if ($t !== false) { }
				if (strlen())
				$lines[]=$t; $j=$t+2;
			}
			if ($debug) var_dump($lines);*/
			
			$end=$pstop;
			if ($nextEmptyLine<$pstop) $end=$nextEmptyLine;
			
			$s=substr($bas,$pstart,$end-$pstart);
			$lines=explode("\n", $s);
			
			
			//if ($debug) echo "offsetAddress=$offsetAddress<br/>lines=";
			//if ($debug) var_dump($lines);
			
			$seenOneAddressString=false;
			foreach($lines as $line)
			{
				if (strlen($line)<$offsetAddress) 
				{
					if ($seenOneAddressString) break; else continue;
				}
				else 
				{
					$PotentialRelatives[$i]["address"].="\n".trim(substr($line,$offsetAddress));
					$seenOneAddressString=true;
				}
			}
# maria  			
##            $_SESSION['potentialRelatives'] = $PotentialRelatives;
			  unset($PotentialRelatives);
			
			/*
			
			$p3=strpos($bas, "Address:",$pstart);
			$p4=strpos($bas, "                                                  ",$p3);
			//if ($debug) echo "p3=$p3,p4=$p4<br/>";
			if ($p3 !== false && $pstop>$p3)
			{
				 $vehicle_regs[$i]["address"]=trim(substr($bas,$p3+8,$p4-$p3-8));
				 //$drive[$i]["address"]=str_replace("\n", " ", $drive[$i]["address"]);
				 //$drive[$i]["address"]=str_replace("\t", " ", $drive[$i]["address"]);
			  	 $vehicle_regs[$i]["address"]=str_replace("  ", "", $vehicle_regs[$i]["address"]);
			}
			*/
			
		
		}
		//if ($debug) 
                //    var_dump($PotentialRelatives);
                //    die();
	}
	
	unset($bas);
	
    ///$dirName = '/file_uploads/';
    
	/*
    if (move_uploaded_file($_FILES['myFile']['tmp_name'], $dirName . $fileName)){
?>

<b>The uploaded file has been saved successfully.</b>

<?php
    }
    else{
?>

<b>An error occurred when we tried to save the uploaded file.</b>

<?php
    }
    
    */
    if ($debug) 
	{
		ob_end_flush(); die();
	}
  }



}
?>
</pre>








<?




 //$width=600; 

  if (isset($_REQUEST["SearchStates"]))//($ispdf)
{
	ob_end_clean();
	ob_start();
}
 


$tablestyle='border="1"  cellpadding="4" cellspacing="0" style="border-color: rgb(20, 20, 110);" ';
$termslinestyle='font-size:10pt;';
$tableheaderstyle='font-size:14pt;border: none;border-color: rgb(20, 20, 110);background-color: rgb(20, 20, 110);color: rgb(255, 255, 255);text-transform: uppercase;';
$tableheaderstyle2='border: none;border-color: rgb(20, 20, 110);background-color: rgb(20, 20, 110);color: rgb(255, 255, 255);text-transform: uppercase;';

$tableheaderstyleTR="border-color: rgb(20, 20, 110);";
?>

<b>ASSET RECOVERY REPORT</b>

<table <?=$tablestyle?> >
<thead>
	
	<tr  style="<?=$tableheaderstyleTR?>"  >
		<th colspan="4" style="<?=$tableheaderstyle?>" >
		<b>Name of Decedent</b>
		</th>
	</tr>
	
	
	<tr  style="<?=$tableheaderstyleTR?>" >
	
	
		<th style="<?=$tableheaderstyle2?>" >
		Full Name
		</th>
		
		<th style="<?=$tableheaderstyle2?>" >
		Last Address
		</th>
		
		<th style="<?=$tableheaderstyle2?>" >
		D.O.B.
		</th>
		
		
		<th style="<?=$tableheaderstyle2?>" >
		Social Security
		</th>
		
		
	</tr>
</thead>
<tbody>
	<tr>
	
	
		<td>
		<?=$name?>
		</td>
		
		<td>
		<?=nl2br($address)?>
		</td>
		
		
		<td>
		<?=$DOB?>
		</td>
		
		
		<td>
		<?=$SSN?>
		</td>
		
		
	</tr>
</tbody>
</table><p>&nbsp;</p>



















<? if (false)//(isset($nameVariations))
{?>

<table <?=$tablestyle?> >
<thead>
	
	
	
	<tr  style="<?=$tableheaderstyleTR?>" border="0">
		<th style="<?=$tableheaderstyle?>" >
		<b>Name Variations</b>
		</th>
	</tr>
	
	
</thead>
<tbody>
<?
	foreach($nameVariations as $ss)
	{
	?>
		
			<tr>
		
				<td>
				<?=$ss?>
				</td>

			</tr>
		
	
	<? } ?>
	</tbody>
		</table><p>&nbsp;</p>
<? }
//else noresults("Name Variations");





/*This is the section that gives a problem with the PDF*/
//echo "<pre>";
//var_dump($PotentialRelatives);
//echo "</pre>";









 



if (isset($employment))
{?>

<table <?=$tablestyle?> >
<thead>


		
	<tr>
		<th colspan="5" style="<?=$tableheaderstyle?>" >
		<b>Employment / Owners & Officers</b>
		</th>
	</tr>
	


	<tr>
	
	
		<th style="<?=$tableheaderstyle2?>" >
		CompanyName
		</th>
		
		<th style="<?=$tableheaderstyle2?>" >
		Name
		</th>
		
		<th style="<?=$tableheaderstyle2?>" >
		Title
		</th>
		
		
		<th style="<?=$tableheaderstyle2?>" >
		Phone
		</th>
		
		
		<th style="<?=$tableheaderstyle2?>" >
		Address
		</th>
		

		
		
	
	
		
	</tr>
</thead>
<tbody>
<?
	foreach($employment as $ss)
	{
	?>
		
			<tr>
		
				<td>
				<?=$ss["CompanyName"]?>
				</td>
				
				<td>
				<?=$ss["Name"]?>
				</td>
				
				<td>
				<?=$ss["Title"]?>
				</td>
				
				<td>
				<?=$ss["Phone"]?>
				</td>
				
				<td>
				<?=$ss["Address"]?>
				</td>
			
				
				

			</tr>
		
	
	<? } ?>
	
	
		<tr>
			<td colspan="5">
				<br/><br/>
			<b>What is the above information? </b><br/>
This is a list of prior employers of the deceased that were discovered by our database searches.  <br/><br/>

<b>How can this information be helpful in finding assets of the deceased?</b> <br/>
It may be possible that the deceased had prior employment that you were not aware of. These employers may have knowledge about existing insurance, retirement benefits, or other assets owed to the deceased. Many times people purchase life insurance, investments and/or other benefits through their employers.<br/><br/> 

<b>Recommendations:</b> <br/>
Contact each former employer by phone or mail, advise them of the death, and request receipt of any information concerning benefits that may have been purchased or given to the deceased during their employment.  You may be required to furnish a death certificate and/or proof of your authority to act on behalf of the deceased to get this information.  <br/><br/>


<br/><span style="<?=$termslinestyle?>">*Please read "terms and conditions" for a full explanation of the coverage and limitations of this search. </span>
				</td>
		</tr>
	
	
	</tbody>
		</table><p>&nbsp;</p>


<? }
else noresults("Employment / Owners & Officers");
 ?>







<? 



if (false)//(isset($othersSSN))
{?>
Others Using SSN<br/>
<table <?=$tablestyle?> >
<thead>
	<tr>
	
	
		<th style="<?=$tableheaderstyle2?>" >
		Full Name
		</th>
		
		<th style="<?=$tableheaderstyle2?>" >
		SSN
		</th>
		
		<th style="<?=$tableheaderstyle2?>" >
		DOB
		</th>

		
	</tr>
</thead>
<tbody>
<?
	foreach($othersSSN as $ss)
	{
	?>
		
			<tr>
		
				<td>
				<?=$ss["Full Name"]?>
				</td>
				
				<td>
				<?=$ss["SSN"]?>
				</td>
				
				<td>
				<?=$ss["DOB"]?>
				</td>
				
		
			</tr>
		
	
	<? } ?>
	</tbody>
		</table><p>&nbsp;</p>
		<b>What is the above information? </b><br/>
The above information lists persons who may be relatives of the deceased. <br/><br/>

<b>How can this information be helpful in finding assets of the deceased?</b> <br/>
This is where we will tell the user what they may be able to do with the information we have uncovered. It may include next steps on who to contact or what may be helpful to see if there are any other assets in the deceased name.<br/><br/> <br/> 


<? }

//else noresults("Others using SSN");
 ?>


















<? if (false)//(isset($drive))
{?>
Driver Licenses<br/>
<table <?=$tablestyle?> >
<thead>
	<tr>
	
	
		<th style="<?=$tableheaderstyle2?>" >
		Name
		</th>
		
		<th style="<?=$tableheaderstyle2?>" >
		SSN
		</th>
		
		<th style="<?=$tableheaderstyle2?>" >
		Gender
		</th>
		
		
		<th style="<?=$tableheaderstyle2?>" >
		Race
		</th>
		
		
		<th style="<?=$tableheaderstyle2?>" >
		Height
		</th>
		
		<th style="<?=$tableheaderstyle2?>" >
		D.O.B.
		</th>
		
		
		<th style="<?=$tableheaderstyle2?>" >
		Address
		</th>
		
		
		<th style="<?=$tableheaderstyle2?>" >
		State
		</th>
	
		
	</tr>
</thead>
<tbody>
<?
	foreach($drive as $ss)
	{
	?>
		
			<tr>
		
				<td>
				<?=$ss["name"]?>
				</td>
				
				<td>
				<?=$ss["ssn"]?>
				</td>
				
				<td>
				<?=$ss["gender"]?>
				</td>
				
				<td>
				<?=$ss["race"]?>
				</td>
				
				<td>
				<?=$ss["height"]?>
				</td>
				
				<td>
				<?=$ss["dob"]?>
				</td>
				
				<td>
				<?=nl2br($ss["address"])?>
				</td>
				
				<td>
				<?=$ss["state"]?>
				</td>
				
				

			</tr>
		
	
	<? } ?>
	</tbody>
		</table><p>&nbsp;</p>
				<b>What is the above information? </b><br/>
The above information lists persons who have used or may have used the same social security number above for any purpose including, but not limited to applying for credit, renting an apartment, applying for employment, etc.<br/><br/>

<b>How can this information be helpful in finding assets of the deceased?</b> <br/>
This is where we will tell the user what they may be able to do with the information we have uncovered. It may include next steps on who to contact or what may be helpful to see if there are any other assets in the deceased name. <br/><br/> <br/> 


<? } 
//else noresults("Driver Licenses");
?>





























<? 





if (isset($vehicle_regs))
{?>


<table <?=$tablestyle?> >
				<thead>
				
					<tr>
						<th colspan="2" style="<?=$tableheaderstyle?>" >
						<b>Motor Vehicle Registrations</b>
						</th>
					</tr>
	
	
				</thead>
				<tbody>

<?
$i=1;

	foreach($vehicle_regs as $ss)
	{
	?>
		
			
					<tr>
					
					
						<td colspan="2" style="text-align:left"  style="<?=$tableheaderstyle?>" >
						 <b><?=$i++?>: Registrant Information	</b>
						</td>
						
			
						
					</tr>
				
				
				
				
				<?if ($ss["registrant"]!=''){?><tr><td style="text-align:right" >Registrant:</td><td><?=$ss["registrant"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["dob"]!=''){?><tr><td style="text-align:right" >DOB:</td><td><?=$ss["dob"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["address"]!=''){?><tr><td style="text-align:right" >Address:</td><td><?=$ss["address"]?>&nbsp;</td></tr><?}?>
				
				<tr><th colspan="2"> Registration Information	</th></tr>
				<?if ($ss["OriginalRegistrationDate"]!=''){?><tr><td style="text-align:right" >Original Registration Date:</td><td><?=$ss["OriginalRegistrationDate"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["RegistrationDate"]!=''){?><tr><td style="text-align:right" >Registration Date:</td><td><?=$ss["RegistrationDate"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["RegistrationExpirationDate"]!=''){?><tr><td style="text-align:right" >Registration Expiration Date:</td><td><?=$ss["RegistrationExpirationDate"]?>&nbsp;</td></tr><?}?>
				
				
				
				<tr><th colspan="2"> Vehicle Information	</th></tr>
				<?if ($ss["DecalNumber"]!=''){?><tr><td style="text-align:right" >Decal Number:</td><td><?=$ss["DecalNumber"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["VIN"]!=''){?><tr><td style="text-align:right" >VIN:</td><td><?=$ss["VIN"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["Class"]!=''){?><tr><td style="text-align:right" >Class:</td><td><?=$ss["Class"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["ModelYear"]!=''){?><tr><td style="text-align:right" >Model Year:</td><td><?=$ss["ModelYear"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["Make"]!=''){?><tr><td style="text-align:right" >Make:</td><td><?=$ss["Make"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["Model"]!=''){?><tr><td style="text-align:right" >Model:</td><td><?=$ss["Model"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["Series"]!=''){?><tr><td style="text-align:right">  Series:</td><td><?=$ss["Series"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["BodyStyle"]!=''){?><tr><td style="text-align:right" >Body Style:</td><td><?=$ss["BodyStyle"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["Color"]!=''){?><tr><td style="text-align:right" >Color:</td><td><?=$ss["Color"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["Weight"]!=''){?><tr><td style="text-align:right" >Weight:</td><td><?=$ss["Weight"]?>&nbsp;</td></tr><?}?>
				
				
				<tr><th colspan="2"> Plate Information	</th></tr>
				<?if ($ss["LicensePlateType"]!=''){?><tr><td style="text-align:right" >License Plate Type:</td><td><?=$ss["LicensePlateType"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["PreviousPlateNumber"]!=''){?><tr><td style="text-align:right" >Previous PlateNumber:</td><td><?=$ss["PreviousPlateNumber"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["PreviousPlateState"]!=''){?><tr><td style="text-align:right" >Previous PlateState:</td><td><?=$ss["PreviousPlateState"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["LicensePlateNumber"]!=''){?><tr><td style="text-align:right" >License Plate Number:</td><td><?=$ss["LicensePlateNumber"]?>&nbsp;</td></tr><?}?>
				<?if ($ss["PlateState"]!=''){?><tr><td style="text-align:right" >Plate State:</td><td><?=$ss["PlateState"]?>&nbsp;</td></tr><?}?>
				
	
				
				
		
		
	
	<? } ?>
	
		<tr>
			<td colspan="2">
				<br/><br/>
				<b>What is the above information? </b><br/>
The registrations in this section identify any motor vehicles registered in the name of the deceased that were discovered by our database searches. <br/><br/>

<b>How can this information be helpful in finding assets of the deceased?</b> <br/>
Motor vehicles, if owned by the registrant are assets. You can review this information to determine which vehicles, if any, the deceased owned at the time of death. <br/><br/> 
		
<b>Recommendations:</b> <br/>
Contact the Department of Motor Vehicles to find who appears on the title to the vehicle. Many times you can transfer the title to the motor vehicle to the next of kin without having to go to probate.  If there is a loan on the vehicle make sure payments are made so the vehicle is not repossessed.  <br/><br/> <br/> 


<br/><span style="<?=$termslinestyle?>">*Please read "terms and conditions" for a full explanation of the coverage and limitations of this search. </span>
				</td>
		</tr>
	
	
	</tbody>
		</table><p>&nbsp;</p>
		
					
 

<? }
else noresults("Motor Vehicle Registrations");
 ?>











<? if (isset($aircraft))
{?>


<table <?=$tablestyle?> >
				<thead>
					<tr>
						<th colspan="2" style="<?=$tableheaderstyle?>" >
							 <b>Aircraft<br/></b>
						</th>
				
					</tr>
				</thead>
				<tbody>

<?
$i=1;

	foreach($aircraft as $ss)
	{
	?>
		
			
					<tr>
					
					
						<th colspan="2" style="text-align:left">
						 <b><?=$i++?>:</b>
						</th>
						
			
						
					</tr>
				
				
				
				<tr><th colspan="2"> Aircraft Information	</th></tr>
				
				<?if ($ss["Tail Number"]!=''){?><tr><td style="text-align:right" >Tail Number:</td><td><?=$ss["Tail Number"]?></td></tr><?}?>
				<?if ($ss["Status"]!=''){?><tr><td style="text-align:right" >Status:</td><td><?=$ss["Status"]?></td></tr><?}?>
				<?if ($ss["Date First"]!=''){?><tr><td style="text-align:right" >Date First":</td><td><?=$ss["Date First"]?></td></tr><?}?>
				
				<?if ($ss["Date Last"]!=''){?><tr><td style="text-align:right" >Date Last:</td><td><?=$ss["Date Last"]?></td></tr><?}?>
				<?if ($ss["Last Action Date"]!=''){?><tr><td style="text-align:right" >Last Action Date:</td><td><?=$ss["Last Action Date"]?></td></tr><?}?>
				<?if ($ss["Manufacturer"]!=''){?><tr><td style="text-align:right" >Manufacturer:</td><td><?=$ss["Manufacturer"]?></td></tr><?}?>
						
				<?if ($ss["Model/Series"]!=''){?><tr><td style="text-align:right" >Model/Series:</td><td><?=$ss["Model/Series"]?></td></tr><?}?>
				<?if ($ss["Type"]!=''){?><tr><td style="text-align:right" >Type:</td><td><?=$ss["Type"]?></td></tr><?}?>
				<?if ($ss["Weight"]!=''){?><tr><td style="text-align:right" >Vessel Year:</td><td><?=$ss["Weight"]?></td></tr><?}?>
				<?if ($ss["Number of Seats"]!=''){?><tr><td style="text-align:right" >Number of Seats:</td><td><?=$ss["Number of Seats"]?></td></tr><?}?>
				<?if ($ss["Category"]!=''){?><tr><td style="text-align:right" >Category:</td><td><?=$ss["Category"]?></td></tr><?}?>
				<?if ($ss["Certification"]!=''){?><tr><td style="text-align:right" >Certification:</td><td><?=$ss["Certification"]?></td></tr><?}?>
	
				<?if ($ss["Number of Engines"]!=''){?><tr><td style="text-align:right">  Number of Engines:</td><td><?=$ss["Number of Engines"]?></td></tr><?}?>
				<?if ($ss["Engine Type"]!=''){?><tr><td style="text-align:right" >Engine Type:</td><td><?=$ss["Engine Type"]?></td></tr><?}?>
				
				<?if ($ss["Engine Manufacturer"]!=''){?><tr><td style="text-align:right" >Engine Manufacturer:</td><td><?=$ss["Engine Manufacturer"]?></td></tr><?}?>
				<?if ($ss["Engine Model"]!=''){?><tr><td style="text-align:right" >Engine Model:</td><td><?=$ss["Engine Model"]?></td></tr><?}?>
				<?if ($ss["Engine Horsepower"]!=''){?><tr><td style="text-align:right" >Engine Horsepower:</td><td><?=$ss["Engine Horsepower"]?></td></tr><?}?>
				<?if ($ss["Engine Fuel Consumption"]!=''){?><tr><td style="text-align:right" >Engine Fuel Consumption:</td><td><?=$ss["Engine Fuel Consumption"]?></td></tr><?}?>
	
	
	<? } ?>
	
	
	
	
		<tr>
			<td colspan="2">
				<br/><br/>
					<b>What is the above information? </b><br/>
The registrations in this section identify any aircraft registered in the name of the deceased that were discovered by our database searches. <br/><br/>

<b>How can this information be helpful in finding assets of the deceased?</b> <br/>
Aircraft, if owned by the registrant, are assets. You can review this information to determine which aircraft, if any, the deceased owned at the time of death.<br/><br/> 

<b>Recommendations:</b> <br/>
Contact the Federal Aviation Administration (FAA) to find out who is the owner of the aircraft. You can reach them by calling 1-866-TELLFAA (1-866-835-5322) or conducting a search online at <a href="http://registry.faa.gov/aircraftinquiry" target="_blank">http://registry.faa.gov/aircraftinquiry</a>. 
Many times you can transfer the title to the aircraft to the next of kin without having to go to probate.  If there is a loan on the aircraft make sure payments are made so the aircraft is not repossessed. <br/><br/> 


<br/><span style="<?=$termslinestyle?>">*Please read "terms and conditions" for a full explanation of the coverage and limitations of this search. </span>
				</td>
		</tr>
	
	
	
	</tbody>
		</table><p>&nbsp;</p>
		
				
		

<? } 
else noresults("Aircraft");
?>








<? if (isset($realProperty))
{?>


<table <?=$tablestyle?> >
				<thead>
					<tr>
						<th colspan="2" style="<?=$tableheaderstyle?>" >
							 <b>Real Property</b>
						</th>
				
					</tr>
				</thead>
				<tbody>

<?
$i=1;

	foreach($realProperty as $ss)
	{
	?>
		
			
					<tr>
					
					
						<th colspan="2" style="text-align:left">
						 <b><?=$i++?>:</b>
						</th>
						
			
						
					</tr>
				
				
				
				<tr><td colspan="2"> <?=nl2br($ss)?>	</td></tr>
	<? } ?>			
			
			
					<tr>
			<td colspan="2">
				<br/><br/>
						<b>What is the above information? </b><br/>
The property in this section are current or previous properties owned partially or wholly by the deceased that were discovered by our database searches. <br/><br/>

<b>How can this information be helpful in finding assets of the deceased?</b> <br/>
Each of the properties are assets. You can review this information to determine which properties, if any, the deceased owned at the time of death.<br/><br/>
		
<b>Recommendations:</b> <br/>
Call the county clerk's office where the property is located and request a copy of the deed. Next, look at whose name appears on the deed to the piece of property found by this search. If the deed is in the name of both the deceased and the surviving spouse (jointly), there may be a right of survivorship which would automatically transfer the entire ownership of the property to the surviving spouse upon death of the other spouse. Under these circumstances, if the surviving spouse is planning to keep the property, it is important to transfer the deed to their name alone. 
If the property is going to be sold, in many jurisdictions it is not necessary to transfer the deed into the surviving spouses name alone prior to closing. Providing a death certificate at the closing will usually be sufficient. Be mindful that if there is a mortgage on the premises it must be paid or the property could slip into foreclosure.
<br/><br/>	
		


<br/><span style="<?=$termslinestyle?>">*Please read "terms and conditions" for a full explanation of the coverage and limitations of this search. </span>
				</td>
		</tr>
	
			
			
			
	</tbody>
		</table><p>&nbsp;</p>
		
						
<? }
else noresults("Real Property");
 ?>
















<?





 if (isset($boats))
{?>


<table <?=$tablestyle?> >
				<thead>
					<tr>
						<th colspan="2" style="<?=$tableheaderstyle?>" >
							 <b>Boats<br/></b>
						</th>
				
					</tr>
				</thead>
				<tbody>

<?
$i=1;

	foreach($boats as $ss)
	{
	?>
		
			
					<tr>
					
					
						<th colspan="2" style="text-align:left">
						 <b><?=$i++?>:</b>
						</th>
						
			
						
					</tr>
				
				
				
				<tr><th colspan="2"> Registration Information	</th></tr>
				
				<?if ($ss["State"]!=''){?><tr><td style="text-align:right" >State:</td><td><?=$ss["State"]?></td></tr><?}?>
				<?if ($ss["Registration Number"]!=''){?><tr><td style="text-align:right" >Registration Number:</td><td><?=$ss["Registration Number"]?></td></tr><?}?>
				<?if ($ss["Registration Issue Date"]!=''){?><tr><td style="text-align:right" >Registration Issue Date":</td><td><?=$ss["Registration Issue Date"]?></td></tr><?}?>
				
				<?if ($ss["Registration Expiration Date"]!=''){?><tr><td style="text-align:right" >Registration Expiration Date:</td><td><?=$ss["Registration Expiration Date"]?></td></tr><?}?>
				<?if ($ss["Vessel Make"]!=''){?><tr><td style="text-align:right" >Vessel Make:</td><td><?=$ss["Vessel Make"]?></td></tr><?}?>
				<?if ($ss["Hull Type"]!=''){?><tr><td style="text-align:right" >Hull Type:</td><td><?=$ss["Hull Type"]?></td></tr><?}?>
						
				<?if ($ss["Use"]!=''){?><tr><td style="text-align:right" >Use:</td><td><?=$ss["Use"]?></td></tr><?}?>
				<?if ($ss["Propulsion Type"]!=''){?><tr><td style="text-align:right" >Propulsion Type:</td><td><?=$ss["Propulsion Type"]?></td></tr><?}?>
				<?if ($ss["Vessel Year"]!=''){?><tr><td style="text-align:right" >Vessel Year:</td><td><?=$ss["Vessel Year"]?></td></tr><?}?>
				<?if ($ss["Hull Identification Number"]!=''){?><tr><td style="text-align:right" >Hull Identification Number:</td><td><?=$ss["Hull Identification Number"]?></td></tr><?}?>
				<?if ($ss["Length"]!=''){?><tr><td style="text-align:right" >Length (Ft-In):</td><td><?=$ss["Length"]?></td></tr><?}?>
				<?if ($ss["Date Last Seen"]!=''){?><tr><td style="text-align:right" >Date Last Seen:</td><td><?=$ss["Date Last Seen"]?></td></tr><?}?>
				
				<tr><th colspan="2"> Owner Information	</th></tr>
				<?if ($ss["Name"]!=''){?><tr><td style="text-align:right">  Name:</td><td><?=$ss["Name"]?></td></tr><?}?>
				<?if ($ss["Address"]!=''){?><tr><td style="text-align:right" >Address:</td><td><?=$ss["Address"]?></td></tr><?}?>
	
	
	<? } ?>
	
	
	
				<tr>
			<td colspan="2">
				<br/><br/>
							<b>What is the above information? </b><br/>
The registrations in this section identify any watercraft registered in the name of the deceased that were discovered by our database searches. <br/><br/>

<b>How can this information be helpful in finding assets of the deceased?</b> <br/>
Watercraft, if owned by the registrant are assets. You can review this information to determine which watercraft, if any, the deceased owned at the time of death. <br/><br/> 

<b>Recommendations:</b> <br/>
Contact the state department responsible for registration of boats to find out who appears on the title of the boat. In most states it will be the Motor Vehicles Department, however, not every state's DMV handles boats. It may be a state's park, tax commission, natural resources, fisheries and wildlife department that oversees boat registration. <br/>
Many times you can transfer the title to the boat to the next of kin without having to go to probate.  If there is a loan on the boat make sure payments are made so the boat is not repossessed. 
 <p>&nbsp;</p>


<br/><span style="<?=$termslinestyle?>">*Please read "terms and conditions" for a full explanation of the coverage and limitations of this search. </span>
				</td>
		</tr>
	
	
	</tbody>
		</table><p>&nbsp;</p>
		
						
		
<? }

else noresults("Boats");
 ?>












<?



$_SESSION['businessAssociates'] = $businessAssociates;
 if (isset($businessAssociates))
{?>


<table <?=$tablestyle?> >
				<thead>
					<tr>
						<th colspan="2" style="<?=$tableheaderstyle?>" >
							 <b>Business Associates<br/></b>
						</th>
				
					</tr>
				</thead>
				<tbody>

<?
$i=1;

	foreach($businessAssociates as $ss)
	{
	?>
		
			
					<tr>
					
					
						<th colspan="2" style="text-align:left">
						 <b><?=$i++?>:</b>
						</th>
						
			
						
					</tr>
				
				
				
				<!--tr><th colspan="2"> Business Associates	</th></tr-->
				
				<?if ($ss["Name"]!=''){?><tr><td style="text-align:right" >Name:</td><td><?=$ss["Name"]?></td></tr><?}?>
				<?if ($ss["Address"]!=''){?><tr><td style="text-align:right" >Address:</td><td><?=$ss["Address"]?></td></tr><?}?>
				<?if ($ss["Status"]!=''){?><tr><td style="text-align:right" >Status:</td><td><?=$ss["Status"]?></td></tr><?}?>
				
				<?if ($ss["State"]!=''){?><tr><td style="text-align:right" >State:</td><td><?=$ss["State"]?></td></tr><?}?>
				<?if ($ss["Corporation Number"]!=''){?><tr><td style="text-align:right" >Corporation Number:</td><td><?=$ss["Corporation Number"]?></td></tr><?}?>
				<?if ($ss["Descriptive Status"]!=''){?><tr><td style="text-align:right" >Descriptive Status:</td><td><?=$ss["Descriptive Status"]?></td></tr><?}?>
						
				<?if ($ss["Title"]!=''){?><tr><td style="text-align:right" >Title:</td><td><?=$ss["Title"]?></td></tr><?}?>
				<?if ($ss["Record Type"]!=''){?><tr><td style="text-align:right" >Record Type:</td><td><?=$ss["Record Type"]?></td></tr><?}?>
				<?if ($ss["Record Date"]!=''){?><tr><td style="text-align:right" >Record Date:</td><td><?=$ss["Record Date"]?></td></tr><?}?>
				<?if ($ss["Filing Date"]!=''){?><tr><td style="text-align:right" >Filing Date:</td><td><?=$ss["Filing Date"]?></td></tr><?}?>
			
	
	<? } ?>
	
	
				<tr>
			<td colspan="2">
				<br/><br/>
								<b>What is the above information? </b><br/>
This is a list of potential businesses and business associates that may have been related to the deceased that were discovered by our database searches. <br/><br/>

<b>How can this information be helpful in finding assets of the deceased?</b> <br/>
These businesses or associates may have knowledge about business interests, assets, or other possible inheritance rights of the deceased.  <br/><br/> 

<b>Recommendations:</b> <br/>
You should call or write each business and/or business associate and inquire if they had knowledge of any potential investments, insurance, real property, or business interests of the deceased. <br/><br/>

<br/><span style="<?=$termslinestyle?>">*Please read "terms and conditions" for a full explanation of the coverage and limitations of this search. </span>
				</td>
		</tr>
	
	
	
	</tbody>
		</table><p>&nbsp;</p>
		
<? } 
else noresults("Business Associates");
?>















<? 



if (false)//SKIP BANKRUPCY INFO  (isset($bankrupcy))
{?>


<table <?=$tablestyle?> >
				<thead>
					<tr>
						<th colspan="2" style="<?=$tableheaderstyle?>" >
							 <b>Bankruptcy Information<br/></b>
						</th>
				
					</tr>
				</thead>
				<tbody>

<?
$i=1;

	foreach($bankrupcy as $ss)
	{
	?>
		
			
					<tr>
					
					
						<th colspan="2" style="text-align:left">
						 <b><?=$i++?>:</b>
						</th>
						
			
						
					</tr>
				
				
				
				<tr><th colspan="2"> Petitioner Information	</th></tr>
				
				<?if ($ss["Name"]!=''){?><tr><td style="text-align:right" >Name:</td><td><?=$ss["Name"]?></td></tr><?}?>
				<?if ($ss["Address"]!=''){?><tr><td style="text-align:right" >Address:</td><td><?=$ss["Address"]?></td></tr><?}?>
				<?if ($ss["SSN"]!=''){?><tr><td style="text-align:right" >SSN":</td><td><?=$ss["SSN"]?></td></tr><?}?>
				
				<?if ($ss["Type"]!=''){?><tr><td style="text-align:right" >Type:</td><td><?=$ss["Type"]?></td></tr><?}?>
				<?if ($ss["Case Number"]!=''){?><tr><td style="text-align:right" >Case Number:</td><td><?=$ss["Case Number"]?></td></tr><?}?>
				<?if ($ss["Court"]!=''){?><tr><td style="text-align:right" >Court:</td><td><?=$ss["Court"]?></td></tr><?}?>
						
				<?if ($ss["Filing Date"]!=''){?><tr><td style="text-align:right" >Filing Date:</td><td><?=$ss["Filing Date"]?></td></tr><?}?>
				<?if ($ss["Filing Type"]!=''){?><tr><td style="text-align:right" >Filing Type:</td><td><?=$ss["Filing Type"]?></td></tr><?}?>
				<?if ($ss["Meeting Date"]!=''){?><tr><td style="text-align:right" >Meeting Date:</td><td><?=$ss["Meeting Date"]?></td></tr><?}?>
				<?if ($ss["Meeting Time"]!=''){?><tr><td style="text-align:right" >Meeting Time</td><td><?=$ss["Meeting Time"]?></td></tr><?}?>
				<?if ($ss["Status"]!=''){?><tr><td style="text-align:right" >Status:</td><td><?=$ss["Status"]?></td></tr><?}?>
				<?if ($ss["Status Date"]!=''){?><tr><td style="text-align:right" >Status Date:</td><td><?=$ss["Status Date"]?></td></tr><?}?>
				
				<tr><th colspan="2"> Trustee Information	</th></tr>
				<?if ($ss["Nametr"]!=''){?><tr><td style="text-align:right">  Name:</td><td><?=$ss["Nametr"]?></td></tr><?}?>
				<?if ($ss["Addresstr"]!=''){?><tr><td style="text-align:right" >Address:</td><td><?=$ss["Addresstr"]?></td></tr><?}?>
				
				<tr><th colspan="2"> Attorney Information	</th></tr>
				<?if ($ss["Namea"]!=''){?><tr><td style="text-align:right">  Name:</td><td><?=$ss["Nametr"]?></td></tr><?}?>
			
	
	<? } ?>
	</tbody>
		</table><br/>
			<b>What is the above information? </b><br/>
The above information lists persons who have used or may have used the same social security number above for any purpose including, but not limited to applying for credit, renting an apartment, applying for employment, etc.<br/><br/>

<b>How can this information be helpful in finding assets of the deceased?</b> <br/>
This is where we will tell the user what they may be able to do with the information we have uncovered. It may include next steps on who to contact or what may be helpful to see if there are any other assets in the deceased name. <br/><br/> <br/> 
<? }
//else noresults("Bankruptcy Information");
 ?>






<? 




if (isset($UCCliens))
{?>


<table <?=$tablestyle?> >
				<thead>
					<tr>
						<th colspan="2" style="<?=$tableheaderstyle?>" >
							 <b>UCC Liens <br/></b>
						</th>
				
					</tr>
				</thead>
				<tbody>

<?
$i=1;

	foreach($UCCliens as $ss)
	{
	?>
		
			
					<tr>
					
					
						<th colspan="2" style="text-align:left">
						 <b><?=$i++?>:</b>
						</th>
						
			
						
					</tr>
				
				
				
				<tr><th colspan="2">Debtor Information</th></tr>
				
				<?if ($ss["Name"]!=''){?><tr><td style="text-align:right" >Name:</td><td><?=$ss["Name"]?></td></tr><?}?>
				<?if ($ss["SSN"]!=''){?><tr><td style="text-align:right" >SSN":</td><td><?=$ss["SSN"]?></td></tr><?}?>
				<?if ($ss["Address"]!=''){?><tr><td style="text-align:right" >Address:</td><td><?=$ss["Address"]?></td></tr><?}?>
				
				<tr><th colspan="2">Secured Party Information</th></tr>
				<?if ($ss["NameSecured"]!=''){?><tr><td style="text-align:right" >Name:</td><td><?=$ss["NameSecured"]?></td></tr><?}?>
				<?if ($ss["AddressSecured"]!=''){?><tr><td style="text-align:right" >Address:</td><td><?=$ss["AddressSecured"]?></td></tr><?}?>
				<tr><th colspan="2">Filing Information</th></tr>
				<?if ($ss["Filing Jurisdiction"]!=''){?><tr><td style="text-align:right" >Filing Jurisdiction:</td><td><?=$ss["Filing Jurisdiction"]?></td></tr><?}?>
						
				<?if ($ss["Original Filing Number"]!=''){?><tr><td style="text-align:right" >Original Filing Number:</td><td><?=$ss["Original Filing Number"]?></td></tr><?}?>
				<?if ($ss["Original Filing Date"]!=''){?><tr><td style="text-align:right" >Original Filing Date:</td><td><?=$ss["Original Filing Date"]?></td></tr><?}?>
				<?if ($ss["Type"]!=''){?><tr><td style="text-align:right" >Type:</td><td><?=$ss["Type"]?></td></tr><?}?>
				<?if ($ss["Date"]!=''){?><tr><td style="text-align:right" >Date</td><td><?=$ss["Date"]?></td></tr><?}?>
				<?if ($ss["Number"]!=''){?><tr><td style="text-align:right" >Number:</td><td><?=$ss["Number"]?></td></tr><?}?>
				
				<tr><th colspan="2">Filing Office Information	</th></tr>
		<?if ($ss["Filing Agency"]!=''){?><tr><td style="text-align:right" >Filing Agency:</td><td><?=$ss["Filing Agency"]?></td></tr><?}?>
			
				<?if ($ss["AddressFiling"]!=''){?><tr><td style="text-align:right" >AddressFiling:</td><td><?=$ss["AddressFiling"]?></td></tr><?}?>
			<tr><th colspan="2">Collateral Information	</th></tr>
			<?if ($ss["Description"]!=''){?><tr><td style="text-align:right" >Description:</td><td><?=$ss["Description"]?></td></tr><?}?>
			
	
	<? } ?>
	
	
	
				<tr>
			<td colspan="2">
				<br/><br/>
									<b>What is the above information? </b><br/>
The above information lists information about any of the deceased's U.C.C. filing that were discovered by our database searches. <br/><br/>

<b>How can this information be helpful in finding assets of the deceased?</b> <br/>
It is possible that that the deceased has other accounts or conducted other business with the lien holders named in this filing. For instance, it may be possible that the deceased could have owed a national bank's credit card division money, but could also still be holding a savings, checking or other types of accounts with the same institution.  <br/><br/>

<b>Recommendations:</b> <br/>
YOu should call or write to the Secretary of State--UCC Division--to get a copy of the actual paperwork filed. Once you have found the Secured Party's contact information, you should inform them of the deceased's death and ask if there were any bank accounts or assets also held by the Secured Party.    <br/><br/>

<br/><span style="<?=$termslinestyle?>">*Please read "terms and conditions" for a full explanation of the coverage and limitations of this search. </span>
				</td>
		</tr>
	
	
	
	</tbody>
		</table><p>&nbsp;</p>
		

<? }
else noresults("UCC Liens");
 ?>







<? 





if (false)//DO NOT SHOW $fictBusiness  (isset($fictBusiness))
{?>


<table <?=$tablestyle?> >
				<thead>
					<tr>
						<th colspan="2" style="<?=$tableheaderstyle?>" >
							 <b>Fictitious Businesses<br/></b>
						</th>
				
					</tr>
				</thead>
				<tbody>

<?
$i=1;

	foreach($fictBusiness as $ss)
	{
	?>
		
			
					<tr>
					
					
						<th colspan="2" style="text-align:left">
						 <b><?=$i++?>:</b>
						</th>
						
			
						
					</tr>
				
				
				
				<tr><th colspan="2"> Business Information	</th></tr>
				
				<?if ($ss["Name"]!=''){?><tr><td style="text-align:right" >Name:</td><td><?=$ss["Name"]?></td></tr><?}?>
				<?if ($ss["Office Address"]!=''){?><tr><td style="text-align:right" >Office Address:</td><td><?=$ss["Office Address"]?></td></tr><?}?>
				<?if ($ss["Jurisdiction"]!=''){?><tr><td style="text-align:right" >Jurisdiction:</td><td><?=$ss["Jurisdiction"]?></td></tr><?}?>
				
				<?if ($ss["Type"]!=''){?><tr><td style="text-align:right" >Type:</td><td><?=$ss["Type"]?></td></tr><?}?>
				<?if ($ss["Filing Number"]!=''){?><tr><td style="text-align:right" >Filing Number:</td><td><?=$ss["Filing Number"]?></td></tr><?}?>
				<?if ($ss["Filing Date"]!=''){?><tr><td style="text-align:right" >Filing Date:</td><td><?=$ss["Filing Date"]?></td></tr><?}?>
					
					<tr><th colspan="2"> Contact Information	</th></tr>	
				<?if ($ss["Namec"]!=''){?><tr><td style="text-align:right" >Name:</td><td><?=$ss["Namec"]?></td></tr><?}?>
				<?if ($ss["Address"]!=''){?><tr><td style="text-align:right" >Address:</td><td><?=$ss["Address"]?></td></tr><?}?>
				<?if ($ss["Contact Type"]!=''){?><tr><td style="text-align:right" >Contact Type:</td><td><?=$ss["Contact Type"]?></td></tr><?}?>
			
	
	<? } ?>
	</tbody>
		</table><br/>
			<b>What is the above information? </b><br/>
The above information lists persons who have used or may have used the same social security number above for any purpose including, but not limited to applying for credit, renting an apartment, applying for employment, etc.<br/><br/>

<b>How can this information be helpful in finding assets of the deceased?</b> <br/>
This is where we will tell the user what they may be able to do with the information we have uncovered. It may include next steps on who to contact or what may be helpful to see if there are any other assets in the deceased name. <br/> <br/> <br/>
<? }

//else noresults("Fictitious Businesses"); ?>












<? 




if (isset($judgementLiens))
{?>


<table <?=$tablestyle?> >
				<thead>
					<tr>
						<th colspan="2" style="<?=$tableheaderstyle?>" >
							 <b>Judgments and Liens Filings</b>
						</th>
				
					</tr>
				</thead>
				<tbody>

<?
$i=1;

	foreach($judgementLiens as $ss)
	{
	?>
		
			
					<tr>
					
					
						<th colspan="2" style="text-align:left">
						 <b><?=$i++?>:</b>
						</th>
						
			
						
					</tr>
				
				
				
				<tr><th colspan="2">Debtor 1</th></tr>
				
				<?if ($ss["Name1"]!=''){?><tr><td style="text-align:right" >Name:</td><td><?=$ss["Name1"]?></td></tr><?}?>
				<?if ($ss["SSN1"]!=''){?><tr><td style="text-align:right" >Office Address:</td><td><?=$ss["SSN1"]?></td></tr><?}?>
				<?if ($ss["Address1"]!=''){?><tr><td style="text-align:right" >Address:</td><td><?=nl2br($ss["Address1"])?></td></tr><?}?>
				
				
				<tr><th colspan="2">Debtor 2</th></tr>
				
				<?if ($ss["Name1"]!=''){?><tr><td style="text-align:right" >Name:</td><td><?=$ss["Name2"]?></td></tr><?}?>
				<?if ($ss["SSN1"]!=''){?><tr><td style="text-align:right" >Office Address:</td><td><?=$ss["SSN2"]?></td></tr><?}?>
				<?if ($ss["Address1"]!=''){?><tr><td style="text-align:right" >Address:</td><td><?=nl2br($ss["Address2"])?></td></tr><?}?>
				
		
				<tr><th colspan="2">Information</th></tr>
				<?if ($ss["Namec"]!=''){?><tr><td style="text-align:right" >Creditor Name:</td><td><?=$ss["Namec"]?></td></tr><?}?>
				<?if ($ss["Amount"]!=''){?><tr><td style="text-align:right" >Amount:</td><td><?=$ss["Amount"]?></td></tr><?}?>
				<?if ($ss["Filing Date"]!=''){?><tr><td style="text-align:right" >Filing Date:</td><td><?=$ss["Filing Date"]?></td></tr><?}?>

				<?if ($ss["Case Number"]!=''){?><tr><td style="text-align:right" >Case Number:</td><td><?=$ss["Case Number"]?></td></tr><?}?>
				<?if ($ss["Filing Status"]!=''){?><tr><td style="text-align:right" >Address:</td><td><?=$ss["Filing Status"]?></td></tr><?}?>
				<?if ($ss["Date"]!=''){?><tr><td style="text-align:right" >Date:</td><td><?=$ss["Date"]?></td></tr><?}?>
				<?if ($ss["Type"]!=''){?><tr><td style="text-align:right" >Type:</td><td><?=$ss["Type"]?></td></tr><?}?>
				<?if ($ss["Agency State"]!=''){?><tr><td style="text-align:right" >Agency State:</td><td><?=$ss["Agency State"]?></td></tr><?}?>
			
	
	<? } ?>
	
	
	
				<tr>
			<td colspan="2">
				<br/><br/>
								<b>What is the above information? </b><br/>
The above information lists information about any of the deceased's lawsuits, judgements, and liens filing (s) that were discovered by our database searches. <br/><br/>

<b>How can this information be helpful in finding assets of the deceased?</b> <br/>
It is possible that that the deceased has other accounts or conducted other business with the plaintiffs, judgment or lien holders named in this filing. For instance, it may be possible that the deceased could have owed a national bank's credit card division money, but could also still be holding a savings, checking or other types of accounts with the same institution. <br/><br/> 	

<b>Recommendations:</b> <br/>
You may want to go to the local court where the case was filed and ask the clerk to review the file. You will be able to get a listing of the particulars of the matter. After you review the filing, be sure to contact any of the financial institutions or businesses to inquire about other accounts or business that the deceased may have had.  <br/><br/>

<br/><span style="<?=$termslinestyle?>">*Please read "terms and conditions" for a full explanation of the coverage and limitations of this search. </span>
				</td>
		</tr>
	
	
	
	</tbody>
		</table><p>&nbsp;</p>
			

<? } 

else noresults("Judgments and Liens Filings");
?>










<? 





if (isset($address_details))
{?>

<table <?=$tablestyle?> >
<thead>


					<tr>
						<th colspan="3" style="<?=$tableheaderstyle?>" >
						<b>Previous Addresses Details</b>
						</th>
					</tr>
	
	
	
	<tr>
	
	
		<th style="<?=$tableheaderstyle2?>" >
		Address
		</th>
		
		<th style="<?=$tableheaderstyle2?>" >
		Dates
		</th>
		
		
		<th style="<?=$tableheaderstyle2?>" >
		Phone
		</th>
	
		
	</tr>
</thead>
<tbody>
<?
	foreach($address_details as $ss)
	{
	?>
		
			<tr>
		
				<td>
				<?=nl2br($ss["address"])?>
				</td>
				
				<td>
				<?=$ss["dates"]?>
				</td>
				
				
				<td>
				<?=$ss["phone"]?>
				</td>

			</tr>
		
	
	<? } ?>
	
	
	
					<tr>
			<td colspan="3">
				<br/><br/>
								<b>What is the above information? </b><br/>
The addresses in this section are current or previous addresses of the deceased that were discovered by our database searches. <br/><br/>

<b>How can this information be helpful in finding assets of the deceased?</b> <br/>
You can review the addresses and determine which ones were properties that may have been owned or rented by the deceased. Where there are rental properties, there may be security deposits being held in escrow by former landlords. Where the property was owned there may be equity or ownership in the property. <br/><br/> 

<b>Recommendations:</b> <br/>
For each address you do not recognize, our recommendation is to search the County Clerk's Office where the property is situated and see whose name is on the deed to the address. You may also wish to send a letter to the address asking for information regarding ownership/rental or tell the attorney handling the Estate that the deceased may have an interest in the properties and let them follow up. <br/><br/> 

<br/><span style="<?=$termslinestyle?>">*Please read "terms and conditions" for a full explanation of the coverage and limitations of this search. </span>
				</td>
		</tr>
	
	
	
	
	</tbody>
		</table><p>&nbsp;</p>
		
		
		
		
<? }

else noresults("Previous Addresses Details");


   				   	
   	










   
                
                

if (isset($PotentialRelatives))
{?>

<table <?=$tablestyle?> >
<thead>
	
	
	
	<tr  style="<?=$tableheaderstyleTR?>" border="0">
		<th colspan="3" style="<?=$tableheaderstyle?>" border="0"  >
		<b>Potential Relatives</b>
		</th>
	</tr>
	
	
	
	<tr  style="<?=$tableheaderstyleTR?>" border="0" >
	
	
		<th style="<?=$tableheaderstyle2?>" border="0"  >
		Name
		</th>
		
		<!--th style="<?=$tableheaderstyle2?>" border="0"  >
		SSN
		</th-->
		
		<th style="<?=$tableheaderstyle2?>"  border="0" >
		DOB
		</th>
		
		
	
		
		
		<!--<th style="<?=$tableheaderstyle2?>" >
		Deceased
		</th>-->
		
		
		<th style="<?=$tableheaderstyle2?>" >
		Address
		</th>

		
		
	
	
		
	</tr>
</thead>
<tbody>
<?
	foreach($PotentialRelatives as $ss)
	{
	?>
		
			<tr>
		
				<td>
				<?=$ss["fullname"]?>
				</td>
				
				<!--td>
				<? //$ss["SSN"]?>
				</td-->
				
				<td>
				<?=$ss["DOB"]?>
				</td>
		
				
				<!--<td>
				<?=$ss["deceased"]?>
				</td>-->
				
				<td>
				<?= nl2br($ss["address"])?>
				</td>
			
				
				

			</tr>
		
	
	<? } ?>
	
		<tr>
			<td colspan="5">&nbsp;
<!-- 			
<b>What is the above information? </b><br/>
This is a list of potential relatives of the deceased that were discovered by our database searches.  <br/><br/>

<b>How can this information be helpful in finding assets of the deceased?</b> <br/>
It may be possible that the deceased had relatives that you were not aware of. These relatives may have knowledge about business interests, assets, or other possible inheritance rights of the deceased. <br/><br/>

In addition, since most relatives must also be put on notice (a cost that the estate must bear) about any probate proceedings, this list may be useful, especially if you were not personally aware of the deceased's relatives. <br/><br/>

<b>Recommendations:</b> <br/>
You should call or write each relative and inquire if they had knowledge of any potential investments, insurance, real property, or business interests of the deceased.  <br/><br/>
Also, you may wish to forward the list to your probate attorney or send certified letters return receipt requested (through the USPO) to each of the potential relatives to put them on notice of the death and any probate proceedings. <br/><br/>


<br/><span style="$termslinestyle">*Please read "terms and conditions" for a full explanation of the coverage and limitations of this search. </span>
-->
				</td>			
			
			
			
			
				<br/><br/>
				</td> 

		</tr>
	
	</tbody>
		</table><p>&nbsp;</p>


<? }
# Maria  
# else noresults("Potential Relatives");







$_SESSION['personAssociates'] = $personAssociates;
if (isset($personAssociates))
{?>

<table <?=$tablestyle?> >
<thead>
	
	
	<tr>
		<th colspan="5" style="<?=$tableheaderstyle?>" >
		<b>Person Associates</b>
		</th>
	</tr>
	
	
	
	
	<tr>
	
	
		<th style="<?=$tableheaderstyle2?>" >
		Full Name
		</th>
		
		<th style="<?=$tableheaderstyle2?>" >
		Address
		</th>
		
		<th style="<?=$tableheaderstyle2?>" >
		SSN
		</th>
		
		
		<th style="<?=$tableheaderstyle2?>" >
		Phone
		</th>
		
		
		<th style="<?=$tableheaderstyle2?>" >
		DOB
		</th>
		
	
		
	</tr>
</thead>
<tbody>
<?
	foreach($personAssociates as $ss)
	{
	?>
		
			<tr>
		
				<td>
				<?=nl2br($ss["Full Name"])?>
				</td>
				
				<td>
				<?= nl2br($ss["Address"])?>
				</td>
				
				<td>
				<?=nl2br($ss["SSN"])?>
				</td>
				
				<td>
				<?=nl2br($ss["Phone"])?>
				</td>
				
				<td>
				<?=nl2br($ss["DOB"])?>
				</td>
		
	

			</tr>
		
	
	<? } ?>
	
	
			<tr>
			<td colspan="5">
				<br/><br/>
				<b>What is the above information? </b><br/>
This is a list of other potential associates or persons that may have been related to the deceased that were discovered by our database searches. <br/><br/>

<b>How can this information be helpful in finding assets of the deceased?</b> <br/>
These associates may have knowledge about business interests, assets, or other possible inheritance rights of the deceased. <br/><br/> 

<b>Recommendations:</b> <br/>
You should call or write each associate/person and inquire if they had knowledge of any potential investments, insurance, real property, or business interests of the deceased.<br/><br/>


<br/><span style="<?=$termslinestyle?>">*Please read "terms and conditions" for a full explanation of the coverage and limitations of this search. </span>
				</td>
		</tr>
	
	
	
	</tbody>
		</table><p>&nbsp;</p>

<? } 
else noresults("Person Associates");










if (isset($_REQUEST["SearchStates"])) //    dont use html  for report if second pass, otherwise
{
	$report=ob_get_contents();
	
	$report = ''; //don't store drawn table in session variable
	
	$_SESSION["report"]=$report;
	ob_end_clean();
	include("header.php");
}
else {ob_end_clean();if (!isset($_REQUEST["submitGenerateReport"])) include("header.php");}


if (isset($_REQUEST["submitGenerateReport"]))  {
$report=$_SESSION["report"];

} //$report.="<br/>MONEY SEARCH PLACEHOLDER";








if (isset($_REQUEST["submitGenerateReport"]))
{
		
		
    //save money search textbox data to Session.
	 foreach ($_REQUEST as $k=>$v)
	 {
	 	//money_no_NY
		//money_text_NY 	
		if ($k=="bonds" && $v!='no')
		{
			$_SESSION["bonds_text"]=$_REQUEST["bonds_text"];
			$_SESSION["bonds"]="yes";
			//echo "money_text_".$v."GGGGGGGGGGG";
		}
		//echo "$k=>$v<br/>";
	 }
	 //$_SESSION["ffffffffff"]=34;
	 //echo "<pre>".var_dump($_REQUEST)."</pre>";
	 //echo "<pre>".var_dump($_SESSION)."</pre>";
	
		
		
// TODO: Replace this manual TCPDF bundle with: composer require tecnickcom/tcpdf
// Bundled versions: tcpdf2/ (v5.8.032, commented out below), tcpdf6/ (active).
// After upgrading via Composer, replace manual require_once calls with: require_once 'vendor/autoload.php';
// Verify Output() calls use string destination: 'I', 'D', 'F', or 'S'.
#		require_once('tcpdf2/config/lang/eng.php');
#		require_once('tcpdf2/tcpdf.php');
## maria test
		require_once('tcpdf6/config/tcpdf_config.php');
		require_once('tcpdf6/tcpdf.php');
		
		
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
		 #      $this->SetY(-15);
		        // Set font
		 #       $this->SetFont('helvetica', 'I', 8);
		        // Page number
		        //$this->Cell(var_dump($this->getAliasNbPages()));//$this->getAliasNbPages()
		        //if ($this->i <= 7) $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().' of '.(7), 0, false, 'C', 0, '', 0, false, 'T', 'M');
		        //$this->getPageNumGroupAlias().' / '.$this->getPageGroupAlias();
		  //      $this->Cell(0, 10, 'Page '.$this->getPageNumGroupAlias().' of '.($this->getPageGroupAlias()), 0, false, 'C', 0, '', 0, false, 'T', 'M');
		  //      $this->i++;
			

        # maria test to print page numbers 			
               // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
      	

		$this->Cell(0, 0, $this->getAliasRightShift().$this->PageNo().'/'.$this->getAliasNbPages(), 1, 0, 'R');
		
		# another maria test..
		$txt='Page '.$this->PageNo().' of '.$this->getNumPages();
		
		$txt.= ' adding additional text inside footer() to see if it is executed.. ';
			
				
				
				
		   }
		}

	
		
			
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true); 
//		$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		
		
		// set document information
		$pdf->SetCreator(PDF_CREATOR);
	#	$pdf->SetAuthor('Nicola Asuni');
		$pdf->SetAuthor('Maria M Benavides');
		$pdf->SetTitle('ASSET Recorvery');
		$pdf->SetSubject('ASSET Recorvery');
		$pdf->SetKeywords('TCPDF, PDF, ASSET Recorvery, test, guide');
	
		// set default header data
		//$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 006', PDF_HEADER_STRING);
		# maria test
		// set default header data
       $pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 006', PDF_HEADER_STRING);
		$pdf->setFooterData(array(0,64,0), array(0,64,128));
		
		// set header and footer fonts
		// $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
		// $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
		
		// set default monospaced font
		//$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
		
		# maria test
		// set header and footer fonts
       $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
       $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
     
		
		
		
		
		
		//set margins
		$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
		$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
		$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
		
		//set auto page breaks
		$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
		
		# maria test
		//set image scale factor
		$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
		
		//set some language-dependent strings
		$pdf->setLanguageArray($l);
		
		// ---------------------------------------------------------
		
		// set font
		//$pdf->SetFont('dejavusans', '', 10);
		$pdf->SetFont('times', '', 10);
		//$pdf->AliasNbPages();
		// add a page
		//$pdf->startPageGroup();
		
		# maria test
	    $pdf->SetPrintFooter(true);
		
		$pdf->AddPage();
		
		
		
		
		$html = <<<EOF
		<div style="background-color:#880000;color:white;">
		Hello World!<br />
		Hello
		</div>
		<pre style="background-color:#336699;color:white;">
		int main() {
		    printf("HelloWorld");
		    return 0;
		}
		</pre>
		<tt>Monospace font</tt>, normal font, <tt>monospace font</tt>, normal font.
		<br />
		<div style="background-color:#880000;color:white;">DIV LEVEL 1<div style="background-color:#008800;color:white;">DIV LEVEL 2</div>DIV LEVEL 1</div>
		<br />
		<span style="background-color:#880000;color:white;">SPAN LEVEL 1 <span style="background-color:#008800;color:white;">SPAN LEVEL 2</span> SPAN LEVEL 1</span>
EOF;
		
		
		
		ob_start();	// add the money findings to the already formed $report. Put everything in buffer in then retrieve the buffer afterwards.
		
		
		
		
		
		
			$missingMoneyExists=false;
			foreach ($_SESSION as $k=>$v)
			 {
			 	
				if (strpos($k,"money_text")!==false  && $v!=null)
				{						
					$missingMoneyExists=true;
				}			
			 }	
		
		//var_dump($_SESSION);
	
	
			if ($missingMoneyExists)//(isset($address_details))
				{?>
				
				<table <?=$tablestyle?> >
				<thead>
				
				
									<tr>
										<th colspan="2" style="<?=$tableheaderstyle?>" >
										<b>UNCLAIMED MONEY</b>
										</th>
									</tr>
					
					
					
				
				</thead>
				<tbody>
				<?
				
				
								 //save money search textbox data to Session.
				 foreach ($_SESSION as $k=>$v)
				 {
				 	//money_no_NY
					//money_text_NY 	
					if (strpos($k,"money_text_")!==false)
					{						
						?>
								<tr>
						
								<td>
								<?= substr($k,11)?>
								</td>
								
								<td>
								<?=$_SESSION[$k]==null?"Nothing found":$_SESSION[$k];?>
								</td>
								
							
				
							</tr>
						<?
					}
				
				 } ?>			
				
					
									<tr>
							<td colspan="2">
								<br/><br/>
												<b>What is the above information? </b><br/>
			The results in this section identify any Unclaimed Monies held by a State in the name of the deceased that were discovered by our database searches.
				<br/><br/><b>How can this information be helpful in finding assets of the deceased?</b> <br/>
				
				If the deceased has any unclaimed monies, the state would be entitled to it unless someone claims it. 
				<br/><br/><b>Recommendations:</b> <br/>
				If there are any matches below you should contact the organization indicated.
				
								</td>
						</tr>
					
					
					
					
					</tbody>
						</table><p>&nbsp;</p>
						
						
						
						
				<? }
				
				else noresults("Unclaimed Money");
				
				
				
				?> 
                                
    
    
                                <?
				
				
				
				
				
					if ($_SESSION["bonds"]=="yes")//(isset($address_details))
				{?>
				
				<table <?=$tablestyle?> >
				<thead>
				
				
									<tr>
										<th colspan="1" style="<?=$tableheaderstyle?>" >
										<b>SAVINGS BONDS</b>
										</th>
									</tr>
				</thead>
				<tbody>
							<tr>
						
								
								<td>
								<?=$_SESSION["bonds_text"];?>
								</td>
								
							
				
							</tr>
							<tr>
							<td colspan="1">
								<br/><br/>
												<b>What is the above information? </b><br/>
				The results in this section identify possible monies held by the government from the proceeds of Savings Bonds in the name of 
				the deceased that were discovered by our database searches. 
				
				<br/><br/><b>How can this information be helpful in finding assets of the deceased?</b> <br/>
				If the deceased has any savings bonds proceeds, the state would be entitled to it unless it is claimed. 
				
				<br/><br/><b>Recommendations:</b> <br/>
				If there are any matches below you should contact the organization indicated.
				
								</td>
						</tr>
					
					
					
					
					</tbody>
						</table><p>&nbsp;</p>
						
						
						
						
				<? }
				
				else noresults("Savings Bonds");
				
		
				   	
   	
		
		$reportAdditinalFindings = ob_get_contents();
		ob_end_clean();

		$report.=$reportAdditinalFindings;
		
		
# maria test  - try to print page numbers
#        $txt.= 'maria test - adding more text before printing report ';

#        $report.=$txt;     
    	
        # store session content in log file
  // set file to write

  //   $file = $_SERVER['DOCUMENT_ROOT'] . '/banks5/pdf/' . 'testoutputtemplate6.txt';
  //   $somecontent = print_r($report, TRUE);
  //   echo $somecontent;// see sample output below
     // open file
  //   $fp = fopen($file, 'w') or die('Could not open file!');
     // write to file
  //   fwrite($fp, "$somecontent") or die('Could not write to file');
     // close file
  //   fclose($fp);		
		
# maria 2 -  add log file code here			
		
		
		$pdf->writeHTML($report,true, false, true, false, '');
		
	    
		
		//$_SESSION['report1_html'] = $report; //don't store large HTML in session variable
		//echo htmlspecialchars($report);
		
		//$pdf->Output('example_029.pdf', 'I');
		//die();
		$reportname=genRandomString().".pdf";
		$pdf->Output("pdf/".$reportname, 'F');
		
		//print_r($address_details);
		//echo (nl2br(htmlspecialchars($report)));
		//die();
		
		//============================================================+
		// END OF FILE    
		include ("header.php");                                            
		
}
else{



	//$report=ob_get_contents();
	//ob_end_clean();
	
	
	}
	
?>


    
    
    
 <? //var_dump($_POST); 
 		if (count($_POST)==0){ 
		 	
			 //kill session
			 
				//$report_backup = $_SESSION['report1_html']; //don't store large HTML in session variable
			 	$sess_userID=$_SESSION['userID'];
				$sess_firstname=$_SESSION["firstname"];
				$sess_isadmin=$_SESSION["isadmin"];
				$lvl2persons=$_SESSION["persons"] ?? [];
			 
				// Unset all of the session variables.
				$_SESSION = array();
				
				// If it's desired to kill the session, also delete the session cookie.
				// Note: This will destroy the session, and not just the session data!
				//if (isset($_COOKIE[session_name()])) {
				//    setcookie(session_name(), '', time()-42000, '/');
				//}
				
				// Finally, destroy the session.
				//session_destroy();
				
				
				$_SESSION["persons"] = $lvl2persons;
				$_SESSION['userID']=$sess_userID;
				$_SESSION["firstname"]=$sess_firstname;
				$_SESSION["isadmin"]=$sess_isadmin;  //clear session but restore login info.
				//$_SESSION['report1_html'] = $report_backup; //don't store large HTML in session variable
			 
			 
			 
			 ?>     
    
    <br/><br/><br/>
    <b>Step one -- Create asset search file and upload below</b><br/>
    <form action="" method="post" enctype="multipart/form-data" name="user_details" class="formular">
      <p><br/>
        Upload Level 1 search file: 
        <input name="myFile" type="file"/><br/>
        Upload Level 2 search file: 
        <input name="level2file" type="file"/><br/>
      </p>
      
      
      
    
	<span style="display:none">
      <br/><br/>
      <input type="radio" name="pdf" value="yes"  checked="yes" /> PDF&nbsp;&nbsp;&nbsp;
			<input type="radio" name="pdf" value="no"    /> HTML
      
	 </span> 
	  
		<br/><br/>
      <input type="submit" name="SearchStates" class="submit"  value="Continue To Next Step" /> 
       
    </form>
   <? } ?>   
    
    
    <script>
		function toggle(value,state,value2,statetext)
		{
			if(value2=='show')
			{
			 var $xx=document.getElementById(value);
			 $xx.style.display='block';
			 //document.getElementById(value1).style.display='block';
			 $xx.value="We found a potential match of unclaimed monies for the deceased in the state of "+state+". In order to make a claim, please go to the following website for more information: \n"+statetext;			 		
			 		
			 $xx.focus();
			 }
			else
			{
			 //document.getElementById(value).style.display='none';
			 var $xx=document.getElementById(value);
			 $xx.style.display='block';
			 $xx.value="We did not find any matches of unclaimed monies for the deceased in the following cities in the state of "+state+": "+statetext;			 		
			 		
			 $xx.focus();
			 }
		}
		
		function toggleBonds(value,state,value2)
		{
			if(value2=='show')
			{
			 var $xx=document.getElementById(value);
			 $xx.style.display='block';
			 //document.getElementById(value1).style.display='block';
			 $xx.value="We found a match of unclaimed treasury bonds with the U.S. Treasury Department. To Make a claim please go to the following website: http://www.treasurydirect.gov/indiv/tools/tools_treasuryhunt.htm";			 		
			 		
			 $xx.focus();
			 }
			else
			{
			 //document.getElementById(value).style.display='none';
			 var $xx=document.getElementById(value);
			 $xx.style.display='block';
			 $xx.value="We did not find any matches of unclaimed treasury bonds for the deceased.";			 		
			 		
			 $xx.focus();
			 }
		}
	
	</script>
    
    
 
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
 <? if (isset($_REQUEST["SearchStates"])){ ?>  
   
<form method="post" action="" class="formular" id="formID2step2" >
      	<br/><hr/><br/>	
		<b>Step two -- Search for unclaimed money</b><br/><br/>
	  <div style="background-color:white; border: 1px solid gray;padding:4px">
      Name of the deceased: <?=$_SESSION["name"]?>
      </div>	
      <br/>	
    <? 
    
    $statelink_arr = array('AL'=>"Alabama",'AK'=>"Alaska",'AZ'=>"Arizona",'AR'=>"https://www.ark.org/auditor/unclprop/index.html",'CA'=>"http://scoweb.sco.ca.gov/UCP/",'CO'=>"Colorado",'CT'=>"http://www.ctbiglist.com/",'DE'=>"http://www.revenue.delaware.gov/unprop/unprop_lists.shtml",'DC'=>"District Of Columbia",'FL'=>"Florida",'GA'=>"https://etax.dor.ga.gov/unclaimedproperty/main.aspx",'HI'=>"https://www.ehawaii.gov/lilo/app",'ID'=>"Idaho",'IL'=>"https://www.treasurer.il.gov/programs/up/UP_UserAcct.asp?NewUser=True", 'IN'=>"https://www.indianaunclaimed.com/apps/ag/ucp/index.html", 'IA'=>"Iowa",  'KS'=>"Kansas",'KY'=>"Kentucky",'LA'=>"Louisiana",'ME'=>"Maine",'MD'=>"Maryland", 'MA'=>"Massachusetts",'MI'=>"Michigan",'MN'=>"Minnesota",'MS'=>"Mississippi",'MO'=>"Missouri",'MT'=>"Montana",'NE'=>"Nebraska",'NV'=>"Nevada",'NH'=>"New Hampshire",'NJ'=>"New Jersey",'NM'=>"New Mexico",'NY'=>"https://ouf.osc.state.ny.us/ouf/",'NC'=>"https://www.nctreasurer.com/DstHome/AdminServices/UnclaimedProperty/Search.htm",'ND'=>"North Dakota",'OH'=>"Ohio",'OK'=>"Oklahoma", 'OR'=>"http://mscfprod2.iservices.state.or.us/dsl/unclaimed_property/search.cfm",'PA'=>"Pennsylvania",'RI'=>"http://www.treasury.ri.gov/unclaimedproperty/search.php",'SC'=>"https://webprod.cio.sc.gov/SCSTOWeb/mainFrame.do",'SD'=>"South Dakota",'TN'=>"Tennessee",'TX'=>"Texas",'UT'=>"Utah",'VT'=>"Vermont",'VA'=>"Virginia",'WA'=>"Washington",'WV'=>"West Virginia",'WI'=>"Wisconsin",'WY'=>"http://treasurer.state.wy.us/upsearch.asp");
	
	/*if (isset($cities)) 
	{
		//echo "<select name='states_dropdown' id='states_dropdown' title='Look up by state'>";
		?>
		
		<select name="states_dropdown"  onchange="window.open(document.user_details.states_dropdown.options[document.user_details.states_dropdown.selectedIndex].value, 'xxx'); ">
		echo "<option value=''>Select state for lookup</option>";
		
		<?
		
		foreach ($cities as $state => $towns)
		{
			foreach ($towns as $town)
			{
				$link="http://www.missingmoney.com/";
				if (strlen($statelink_arr[$state])>20) $link=$statelink_arr[$state];
				echo "<option value='$link'>{$town}, $state</option>";
			}
		}
		echo "</select><br/><br/>";
	}*/
	
	if (isset($statesCURL)) 
	{
		//echo "<select name='states_dropdown' id='states_dropdown' title='Look up by state'>";
		?>
		
		<select name="states_dropdown"  id="states_dropdown" onchange="window.open(document.getElementById('states_dropdown').options[document.getElementById('states_dropdown').selectedIndex].value, 'xxx'); ">
		echo "<option value=''>Select state for lookup</option>";
		
		<?

		foreach ($statesCURL as $state)
		{
			
				$link="http://www.missingmoney.com/";
				if (strlen($statelink_arr[$state])>20) $link=$statelink_arr[$state];
				echo "<option value='$link'>$state</option>";
			
		}
		echo "</select><br/><br/>";
	}
	//$statesCURL
	
	
		if (isset($cities)) 
	{
		?>
		
		<div style="background-color:white; border: 1px solid gray;padding:4px">
		
		<?
				$ii=1;
		foreach ($cities as $state => $towns)
		{
			
			echo strtoupper($states_arr[$state])." -- ";
			$ddd=0;
			foreach ($towns as $town)
			{
				if ($ddd++!=0) echo ", ";
				$town=ucwords(strtolower($town));
				echo "<input step2chkcities='{$town}, {$state}' type='checkbox' name='{$state}{$town}' value='1' /> {$town}";
				//if($ii++%6==0) echo "<br/>";
			}
			echo "; ";
		}
		echo "</div><br/><br/>";
	}
	
	?> 
	
	
	
		
	<? if (isset($statesCURL)) {
		
		
		    $states_textbox = array('AL'=>"http://www.moneyquestalabama.com/",'AK'=>"http://www.dor.alaska.gov/treasury/programs/programs/index.aspx?23050",'AZ'=>"http://www.azunclaimed.gov/",'AR'=>"https://www.ark.org/auditor/unclprop/index.html",'CA'=>"http://scoweb.sco.ca.gov/UCP/",'CO'=>"http://www.colorado.gov/treasury/gcp/index.html",'CT'=>"http://www.ctbiglist.com/",'DE'=>"http://www.revenue.delaware.gov/unprop/unprop_lists.shtml",'DC'=>"http://cfo.dc.gov/cfo/cwp/view,a,1326,q,590614,cfoNav,|33208|.asp",'FL'=>"http://www.fltreasurehunt.org/index.jsp",'GA'=>"https://etax.dor.ga.gov/unclaimedproperty/main.aspx",'HI'=>"https://www.ehawaii.gov/lilo/app",'ID'=>"https://www.accessidaho.org/apps/tax/ucpsearch/",'IL'=>"https://www.treasurer.il.gov/programs/up/UP_UserAcct.asp?NewUser=True", 'IN'=>"https://www.indianaunclaimed.com/apps/ag/ucp/index.html", 'IA'=>"https://www.greatiowatreasurehunt.com/search.cfm",  'KS'=>"http://kansasstatetreasurer.com/prodweb/up/unclaimed-property.php",'KY'=>"http://www.kytreasury.com/",'LA'=>"http://www.treasury.state.la.us/default.aspx",'ME'=>"http://www.maine.gov/treasurer/unclaimed_property/",'MD'=>"https://interactive.marylandtaxes.com/individuals/unclaim/default.aspx", 'MA'=>"http://www.mass.gov/?pageID=trehomepage&L=1&L0=Home&sid=Ctre",'MI'=>"http://www.michigan.gov/treasury/0,1607,7-121-44435---,00.html",'MN'=>"http://www.state.mn.us/portal/mn/jsp/content.do?id=-536881373&agency=Commerce",'MS'=>"http://www.treasury.state.ms.us/Unclaimed/",'MO'=>"http://www.treasurer.mo.gov/mainucp.aspx",'MT'=>"http://revenue.mt.gov/forbusinesses/unclaimed_property/default.mcpx",'NE'=>"http://www.treasurer.org/",'NV'=>"https://nevadatreasurer.gov/UnclaimedProperty.htm",'NH'=>"http://www.nh.gov/treasury/Divisions/AP/APindex.htm",'NJ'=>"http://www.unclaimedproperty.nj.gov/",'NM'=>"https://ec3.state.nm.us/ucp/",'NY'=>"https://ouf.osc.state.ny.us/ouf/",'NC'=>"https://www.nctreasurer.com/DstHome/AdminServices/UnclaimedProperty/Search.htm",'ND'=>"http://www.land.nd.gov/",'OH'=>"http://www.com.state.oh.us/unfd/",'OK'=>"https://www.ok.gov/unclaimed/index.php", 'OR'=>"http://mscfprod2.iservices.state.or.us/dsl/unclaimed_property/search.cfm",'PA'=>"http://www.patreasury.org/",'RI'=>"http://www.treasury.ri.gov/unclaimedproperty/search.php",'SC'=>"https://webprod.cio.sc.gov/SCSTOWeb/mainFrame.do",'SD'=>"http://www.sdtreasurer.gov/",'TN'=>"http://www.treasury.state.tn.us/unclaim/",'TX'=>"https://txcpa.cpa.state.tx.us/up/Search.jsp",'UT'=>"http://www.up.utah.gov/up_start.asp",'VT'=>"http://www.vermonttreasurer.gov/",'VA'=>"https://www.trs.virginia.gov/propertysearchdotnet/",'WA'=>"http://ucp.dor.wa.gov/",'WV'=>"http://www.wvsto.com/Pages/WV%20Treasury.aspx",'WI'=>"http://www.statetreasury.wisconsin.gov/",'WY'=>"http://treasurer.state.wy.us/upsearch.asp");
		    
		
		?> 	
		<? 
		foreach ($statesCURL as $state)
		{
		?>	
		
					
			    Did any potential records return for <?=$state?> ?
			    <input step2chkyes="<?=$state?>" step2chkyesotherid="money_no_<?=$state?>" name="money_checkbox_<?=$state?>"
				 type="radio" onclick="toggle('money_text_<?=$state?>','<?=$state?>','show','<?=$states_textbox[$state]?>');" 
				  value="<?=$state?>"/>yes&nbsp;&nbsp;&nbsp;
				  <input id="money_no_<?=$state?>" name="money_checkbox_<?=$state?>" type="radio"
				   onclick="toggle('money_text_<?=$state?>','<?=$state?>','hide','<?=implode(",", $cities[$state])?>');"  value="no"/>no<br/>
			   
			    <textarea name="money_text_<?=$state?>" id="money_text_<?=$state?>" title="Money for state of <?=$state?>." cols="75" rows="7" style='display:none;'></textarea>
	
				<br/>
	<? } 
	?> <br/><br/>
	
	
	

	
	<?
	} ?> 
	

	<input type="submit" class="submit" id="step2submit" xonclick="return checkStep2();"  name="submitStep2" value="Continue to Next Step" />
</form>


<script type="text/javascript">
<!--//---------------------------------+
//  Developed by Roshan Bhattarai 
//  Visit http://roshanbh.com.np for this script and more.
//  This notice MUST stay intact for legal use
// --------------------------------->
$(document).ready(function()
{
	 //$("#formID").validationEngine();
	 
	/*$("#various1").fancybox({
				'titlePosition'		: 'inside',
				'transitionIn'		: 'none',
				'transitionOut'		: 'none'
			});
	*/
	


/*	$('#target').submit(function() {
  alert('Handler for .submit() called.');
  return false;
});
	*/
	
	//$("#step2submit").click(function()
    $('#formID2step2').submit(function() {
		return true;// DISABLED FOR NOW!
		var s="";
		
		
		$('[step2chkcities]').each(function(index) {
		    if ($(this).attr('checked')===false) s=s+" "+$(this).attr("step2chkcities") + " unchecked,";
		  });
		
		if (s.length!=0) s+="\n\n";
		
		$('[step2chkyes]').each(function(index) {
		    //if ($(this).attr('checked')===false) s=s+" "+$(this).attr("step2chkyes") + " not selected,";
		  	if ($(this).attr('checked')===false) 
			  if ($("#"+$(this).attr("step2chkyesotherid")).attr('checked')===false) s=s+" "+$(this).attr("step2chkyes") + " not selected,";
		  });
		
		
		
		if (s.length==0) return true;
		else alert(s);
		
		//$('td[layer="1"]').hide("slow");//slideUp("slow");
		//$('tr[layer2]').hide("slow");
		//$('tr[layer]').toggle("slow");
		
		return false;
		
//.show("slow");
		//$(this).preventDefault();
		//$(this).css({backgroundImage:"url(down.png)"}).next("div.menu_body").slideToggle(300).siblings("div.menu_body").slideUp("slow");
		//$("#xx").css({display:"none"}).next("div.menu_body").slideToggle(300)
       	//$(this).siblings().css({backgroundImage:"url(left.png)"});
	});
	
	/*
	$("#lvl2").click(function()
    {
		$('tr[layer]').hide("slow");
		$('tr[layer2]').toggle("slow");//slideDown
//.show("slow");
	
	});
		$("#lvlother").click(function()
    {
		
		$('tr[layer]').hide("slow");
		$('tr[layer2]').hide("slow");

	});
	*/
	
	//slides the element with class "menu_body" when mouse is over the paragraph
	/*$("#secondpane tr.menu_head").mouseover(function()
    {
	     $(this).css({backgroundImage:"url(down.png)"}).next("div.menu_body").slideDown(500).siblings("div.menu_body").slideUp("slow");
         $('td[layer="1"]').hide("slow");//  .slideUp("slow");//.css({display:"none"});
	});*/
});
</script>

   

	<!--script>
		function checkStep2()
		{
			//this.radio_button[counter].checked)
			if (document.getElementById("bondsyes").checked) return true;
			if (document.getElementById("bondsno").checked) return true;
			alert('Please select Yes or No for potential records');
			return false;
		}
	</script-->


<? } ?>







 <? if (isset($_REQUEST["submitStep2"])){
 	
	 //save money search textbox data to Session.
	 foreach ($_REQUEST as $k=>$v)
	 {
	 	//money_no_NY
		//money_text_NY 	
		if (strpos($k,"money_checkbox_")!==false) // && $v!='no')
		{
			if ($v!='no') $_SESSION[str_replace("checkbox","text",$k)] = $_REQUEST["money_text_".$v];
			else $_SESSION[str_replace("checkbox","text",$k)] = null;
			//echo "money_text_".$v."GGGGGGGGGGG";
		}
		//echo "$k=>$v<br/>";
	 }
	 //$_SESSION["hhhhhhhhhhhhh"]=55;
	 //echo "<pre>".var_dump($_REQUEST)."</pre>";
	 //echo "<pre>".var_dump($_SESSION)."</pre>";
	
	 
	  ?>  
	
<form method="post" action="" class="formular" id="formID2" class="formular">
      	<br/>
      <b>Step three -- Search for Bonds</b><br/><br/>
	  <div style="background-color:white; border: 1px solid gray;padding:4px">
      Name of the deceased: <?=$_SESSION["name"]?>
      </div>
	  <br/>
      <INPUT type="button" value="Search Now" onClick="window.open('http://www.treasurydirect.gov/indiv/tools/tools_treasuryhunt.htm','Step three -- Search for Bonds')"> 
      
      <br/>
      

      <!--a href="http://www.treasurydirect.gov/indiv/tools/tools_treasuryhunt.htm" target="_blank" style="color:blue;font-size:large">Search Now</a--><br/>
    Did any potential records return for state?
    <input name="bonds" id="bondsyes" type="radio" onclick="toggleBonds('bonds_text','bonds_howmany','show');" value="yes"/>yes&nbsp;&nbsp;&nbsp;&nbsp;
    <input name="bonds" id="bondsno" type="radio" onclick="toggleBonds('bonds_text','bonds_howmany','hide');"  value="no"/>no<br/>
    <br/>
     <!--select name="bonds_howmany" id="bonds_howmany" style='display:none;' title="How many">
	  <option value="0">How Many</option>
	  <option value="1">1</option>
	  <option value="2">2</option>
	  <option value="3">3</option>
	  <option value="4">4</option>
	  <option value="5">6</option>
	  <option value="6">6</option>
	  <option value="7">7</option>
	  <option value="8">8</option>
	  <option value="9">9</option>
	  <option value="10">10</option>
	</select><br-->
    <textarea name="bonds_text" id="bonds_text"  cols="75" rows="10" style='display:none;'></textarea>
    

   
   
   <input type="submit" class="submit"  onclick="return checkCheckboxes()"  name="submitGenerateReport" value="Generate Report" />
</form>
   
   

	<script>
		function checkCheckboxes()
		{
			//this.radio_button[counter].checked)
			if (document.getElementById("bondsyes").checked) return true;
			if (document.getElementById("bondsno").checked) return true;
			alert('Please select Yes or No for potential records');
			return false;
		}
	</script>
   
 <? } ?>  
   
   
   
   
   
   
   
   
   
   

   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   <br/><hr/><br/>	
   <? 
   if (isset($_REQUEST["submitGenerateReport"])){
   
	   //ob_end_clean();
	   $_SESSION['reportname'] = $reportname;
	   //header("Location: /banks5/print_letters.php"); // skip this step and just go to level 2 search
	   //exit();
	   
	   file_put_contents('/homepages/40/d309165711/htdocs/wsb5636720101/omnitext5/dompdf/tmp/session.txt', serialize($_SESSION));
	   ?>

		<script type="text/javascript">
		<!--
		window.location = "/banks5/print_letters.php"
		//-->
		</script>


		   <?
			exit();
   	
			
   
   //if (isset($name)){
   	
	    ?>
   
   			
   
   				<form method="post" action="" class="formular" id="formID" class="formular">
			        
			        
			        <input type="hidden" name="pdf" id="pdf" value="<?=$reportname?>">
			          <table border="0" width="502" class="link">
			          
			          
			         	 <tr>
			              <td width="174">&nbsp;</td>
			              <td width="328"><? echo '<a href="pdf/'.$reportname.'" target="_blank">view PDF</a><br/><br/><br/>'; ?></td>
			            </tr>
			            
			            
			          <!--tr>
			            <td width="174">&nbsp;</td>
			            <td width="328">
						
						
														
						     <select name="email_template" id="email_template" >
								  <option value="0">Email Template</option>
								  <option value="1">Level 1 Delivery</option>
								  <option value="2">Level 2 Delivery</option>
								  
							  </select><br/>
						
						</td>
			          </tr-->
			          
			          
			          <!--tr>
			            <td width="174" class="bodytext1" >Name of Requester:</td>
			            <td width="328" class="bodytext1" ><input type="text" class="validate[required] text-input"  id="namerequester"  name="Name of Requester" size="40"></td>
			            </tr-->
			           
			           
			            <tr>
			            <td width="174" class="bodytext1" >Email:</td>
			            <td width="328" class="bodytext1" ><input type="text" name="Email" class="validate[required,custom[email]] text-input"  id="Email" size="40"></td>
			            </tr>
			            
			            
			            
			            <tr>
			            <td width="174" class="bodytext1" >CC Email:</td>
			            <td width="328" class="bodytext1" ><input type="text" name="CCEmail" class="validate[required,custom[email]] text-input"  id="CCEmail" size="40"></td>
			            </tr>
			            
			            
					   <!--tr>
			            <td width="174" class="bodytext1" >Phone:</td>
			            <td width="328" class="bodytext1"  ><input type="text" name="Phone" id="Phone" class="validate[required,custom[telephone]] text-input" size="40"></td>
			            </tr>
						
						<tr>
			            <td width="174" class="bodytext1" >First Name of Deceased:</td>
			            <td width="328" class="bodytext1" ><input type="text" class="validate[required] text-input" id="firstdeceased"  name="First Name of Deceased" size="40"></td>
			            </tr>
						
						<tr>
			            <td width="174" class="bodytext1" >Last Name of Deceased:</td>
			            <td width="328" class="bodytext1" ><input type="text" class="validate[required] text-input" id="lastdeceased" name="Last Name of Deceased" size="40"></td>
			            </tr>
						
						<tr>
			            <td width="174" class="bodytext1" >Social Security # of Deceased:</td>
			            <td width="328" class="bodytext1" ><input type="text" class="validate[required,custom[onlyNumber],length[9,9]] text-input"  name="Social Security Number of Deceased" id="social" size="40"></td>
			            </tr-->
						
						
			            
			         
			            
			            
			            
			            
			            
			            <tr>
			              <td align="left" width="174" valign="top"><input type="submit" class="submit"  name="submitemail" value="Send Email" /><br></td>
			              <td width="328">&nbsp;</td>
			              </tr>
			              
			              
			         </table>
			          </form>
					  <a href="/banks5/print_letters.php">go to Level 2 search</a>
   
   	
   	
   	<br/> <br/> <br/> 
   <?
   
   	echo $report;
   	
   	
   	
   	
   	
   	
   
    } ?> 
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   <br/> 
    
  <!--/body>
</html-->

<hr/>
<? 



include("footer.php");

function genRandomString() {
    $length = 14;
    $characters = '123456789abcdefghijklmnpqrstuvwxyz';
    $string ="";    

    for ($p = 0; $p < $length; $p++) {
        $string .= $characters[mt_rand(0, strlen($characters))];
    }

    return $string;
}

function noresults($name)
{
    global $tableheaderstyleTR,$tablestyle,$tableheaderstyle;
    ?>



<table <?=$tablestyle?> >
<thead>
	
	<tr  style="<?=$tableheaderstyleTR?>"  >
		<th colspan="4" style="<?=$tableheaderstyle?>" >
		<b><?=$name?></b>
		</th>
	</tr>
	
	
</thead>
<tbody>
	<tr>
	
	
		<td colspan="4" >
	Our search did not return any results for this section. Please read "terms and conditions" for a full explanation of the coverage and limitations of this search.
				
		</td>
		
		
	</tr>
</tbody>
</table>
<p>&nbsp;</p>
<? }
