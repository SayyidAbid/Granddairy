<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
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
?>
    
<div align="center" style="width:100%; height:50px;font-size:18px; font-weight:bold;color:#008cc4;" id="show_PrftLoss">PROFIT & LOSS DETAILS
    </div>
<div align="left" style="width:100%; height:60px;font-size:15px; text-decoration:underline; font-weight:bold;color:#900;"><hr align="center" size="10" color="#FF99CC">INCOME DETAILS<hr align="center" size="10" color="#FF99CC" />
    </div>
<div style="width:100%">
  <hr />   <span><strong><strong>MISCELLANEOUS INCOME DETAILS FROM <span style="color:#F00"><?=$start_date?></span> TO <span style="color:#F00"><?=$end_date?></span></strong></strong></span>  <hr />    </div>

<div align="center">            
<table class="milkdetails_table" width="70%" border="0" cellpadding="0" cellspacing="0">
  <tr style="line-height:50px" class="row11"><th>Sl No</th>    <th>Date</th><th>Particular</th><th>Quantity</th>      <th>Amount per Unit</th>  <th>Total</th>  </tr>

<?php		
$sql = "SELECT * FROM gd_income WHERE incomedate >= '$fromdate' AND incomedate <= '$todate'";
$result = mysql_query($sql);
$i=0;$class_row 	= 'row11';
$total = 0;
$gtotal=0;
while ($row = mysql_fetch_array($result)){
	$i+=1;

$pur_date = $row['incomedate'];$Tret = explode('-' , $pur_date);
		switch($Tret[1]){case '01':	$Tretmon = 'Jan';break;case '02':	$Tretmon = 'Feb';break;case '03':	$Tretmon = 'Mar';break;case '04':	$Tretmon = 'Apr';break;case '05':	$Tretmon = 'May';break;case '06':	$Tretmon = 'Jun';break;case '07':	$Tretmon = 'Jul';break;case '08':	$Tretmon = 'Aug';break;case '09':	$Tretmon = 'Sep';break;case '10':	$Tretmon = 'Oct';break;case '11':	$Tretmon = 'Nov';break;case '12':	$Tretmon = 'Dec';break;}

		$Purchas_date 		= array($Tret[2], $Tretmon, $Tret[0]);	$Income_date 	= implode(' - ',$Purchas_date);
		
		
		if($class_row == 'row11'){
					$class_row 	= 'row22';
				}
				else if($class_row == 'row22'){
					$class_row 	= 'row11';
				}
		?>
  <tr class="<?=$class_row?>" style="line-height:25px"><td align="center"><?=$i?></td>    <td align="center"><?=$Income_date?></td><td><?=$row['Particular']?></td><td align="center"><?=$row['quantity'].' '.$row['unit']?></td>      <td align="center"><?=number_format($row['amnt_per_unit'],2,'.','')?></td>  <td align="center"><?=number_format($row['total'],2,'.','')?></td>  </tr>
<?php
$total+=$row['total'];
	}
	$gtotal = $total;?>
  <tr class="row44"><th align="center" colspan="4" style="font-size:16px">Total</th>  <th align="right" style="padding-right:20px; font-size:16px" colspan="2"><?=number_format($total,2,'.','')?></th>  </tr>
	</table>
    </div>
<br /><br />
<div style="width:100%">
  <hr />   <span><strong><strong>MILK SELLING INCOME FROM <span style="color:#F00"><?=$start_date?></span> TO <span style="color:#F00"><?=$end_date?></span></strong></strong></span>  <hr />    </div>
<div align="center">            
<table class="milkdetails_table" width="70%" border="0" cellpadding="0" cellspacing="0">
  <tr style="line-height:50px" class="row11"><th>Sl No</th>    <th>Date</th><th>TOTAL MILK SOLD</th><th>TOTAL AMOUNT</th>       </tr>
<?php		
$sql1 = "SELECT DISTINCT dop as purch_date FROM gd_milksale WHERE dop >= '$fromdate' AND dop <= '$todate' ORDER BY dop ASC";
$result1 = mysql_query($sql1);
$i=0;$class_row 	= 'row11';
$milktotal = 0; $milkprice = 0;
$total = 0;
$totmilk = 0;
while ($row1 = mysql_fetch_array($result1)){
	$i+=1;
$milktotal = 0; $milkprice = 0;

$pur_date = $row1['purch_date'];$Tret = explode('-' , $pur_date);
		switch($Tret[1]){case '01':	$Tretmon = 'Jan';break;case '02':	$Tretmon = 'Feb';break;case '03':	$Tretmon = 'Mar';break;case '04':	$Tretmon = 'Apr';break;case '05':	$Tretmon = 'May';break;case '06':	$Tretmon = 'Jun';break;case '07':	$Tretmon = 'Jul';break;case '08':	$Tretmon = 'Aug';break;case '09':	$Tretmon = 'Sep';break;case '10':	$Tretmon = 'Oct';break;case '11':	$Tretmon = 'Nov';break;case '12':	$Tretmon = 'Dec';break;}

		$Purchas_date 		= array($Tret[2], $Tretmon, $Tret[0]);	$Paymnt_date 	= implode(' - ',$Purchas_date);
		
		
		if($class_row == 'row11'){
					$class_row 	= 'row22';
				}
				else if($class_row == 'row22'){
					$class_row 	= 'row11';
				}

$sale_sql = "SELECT * FROM gd_milksale WHERE dop = '$pur_date'";
$sale_res = mysql_query($sale_sql);
while($sale_row = mysql_fetch_assoc($sale_res)){
	
$milktotal += $sale_row['lit']; 
$milkprice += $sale_row['amnt'];
	
	
}
		?>
  <tr class="<?=$class_row?>" style="line-height:25px"><td align="center"><?=$i?></td>    <td align="center"><?=$Paymnt_date?></td><td align="center"><?=number_format($milktotal,2,'.','')?></td>      <td align="center"><?=number_format($milkprice,2,'.','')?></td>   </tr>
<?php
$total+=$milkprice;
$totmilk+=$milktotal;
	}
	$gtotal += $total; ?>
  <tr class="row44"><th align="center" colspan="2" style="font-size:16px">TOTAL</th>  <th align="center" style="font-size:18px"><?=number_format($totmilk,3,'.','')?></th><th align="center" style="font-size:20px"><?=number_format($total,2,'.','')?></th>  </tr>

