<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
$i = 0;

	//$cow_sql	= "SELECT DISTINCT cowid FROM `gd_milkproduction` WHERE 1 ORDER BY cowid";
	$cow_sql	= "SELECT DISTINCT cowid FROM `gd_cowreg` WHERE 1 ORDER BY cow_num";

	$cow_res	= mysql_query($cow_sql);?>
    
<div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="FoodList">FOOD DETAILS</div>
<table class="cow_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <th><label>Sl No:</label></th><th><label>COW NUMBER</label></th><th><label>TOTAL MILK</label></th><th><label>TOTAL FOOD</label></th><th><label>MORNING FOOD</label></th><th><label>EVENING FOOD</label></th>
  </tr>
<?php
	while($cow_row = mysql_fetch_assoc($cow_res)){
		$i+=1;
		$cowid 		= $cow_row['cowid'];
		
		$total_milk	= 0;	$totalmilk = 0;
		$food_sql	= "SELECT * FROM `gd_milkproduction` WHERE pdctn_date = DATE_SUB(CONCAT(CURDATE(), ' 00:00:00'), INTERVAL 1 DAY)  AND cowid = '$cowid'";
		$food_res	=	mysql_query($food_sql);
		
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
		
		$cownumber	= $cownum_row['cow_num'];
		
		$ltr = floor($total_milk/1000);
		$ml	 = $total_milk%1000;

			
if($ltr!='0' || $ltr!='' || $ltr!=NULL)
{
$totalmilk = $ltr. ' Litre ';// A way to view all cookies
}
if($ml!='0' || $ml!='' || $ml!=NULL)
{
$totalmilk .= $ml. ' ML ';// A way to view all cookies
}
			
			
		$total_food	= 2 + (($total_milk/1000)/2);
		
		$food_separate = $total_food/2;
		
		
?>
  <tr align="center" class="row2">
    <td><label><?=$i?></label></td><td><label><?=$cownumber?></label></td><td><label><?=$totalmilk?></label></td><td><label><?=number_format($total_food,3,'.','').'  KG'?></label></td><td><label><?=number_format($food_separate,3,'.','').'  KG'?></label></td><td><label><?=number_format($food_separate,3,'.','').'  KG'?></label></td>
  </tr>
<?php	}

?>
</table>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
<a href="PDF_FoodList"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>
</div>		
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
<?php }?>

