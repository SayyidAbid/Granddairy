<?php
require_once("includes/config.php");
	$constant_sql = "SELECT tentative_days FROM gd_constants";
	$constant_res = mysql_query($constant_sql);
	$constant_row = mysql_fetch_assoc($constant_res);
$tentativedays = $constant_row['tentative_days'];

$i = 0;
$PregnancyDetails = fopen("PregnancyDetails.txt", "w");

	$pregnant_sql	= "SELECT * FROM gd_pregnant  WHERE status = '1' OR status = '2' ORDER BY inj_date ASC ";
	$pregnant_res	=	mysql_query($pregnant_sql);

	while($pregnant_row = mysql_fetch_assoc($pregnant_res)){
		$i+=1;
		$cowid 		= $pregnant_row['cowid'];
		
		$cownum_sql = "SELECT cow_num FROM `gd_cowreg` WHERE `cowid` = '$cowid'";
		$cownum_res	= mysql_query($cownum_sql);
		$cownum_row	= mysql_fetch_assoc($cownum_res);
		
		$cownumber	= $cownum_row['cow_num'];
		
		$inj_date 	= $pregnant_row['inj_date'];
		$Inj 		= explode('-' , $inj_date);
		switch($Inj[1]){case '01':	$Injmon = 'Jan';break;case '02':	$Injmon = 'Feb';break;case '03':	$Injmon = 'Mar';break;case '04':	$Injmon = 'Apr';break;case '05':	$Injmon = 'May';break;case '06':	$Injmon = 'Jun';break;case '07':	$Injmon = 'Jul';break;case '08':	$Injmon = 'Aug';break;case '09':	$Injmon = 'Sep';break;case '10':	$Injmon = 'Oct';break;case '11':	$Injmon = 'Nov';break;case '12':	$Injmon = 'Dec';break;}

		$Injd 		= array($Inj[2], $Injmon, $Inj[0]);	
		$injDate 	= implode(' - ',$Injd);
		
		

		$tentative_date =  date('Y-m-d', strtotime($inj_date. ' + '.$tentativedays.' days'));
		$Tentative 					= explode('-' , $tentative_date);
		switch($Tentative[1]){case '01':	$Tentativemon = 'Jan';break;case '02':	$Tentativemon = 'Feb';break;case '03':	$Tentativemon = 'Mar';break;case '04':	$Tentativemon = 'Apr';break;case '05':	$Tentativemon = 'May';break;case '06':	$Tentativemon = 'Jun';break;case '07':	$Tentativemon = 'Jul';break;case '08':	$Tentativemon = 'Aug';break;case '09':	$Tentativemon = 'Sep';break;case '10':	$Tentativemon = 'Oct';break;case '11':	$Tentativemon = 'Nov';break;case '12':	$Tentativemon = 'Dec';break;}

		$Tentatived 		= array($Tentative[2], $Tentativemon, $Tentative[0]);	
		$TentativeDate 	= implode(' - ',$Tentatived);
		
		
		

		fwrite($PregnancyDetails, $i.';');

		fwrite($PregnancyDetails, $cownumber.';');
		fwrite($PregnancyDetails, $injDate.';');
		fwrite($PregnancyDetails, $TentativeDate.';');
		fwrite($PregnancyDetails, $tentative_date);
		
		
		
		fwrite($PregnancyDetails, "\r\n");
	}
fclose($PregnancyDetails);


class PDF extends FPDF
{
	function Header()
	{
		$adr_sql = "SELECT * FROM gd_farmadress WHERE status = '1'";
		$adr_res = mysql_query($adr_sql);
		$adr_row = mysql_fetch_assoc($adr_res);
	
		// Logo
		//$this->Image('images/'.$compinforow['complogo'],10,6,20);
		// Arial bold 15
		$this->SetFont('Arial','B',15);
		// Move to the right
		$this->Cell(80);
		// Title
		$this->Cell(30,10,$adr_row['farmname'],0,0,'C');
		// Line break
		$this->Ln(6);   
		$this->Cell(80);
		$this->SetFont('Arial','B',12);
		$this->Cell(30,10,$adr_row['adr1'],0,0,'C');
		$this->Ln(6);   
		$this->Cell(80);
		$this->SetFont('Arial','B',10);
		$this->Cell(30,10,$adr_row['adr2'],0,0,'C');
		$this->Ln(10);   
	}

	// Page footer
	function Footer()
	{
		// Position at 1.5 cm from bottom
		$this->SetY(-15);
		// Arial italic 8
		$this->SetFont('Arial','B',8);
		// Page number
		$this->Cell(0,10,$this->PageNo(),0,0,'C');
	}// Load data
	
	function LoadData($file)
	{
		// Read file lines
		$lines = file($file);
		$data = array();
		foreach($lines as $line)
			$data[] = explode(';',trim($line));
		return $data;
	}	
	// Colored table
	function FancyTable($header, $data)
	{		
		$this->SetFont('Arial','B',11);		
		$this->Cell(80);

		$this->Cell(30,7,'PREGNANCY REPORT',0,0,'C');
		$this->Ln();
		// Colors, line width and bold font
		$this->SetFont('Arial','B',8);	
		$this->SetFillColor(236,233,216);
		$this->SetTextColor(0);
		$this->SetDrawColor(128,0,0);
		$this->SetLineWidth(.2);

		// Header
		$w=array(15,40,60,60);
		
	   	for($i=0;$i<count($header);$i++)
			$this->Cell($w[$i],9,$header[$i],1,0,'C',true);
			
		$this->Ln();
	
		// Color and font restoration
		$this->SetFillColor(255,0,0);
		$this->SetTextColor(0);
		$this->SetFont('');
		// Data
		$fill = false;
		
		foreach($data as $row)
		{
			$k=0;
			foreach($row as $col)	
			{

				if($k==0 || $k==1 || $k==2 || $k==3){

					$tentative_date = $row[4];
					$date_before_15days	= date('Y-m-d', strtotime($tentative_date. ' - 15 days'));
					$date_before_30days	= date('Y-m-d', strtotime($tentative_date. ' - 30 days'));

					if(date('Y-m-d')>$date_before_15days){
						$this->SetTextColor(255, 0, 0);
					}
					else if(date('Y-m-d')>=$date_before_30days && date('Y-m-d')<=$date_before_15days){
						$this->SetTextColor(255, 150, 0);						
					}
					else{
						$this->SetTextColor(0);
					}
					$this->Cell($w[$k],8,'  '.$row[$k],1,0,'C');
			 		$k++;
				}
			}				
			$this->Ln();
		}
	}
}
$pdf = new PDF('P','mm','A4');
// Column headings
$header = array('Sl. No.', 'COW NUMBER' , 'INJECTION DATE' , 'TENTATIVE DATE');
// Data loading
$data = $pdf->LoadData('PregnancyDetails.txt');
$pdf->SetFont('Arial','',8);
$pdf->AddPage();
$pdf->FancyTable($header,$data);
$pdf->Output();
?>