</table>

</div>
<div style="width:100%" align="center">
  <hr />   <span style="color:#F00; font-size:24px; font-weight:bold; text-align:center"> TOTAL INCOME : <?=number_format($gtotal,2,'.','')?></span>  <hr />    </div>

<br /><br />
<br /><?php
#########################################################
#############################################################
?>



<div align="left" style="width:100%; height:60px;font-size:15px; text-decoration:underline; font-weight:bold;color:#900;"><hr align="center" size="10" color="#FF99CC" />EXPENCE DETAILS<hr align="center" size="10" color="#FF99CC" />
    </div>
<div style="width:100%">
  <hr />   <span><strong><strong>EXPENCE DETAILS FROM <span style="color:#F00"><?=$start_date?></span> TO <span style="color:#F00"><?=$end_date?></span></strong></strong></span>  <hr />    </div>

<div align="center">            
<table class="milkdetails_table" width="70%" border="0" cellpadding="0" cellspacing="0">
  <tr style="line-height:50px" class="row11"><th>Sl No</th>    <th>Purchase Date</th><th>Particular</th><th>Quantity</th>      <th>Amount per Unit</th>  <th>Total</th>  </tr>

<?php		
$sql = "SELECT * FROM gd_purchase WHERE purchasedate >= '$fromdate' AND purchasedate <= '$todate'";
$result = mysql_query($sql);
$i=0;$class_row 	= 'row11';
$exp_total = 0;
while ($row = mysql_fetch_array($result)){
	$i+=1;

$pur_date = $row['purchasedate'];$Tret = explode('-' , $pur_date);
		switch($Tret[1]){case '01':	$Tretmon = 'Jan';break;case '02':	$Tretmon = 'Feb';break;case '03':	$Tretmon = 'Mar';break;case '04':	$Tretmon = 'Apr';break;case '05':	$Tretmon = 'May';break;case '06':	$Tretmon = 'Jun';break;case '07':	$Tretmon = 'Jul';break;case '08':	$Tretmon = 'Aug';break;case '09':	$Tretmon = 'Sep';break;case '10':	$Tretmon = 'Oct';break;case '11':	$Tretmon = 'Nov';break;case '12':	$Tretmon = 'Dec';break;}

		$Purchas_date 		= array($Tret[2], $Tretmon, $Tret[0]);	$Purchase_date 	= implode(' - ',$Purchas_date);
		
		
		if($class_row == 'row11'){
					$class_row 	= 'row22';
				}
				else if($class_row == 'row22'){
					$class_row 	= 'row11';
				}
		?>
  <tr class="<?=$class_row?>" style="line-height:25px"><td align="center"><?=$i?></td>    <td align="center"><?=$Purchase_date?></td><td><?=$row['Particular']?></td><td align="center"><?=$row['quantity'].' '.$row['unit']?></td>      <td align="center"><?=number_format($row['amnt_per_unit'],2,'.','')?></td>  <td align="center"><?=number_format($row['total'],2,'.','')?></td>  </tr>
<?php
$exp_total+=$row['total'];
	}?>
  <tr class="row44"><th align="center" colspan="4" style="font-size:20px">Total</th>  <th align="right" style="padding-right:20px; font-size:20px" colspan="2"><?=number_format($exp_total,2,'.','')?></th>  </tr>
	</table>
    </div>

<div style="width:100%" align="center">
  <hr />   <span style="color:#F00; font-size:24px; font-weight:bold; text-align:center"> TOTAL EXPENCE : <?=number_format($exp_total,2,'.','')?></span>  <hr />    </div>

<br /><br />
<br />

<?php
$prft_loss = $gtotal - $exp_total;

if($prft_loss>0){
?>

<div style="width:100%" align="center">
  <hr />   <span style="color:#F00; font-size:24px; font-weight:bold; text-align:center"> PROFIT IS : <?=number_format($prft_loss,2,'.','')?></span>  <hr />    </div>

<br /><br />
<br />
<?php
}
else if($prft_loss<0){
?>

<div style="width:100%" align="center">
  <hr />   <span style="color:#F00; font-size:24px; font-weight:bold; text-align:center"> LOSS IS : <?=number_format(-($prft_loss),2,'.','')?></span>  <hr />    </div>

<br /><br />
<br />
<?php
}
else if($prft_los==0){
?>

<div style="width:100%" align="center">
  <hr />   <span style="color:#F00; font-size:24px; font-weight:bold; text-align:center"> INCOME AND EXPENCE ARE EQUAL.........</span>  <hr />    </div>

<br /><br />
<br />
<?php
}
?>

<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

<a href="PDF_PrftLoss&start_date=<?=$start_date?>&end_date=<?=$end_date?>"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>

<?php
}
else{
	$_SESSION['gd_msg'] = "User Name / Password is not currect . Please type right user name / password and try again...";
?>
<script type="text/javascript">
<!--
window.location = "<?=$base_url?>/"
//-->
</script>
<?php }
?>

