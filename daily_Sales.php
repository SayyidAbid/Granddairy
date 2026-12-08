<?php
error_reporting(E_ERROR);
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	
if(!empty($_POST['rdate'])){
	
	$date  = $_POST['rdate'];	
	$fdate = date('Y-m-d',strtotime($date));

	$sale_sql = "SELECT DISTINCT purchaser_id FROM gd_milksale WHERE dop = '$fdate' AND status = '1'";
	$sale_res = mysql_query($sale_sql);

	$num_sale = mysql_num_rows($sale_res);


	if($num_sale>0){?>	
    
		<div align="center" style="width:100%; height:50px;font-size:18px; font-weight:bold;color:#008cc4;" id="daily_Sales">DAILY SALES REPORT FOR <?=$date?></div>   
		<div align="center">            
			<table class="milkdetails_table" width="100%" border="1" cellpadding="0" cellspacing="0">
  				<tr style="line-height:30px; background:#CCC;"><th>Sl.No.</th>    <th>Name</th>    <th>buyer number</th>    <th>Morning</th>    <th>Evening</th>    <th>Extra</th>    <th>Total Milk</th>  <th>Amount</th>  </tr>
   
   <?php 
		$mrng_milk		= 0;$mrng_price 	= 0;
		$evng_milk		= 0;$evng_price 	= 0;
		$extra_milk		= 0;$extra_price 	= 0;


		while($sale_row = mysql_fetch_assoc($sale_res)){

			$i+=1;
			$buyer_id	= $sale_row['purchaser_id'];

	$buyer_sql = "SELECT * FROM gd_buyer WHERE pid = '$buyer_id'";
	$buyer_res = mysql_query($buyer_sql);
	$buyer_row = mysql_fetch_assoc($buyer_res);
	
	$buyer_name = $buyer_row['name'];
	$buyer_num = $buyer_row['buyer_num'];
	?>
				<tr style="line-height:30px"><th><?=$i?></th>    <th style="text-align:left; padding-left:20px"><?=$buyer_name?></th>     <th><?=$buyer_num?></th> 
	<?php

			$milk_sql = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$fdate' AND purchase_time = '1' AND status = '1'";
			$milk_res = mysql_query($milk_sql);
			$milk_row = mysql_fetch_assoc($milk_res);

		if(mysql_num_rows($milk_res) <= 0){ $mrng_milk = 0;$mrng_price = 0;?><th>-</th><?php }else{ $mrng_milk = $milk_row['lit'];$mrng_price = $milk_row['amnt'];?><th><?=number_format($mrng_milk,3,'.','')?></th><?php }

				$milk_sql1 = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$fdate' AND purchase_time = '2' AND status = '1'";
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
		<th colspan="6"></th><th style=" color:#F00; font-size:16px;"><?=number_format($grand_tot_milk,3,'.','')?></th><th style=" color:#F00; font-size:16px;"><?=number_format($grand_tot_price,2,'.','')?></th>
    </tr>
</table>
 </div>  
 <input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

<a href="PDF_DailySaleReport&paydate=<?=$date?>"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>
    
<?php
}else{?>
<div align="center" style="width:100%; height:50px;font-size:18px; font-weight:bold;color:#008cc4;" id="daily_Sales">
		NO RESULTS AVAILABLE FOR THE DATE <?=$date?>
        <input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

    </div>
<?php
}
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
<?php }?>
