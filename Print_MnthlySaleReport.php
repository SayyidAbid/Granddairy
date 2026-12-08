<?php
require_once("includes/config.php");

$paymnth 	= $_REQUEST['paymnth'];
$buyer_sql = "SELECT pid, name, buyer_num FROM gd_buyer WHERE status = '1'";
$buyer_res = mysql_query($buyer_sql);
$buyer_number = mysql_num_rows($buyer_res);
global $buyer_number;
	for($j = 0; $j<$buyer_number ; $j++){
		$buyer_row = mysql_fetch_assoc($buyer_res);
		$buyer_id = $buyer_row['pid'];
		$i = 0;
		$Fnm = "SaleDetails".$j.".txt";
		$SaleDetails = fopen($Fnm,"w");


	
		$pmnth 		= explode(' ' , $paymnth);
		switch($pmnth[0]){case 'Jan':	$pmnthmon = '01';break;case 'Feb':	$pmnthmon = '02';break;case 'Mar':	$pmnthmon = '03';break;case 'Apr':	$pmnthmon = '04';break;case 'May':	$pmnthmon = '05';break;case 'Jun':	$pmnthmon = '06';break;case 'Jul':	$pmnthmon = '07';break;case 'Aug':	$pmnthmon = '08';break;case 'Sep':	$pmnthmon = '09';break;case 'Oct':	$pmnthmon = '10';break;case 'Nov':	$pmnthmon = '11';break;case 'Dec':	$pmnthmon = '12';break;}

		$pmnthd 	= array($pmnth[1], $pmnthmon,'00');
		$pay_month 	= implode('-',$pmnthd);

		$pmnthd_sql	= array($pmnth[1], $pmnthmon);
		$paymonth_sql 	= implode('-',$pmnthd_sql);

	
//////////////////////////////////////////////////////////////////////////////////////////

		$date_sql = "SELECT DISTINCT dop FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop LIKE '$paymonth_sql%' AND status = '1'";
		$date_res = mysql_query($date_sql);

		$num_date = mysql_num_rows($date_res);

		while($date_row = mysql_fetch_assoc($date_res)){

			$mrng_milk		= 0;$mrng_price 	= 0;
			$evng_milk		= 0;$evng_price 	= 0;
			$extra_milk		= 0;$extra_price 	= 0;


			$pur_date	=	$date_row['dop'];
			$pr_date = explode('-' , $pur_date);
			switch($pr_date[1]){case '01':	$pr_mon = 'Jan';break;case '02':	$pr_mon = 'Feb';break;case '03':	$pr_mon = 'Mar';break;case '04':	$pr_mon = 'Apr';break;case '05':	$pr_mon = 'May';break;case '06':	$pr_mon = 'Jun';break;case '07':	$pr_mon = 'Jul';break;case '08':	$pr_mon = 'Aug';break;case '09':	$pr_mon = 'Sep';break;case '10':	$pr_mon = 'Oct';break;case '11':	$pr_mon = 'Nov';break;case '12':	$pr_mon = 'Dec';break;}

			$pdate 	= array($pr_date[2] , $pr_mon , $pr_date[0]);
			$purchase_date = implode(' - ' ,$pdate);
		
		$i+=1;
			fwrite($SaleDetails, $i.';');
			fwrite($SaleDetails, $purchase_date.';');


			$milk_sql = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$pur_date' AND purchase_time = '1' AND status = '1'";
			$milk_res = mysql_query($milk_sql);
			$milk_row = mysql_fetch_assoc($milk_res);

			if(mysql_num_rows($milk_res) <= 0)
			{
				$mrng_milk = 0;$mrng_price = 0;
			}
			else
			{ 
				$mrng_milk = $milk_row['lit'];$mrng_price = $milk_row['amnt'];
			}
			fwrite($SaleDetails, $mrng_milk.';');

			$milk_sql1 = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$pur_date' AND purchase_time = '2' AND status = '1'";
			$milk_res1 = mysql_query($milk_sql1);
			$milk_row1 = mysql_fetch_assoc($milk_res1);

			if(mysql_num_rows($milk_res1) <= 0)
			{
				$evng_milk = 0;$evng_price = 0;
			}
			else
			{
				$evng_milk = $milk_row1['lit'];
				$evng_price = $milk_row1['amnt'];
			}
			fwrite($SaleDetails, $evng_milk.';');

			$milk_sql2 = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$pur_date' AND purchase_time = '3' AND status = '1'";
			$milk_res2 = mysql_query($milk_sql2);
			$milk_row2 = mysql_fetch_assoc($milk_res2);


			if(mysql_num_rows($milk_res2) <= 0)
			{
				$extra_milk = 0;$extra_price = 0;
			}
			else
			{
				$extra_milk = $milk_row2['lit'];
				$extra_price = $milk_row2['amnt'];
			}
			fwrite($SaleDetails, $extra_milk.';');


			$tot_milk	= $mrng_milk + $evng_milk + $extra_milk;
			$tot_price	= $mrng_price + $evng_price + $extra_price;
			fwrite($SaleDetails, $tot_milk.';');
			fwrite($SaleDetails, $tot_price);


////////////////////////////////////////////////////////////////////////////////////////////

		
			fwrite($SaleDetails, "\r\n");
	
		}
	
	}
	
	fclose($SaleDetails);
	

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
		$this->SetFont('Arial','B',13);
		// Move to the right
		$this->Cell(80);
		// Title
		$this->Cell(30,10,$adr_row['farmname'],0,0,'C');
		// Line break
		$this->Ln(6);   
		$this->Cell(80);
		$this->SetFont('Arial','B',11);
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
		$sql  = "SELECT * FROM gd_pdffooter WHERE status = '1'";
		$res  = mysql_query($sql);
		$row  = mysql_fetch_assoc($res);	
		$pdffooterimage = $row['pdf_image'];
	// Position at 1.5 cm from bottom
		$this->SetY(-15);
		// Arial italic 8
		$this->SetFont('Arial','B',8);
		// Page number
		 $this->Cell(20);
		$this->Image('images/'.$pdffooterimage,-3,265,215,35);
		//$this->Cell(0,10,$this->PageNo(),0,0,'C');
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
	function FancyTable($header, $data, $buyerid)
	{		
global $paymnth;
//global $buyer_id;
$buyerid = $buyerid;
	$buyer_sql = "SELECT * FROM gd_buyer WHERE pid = '$buyerid'";
	$buyer_res = mysql_query($buyer_sql);
	$buyer_row = mysql_fetch_assoc($buyer_res);
	
$name = $buyer_row['name'];
$buyer_num = $buyer_row['buyer_num'];
$grand_tot_milk = 0;
$grand_tot_price = 0;
$add = $buyer_row['address'];
$ph = $buyer_row['ph'];

$break = array("<br/>", "<br>", "<br />");
$address = str_replace($break, " ", $add);

		$this->SetFont('Arial','B',9);		
		$this->Cell(80);
		$this->Cell(30,5,'MILK SALE REPORT FOR THE MONTH  '. strtoupper($paymnth),0,0,'C');
		$this->Ln();
		$this->Cell(80);
		$this->Cell(30,5,'Buyer Name :  ' . strtoupper($name) . ' ,  Buyer Number : ' . $buyer_num . ' , Phone : ' . $ph ,0,0,'C');
		$this->Ln();
		$this->Cell(80);
		$this->Cell(30,5,'Address :  ' . $address,0,0,'C');
		$this->Ln();
		// Colors, line width and bold font
		$this->SetFont('Arial','B',8);	
		$this->SetFillColor(236,233,216);
		$this->SetTextColor(0);
		$this->SetDrawColor(128,0,0);
		$this->SetLineWidth(.2);

		// Header
		$w=array(10,23,30,30,30,35,30);
		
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
				else if($k==3 || $k==4 || $k==5 || $k==2){
					if($row[$k]=='0'){
						$this->Cell($w[$k],6,' - ',1,0,'C');						
					}
					else{
						$this->Cell($w[$k],6,number_format($row[$k],3,'.','').'  lit',1,0,'C');
			$grand_tot_milk	+= $row[$k];
					}
				}
				else if($k==6){
					$this->Cell($w[$k],6,number_format($row[$k],2,'.','') . '   ',1,0,'R');
			$grand_tot_price += $row[$k];
				}
//				else{
	//				$this->Cell($w[$k],6,'  '.$row[$k],1,0,'l');
		//		}
			 $k++;
			}				

			$this->Ln();
		}


		$this->SetFillColor(236,233,216);
		$this->SetTextColor(0);
		$this->SetDrawColor(128,0,0);
		$this->SetLineWidth(.2);
		$this->SetFont('Arial','B','12');
	
	
		$this->Cell(123,10,'Total',1,0,'C');
		$this->Cell(35,10,number_format($grand_tot_milk,3,'.','') . ' lit',1,0,'C');
		$this->Cell(30,10,number_format($grand_tot_price,2,'.',''),1,0,'R');	
		$this->SetFont('','B','11');
		$this->Ln();
	
		$currency_object = new Currency();
		$this->Cell(188,10,$currency_object->get_bd_amount_in_text($grand_tot_price),1,0,'R');		
		
		$this->Ln();
	}
	
}
$buyer_sql = "SELECT pid FROM gd_buyer WHERE status = '1'";
$buyer_res = mysql_query($buyer_sql);
$buyer_number = mysql_num_rows($buyer_res);
//global $buyer_number;
$pdf = new PDF('P','mm','A4');
// Column headings
$header = array('Sl. No.', 'DATE' , 'Morning' , 'Evening' , 'Extra' , 'TOTAL MILK' ,'Amount');
// Data loading

	for($j = 0; $j<$buyer_number ; $j++){
	//$j++;
		$buyer_row = mysql_fetch_assoc($buyer_res);
		$buyerid = $buyer_row['pid'];
	
		
		$Fnm = "SaleDetails".$j.".txt";

		$SaleDetails = fopen($Fnm,"r");

$data = $pdf->LoadData($Fnm);
$pdf->SetFont('Arial','',8);
$pdf->AddPage();
		$Fnm = "SaleDetails".$j.".txt";
$pdf->FancyTable($header,$data,$buyerid);
	}
$pdf->Output();
?>