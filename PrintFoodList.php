<?php
require_once("includes/config.php");

$i = 0;
$FoodDetails = fopen("FoodDetails.txt", "w");

	$cow_sql	= "SELECT DISTINCT cowid FROM `gd_cowreg` WHERE 1 ORDER BY cow_num";
	
	$cow_res	= mysql_query($cow_sql);
	while($cow_row = mysql_fetch_assoc($cow_res)){
		$i+=1;
		$cowid 		= $cow_row['cowid'];
		
		$total_milk	= 0;	$totalmilk = 0;
		$food_sql	= "SELECT * FROM `gd_milkproduction` WHERE pdctn_date = DATE_SUB(CONCAT(CURDATE(), ' 00:00:00'), INTERVAL 1 DAY)  AND cowid = '$cowid'";
		$food_res	=	mysql_query($food_sql);
		
			fwrite($FoodDetails, $i.';');
			
		while($food_row = mysql_fetch_assoc($food_res)){
			$lit	= $food_row['lit'] * 1000;
			$ml		= $food_row['ml'];
			$milk	= $lit + $ml;
			$total_milk += $milk;
			//echo $food_row['cowid'];echo " ";	echo $food_row['lit'];echo " "; 	echo $food_row['ml'];echo "<br>";
		}
		$cownum_sql = "SELECT cow_num FROM `gd_cowreg` WHERE `cowid` = '$cowid'";
		$cownum_res	= mysql_query($cownum_sql);
		$cownum_row	= mysql_fetch_assoc($cownum_res);
		fwrite($FoodDetails, $cownum_row['cow_num'].';');
		
		$ltr = floor($total_milk/1000);
		$ml	 = $total_milk%1000;

			//$total_milk = $ltr. ' Litre' . $ml . ' ML';
			
if($ltr!='0' || $ltr!='' || $ltr!=NULL)
{
$totalmilk = $ltr. ' Litre ';// A way to view all cookies
}
if($ml!='0' || $ml!='' || $ml!=NULL)
{
$totalmilk .= $ml. ' ML ';// A way to view all cookies
}
//echo $totalmilk;
			
			
		fwrite($FoodDetails, $totalmilk.';');
		//echo 'Total Milk '.$total_milk;echo "<br>";
		$total_food	= 2 + (($total_milk/1000)/2);
		fwrite($FoodDetails, $total_food.';');
		//echo $total_food;echo "<br>";echo "<br>";
		$food_separate = $total_food/2;
		fwrite($FoodDetails, $food_separate.';');
		fwrite($FoodDetails, $food_separate);
		fwrite($FoodDetails, "\r\n");
	}
fclose($FoodDetails);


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

		$this->Cell(30,7,'DAILY FOOD DETAILS',0,0,'C');
		$this->Ln();
		// Colors, line width and bold font
		$this->SetFont('Arial','B',8);	
		$this->SetFillColor(236,233,216);
		$this->SetTextColor(0);
		$this->SetDrawColor(128,0,0);
		$this->SetLineWidth(.2);

		// Header
		$w=array(10,25,40,35,35,35);
		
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
				if($k==0 || $k==1){
					$this->Cell($w[$k],6,'  '.$row[$k],1,0,'C');
				}
				else if($k==3 || $k==4 || $k==5){
					$this->Cell($w[$k],6,number_format($row[$k],3,'.','').'  KG',1,0,'C');
				}
				else{
					$this->Cell($w[$k],6,'  '.$row[$k],1,0,'l');
				}
			 $k++;
			}				
			$this->Ln();
		}
//		$total = '';	
//		//$sqlstmt = "SELECT * FROM misc WHERE Type = 'Expense' AND dateforsearch >= '$searchfromdate' AND dateforsearch <= '$searchtodate'";
//		//$resultstmt = mysql_query($sqlstmt); 
//		
//		while($rowstmt = mysql_fetch_array($resultstmt)){
//			$total += $rowstmt['Amount']; 
//		}		
//		$this->SetFillColor(236,233,216);
//		$this->SetTextColor(0);
//		$this->SetDrawColor(128,0,0);
//		$this->SetLineWidth(.2);
//		$this->SetFont('Arial','B','12');
//	
//	
//		$this->Cell(110,10,'Total',1,0,'C');
//		$this->Cell(35,10,number_format($total,2,'.',''),1,0,'R');
//		$this->Cell(45,10,'',1,0,'R');	
//		$this->SetFont('','B','11');
//		$this->Ln();
//	
//		$currency_object = new Currency();
//		$this->Cell(190,10,$currency_object->get_bd_amount_in_text($total),1,0,'R');		
//		$this->Ln();
	}
}
$pdf = new PDF('P','mm','A4');
// Column headings
$header = array('Sl. No.', 'COW NUMBER' , 'TOTAL MILK' , 'TOTAL FOOD' , 'MORNING FOOD' , 'EVENING FOOD');
// Data loading
$data = $pdf->LoadData('FoodDetails.txt');
$pdf->SetFont('Arial','',8);
$pdf->AddPage();
$pdf->FancyTable($header,$data);
$pdf->Output();
?>
