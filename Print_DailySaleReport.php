<?php
require_once("includes/config.php");

$i = 0;
$DailySaleReport = fopen("DailySaleReport.txt", "w");

	$date  = $_REQUEST['paydate'];	
	$fdate = date('Y-m-d',strtotime($date));

	$sale_sql = "SELECT DISTINCT purchaser_id FROM gd_milksale WHERE dop = '$fdate' AND status = '1'";
	$sale_res = mysql_query($sale_sql);

	$num_sale = mysql_num_rows($sale_res);


	if($num_sale>0){

			$grand_tot_milk	= 0;
			$grand_tot_price = 0;
    
		$mrng_milk		= 0;$mrng_price 	= 0;
		$evng_milk		= 0;$evng_price 	= 0;
		$extra_milk		= 0;$extra_price 	= 0;


		while($sale_row = mysql_fetch_assoc($sale_res)){

			$i+=1;
			$buyer_id	= $sale_row['purchaser_id'];

	$buyer_sql = "SELECT * FROM gd_buyer WHERE pid = '$buyer_id' AND status = '1'";
	$buyer_res = mysql_query($buyer_sql);
	$buyer_row = mysql_fetch_assoc($buyer_res);
	
	$buyer_name = $buyer_row['name'];
	$buyer_num = $buyer_row['buyer_num'];
	
			fwrite($DailySaleReport, $i.';');
			fwrite($DailySaleReport, addslashes($buyer_name).';');
			fwrite($DailySaleReport, $buyer_num.';');

			$milk_sql = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$fdate' AND purchase_time = '1' AND status = '1'";
			$milk_res = mysql_query($milk_sql);
			$milk_row = mysql_fetch_assoc($milk_res);

		if(mysql_num_rows($milk_res) <= 0){ $mrng_milk = 0;$mrng_price = 0;			
		
			fwrite($DailySaleReport, $mrng_milk.';');
 		}
		else{ $mrng_milk = $milk_row['lit'];$mrng_price = $milk_row['amnt'];
			fwrite($DailySaleReport, $mrng_milk.';');		
		 }

				$milk_sql1 = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$fdate' AND purchase_time = '2' AND status = '1'";
				$milk_res1 = mysql_query($milk_sql1);
				$milk_row1 = mysql_fetch_assoc($milk_res1);

		if(mysql_num_rows($milk_res1) <= 0){ $evng_milk = 0;$evng_price = 0;			
			fwrite($DailySaleReport, $evng_milk.';');
	 	}
		else{ $evng_milk = $milk_row1['lit'];$evng_price = $milk_row1['amnt'];
			fwrite($DailySaleReport, $evng_milk.';');
 		}

			$milk_sql2 = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$fdate' AND purchase_time = '3' AND status = '1'";
			$milk_res2 = mysql_query($milk_sql2);
			$milk_row2 = mysql_fetch_assoc($milk_res2);


		if(mysql_num_rows($milk_res2) <= 0){ $extra_milk = 0;$extra_price = 0;
			fwrite($DailySaleReport, $extra_milk.';');		
		}
		else{ $extra_milk = $milk_row2['lit'];$extra_price = $milk_row2['amnt'];			
			fwrite($DailySaleReport, $extra_milk.';');
		}

			$tot_milk	= $mrng_milk + $evng_milk + $extra_milk;
			$tot_price	= $mrng_price + $evng_price + $extra_price;
			$grand_tot_milk	+= $tot_milk;
			$grand_tot_price+= $tot_price;
			
			fwrite($DailySaleReport, $tot_milk.';');
			fwrite($DailySaleReport, $tot_price);
			fwrite($DailySaleReport, "\r\n");
					
		}
	}
fclose($DailySaleReport);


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
		global $date;
		$this->SetFont('Arial','B',11);		
		$this->Cell(80);

		$this->Cell(30,7,'DAILY SALE REPORT for ' . $date ,0,0,'C');
		$this->Ln();
		// Colors, line width and bold font
		$this->SetFont('Arial','B',8);	
		$this->SetFillColor(236,233,216);
		$this->SetTextColor(0);
		$this->SetDrawColor(128,0,0);
		$this->SetLineWidth(.2);

		// Header
		$w=array(10,45,20,20,20,20,20,20);
		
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
				if($k==0 || $k==2){
					$this->Cell($w[$k],6,'  '.$row[$k],1,0,'C');
				}
				else if($k==1){
					$this->Cell($w[$k],6,'  '.$row[$k],1,0,'L');
				}
				else if($k==3 || $k==4 || $k==5 || $k==6){
					if($row[$k] == '0'){
						$this->Cell($w[$k],6,' - ',1,0,'C');
					}
					else{
						$this->Cell($w[$k],6,number_format($row[$k],3,'.','').'  lit',1,0,'C');
					}
				}
				else if($k==7){
					$this->Cell($w[$k],6,number_format($row[$k],2,'.','').'   ',1,0,'R');
				}
				else{
					$this->Cell($w[$k],6,'  '.$row[$k],1,0,'l');
				}
			 $k++;
			}				
			$this->Ln();

		}
	}
}
$pdf = new PDF('P','mm','A4');
// Column headings
$header = array('Sl. No.', 'NAME' , 'NUMBER' , 'Morning' , 'Evening' , 'Extra' , 'TOTAL MILK' , 'Amount');
// Data loading
$data = $pdf->LoadData('DailySaleReport.txt');
$pdf->SetFont('Arial','',8);
$pdf->AddPage();
$pdf->FancyTable($header,$data);
$pdf->Output();
?>
