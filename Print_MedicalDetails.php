<?php
require_once("includes/config.php");

$i = 0;
$MedicalDetails = fopen("MedicalDetails.txt", "w");

	$cowid 		= $_REQUEST['cowid'];
	$prev_date 	= $_REQUEST['prevdat'];
	$next_date 	= $_REQUEST['nextdat'];
	$InjDates	= $_REQUEST['injdates'];

	$treat_sql="SELECT * FROM gd_treatment WHERE cow_id = '$cowid' AND treatment_date >= '$prev_date' AND treatment_date <= '$next_date'";
	$treat_res=mysql_query($treat_sql);

	while($treat_row	=	mysql_fetch_assoc($treat_res)){
		$treat_date = $treat_row['treatment_date'];$Tret = explode('-' , $treat_date);
		switch($Tret[1]){case '01':	$Tretmon = 'Jan';break;case '02':	$Tretmon = 'Feb';break;case '03':	$Tretmon = 'Mar';break;case '04':	$Tretmon = 'Apr';break;case '05':	$Tretmon = 'May';break;case '06':	$Tretmon = 'Jun';break;case '07':	$Tretmon = 'Jul';break;case '08':	$Tretmon = 'Aug';break;case '09':	$Tretmon = 'Sep';break;case '10':	$Tretmon = 'Oct';break;case '11':	$Tretmon = 'Nov';break;case '12':	$Tretmon = 'Dec';break;}

		$Tretd 		= array($Tret[2], $Tretmon, $Tret[0]);	$treatDate 	= implode(' - ',$Tretd);
		
					$i+=1;

		fwrite($MedicalDetails, $i.';');
		fwrite($MedicalDetails, $treatDate.';');



		fwrite($MedicalDetails, $treat_row['dr_name'].';');

		fwrite($MedicalDetails, $treat_row['purpose']);
		fwrite($MedicalDetails, "\r\n");

	}

fclose($MedicalDetails);


class PDF extends FPDF
{
	function Header()
	{
		$adr_sql = "SELECT * FROM gd_farmadress WHERE status = '1'";
		$adr_res = mysql_query($adr_sql);
		$adr_row = mysql_fetch_assoc($adr_res);

		$this->SetFont('Arial','B',15);
		// Move to the right
		$this->Cell(80);
		// Title
		$this->Cell(30,10,$adr_row['farmname'],0,0,'C');
		// Line break
		$this->Ln(6);   
		$this->Cell(80);
		$this->SetFont('Arial','B',10);
		$this->Cell(30,10,$adr_row['adr1'] .", ". $adr_row['adr2'],0,0,'C');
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

	global $InjDates;
	global $cowid;
	global $prev_date;
	global $next_date;
					$pdate = explode('-' , $prev_date);
					switch($pdate[1]){case '01':	$prv_mon = 'Jan';break;case '02':	$prv_mon = 'Feb';break;case '03':	$prv_mon = 'Mar';break;case '04':	$prv_mon = 'Apr';break;case '05':	$prv_mon = 'May';break;case '06':	$prv_mon = 'Jun';break;case '07':	$prv_mon = 'Jul';break;case '08':	$prv_mon = 'Aug';break;case '09':	$prv_mon = 'Sep';break;case '10':	$prv_mon = 'Oct';break;case '11':	$prv_mon = 'Nov';break;case '12':	$prv_mon = 'Dec';break;}

					$pdate 	= array($pdate[2] , $prv_mon , $pdate[0]);
					$previous_date = implode(' - ' ,$pdate);

					$ndate = explode('-' , $next_date);
					switch($ndate[1]){case '01':	$nxt_mon = 'Jan';break;case '02':	$nxt_mon = 'Feb';break;case '03':	$nxt_mon = 'Mar';break;case '04':	$nxt_mon = 'Apr';break;case '05':	$nxt_mon = 'May';break;case '06':	$nxt_mon = 'Jun';break;case '07':	$nxt_mon = 'Jul';break;case '08':	$nxt_mon = 'Aug';break;case '09':	$nxt_mon = 'Sep';break;case '10':	$nxt_mon = 'Oct';break;case '11':	$nxt_mon = 'Nov';break;case '12':	$nxt_mon = 'Dec';break;}

					$ndate 	= array($ndate[2] , $nxt_mon , $ndate[0]);
					$nextt_date = implode(' - ' ,$ndate);



	$cowreg_sql	= "SELECT * FROM `gd_cowreg` WHERE status = '1' AND cowid = '$cowid'";
	$cowreg_res	=	mysql_query($cowreg_sql);
	$cowreg_row	=	mysql_fetch_assoc($cowreg_res);


		$this->Cell(30,7,'MEDICAL DETAILS BETWEEN DELIVERY DATE '. $previous_date . ' TO ' . $nextt_date,0,0,'C');
		$this->Ln();
$this->Cell(80);
		$this->Image('cowphotos/'.$cowreg_row['photo'],10,6,20);

		$this->Cell(30,7,'Cow Number : ' . $cowreg_row['cow_num'],0,0,'C');
		$this->Ln();
		// Colors, line width and bold font
		
	
		
		
		
		
		$this->SetFont('Arial','B',8);	
		$this->SetFillColor(236,233,216);
		$this->SetTextColor(0);
		$this->SetDrawColor(128,0,0);
		$this->SetLineWidth(.2);


$this->Cell(30,7,'INJECTION DATES : ' . $InjDates,0,0,'L');
		$this->Ln();


		// Header
		$w=array(10,30,40,100);

	   	for($i=0;$i<count($header);$i++)
			$this->Cell($w[$i],7,$header[$i],1,0,'C',true);
			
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
				if($k==3){
					$this->Cell($w[$k],6,'  '.$row[$k],1,0,'L');
				}
				else{
						$this->Cell($w[$k],6, $row[$k] ,1,0,'C');
				}
			 $k++;
			}				
			$this->Ln();
		}
		
		$this->SetFillColor(236,233,216);
		$this->SetTextColor(0);
		$this->SetDrawColor(255,0,0);
		$this->SetLineWidth(.2);
		$this->SetFont('Arial','B','11');

		
		
	}
}
$pdf = new PDF('P','mm','A4');
// Column headings
$header = array('Sl. No.', 'TREATMENT DATE' , 'NAME OF DOCTOR' , 'PURPOSE');
// Data loading
$data = $pdf->LoadData('MedicalDetails.txt');
$pdf->SetFont('Arial','',8);
$pdf->AddPage();
$pdf->FancyTable($header,$data);
$pdf->Output();
?>