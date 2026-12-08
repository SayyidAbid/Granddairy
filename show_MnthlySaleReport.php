<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	
	$paymnth 		= addslashes(trim($_REQUEST['txtpaymnth']));
	
	$i = 0;
	$buyer_sql = "SELECT pid ,name, buyer_num FROM gd_buyer WHERE status = '1'";
	$buyer_res = mysql_query($buyer_sql);?>

<div align="center" style="width:100%; height:50px;font-size:18px; font-weight:bold;color:#008cc4;" id="show_SaleReport">
<hr />    MILK SALE DETAILS FOR THE MONTH " <?=strtoupper($paymnth)?> "<hr />
</div>
<?php	
	while($buyer_row = mysql_fetch_assoc($buyer_res)){
	
	$i = 0;
	$buyer_id = $buyer_row['pid'];
	$pmnth 		= explode(' ' , $paymnth);
	switch($pmnth[0]){case 'Jan':	$pmnthmon = '01';break;case 'Feb':	$pmnthmon = '02';break;case 'Mar':	$pmnthmon = '03';break;case 'Apr':	$pmnthmon = '04';break;case 'May':	$pmnthmon = '05';break;case 'Jun':	$pmnthmon = '06';break;case 'Jul':	$pmnthmon = '07';break;case 'Aug':	$pmnthmon = '08';break;case 'Sep':	$pmnthmon = '09';break;case 'Oct':	$pmnthmon = '10';break;case 'Nov':	$pmnthmon = '11';break;case 'Dec':	$pmnthmon = '12';break;}

	$pmnthd 	= array($pmnth[1], $pmnthmon,'00');
	$paymonth 	= implode('-',$pmnthd);

	$pmnthd_sql	= array($pmnth[1], $pmnthmon);
	$paymonth_sql 	= implode('-',$pmnthd_sql);
					
					
					

?>	
	
<div align="center" style="width:100%; height:50px;font-size:18px; font-weight:bold;color:#008cc4;" id="show_SaleReport">
	    <br />
BUYER NAME : <?=$buyer_row['name']?> & BUYER NUMBER : <?=$buyer_row['buyer_num']?>

    </div>
	
<?php
$tot_milk		= 0;
$tot_price		= 0;
$grand_tot_milk	= 0;
$grand_tot_price = 0;
////####

?>
<div style="width:100%">
  <hr />   <span><strong><strong>MILK SALE DETAILS</strong></strong></span>  <hr />    </div>

<div align="center">            
<table class="milkdetails_table" width="100%" border="1" cellpadding="0" cellspacing="0">
  <tr style="line-height:30px; background:#CCC;"><th>Sl.No.</th>    <th>Date</th>    <th>Morning</th>    <th>Evening</th>    <th>Extra</th>    <th>Total Milk</th>  <th>Amount</th>  </tr>
<?php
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
?>
<tr style="line-height:30px"><th><?=$i?></th>    <th><?=$purchase_date?></th> 
<?php


$milk_sql = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$pur_date' AND purchase_time = '1' AND status = '1'";
$milk_res = mysql_query($milk_sql);
$milk_row = mysql_fetch_assoc($milk_res);

if(mysql_num_rows($milk_res) <= 0){ $mrng_milk = 0;$mrng_price = 0;?><th>-</th><?php }else{ $mrng_milk = $milk_row['lit'];$mrng_price = $milk_row['amnt'];?><th><?=number_format($mrng_milk,3,'.','')?></th><?php }

$milk_sql1 = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$pur_date' AND purchase_time = '2' AND status = '1'";
$milk_res1 = mysql_query($milk_sql1);
$milk_row1 = mysql_fetch_assoc($milk_res1);

if(mysql_num_rows($milk_res1) <= 0){ $evng_milk = 0;$evng_price = 0;?><th>-</th><?php }else{ $evng_milk = $milk_row1['lit'];$evng_price = $milk_row1['amnt'];?><th><?=number_format($evng_milk,3,'.','')?></th><?php }

$milk_sql2 = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$pur_date' AND purchase_time = '3' AND status = '1'";
$milk_res2 = mysql_query($milk_sql2);
$milk_row2 = mysql_fetch_assoc($milk_res2);


if(mysql_num_rows($milk_res2) <= 0){ $extra_milk = 0;$extra_price = 0;?><th>-</th><?php }else{ $extra_milk = $milk_row2['lit'];$extra_price = $milk_row2['amnt'];?><th><?=number_format($extra_milk,3,'.','')?></th><?php }

$tot_milk	= $mrng_milk + $evng_milk + $extra_milk;
$tot_price	= $mrng_price + $evng_price + $extra_price;
$grand_tot_milk	+= $tot_milk;
$grand_tot_price+= $tot_price;

?>
            <th><?=number_format($tot_milk,3,'.','')?></th>  <th><?=number_format($tot_price,2,'.','')?></th>  </tr>
<?php
		}?>
 	<tr style="line-height:30px; background-color:#CCC">       
		<th colspan="5"></th><th style=" color:#F00; font-size:16px;"><?=number_format($grand_tot_milk,3,'.','')?></th><th style=" color:#F00; font-size:16px;"><?=number_format($grand_tot_price,2,'.','')?></th>
    </tr>
</table>
</div>
	
<?php
	}?>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
<a href="PDF_MnthlySaleReport&paymnth=<?=$paymnth?>"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>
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
////////////////////////////////////////////////
?>

