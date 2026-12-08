<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$constant_sql = "SELECT * FROM gd_constants";
	$constant_res = mysql_query($constant_sql);
	$constant_row = mysql_fetch_assoc($constant_res);

	$check_pregnancy_days 			= $constant_row['pregnancy_days'];//After Injection date
	$check_heatalert_days 			= $constant_row['heatalert_days'];//After Delivery date
	$check_cattle_heatalert_days	= $constant_row['calf_heatalert_days'];//After birth date
	$check_milkstop_days			= $constant_row['milkstoping_days'];//After Injection date
	$check_labour_room_days			= $constant_row['labour_room_days'];//After Injection date
	?>
<style>
/* #heatalert, #heatalertcattle,*/
#pregwarng, #milkstopping, #pregfailed, #labourroom, #totalanimal, #cowdetails, #calfdetails , #milkingcows, #nonmilkingcows, #nonpductivecows { display: none; } 
</style>
  <script type='text/javascript' charset='utf-8'>
function Toggle(thediv) {
document.getElementById("pregwarng").style.display = "none";
//document.getElementById("heatalert").style.display = "none";
//document.getElementById("heatalertcattle").style.display = "none";
document.getElementById("milkstopping").style.display = "none";
document.getElementById("pregfailed").style.display = "none";
document.getElementById("labourroom").style.display = "none";
document.getElementById("totalanimal").style.display = "none";
document.getElementById("cowdetails").style.display = "none";
document.getElementById("calfdetails").style.display = "none";
document.getElementById("milkingcows").style.display = "none";
document.getElementById("nonmilkingcows").style.display = "none";
document.getElementById("nonpductivecows").style.display = "none";
document.getElementById(thediv).style.display = "block";
}


$(document).ready(function(){
      $('.popbox').popbox();
	 var position = $("#Alerts").position();
     scroll(0,position.top);
	  
    });
  </script>
<div id="Alerts" style="float:left; margin-bottom:50px; width:100%;">
<?php
################################################################################################################
$totanml = 0;
$totcalf = 0;
$catlheat_sql 		= "SELECT * FROM gd_cattle WHERE status = '1'";
$catlheat_result 	= mysql_query($catlheat_sql);

while($catlheat_row = mysql_fetch_assoc($catlheat_result)){
				$totcalf++;
}

$totalcow = 0;
	$cow_sql	= "SELECT DISTINCT cowid FROM `gd_cowreg` WHERE 1 AND status = '1' ORDER BY ABS(cow_num)";

	$cow_res	= mysql_query($cow_sql);

while($cow_row = mysql_fetch_assoc($cow_res)){
		
				$totalcow++;
}
$totanml = $totcalf + $totalcow;
 
#############################################################################################################
################################################################################################################
$totalcowanimals = 0;
	$cow_sql	= "SELECT DISTINCT cowid FROM `gd_cowreg` WHERE 1 AND status = '1' ORDER BY ABS(cow_num)";

	$cow_res	= mysql_query($cow_sql);

while($cow_row = mysql_fetch_assoc($cow_res)){
		
				$totalcowanimals++;
}
 
#############################################################################################################
################################################################################################################
$totalcalfanimals = 0;
$catlheat_sql 		= "SELECT * FROM gd_cattle WHERE status = '1'";
$catlheat_result 	= mysql_query($catlheat_sql);

while($catlheat_row = mysql_fetch_assoc($catlheat_result)){
		
				$totalcalfanimals++;
}
 
#############################################################################################################
###################################################################################
$preg_cows = 0;
$preg_sql 		= "SELECT * FROM gd_injection WHERE status = '1' ORDER BY inj_date";
$preg_result 	= mysql_query($preg_sql);
while($preg_row = mysql_fetch_assoc($preg_result)){
	$injection_date = $preg_row['inj_date'];
list($months, $dayss) = diff_date($injection_date, $current_date);
//echo $months;echo "<br>";
	$cow_sql	= "SELECT cow_num,cowid FROM gd_cowreg WHERE cowid = '$preg_row[cowid]' AND status = '1'";
	$cow_res	= mysql_query($cow_sql);
	$cow_row	= mysql_fetch_assoc($cow_res);
	
	$days 		= (strtotime($current_date) - strtotime(date($injection_date))) / (60 * 60 * 24);
	
	
	if($days>=$check_pregnancy_days && mysql_num_rows($cow_res)>0){
		$preg_cows++;
	}
}
#############################################################################################################
$milkstop = 0;
$preg_sql 		= "SELECT * FROM gd_pregnant WHERE status = '1' OR status = '2' ORDER BY inj_date";
$preg_result 	= mysql_query($preg_sql);
$class_row 	= 'row66';

while($preg_row = mysql_fetch_assoc($preg_result)){
	$inj_date = $preg_row['inj_date'];
list($months, $dayss) = diff_date($inj_date, $current_date);
//echo $months;echo "<br>";
$cowid = $preg_row['cowid'];
	$hcow_sql	= "SELECT cow_num FROM gd_cowreg WHERE cowid = '$cowid' AND status = '1'";
	$hcow_res	= mysql_query($hcow_sql);
	$hcow_row	= mysql_fetch_assoc($hcow_res);
	
	$days 		= (strtotime($current_date) - strtotime(date($inj_date))) / (60 * 60 * 24);

	if($days>=$check_milkstop_days && mysql_num_rows($hcow_res)>0){
		
		$milkstop++;
	}
}
##############################################################################################################################
$prfldnum = 0;
$prfild_sql 		= "SELECT * FROM gd_injection WHERE status = '3'";
$prfild_result 	= mysql_query($prfild_sql);

