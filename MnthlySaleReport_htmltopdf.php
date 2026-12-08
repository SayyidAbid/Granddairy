<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$paymnth 		= $_SESSION['paymnth'];
	
	
	$buyer_sql = "SELECT pid, name, buyer_num FROM gd_buyer WHERE status = '1'";
	$buyer_res = mysql_query($buyer_sql);
	while($buyer_row = mysql_fetch_assoc($buyer_res)){
	
	$buyer_id = $buyer_row['pid'];
		$i = 0;

	$pmnth 		= explode(' ' , $paymnth);
	switch($pmnth[0]){case 'Jan':	$pmnthmon = '01';break;case 'Feb':	$pmnthmon = '02';break;case 'Mar':	$pmnthmon = '03';break;case 'Apr':	$pmnthmon = '04';break;case 'May':	$pmnthmon = '05';break;case 'Jun':	$pmnthmon = '06';break;case 'Jul':	$pmnthmon = '07';break;case 'Aug':	$pmnthmon = '08';break;case 'Sep':	$pmnthmon = '09';break;case 'Oct':	$pmnthmon = '10';break;case 'Nov':	$pmnthmon = '11';break;case 'Dec':	$pmnthmon = '12';break;}

	$pmnthd 	= array($pmnth[1], $pmnthmon,'00');
	$pay_month 	= implode('-',$pmnthd);

	$pmnthd_sql	= array($pmnth[1], $pmnthmon);
	$paymonth_sql 	= implode('-',$pmnthd_sql);

?>	
<style>
td{border:none;}
th{border:none; color:#309}
.row2 td{
	line-height:25px;
	vertical-align:middle;
}
.row3 td{
	color:#F00;
	font-weight:bold;
	font-size:18px;
	line-height:25px;
	vertical-align:middle;
}
</style>
	
<page backtop="5mm" backbottom="5mm" backleft="5mm" backright="5mm">
	    
	<div align="center" style="width:100%; font-weight:bold;color:#008cc4;" id="show_MilkPymnt">
    <span style="font-size:24px;">GRAND DIARY FARM</span><br />
    <span style="font-size:18px;">KIZHAKKEPPURAM</span><br />
    <span style="font-size:14px;">Ph : 9496740713</span><br /><br />

<span style="font-size:14px; margin-top:3px">    MILK SALE REPORT FOR THE MONTH " <?=strtoupper($paymnth)?> "<br />
BUYER NAME : <?=$buyer_row['name']?> & BUYER NUMBER : <?=$buyer_row['buyer_num']?></span>
<br /><br />
    </div>
	
<?php
$tot_milk		= 0;
$tot_price		= 0;
$grand_tot_milk	= 0;
$grand_tot_price = 0;
////####

?>

<div style="width:100%">
  <hr />   <span><strong><strong>MILK SALE REPORT</strong></strong></span>  <hr />    </div>

<div align="center">            

    <table cellspacing="5" style="width: 100%; text-align: center; font-size: 11pt;">
  <tr><th style="width: 5%;">Sl.No.</th>    <th style="width: 20%;">Date</th>    <th  style="width: 15%;">Morning</th>    <th style="width: 15%;">Evening</th>    <th style="width: 15%;">Extra</th>    <th style="width: 15%;">Total Milk</th>  <th style="width: 15%;">Amount</th>  </tr>
      <tr>
    	<td colspan="7"> <hr /></td>
    </tr>    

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
<tr class="row2"><td><?=$i?></td>    <td><?=$purchase_date?></td> 
<?php


$milk_sql = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$pur_date' AND purchase_time = '1' AND status = '1'";
$milk_res = mysql_query($milk_sql);
$milk_row = mysql_fetch_assoc($milk_res);

if(mysql_num_rows($milk_res) <= 0){ $mrng_milk = 0;$mrng_price = 0;?><td>-</td><?php }else{ $mrng_milk = $milk_row['lit'];$mrng_price = $milk_row['amnt'];?><td><?=number_format($mrng_milk,3,'.','')?></td><?php }

$milk_sql1 = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$pur_date' AND purchase_time = '2' AND status = '1'";
$milk_res1 = mysql_query($milk_sql1);
$milk_row1 = mysql_fetch_assoc($milk_res1);

if(mysql_num_rows($milk_res1) <= 0){ $evng_milk = 0;$evng_price = 0;?><td>-</td><?php }else{ $evng_milk = $milk_row1['lit'];$evng_price = $milk_row1['amnt'];?><td><?=number_format($evng_milk,3,'.','')?></td><?php }

$milk_sql2 = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$pur_date' AND purchase_time = '3' AND status = '1'";
$milk_res2 = mysql_query($milk_sql2);
$milk_row2 = mysql_fetch_assoc($milk_res2);


if(mysql_num_rows($milk_res2) <= 0){ $extra_milk = 0;$extra_price = 0;?><td>-</td><?php }else{ $extra_milk = $milk_row2['lit'];$extra_price = $milk_row2['amnt'];?><td><?=number_format($extra_milk,3,'.','')?></td><?php }

$tot_milk	= $mrng_milk + $evng_milk + $extra_milk;
$tot_price	= $mrng_price + $evng_price + $extra_price;
$grand_tot_milk	+= $tot_milk;
$grand_tot_price+= $tot_price;

?>
            <td><?=number_format($tot_milk,3,'.','')?></td>  <td><?=number_format($tot_price,2,'.','')?></td>  </tr>
<?php
		}?>
    <tr>
    	<td colspan="7"> <hr /></td>
    </tr>    
 	<tr class="row3">       
		<td colspan="5"></td><td><?=number_format($grand_tot_milk,3,'.','')?></td><td><?=number_format($grand_tot_price,2,'.','')?></td>
    </tr>
</table>
</div>
	
</page>

<?php
	}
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

