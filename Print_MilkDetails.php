<?php
require_once("includes/config.php");

$i = 0;
$tot_mng_milk	= 0;
$tot_evg_milk	= 0;
$num_date		= 0;
$tot_milk		= 0;
$grand_tot_milk	= 0;
$tot_avg_milk	= 0;
$MilkDetails = fopen("MilkDetails.txt", "w");

	$cowid 		= $_REQUEST['cowid'];
	$prev_date 	= $_REQUEST['prevdat'];
	$next_date 	= $_REQUEST['nextdat'];
	


$date_sql = "SELECT DISTINCT pdctn_date FROM gd_milkproduction WHERE cowid = '$cowid' AND pdctn_date >= '$prev_date' AND pdctn_date <= '$next_date' AND status = '1' ORDER BY pdctnid DESC";
$date_res = mysql_query($date_sql);

$num_date = mysql_num_rows($date_res);

		while($date_row = mysql_fetch_assoc($date_res)){
                    
					$pdctn_date	=	$date_row['pdctn_date'];
					$pdtn_date = explode('-' , $pdctn_date);
					switch($pdtn_date[1]){case '01':	$pdtn_mon = 'Jan';break;case '02':	$pdtn_mon = 'Feb';break;case '03':	$pdtn_mon = 'Mar';break;case '04':	$pdtn_mon = 'Apr';break;case '05':	$pdtn_mon = 'May';break;case '06':	$pdtn_mon = 'Jun';break;case '07':	$pdtn_mon = 'Jul';break;case '08':	$pdtn_mon = 'Aug';break;case '09':	$pdtn_mon = 'Sep';break;case '10':	$pdtn_mon = 'Oct';break;case '11':	$pdtn_mon = 'Nov';break;case '12':	$pdtn_mon = 'Dec';break;}

					$pdate 	= array($pdtn_date[2] , $pdtn_mon , $pdtn_date[0]);
					$prdctn_date = implode(' - ' ,$pdate);
		
					$i+=1;

		fwrite($MilkDetails, $i.';');
		fwrite($MilkDetails, $prdctn_date.';');

$milk_sql = "SELECT * FROM gd_milkproduction WHERE cowid = '$cowid' AND pdctn_date = '$pdctn_date' AND pdctn_time = '1' AND status = '1'";
$milk_res = mysql_query($milk_sql);
$milk_row = mysql_fetch_assoc($milk_res);

if(mysql_num_rows($milk_res) == 0){ $mrng_milk = 0;}else{ $mrng_milk = $milk_row['lit'];}

		fwrite($MilkDetails, $mrng_milk.';');

$milk_sql2 = "SELECT * FROM gd_milkproduction WHERE cowid = '$cowid' AND pdctn_date = '$pdctn_date' AND pdctn_time = '2' AND status = '1'";
$milk_res2 = mysql_query($milk_sql2);
$milk_row2 = mysql_fetch_assoc($milk_res2);

if(mysql_num_rows($milk_res2) == 0){ $evng_milk = 0;}else{ $evng_milk = $milk_row2['lit'];}

		fwrite($MilkDetails, $evng_milk.';');

$tot_mng_milk += $mrng_milk;
$tot_evg_milk += $evng_milk;
$tot_milk = $mrng_milk + $evng_milk;
		fwrite($MilkDetails, $tot_milk);
		fwrite($MilkDetails, "\r\n");

}
//$tot_milk = $tot_mng_milk + $tot_evg_milk;
$grand_tot_milk = $tot_mng_milk + $tot_evg_milk;

fclose($MilkDetails);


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


		$this->Cell(30,7,'MILK DETAILS BETWEEN DELIVERY DATE '. $previous_date . ' TO ' . $nextt_date,0,0,'C');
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

		// Header
		$w=array(10,50,40,40,40);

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
				else if($k==2 || $k==3){
					if($row[$k]==0){
						$this->Cell($w[$k],6, $row[$k] ,1,0,'C');
					}
					else{
						$this->Cell($w[$k],6,number_format($row[$k],3,'.','') ,1,0,'C');
					}
				}
				else{
					$this->Cell($w[$k],6,number_format($row[$k],3,'.','') ,1,0,'C');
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
global $tot_mng_milk;
global $tot_evg_milk;
global $num_date;
global $grand_tot_milk;
global $tot_avg_milk;
		$this->Cell(60,8,'  Grand Total Milk : ',1,0,'C',true);
		$this->Cell(40,8,number_format($tot_mng_milk,3,'.',''),1,0,'C',true);
		$this->Cell(40,8,number_format($tot_evg_milk,3,'.',''),1,0,'C',true);
		$this->Cell(40,8,number_format($grand_tot_milk,3,'.',''),1,0,'C',true);
if($num_date==0){$num_date=1;}

			$this->Ln();
			$tot_avg_milk = ((($tot_mng_milk/$num_date)+($tot_evg_milk/$num_date))/2);
		$this->Cell(60,8,'  Average Milk : ',1,0,'C',true);
		$this->Cell(40,8,number_format(($tot_mng_milk/$num_date),2,'.',''),1,0,'C',true);
		$this->Cell(40,8,number_format(($tot_evg_milk/$num_date),2,'.',''),1,0,'C',true);
		$this->Cell(40,8,number_format($tot_avg_milk,2,'.',''),1,0,'C',true);
		//$this->Cell(110,10,'Total',1,0,'C');
		//$this->Cell(35,10,number_format($total,2,'.',''),1,0,'R');
		//$this->Cell(45,10,'',1,0,'R');	
		//$this->SetFont('','B','11');
		//$this->Ln();

		
		
	}
}
$pdf = new PDF('P','mm','A4');
// Column headings
$header = array('Sl. No.', 'MILK PRODUCTION DATE' , 'MORNING MILK' , 'EVENING MILK' , 'TOTAL MILK');
// Data loading
$data = $pdf->LoadData('MilkDetails.txt');
$pdf->SetFont('Arial','',8);
$pdf->AddPage();
$pdf->FancyTable($header,$data);
$pdf->Output();
?>