while($prfild_row = mysql_fetch_assoc($prfild_result)){
	$inj_date = $prfild_row['inj_date'];
list($months, $dayss) = diff_date($inj_date, $current_date);
//echo $months;echo "<br>";
$cowid = $prfild_row['cowid'];
	$hcow_sql	= "SELECT cow_num FROM gd_cowreg WHERE cowid = '$cowid' AND status = '1'";
	$hcow_res	= mysql_query($hcow_sql);
	$hcow_row	= mysql_fetch_assoc($hcow_res);
	
	$days 		= (strtotime($current_date) - strtotime(date($inj_date))) / (60 * 60 * 24);

	if(mysql_num_rows($hcow_res)>0){
		
		$prfldnum++;
	}
}


##############################################################################################################################

	$a = 0;$b = 0;
	
	$cow_sql	= "SELECT DISTINCT cowid FROM `gd_cowreg` WHERE 1 AND status != '0'";
	$cow_res	= mysql_query($cow_sql);
	while($cow_row = mysql_fetch_assoc($cow_res)){
		$total_cow[$a] = $cow_row['cowid'];
		$a++;
	}

		$date_sql 	= "SELECT DISTINCT pdctn_date FROM gd_milkproduction WHERE status = '1' ORDER BY pdctn_date DESC limit 0,1";
		$date_res	= mysql_query($date_sql);
		$date_row	= mysql_fetch_assoc($date_res);
		
		$pdctn_date = $date_row['pdctn_date'];


		$milkcow_sql 	= "SELECT DISTINCT cowid FROM gd_milkproduction WHERE status = '1' AND pdctn_date = '$pdctn_date'";
		$milkcow_res	= mysql_query($milkcow_sql);
		while($milkcow_row	= mysql_fetch_assoc($milkcow_res)){
			$milking_cow[$b] = $milkcow_row['cowid'];
			$b++;
		}

		$totmilk_cow = count($milking_cow);
		
		$nonmilking_cow = array_diff($total_cow,$milking_cow);

		$totnonmilk_cow = count($nonmilking_cow);
##############################################################################################################################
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
		

$preg_sql 		= "SELECT * FROM gd_pregnant WHERE status = '1' OR status = '2' ORDER BY inj_date";
$preg_result 	= mysql_query($preg_sql);

while($preg_row = mysql_fetch_assoc($preg_result)){

	$pregnant_cow[$c] = $preg_row['cowid'];
	$c++;
}

$nonprductive = array_intersect($milklessfiv , $pregnant_cow);
$totnonprductive_cow = count($nonprductive);

##############################################################################################################################

?>   <span class="alert_info">FARM STATISTICS</span>
        <table>
        	<tr>
        		<td><span class="alert_warning" style="width:300px; height:53px;text-align:center" onClick="Toggle('totalanimal');">TOTAL ANIMALS<br />  <span style="color:#09F"><?php if($totanml!=0){echo ' ( ' . $totanml; ?> Nos )<?php }?></span></span></td>

        		<td><span class="alert_success" style="width:300px; height:53px;text-align:center" onClick="Toggle('cowdetails');">TOTAL COW<br />  <span style="color:#09F"><?php if($totalcowanimals!=0){echo ' ( ' . $totalcowanimals; ?> Nos )<?php }?></span></span></td>
        		<td><span class="alert_error" style="width:300px; height:53px;text-align:center" onClick="Toggle('calfdetails');">TOTAL CALF<br />  <span style="color:#09F"><?php if($totalcalfanimals!=0){echo ' ( ' . $totalcalfanimals; ?> Nos )<?php }?></span></span></td>
        	</tr>
        	<tr>
        		<td><span class="alert_success" style="width:300px; height:53px;text-align:center" onClick="Toggle('milkstopping');">PREGNANT CONFIRM<br />  <span style="color:#09F"> <?php if($milkstop!=0){echo ' ( ' . $milkstop; ?> Nos )<?php }?></span></span></td>
        		<td><span class="alert_error" style="width:300px; height:53px;text-align:center" onClick="Toggle('pregwarng');">YET TO CONFIRM <br /><span style="color:#09F"> <?php if($preg_cows!=0){echo ' ( ' . $preg_cows; ?> Nos ) <?php }?></span></span></td>
        		<td><span class="alert_warning" style="width:300px; height:53px;text-align:center" onClick="Toggle('nonpductivecows');">NON PRODUCTIVE COWS<br />  <span style="color:#09F"><?php if($totnonprductive_cow!=0){echo ' ( ' . $totnonprductive_cow; ?> Nos )<?php }?></span></span></td>
        	</tr>
        	<tr>
        		<td><span class="alert_error" style="width:300px; height:53px;text-align:center" onClick="Toggle('milkingcows');">MILKING COWS<br /><span style="color:#09F"> <?php if($totmilk_cow!=0){echo ' ( ' . $totmilk_cow; ?> Nos ) <?php }?></span></span></td>
        		<td><span class="alert_warning" style="width:300px; height:53px;text-align:center" onClick="Toggle('nonmilkingcows');">NON MILKING COWS<br />  <span style="color:#09F"> <?php if($totnonmilk_cow!=0){echo ' ( ' . $totnonmilk_cow; ?> Nos )<?php }?></span></span></td>
        		<td><?php /*?><span class="alert_success" style="width:300px; height:53px;text-align:center" onClick="Toggle('pregfailed');">CONTINUE AI DATE<br /><span style="color:#09F"> <?php if($prfldnum!=0){echo ' ( ' . $prfldnum; ?> Nos ) <?php }?></span></span><?php */?></td>
        	</tr>
     	</table>
        
<?php
$_SESSION['totalanimals'] = $totanml;
$_SESSION['totalcows'] = $totalcowanimals;
$_SESSION['totalcalf'] = $totalcalfanimals;
$_SESSION['pregconfirm'] = $milkstop;
$_SESSION['yettoconfirm'] = $preg_cows;
$_SESSION['nonpdctivecow'] = $totnonprductive_cow;
$_SESSION['milkingcows'] = $totmilk_cow;
$_SESSION['nonmilkingcows'] = $totnonmilk_cow;
?>        
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
<a href="PDF_Farmstatistics"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>

