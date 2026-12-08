<?php
require_once("includes/config.php");
	$start_date 	= $_REQUEST['start_date'];
	$end_date	= $_REQUEST['end_date'];
$frm = explode(' - ' , $start_date);
$to = explode(' - ' , $end_date);

switch($frm[1]){case 'Jan':	$frmmon = 01;break;case 'Feb':	$frmmon = 02;break;case 'Mar':	$frmmon = 03;break;case 'Apr':	$frmmon = 04;break;case 'May':	$frmmon = 05;break;case 'Jun':	$frmmon = 06;break;case 'Jul':	$frmmon = 07;break;case 'Aug':	$frmmon = 08;break;case 'Sep':	$frmmon = 09;break;case 'Oct':	$frmmon = 10;break;case 'Nov':	$frmmon = 11;break;case 'Dec':	$frmmon = 12;break;}
switch($to[1]){case 'Jan':	$tomon = 01;	break;case 'Feb':	$tomon = 02;break;case 'Mar':	$tomon = 03;break;case 'Apr':	$tomon = 04;break;case 'May':	$tomon = 05;break;case 'Jun':	$tomon = 06;break;case 'Jul':	$tomon = 07;break;case 'Aug':	$tomon = 08;break;case 'Sep':	$tomon = 09;break;case 'Oct':	$tomon = 10;break;case 'Nov':	$tomon = 11;break;case 'Dec':	$tomon = 12;break;}
$frmd = array($frm[2], $frmmon, $frm[0]);
$fromdate = implode('-',$frmd);
$tod = array($to[2], $tomon, $to[0]);
$todate = implode('-',$tod);

$gtotal=0;$total=0;
$i = 0;
$ExpenseDetails = fopen("ExpenseDetails.txt", "w");
$sql = "SELECT * FROM gd_purchase WHERE purchasedate >= '$fromdate' AND purchasedate <= '$todate'";
$result = mysql_query($sql);
while ($row = mysql_fetch_array($result)){
	
	$i+=1;
$pur_date = $row['purchasedate'];$Tret = explode('-' , $pur_date);
		switch($Tret[1]){case '01':	$Tretmon = 'Jan';break;case '02':	$Tretmon = 'Feb';break;case '03':	$Tretmon = 'Mar';break;case '04':	$Tretmon = 'Apr';break;case '05':	$Tretmon = 'May';break;case '06':	$Tretmon = 'Jun';break;case '07':	$Tretmon = 'Jul';break;case '08':	$Tretmon = 'Aug';break;case '09':	$Tretmon = 'Sep';break;case '10':	$Tretmon = 'Oct';break;case '11':	$Tretmon = 'Nov';break;case '12':	$Tretmon = 'Dec';break;}

		$Purchas_date 		= array($Tret[2], $Tretmon, $Tret[0]);	
		$Purchase_date 	= implode(' - ',$Purchas_date);
		
	fwrite($ExpenseDetails, $i.';');
	fwrite($ExpenseDetails, $Purchase_date.';');
	fwrite($ExpenseDetails, $row['Particular'].';');
	fwrite($ExpenseDetails, $row['quantity'].' '.$row['unit'].';');
	fwrite($ExpenseDetails, $row['amnt_per_unit'].';');
	$total = $row['total'];
	$gtotal += $total;
	fwrite($ExpenseDetails, $total);
	fwrite($ExpenseDetails, "\r\n");
}
fclose($ExpenseDetails);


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
		$this->SetFont('Arial','B',15);
		$this->Cell(100,7,'Expense Details as on ',0,0,'R');
		
		$this->SetFont('Arial','B',10);
		$this->Cell(100,7,$_REQUEST['start_date'] .' to ' . $_REQUEST['end_date'],0,0,'L');
		$this->Ln();
		// Colors, line width and bold font
		$this->SetFont('Arial','B',8);	
		$this->SetFillColor(236,233,216);
		$this->SetTextColor(0);
		$this->SetDrawColor(128,0,0);
		$this->SetLineWidth(.2);

		// Header
		$w=array(10,25,75,25,25,35);
		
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
				if($k==2){
					$this->Cell($w[$k],6,'  '.$row[$k],1,0,'L');
				}
				else if($k==4 || $k == 5){
					$this->Cell($w[$k],6,number_format($row[$k],2,'.',''),1,0,'R');
				}
				else{
					$this->Cell($w[$k],6,$row[$k],1,0,'C');
				}
			 $k++;
			}				
			$this->Ln();
		}
		global $gtotal;
		$this->SetFillColor(236,233,216);
		$this->SetTextColor(0);
		$this->SetDrawColor(128,0,0);
		$this->SetLineWidth(.2);
		$this->SetFont('Arial','B','12');
	
	
		$this->Cell(110,10,'Total',1,0,'C');
		$this->Cell(50,10,number_format($gtotal,2,'.',''),1,0,'R');
		$this->Cell(35,10,'',1,0,'R');	
		$this->SetFont('','B','11');
		$this->Ln();
	
		$currency_object = new Currency();
		$this->Cell(195,10,$currency_object->get_bd_amount_in_text($gtotal),1,0,'R');		
		$this->Ln();
	}
}
$pdf = new PDF('P','mm','A4');
// Column headings
$header = array('Sl. No.', 'Date' , 'Name of Particular' , 'Quantity' , 'Unit Rate' , 'Amount');
// Data loading
$data = $pdf->LoadData('ExpenseDetails.txt');
$pdf->SetFont('Arial','',8);
$pdf->AddPage();
$pdf->FancyTable($header,$data);
$pdf->Output();
?>