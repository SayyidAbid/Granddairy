<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
##############################################################################################################################

		$b = 0;$c = 0;$d=0;$i=0;
		
		$date_sql 	= "SELECT DISTINCT pdctn_date FROM gd_milkproduction WHERE status = '1' ORDER BY pdctn_date DESC limit 0,1";
		$date_res	= mysql_query($date_sql);
		$date_row	= mysql_fetch_assoc($date_res);
		
		$pdctn_date = $date_row['pdctn_date'];


		$milkcow_sql 	= "SELECT DISTINCT cowid FROM gd_milkproduction WHERE status = '1' AND pdctn_date = '$pdctn_date' ";
		$milkcow_res	= mysql_query($milkcow_sql);
		while($milkcow_row	= mysql_fetch_assoc($milkcow_res)){
			$milking_cow[$b] = $milkcow_row['cowid'];
			$b++;
		}

		
		foreach($milking_cow as $mlkng_cowid){		
			$pdctn_sql = "SELECT SUM(lit) as slit FROM gd_milkproduction WHERE cowid = '$mlkng_cowid' AND pdctn_date = '$pdctn_date'";
			$pdctn_res	= mysql_query($pdctn_sql);
			while($pdctn_row	= mysql_fetch_assoc($pdctn_res)){
				if($pdctn_row['slit']<=5){
					$milklessfiv[$d] = $mlkng_cowid;
					$d++;
				}
			}
		}
		
		##############################################################################################################################

#############################################################################################################

$preg_sql 		= "SELECT * FROM gd_pregnant WHERE status = '1' OR status = '2' ORDER BY inj_date";
$preg_result 	= mysql_query($preg_sql);

while($preg_row = mysql_fetch_assoc($preg_result)){

	$pregnant_cow[$c] = $preg_row['cowid'];
	$c++;
}

$nonprductive = array_intersect($milklessfiv , $pregnant_cow);
##############################################################################################################################
?>

<div align="center">

<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="showNonProductiveCows">SHOW NON PRODUCTIVE COWS</div>

<div align="center" style="width:100%;"><hr /></div>
<div align="center" style="width:100%; font-size:14px; font-weight:bold;color:#008cc4;">LIST OF NON PRODUCTIVE COWS</div>
<div align="center" style="width:100%;"><hr /></div>

<table class="cow_table" align="center" width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr class="row11">
    <th><label>Sl No:</label></th><th><label>COW NUMBER</label></th><th><label>LAST DELIVERY DATE</label></th><th><label>LAST INJECTION DATE</label></th><th><label>LAST DATE OF MILK PRODUCTION</label></th><th><label>MILK OF LAST DAY</label></th><th><label>TOTAL MILK</label></th>
  </tr>
<?php
$class_row 	= 'row11';
		//while($cow_row = mysql_fetch_assoc($cow_res)){
	foreach($nonprductive as $cowid){		
		$i+=1;
		//$cowid = $cow_row['cowid'];
		
		$cowreg_sql1	= "SELECT cow_num FROM `gd_cowreg` WHERE cowid = '$cowid'";
		$cowreg_res1	=	mysql_query($cowreg_sql1);
		$cowreg_row1	=	mysql_fetch_assoc($cowreg_res1);
		
				if($class_row == 'row11'){
					$class_row 	= 'row22';
				}
				else if($class_row == 'row22'){
					$class_row 	= 'row11';
				}
$inj_date_res = mysql_query("SELECT inj_date FROM gd_injection WHERE cowid = '$cowid' ORDER BY inj_id DESC LIMIT 1 ");
$inj_date_row = mysql_fetch_assoc($inj_date_res);

$del_date_res = mysql_query("SELECT deliv_date FROM gd_delivery WHERE cowid = '$cowid' ORDER BY deliv_id DESC LIMIT 1 ");
$del_date_row = mysql_fetch_assoc($del_date_res);

if(mysql_num_rows($inj_date_res)>0){
	$injdate = date('d - M - Y',strtotime($inj_date_row['inj_date']));
}
else{
	$injdate = '-';
}
if(mysql_num_rows($del_date_res)>0){
	$deldate = date('d - M - Y',strtotime($del_date_row['deliv_date']));
}
else{
	$deldate = '-';
}

$date_sql = "SELECT DISTINCT pdctn_date FROM gd_milkproduction WHERE status = '1' AND cowid = '$cowid' ORDER BY pdctn_date DESC limit 10";
$date_res = mysql_query($date_sql);
$date_row = mysql_fetch_assoc($date_res);

$fdate = $date_row['pdctn_date'];

if(mysql_num_rows($date_res)>0){
	$pdctndate = date('d - M - Y',strtotime($fdate));
}
else{
	$pdctndate = '-';
}

	 $tday_milk = 0;
	  $total=0;

      $sql_tot = "SELECT lit from gd_milkproduction where status='1' AND cowid='$cowid'";
	  $result_tot = mysql_query($sql_tot);
	  while($rows_tot = mysql_fetch_assoc($result_tot)){
		  
	  	$total += $rows_tot['lit'];
	  }
      $sql1="SELECT lit from gd_milkproduction where status='1' AND cowid='$cowid' AND pdctn_time='1' AND pdctn_date='".$fdate."' ORDER BY pdctnid DESC LIMIT 0,1";
      $sql2="SELECT lit from gd_milkproduction where status='1' AND cowid='$cowid' AND pdctn_time='2' AND pdctn_date='".$fdate."' ORDER BY pdctnid DESC LIMIT 0,1";
	  $res1 = mysql_query($sql1);
	  $res2 = mysql_query($sql2);
	  
	  if(mysql_num_rows($res1)>0){
		  $row1 = mysql_fetch_assoc($res1);
		  $tday_milk += $row1['lit'];
	  }
	  if(mysql_num_rows($res2)>0){
		  $row2 = mysql_fetch_assoc($res2);
		  $tday_milk += $row2['lit'];
	  }
?>
  <tr valign="middle" align="center" class="<?=$class_row?>" style="line-height:40px">
    <td><label><?=$i?></label></td><td><label><?=$cowreg_row1['cow_num']?></label></td><td><label><?=$deldate?></label></td><td><label><?=$injdate?></label></td><td><label><?=$pdctndate?></label></td><td><label><?=$tday_milk?></label></td><td><label><?=$total?></label></td>
  </tr>
<?php	}

?>
</table>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
<a href="PDF_Nonproductivecows"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>
</div>		

<style>
td label{
	font-weight:bold;
	font-size:15px;
}
</style>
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