</div>
<br /><br />
<div id="totalanimal">
<?php ######################################CATTLE HEAT ALERTS##################################################?>
<table class="Alerts_table" border="5" style="text-align:center;border:1px groove #b3b3b3" cellpadding="5" cellspacing="5" width="100%">
<h1 align="center" style="width:100%;font-size:18px;color:#008cc4;">TOTAL ANIMALS</h1>




<!---->

<h2 align="left" style="width:100%;font-size:14px;color:#990000;">COW DETAILS</h2>
<?php
$totalcow = 0;
	$cow_sql	= "SELECT DISTINCT cowid FROM `gd_cowreg` WHERE 1 AND status = '1' ORDER BY ABS(cow_num)";

	$cow_res	= mysql_query($cow_sql);
$class_row 	= 'row66';

while($cow_row = mysql_fetch_assoc($cow_res)){
		$cowid = $cow_row['cowid'];
		
		$cowreg_sql1	= "SELECT cow_num FROM `gd_cowreg` WHERE cowid = '$cowid'";
		$cowreg_res1	=	mysql_query($cowreg_sql1);
		$cowreg_row1	=	mysql_fetch_assoc($cowreg_res1);

//	if($days>=$check_cattle_heatalert_days && mysql_num_rows($cattle_res)>0){
				$totalcow++;
		
				if($class_row == 'row55'){
					$class_row 	= 'row66';
				}
				else if($class_row == 'row66'){
					$class_row 	= 'row55';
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
	  
	//  $total=$total+$rows1['lit'];
//	  $morning_total=$morning_total+$rows1['lit'];

?>

  <tr valign="middle" align="center" class="<?=$class_row?>" style="line-height:40px">
    <td><label><?=$totalcow?></label></td><td><label><?=$cowreg_row1['cow_num']?></label></td><td><label><?=$deldate?></label></td><td><label><?=$injdate?></label></td><td><label><?=$pdctndate?></label></td><td><label><?=$tday_milk?></label></td><td><label><?=$total?></label></td>
  </tr>
<?php
  }?>
  <?php if($totalcow!=0){?>
<thead>
  <tr class="row2">
    <th><label>Sl No:</label></th><th><label>COW NUMBER</label></th><th><label>LAST DELIVERY DATE</label></th><th><label>LAST INJECTION DATE</label></th><th><label>LAST DATE OF MILK PRODUCTION</label></th><th><label>MILK OF LAST DAY</label></th><th><label>TOTAL MILK</label></th>
  </tr>
  
</thead>
<?php }?>
</table>
<h1 align="center" style="width:100%; font-size:18px;color:#008cc4;"><?php if($totalcow==0){?><span style="color:#C00">THERE ARE NO ITEMS IN THE LIST OF COW </span><?php }?></h1>
<?php ######################################CATTLE ##################################################?>

<!---->



<table class="Alerts_table" border="5" style="text-align:center;border:1px groove #b3b3b3" cellpadding="5" cellspacing="5" width="100%">







<h2 align="left" style="width:100%;font-size:14px;color:#990000;">CALF DETAILS</h2>
<?php
$totalcattle = 0;
$catlheat_sql 		= "SELECT * FROM gd_cattle WHERE status = '1' ORDER BY ABS(cattle_num),dob";
$catlheat_result 	= mysql_query($catlheat_sql);
$class_row 	= 'row66';

while($catlheat_row = mysql_fetch_assoc($catlheat_result)){
	$birth_date = $catlheat_row['dob'];
list($months, $dayss) = diff_date($birth_date, $current_date);
$cattle_id = $catlheat_row['cattle_id'];
//$mthrcow_id = $catlheat_row['mother_id'];
//echo $months;echo "<br>";
	$cattle_sql	= "SELECT cattle_num, mother_id FROM gd_cattle WHERE cattle_id = '$cattle_id' AND status = '1'";
	$cattle_res	= mysql_query($cattle_sql);
	$cattle_row	= mysql_fetch_assoc($cattle_res);
	
	$mthrcow_sql	= "SELECT cow_num FROM gd_cowreg WHERE cowid = '$cattle_row[mother_id]' AND status = '1'";
	$mthrcow_res	= mysql_query($mthrcow_sql);
	$mthrcow_row	= mysql_fetch_assoc($mthrcow_res);
	
	$days 		= (strtotime($current_date) - strtotime(date($birth_date))) / (60 * 60 * 24);

//	if($days>=$check_cattle_heatalert_days && mysql_num_rows($cattle_res)>0){
				$totalcattle++;
		
				if($class_row == 'row55'){
					$class_row 	= 'row66';
				}
				else if($class_row == 'row66'){
					$class_row 	= 'row55';
				}
	$birt = explode('-' , $birth_date);
switch($birt[1]){case '01':	$birtmon = 'Jan';break;case '02':	$birtmon = 'Feb';break;case '03':	$birtmon = 'Mar';break;case '04':	$birtmon = 'Apr';break;case '05':	$birtmon = 'May';break;case '06':	$birtmon = 'Jun';break;case '07':	$birtmon = 'Jul';break;case '08':	$birtmon = 'Aug';break;case '09':	$birtmon = 'Sep';break;case '10':	$birtmon = 'Oct';break;case '11':	$birtmon = 'Nov';break;case '12':	$birtmon = 'Dec';break;}

	$birtd 	= array($birt[2], $birtmon, $birt[0]);
	$birtdate = implode(' - ',$birtd);
?>
  <tr class="<?=$class_row?>" style="font-weight:bold">
    <td><?=$totalcattle?></td><td><?=$cattle_row['cattle_num']?></td><td><?php if($mthrcow_row['cow_num']==''){ echo '-'; } else{echo $mthrcow_row['cow_num']; }?></td><td><?=$birtdate?></td>
  </td>
  </tr>
  <?php 
  }?>
  <?php if($totalcattle!=0){?>
 <thead>
  <tr class="row2">
    <th><label>Sl. No</label></th><th><label>Calf Number</label></th><th><label>Cow Number (Mother)</label></th><th><label>Birth Date</label></th>
  </tr>
  
</thead>
<?php
  }?>
</table>
<h1 align="center" style="width:100%; font-size:18px;color:#008cc4;"><?php if($totalcattle==0){?><span style="color:#C00">THERE ARE NO ITEMS IN THE HEAT ALERT LIST OF CALF </span><?php }?></h1>
<?php ######################################CATTLE HEAT ALERTS##################################################?>

</div>
<div id="cowdetails">
<table class="Alerts_table" border="5" style="text-align:center;border:1px groove #b3b3b3" cellpadding="5" cellspacing="5" width="100%">
<h1 align="center" style="width:100%;font-size:18px;color:#008cc4;">COW DETAILS</h1>

<?php
$totalcow = 0;
	$cow_sql	= "SELECT DISTINCT cowid FROM `gd_cowreg` WHERE 1 AND status = '1' ORDER BY ABS(cow_num)";

	$cow_res	= mysql_query($cow_sql);
$class_row 	= 'row22';

while($cow_row = mysql_fetch_assoc($cow_res)){
		$cowid = $cow_row['cowid'];
		
		$cowreg_sql1	= "SELECT cow_num FROM `gd_cowreg` WHERE cowid = '$cowid'";
		$cowreg_res1	=	mysql_query($cowreg_sql1);
		$cowreg_row1	=	mysql_fetch_assoc($cowreg_res1);

//	if($days>=$check_cattle_heatalert_days && mysql_num_rows($cattle_res)>0){
				$totalcow++;
		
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
	  
	//  $total=$total+$rows1['lit'];
//	  $morning_total=$morning_total+$rows1['lit'];

?>

  <tr valign="middle" align="center" class="<?=$class_row?>" style="line-height:40px">
    <td><label><?=$totalcow?></label></td><td><label><?=$cowreg_row1['cow_num']?></label></td><td><label><?=$deldate?></label></td><td><label><?=$injdate?></label></td><td><label><?=$pdctndate?></label></td><td><label><?=$tday_milk?></label></td><td><label><?=$total?></label></td>
  </tr>
<?php
  }?>
  <?php if($totalcow!=0){?>
<thead>
  <tr class="row2">
    <th><label>Sl No:</label></th><th><label>COW NUMBER</label></th><th><label>LAST DELIVERY DATE</label></th><th><label>LAST INJECTION DATE</label></th><th><label>LAST DATE OF MILK PRODUCTION</label></th><th><label>MILK OF LAST DAY</label></th><th><label>TOTAL MILK</label></th>
  </tr>
  
</thead>
<?php }?>
</table>
<h1 align="center" style="width:100%; font-size:18px;color:#008cc4;"><?php if($totalcowanimals==0){?><span style="color:#C00">THERE ARE NO ITEMS IN THE LIST OF COW </span><?php }?></h1>

</div>
<div id="calfdetails">
<?php ######################################CATTLE ##################################################?>

<!---->



<table class="Alerts_table" border="5" style="text-align:center;border:1px groove #b3b3b3" cellpadding="5" cellspacing="5" width="100%">


<h1 align="center" style="width:100%;font-size:18px;color:#008cc4;">CALF DETAILS</h1>
</h1>
<?php
$totalcattle = 0;
$catlheat_sql 		= "SELECT * FROM gd_cattle WHERE status = '1' ORDER BY ABS(cattle_num),dob";
$catlheat_result 	= mysql_query($catlheat_sql);
$class_row 	= 'row44';

while($catlheat_row = mysql_fetch_assoc($catlheat_result)){
	$birth_date = $catlheat_row['dob'];
list($months, $dayss) = diff_date($birth_date, $current_date);
$cattle_id = $catlheat_row['cattle_id'];
//$mthrcow_id = $catlheat_row['mother_id'];
//echo $months;echo "<br>";
	$cattle_sql	= "SELECT cattle_num, mother_id FROM gd_cattle WHERE cattle_id = '$cattle_id' AND status = '1'";
	$cattle_res	= mysql_query($cattle_sql);
	$cattle_row	= mysql_fetch_assoc($cattle_res);
	
	$mthrcow_sql	= "SELECT cow_num FROM gd_cowreg WHERE cowid = '$cattle_row[mother_id]' AND status = '1'";
	$mthrcow_res	= mysql_query($mthrcow_sql);
	$mthrcow_row	= mysql_fetch_assoc($mthrcow_res);
	
	$days 		= (strtotime($current_date) - strtotime(date($birth_date))) / (60 * 60 * 24);

//	if($days>=$check_cattle_heatalert_days && mysql_num_rows($cattle_res)>0){
				$totalcattle++;
		
				if($class_row == 'row33'){
					$class_row 	= 'row44';
				}
				else if($class_row == 'row44'){
					$class_row 	= 'row33';
				}
	$birt = explode('-' , $birth_date);
switch($birt[1]){case '01':	$birtmon = 'Jan';break;case '02':	$birtmon = 'Feb';break;case '03':	$birtmon = 'Mar';break;case '04':	$birtmon = 'Apr';break;case '05':	$birtmon = 'May';break;case '06':	$birtmon = 'Jun';break;case '07':	$birtmon = 'Jul';break;case '08':	$birtmon = 'Aug';break;case '09':	$birtmon = 'Sep';break;case '10':	$birtmon = 'Oct';break;case '11':	$birtmon = 'Nov';break;case '12':	$birtmon = 'Dec';break;}

	$birtd 	= array($birt[2], $birtmon, $birt[0]);
	$birtdate = implode(' - ',$birtd);
?>
  <tr class="<?=$class_row?>" style="font-weight:bold">
    <td><?=$totalcattle?></td><td><?=$cattle_row['cattle_num']?></td><td><?php if($mthrcow_row['cow_num']==''){ echo '-'; } else{echo $mthrcow_row['cow_num']; }?></td><td><?=$birtdate?></td>
  </td>
  </tr>
  <?php 
  }?>
  <?php if($totalcattle!=0){?>
 <thead>
  <tr class="row2">
    <th><label>Sl. No</label></th><th><label>Calf Number</label></th><th><label>Cow Number (Mother)</label></th><th><label>Birth Date</label></th>
  </tr>
  
</thead>
<?php
  }?>
</table>
<h1 align="center" style="width:100%; font-size:18px;color:#008cc4;"><?php if($totalcalfanimals==0){?><span style="color:#C00">THERE ARE NO ITEMS IN THE HEAT ALERT LIST OF CALF </span><?php }?></h1>
<?php ######################################CATTLE HEAT ALERTS##################################################?>

</div>


<div id="milkstopping">
<?php #####################################PREGNANT CONFIRM COWS##################################################?>
<table class="Alerts_table" border="5" style="text-align:center;border:1px groove #b3b3b3" cellpadding="5" cellspacing="5" width="100%">
<h1 align="center" style="width:100%;font-size:18px;color:#008cc4;">PREGNANT CONFIRM COWS</h1>

<?php
$milkstop = 0;
$preg_sql 		= "SELECT * FROM gd_pregnant WHERE status = '1' OR status = '2' ORDER BY inj_date";
$preg_result 	= mysql_query($preg_sql);
$class_row 	= 'row22';

while($preg_row = mysql_fetch_assoc($preg_result)){
	$inj_date = $preg_row['inj_date'];
list($months, $dayss) = diff_date($inj_date, $current_date);
//echo $months;echo "<br>";
$cowid = $preg_row['cowid'];
	$hcow_sql	= "SELECT cow_num FROM gd_cowreg WHERE cowid = '$cowid' AND status = '1'";
	$hcow_res	= mysql_query($hcow_sql);
	$hcow_row	= mysql_fetch_assoc($hcow_res);
	
	$days 		= (strtotime($current_date) - strtotime(date($inj_date))) / (60 * 60 * 24);

	if($days>=$check_milkstop_days && mysql_num_rows($hcow_res)>0){
		
		$milkstop++;
		
				if($class_row == 'row11'){
					$class_row 	= 'row22';
				}
				else if($class_row == 'row22'){
					$class_row 	= 'row11';
				}
	$inje = explode('-' , $inj_date);
switch($inje[1]){case '01':	$injemon = 'Jan';break;case '02':	$injemon = 'Feb';break;case '03':	$injemon = 'Mar';break;case '04':	$injemon = 'Apr';break;case '05':	$injemon = 'May';break;case '06':	$injemon = 'Jun';break;case '07':	$injemon = 'Jul';break;case '08':	$injemon = 'Aug';break;case '09':	$injemon = 'Sep';break;case '10':	$injemon = 'Oct';break;case '11':	$injemon = 'Nov';break;case '12':	$injemon = 'Dec';break;}

	$injed 	= array($inje[2], $injemon, $inje[0]);
	$injedate = implode(' - ',$injed);

?>
  <tr class="<?=$class_row?>" style="font-weight:bold">
    <td><?=$milkstop?></td><td><?=$hcow_row['cow_num']?></td><td><?=$injedate?></td><td><?php echo $days; echo ' days '?></td>
  </tr>
  <?php 
	}
  }?>
  <?php if($milkstop!=0){?>
  <thead>
  <tr class="row2">
    <th><label>Sl. No</label></th><th><label>Cow Number</label></th><th><label>Last Injection Date</label></th><th><label>Days Before</label></th>
  </tr>
</thead>
<?php
  }?>
</table>
<h1 align="center" style="width:100%; font-size:18px;color:#008cc4;"><?php if($milkstop==0){?><span style="color:#C00">THERE ARE NO ITEMS IN THE PREGNANT CONFIRM LIST</span><?php }?></h1>

<?php ######################################PREGNANT CONFIRM COWS##################################################?>
</div>
<div id="pregwarng">
<?php #################################YET TO CONFIRM#################################################?>
<h1 align="center" style="width:100%; font-size:18px;color:#008cc4;">YET TO CONFIRM COWS</h1>
<table class="Alerts_table" border="5" style="text-align:center;border:1px groove #b3b3b3" cellpadding="5" cellspacing="5" width="100%">

<?php
$preg_cows = 0;
$preg_sql 		= "SELECT * FROM gd_injection WHERE status = '1' ORDER BY inj_date";
$preg_result 	= mysql_query($preg_sql);
$class_row 	= 'row44';
while($preg_row = mysql_fetch_assoc($preg_result)){
	$injection_date = $preg_row['inj_date'];
list($months, $dayss) = diff_date($injection_date, $current_date);

//diff_date($start_date, $end_date)
//echo $months;echo $dayss;echo "<br>";
	$cow_sql	= "SELECT cow_num,cowid FROM gd_cowreg WHERE cowid = '$preg_row[cowid]' AND status = '1'";
	$cow_res	= mysql_query($cow_sql);
	$cow_row	= mysql_fetch_assoc($cow_res);
	
	$days 		= (strtotime($current_date) - strtotime(date($injection_date))) / (60 * 60 * 24);
	//echo "<br>";
	
	if($days>=$check_pregnancy_days && mysql_num_rows($cow_res)>0){
		$preg_cows++;
		
				if($class_row == 'row33'){
					$class_row 	= 'row44';
				}
				else if($class_row == 'row44'){
					$class_row 	= 'row33';
				}
	$inj = explode('-' , $injection_date);
switch($inj[1]){case '01':	$injmon = 'Jan';break;case '02':	$injmon = 'Feb';break;case '03':	$injmon = 'Mar';break;case '04':	$injmon = 'Apr';break;case '05':	$injmon = 'May';break;case '06':	$injmon = 'Jun';break;case '07':	$injmon = 'Jul';break;case '08':	$injmon = 'Aug';break;case '09':	$injmon = 'Sep';break;case '10':	$injmon = 'Oct';break;case '11':	$injmon = 'Nov';break;case '12':	$injmon = 'Dec';break;}

	$injd 	= array($inj[2], $injmon, $inj[0]);
	$injdate = implode(' - ',$injd);


?>
  <tr class="<?=$class_row?>" style="font-weight:bold">
    <td><?=$preg_cows?></td><td><?=$cow_row['cow_num']?></td><td><?=$injdate?></td><td><?php echo $days; echo ' days '?></td>    
    
    
  </tr>
  <?php 
	}
  }?>
  <?php if($preg_cows!=0){?>
 <thead>
  <tr class="row2">
    <th><label>Sl. No</label></th><th><label>Cow Number</label></th><th><label>Last Injection Date</label></th><th><label>Days Before</label></th>
  </tr>
</thead>
<?php
  }?>
</table>
  <h1 align="center" style="width:100%; font-size:18px;color:#008cc4;"><?php if($preg_cows==0){?><span style="color:#C00">THERE ARE NO ITEMS IN THE YET TO CONFIRM LIST </span><?php }?></h1>

<?php #################################YET TO CONFIRM##################################################?>
</div>




<?php #################################MILKING COWS#################################################?>

<div id="milkingcows">
<table class="Alerts_table" border="5" style="text-align:center;border:1px groove #b3b3b3" cellpadding="5" cellspacing="5" width="100%">
<h1 align="center" style="width:100%;font-size:18px;color:#008cc4;">MILKING COW DETAILS</h1>

<?php
$x = 0;
$class_row 	= 'row44';
foreach($milking_cow as $cowid){
$x++;
		
		$cowreg_sql1	= "SELECT cow_num FROM `gd_cowreg` WHERE cowid = '$cowid'";
		$cowreg_res1	=	mysql_query($cowreg_sql1);
		$cowreg_row1	=	mysql_fetch_assoc($cowreg_res1);

//	if($days>=$check_cattle_heatalert_days && mysql_num_rows($cattle_res)>0){
				//$totalcow++;
		
				if($class_row == 'row33'){
					$class_row 	= 'row44';
				}
				else if($class_row == 'row44'){
					$class_row 	= 'row33';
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
	  
	//  $total=$total+$rows1['lit'];
//	  $morning_total=$morning_total+$rows1['lit'];

?>

  <tr valign="middle" align="center" class="<?=$class_row?>" style="line-height:40px">
    <td><label><?=$x?></label></td><td><label><?=$cowreg_row1['cow_num']?></label></td><td><label><?=$deldate?></label></td><td><label><?=$injdate?></label></td><td><label><?=$pdctndate?></label></td><td><label><?=$tday_milk?></label></td><td><label><?=$total?></label></td>
  </tr>
<?php
  }?>
  <?php if($totmilk_cow!=0){?>
<thead>
  <tr class="row2">
    <th><label>Sl No:</label></th><th><label>COW NUMBER</label></th><th><label>LAST DELIVERY DATE</label></th><th><label>LAST INJECTION DATE</label></th><th><label>LAST DATE OF MILK PRODUCTION</label></th><th><label>MILK OF LAST DAY</label></th><th><label>TOTAL MILK</label></th>
  </tr>
  
</thead>
<?php }?>
</table>
<h1 align="center" style="width:100%; font-size:18px;color:#008cc4;"><?php if($totmilk_cow==0){?><span style="color:#C00">THERE ARE NO ITEMS IN THE LIST OF MILKING COW </span><?php }?></h1>

</div>
<?php #################################MILKING COWS#################################################?>

<?php #################################NON MILKING COWS#################################################?>


<div id="nonmilkingcows">
<table class="Alerts_table" border="5" style="text-align:center;border:1px groove #b3b3b3" cellpadding="5" cellspacing="5" width="100%">
<h1 align="center" style="width:100%;font-size:18px;color:#008cc4;">NON MILKING COW DETAILS</h1>

<?php
$y =0;
$class_row 	= 'row66';
foreach($nonmilking_cow as $cowid){
		$y++;		
		$cowreg_sql1	= "SELECT cow_num FROM `gd_cowreg` WHERE cowid = '$cowid'";
		$cowreg_res1	=	mysql_query($cowreg_sql1);
		$cowreg_row1	=	mysql_fetch_assoc($cowreg_res1);

		
				if($class_row == 'row55'){
					$class_row 	= 'row66';
				}
				else if($class_row == 'row66'){
					$class_row 	= 'row55';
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
	  
	//  $total=$total+$rows1['lit'];
//	  $morning_total=$morning_total+$rows1['lit'];

?>

  <tr valign="middle" align="center" class="<?=$class_row?>" style="line-height:40px">
    <td><label><?=$y?></label></td><td><label><?=$cowreg_row1['cow_num']?></label></td><td><label><?=$deldate?></label></td><td><label><?=$injdate?></label></td><td><label><?=$pdctndate?></label></td><td><label><?=$tday_milk?></label></td><td><label><?=$total?></label></td>
  </tr>
<?php
  }?>
  <?php if($totnonmilk_cow!=0){?>
<thead>
  <tr class="row2">
    <th><label>Sl No:</label></th><th><label>COW NUMBER</label></th><th><label>LAST DELIVERY DATE</label></th><th><label>LAST INJECTION DATE</label></th><th><label>LAST DATE OF MILK PRODUCTION</label></th><th><label>MILK OF LAST DAY</label></th><th><label>TOTAL MILK</label></th>
  </tr>
  
</thead>
<?php }?>
</table>
<h1 align="center" style="width:100%; font-size:18px;color:#008cc4;"><?php if($totnonmilk_cow==0){?><span style="color:#C00">THERE ARE NO ITEMS IN THE LIST OF NON MILKING COW </span><?php }?></h1>

</div>

<?php #################################NON MILKING COWS#################################################?>












<?php #################################NON PRODUCTIVE COWS#################################################?>


<div id="nonpductivecows">
<table class="Alerts_table" border="5" style="text-align:center;border:1px groove #b3b3b3" cellpadding="5" cellspacing="5" width="100%">
<h1 align="center" style="width:100%;font-size:18px;color:#008cc4;">NON PRODUCTIVE COW DETAILS</h1>
<?php
$class_row 	= 'row66';

	foreach($nonprductive as $cowid){		
		$i+=1;
//		$cowid = $cow_row['cowid'];
		
		$cowreg_sql1	= "SELECT cow_num FROM `gd_cowreg` WHERE cowid = '$cowid'";
		$cowreg_res1	=	mysql_query($cowreg_sql1);
		$cowreg_row1	=	mysql_fetch_assoc($cowreg_res1);
		
				if($class_row == 'row55'){
					$class_row 	= 'row66';
				}
				else if($class_row == 'row66'){
					$class_row 	= 'row55';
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
	  
	//  $total=$total+$rows1['lit'];
//	  $morning_total=$morning_total+$rows1['lit'];

?>

  <tr valign="middle" align="center" class="<?=$class_row?>" style="line-height:40px">
    <td><label><?=$i?></label></td><td><label><?=$cowreg_row1['cow_num']?></label></td><td><label><?=$deldate?></label></td><td><label><?=$injdate?></label></td><td><label><?=$pdctndate?></label></td><td><label><?php if($tday_milk==0){echo '-'; }else{echo number_format($tday_milk,3,'.','');}?></label></td><td><label><?php if($total==0){echo '-'; }else{echo number_format($total,3,'.','');}?></label></td>
  </tr>
<?php
  }?>
  <?php if($totnonprductive_cow!=0){?>
<thead>
  <tr class="row2">
    <th><label>Sl No:</label></th><th><label>COW NUMBER</label></th><th><label>LAST DELIVERY DATE</label></th><th><label>LAST AI DATE</label></th><th><label>LAST DATE OF MILK PRODUCTION</label></th><th><label>MILK OF LAST DAY</label></th><th><label>TOTAL MILK</label></th>
  </tr>
  
</thead>
<?php }?>
</table>
<h1 align="center" style="width:100%; font-size:18px;color:#008cc4;"><?php if($totnonprductive_cow==0){?><span style="color:#C00">THERE ARE NO ITEMS IN THE LIST OF NON PRODUCTIVE COW </span><?php }?></h1>

</div>

<?php #################################NON PRODUCTIVE COWS#################################################?>




















<div id="pregfailed">
<?php ######################################PREGNANCY FAILED LIST##################################################?>
<table class="Alerts_table" border="5" style="text-align:center;border:1px groove #b3b3b3" cellpadding="5" cellspacing="5" width="100%">
<h1 align="center" style="width:100%;font-size:18px;color:#008cc4;">PREGNANCY FAILED LIST</h1>

<?php
$prfldnum = 0;
$prfild_sql 		= "SELECT * FROM gd_injection WHERE status = '3' ORDER BY inj_date";
$prfild_result 	= mysql_query($prfild_sql);
$class_row 	= 'row22';

while($prfild_row = mysql_fetch_assoc($prfild_result)){
	$inj_date = $prfild_row['inj_date'];
list($months, $dayss) = diff_date($inj_date, $current_date);
//echo $months;echo "<br>";
$cowid = $prfild_row['cowid'];
	$hcow_sql	= "SELECT cow_num FROM gd_cowreg WHERE cowid = '$cowid' AND status = '1'";
	$hcow_res	= mysql_query($hcow_sql);
	$hcow_row	= mysql_fetch_assoc($hcow_res);
	
	$days 		= (strtotime($current_date) - strtotime(date($inj_date))) / (60 * 60 * 24);

	if(mysql_num_rows($hcow_res)>0){
		
		$prfldnum++;
		
				if($class_row == 'row11'){
					$class_row 	= 'row22';
				}
				else if($class_row == 'row22'){
					$class_row 	= 'row11';
				}
	$inj = explode('-' , $inj_date);
switch($inj[1]){case '01':	$injmon = 'Jan';break;case '02':	$injmon = 'Feb';break;case '03':	$injmon = 'Mar';break;case '04':	$injmon = 'Apr';break;case '05':	$injmon = 'May';break;case '06':	$injmon = 'Jun';break;case '07':	$injmon = 'Jul';break;case '08':	$injmon = 'Aug';break;case '09':	$injmon = 'Sep';break;case '10':	$injmon = 'Oct';break;case '11':	$injmon = 'Nov';break;case '12':	$injmon = 'Dec';break;}

	$injd 	= array($inj[2], $injmon, $inj[0]);
	$injdate = implode(' - ',$injd);

?>
  <tr class="<?=$class_row?>" style="font-weight:bold">
    <td><?=$prfldnum?></td><td><?=$hcow_row['cow_num']?></td><td><?=$injdate?></td><td><?php echo $days;echo ' days ' ; ?></td><td width="50px"> 
    
    <!--echo $months;echo ' months and '; echo $dayss; echo ' days '#############################################################################################################-->
    <div class='popbox'>
    <a class='open' href='#'>
      <img src='images/icn_alert_success.png' style='width:14px;'>
    </a>

    <div class='collapse'>
      <div class='box'>
        <div class='arrow'></div>
        <div class='arrow-border'></div>

          <p><small>If the cow is Heat ,Please Click 'Yes' and Enter Injection date !</small></p>
          <a href="<?=$base_url?>/Injection&cowid=<?=$cowid?>&#Injection" class="close"><input type="button" name="btn" value="Yes"></a> <a href="javascript:void(0)" class="close"><input type="button" name="btn" value="No"></a>

      </div>
    </div>
  </div>
      <!--#############################################################################################################-->
  </td>
  </tr>
  <?php 
	}
  }?>
  <?php if($prfldnum!=0){?>
  <thead>
  <tr class="row2">
    <th><label>Sl. No</label></th><th><label>Cow Number</label></th><th><label>Last Injection Date</label></th><th><label>Dates Before</label></th><th><label>action</label></th>
  </tr>
</thead>
<?php
}?>
</table>
<h1 align="center" style="width:100%; font-size:18px;color:#008cc4;"><?php if($prfldnum==0){?><span style="color:#C00">THERE ARE NO ITEMS IN THE PREGNANT FAILED LIST</span><?php }?></h1>
<?php ######################################PREGNANCY FAILED LIST##################################################?>
</div>


<div id="labourroom">
<?php ######################################LABOUR ROOM##################################################?>
<table class="Alerts_table" border="5" style="text-align:center;border:1px groove #b3b3b3" cellpadding="5" cellspacing="5" width="100%">
<h1 align="center" style="width:100%;font-size:18px;color:#008cc4;">LABOUR ROOM ALERT</h1>

<?php
$lbrrm = 0;
$preg_sql 		= "SELECT * FROM gd_pregnant WHERE status = '2' ORDER BY inj_date";
$preg_result 	= mysql_query($preg_sql);
$class_row 	= 'row44';

while($preg_row = mysql_fetch_assoc($preg_result)){
	$inj_date = $preg_row['inj_date'];
list($months, $dayss) = diff_date($inj_date, $current_date);
//echo $months;echo "<br>";
$cowid = $preg_row['cowid'];
	$hcow_sql	= "SELECT cow_num FROM gd_cowreg WHERE cowid = '$cowid' AND status = '1'";
	$hcow_res	= mysql_query($hcow_sql);
	$hcow_row	= mysql_fetch_assoc($hcow_res);
	
	$days 		= (strtotime($current_date) - strtotime(date($inj_date))) / (60 * 60 * 24);

	if($days>=$check_labour_room_days && mysql_num_rows($hcow_res)>0){
		
		$lbrrm++;
		
				if($class_row == 'row33'){
					$class_row 	= 'row44';
				}
				else if($class_row == 'row44'){
					$class_row 	= 'row33';
				}
	$inje = explode('-' , $inj_date);
switch($inje[1]){case '01':	$injemon = 'Jan';break;case '02':	$injemon = 'Feb';break;case '03':	$injemon = 'Mar';break;case '04':	$injemon = 'Apr';break;case '05':	$injemon = 'May';break;case '06':	$injemon = 'Jun';break;case '07':	$injemon = 'Jul';break;case '08':	$injemon = 'Aug';break;case '09':	$injemon = 'Sep';break;case '10':	$injemon = 'Oct';break;case '11':	$injemon = 'Nov';break;case '12':	$injemon = 'Dec';break;}

	$injed 	= array($inje[2], $injemon, $inje[0]);
	$injedate = implode(' - ',$injed);

?>
  <tr class="<?=$class_row?>" style="font-weight:bold">
    <td><?=$lbrrm?></td><td><?=$hcow_row['cow_num']?></td><td><?=$injedate?></td><td><?php echo $days; echo ' days '?></td><td width="50px"> 
    <!--#############################################################################################################-->
    <div class='popbox'>
    <a class='open' href='#'>
      <img src='images/icn_alert_success.png' style='width:14px;'>
    </a>

    <div class='collapse'>
      <div class='box'>
        <div class='arrow'></div>
        <div class='arrow-border'></div>

          <p><small>If Delivery of the cow , Please Click 'Yes' !</small></p>
          <a href="<?=$base_url?>/Delivery&cowid=<?=$cowid?>&#Delivery" class="close"><input type="button" name="btn" value="Yes"></a> <a href="javascript:void(0)" class="close"><input type="button" name="btn" value="No"></a>

      </div>
    </div>
  </div>
      <!--#############################################################################################################-->
  </td>
  </tr>
  <?php 
	}
  }?>
  <?php if($lbrrm!=0){?>
  <thead>
  <tr class="row2">
    <th><label>Sl. No</label></th><th><label>Cow Number</label></th><th><label>Last Injection Date</label></th><th><label>Days Before</label></th><th><label>action</label></th>
  </tr>
</thead>
<?php
  }?>
</table>
<h1 align="center" style="width:100%; font-size:18px;color:#008cc4;"><?php if($lbrrm==0){?><span style="color:#C00">THERE ARE NO ITEMS IN THE LABOUR ROOM LIST</span><?php }?></h1>

<?php ######################################LABOUR ROOM##################################################?>
</div>

<?php	 
        if(isset($_SESSION['gd_msg'])){?>
        	<script type="text/javascript" language="javascript">
			alert('<?=$_SESSION['gd_msg']?>');
			</script>
        <?php
        }		
		unset($_SESSION['gd_msg']); 
		?>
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

