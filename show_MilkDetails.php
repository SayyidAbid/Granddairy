<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{

	$cowid 		= $_REQUEST['cowid'];
	$prev_date 	= $_REQUEST['prevdat'];
	$next_date 	= $_REQUEST['nextdat'];
	
	$cowreg_sql	= "SELECT * FROM `gd_cowreg` WHERE status = '1' AND cowid = '$cowid'";
	$cowreg_res	=	mysql_query($cowreg_sql);
	$cowreg_row	=	mysql_fetch_assoc($cowreg_res);
?>
    
<div align="center" style="width:100%; height:50px;font-size:18px; font-weight:bold;color:#008cc4;" id="show_MilkDetails">
		<img src="cowphotos/<?=$cowreg_row['photo']?>" alt="<?=$cowreg_row['photo']?>" width="150" align="left"/>MILK DETAILS OF COW NUMBER <?=$cowreg_row['cow_num']?>
    </div>
	<div align="center" style="width:100%">
        <hr />
        <span><strong><strong>MILK PRODUCTION DETAILS</strong></strong></span>
        <hr />
        </div>

<div align="center">            
<table class="milkdetails_table" align="" width="290px" border="0" cellpadding="0" cellspacing="0">

  <tr>
    <th>Date</th>
    <th>Morning</th>
    <th>Evening</th>
    <th>Total</th>
  </tr>
<tr>
<td colspan="4">
<hr />
</td>
</tr>

<?php
$tot_mng_milk	= 0;
$tot_evg_milk	= 0;
$num_date		= 0;
$tot_milk		= 0;
$grand_tot_milk	= 0;
$tot_avg_milk 	= 0;
$date_sql = "SELECT DISTINCT pdctn_date FROM gd_milkproduction WHERE cowid = '$cowid' AND pdctn_date >= '$prev_date' AND pdctn_date <= '$next_date' AND status = '1' ORDER BY pdctnid DESC";
$date_res = mysql_query($date_sql);

$num_date = mysql_num_rows($date_res);

while($date_row = mysql_fetch_assoc($date_res)){
                    
					$pdctn_date	=	$date_row['pdctn_date'];
					$pdtn_date = explode('-' , $pdctn_date);
					switch($pdtn_date[1]){case '01':	$pdtn_mon = 'Jan';break;case '02':	$pdtn_mon = 'Feb';break;case '03':	$pdtn_mon = 'Mar';break;case '04':	$pdtn_mon = 'Apr';break;case '05':	$pdtn_mon = 'May';break;case '06':	$pdtn_mon = 'Jun';break;case '07':	$pdtn_mon = 'Jul';break;case '08':	$pdtn_mon = 'Aug';break;case '09':	$pdtn_mon = 'Sep';break;case '10':	$pdtn_mon = 'Oct';break;case '11':	$pdtn_mon = 'Nov';break;case '12':	$pdtn_mon = 'Dec';break;}

					$pdate 	= array($pdtn_date[2] , $pdtn_mon , $pdtn_date[0]);
					$prdctn_date = implode(' - ' ,$pdate);
?>

  <tr>
    <td align="center"><?=$prdctn_date?></td>

<?php
$milk_sql = "SELECT * FROM gd_milkproduction WHERE cowid = '$cowid' AND pdctn_date = '$pdctn_date' AND pdctn_time = '1' AND status = '1'";
$milk_res = mysql_query($milk_sql);
$milk_row = mysql_fetch_assoc($milk_res);

if(mysql_num_rows($milk_res) == 0){ $mrng_milk = '0';}else{ $mrng_milk = number_format($milk_row['lit'],3,'.','');}?>
    <td align="center"><?=$mrng_milk?></td>
<?php
$milk_sql2 = "SELECT * FROM gd_milkproduction WHERE cowid = '$cowid' AND pdctn_date = '$pdctn_date' AND pdctn_time = '2' AND status = '1'";
$milk_res2 = mysql_query($milk_sql2);
$milk_row2 = mysql_fetch_assoc($milk_res2);

if(mysql_num_rows($milk_res2) == 0){ $evng_milk = '0';}else{ $evng_milk = number_format($milk_row2['lit'],3,'.','');}?>
    <td align="center"><?=$evng_milk?></td>

  
<?php
$tot_mng_milk += $mrng_milk;
$tot_evg_milk += $evng_milk;
$tot_milk = $mrng_milk + $evng_milk;?>
    <td align="center"><?=number_format($tot_milk,3,'.','')?></td>
    </tr>
<?php
}

$grand_tot_milk = $tot_mng_milk + $tot_evg_milk;
?>
<tr>
<td colspan="4">
<hr />
</td>
</tr>
  <tr>
    <th>Grand Total</th>
    <th><?=number_format($tot_mng_milk,3,'.','')?></th>
    <th><?=number_format($tot_evg_milk,3,'.','')?></th>
    <th><?=number_format($grand_tot_milk,3,'.','')?></th>
  </tr>
  <tr>
<td colspan="4">
<hr /><hr />
</td>
</tr>
<?php
if($num_date==0){$num_date=1;}
$tot_avg_milk = ((($tot_mng_milk/$num_date)+($tot_evg_milk/$num_date))/2);?>
  <tr>
    <th style="font-size:18px; color:#F00">Average</th>
    <th style="font-size:18px; color:#F00"><?=number_format(($tot_mng_milk/$num_date),2,'.','')?></th>
    <th style="font-size:18px; color:#F00"><?=number_format(($tot_evg_milk/$num_date),2,'.','')?></th>
    <th style="font-size:18px; color:#F00"><?=number_format($tot_avg_milk,2,'.','')?></th>
  </tr>


</table>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'" onclick="goBack()" align="right" alt="Go back" title="Go back">

<a href="PDF_MilkDetails&prevdat=<?=$prev_date?>&nextdat=<?=$next_date?>&cowid=<?=$cowid?>"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>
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
<?php }
?>