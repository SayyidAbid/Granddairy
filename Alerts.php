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
#pregwarng, #heatalert, #heatalertcattle, #milkstopping, #pregfailed, #labourroom { display: none; } 
</style>
  <script type='text/javascript' charset='utf-8'>
function Toggle(thediv) {
document.getElementById("pregwarng").style.display = "none";
document.getElementById("heatalert").style.display = "none";
document.getElementById("heatalertcattle").style.display = "none";
document.getElementById("milkstopping").style.display = "none";
document.getElementById("pregfailed").style.display = "none";
document.getElementById("labourroom").style.display = "none";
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
###########################################################################################################
$alertnum = 0;
$heat_sql 		= "SELECT * FROM gd_delivery WHERE status = '1'";
$heat_result 	= mysql_query($heat_sql);

while($heat_row = mysql_fetch_assoc($heat_result)){
	$delivery_date = $heat_row['deliv_date'];
list($months, $dayss) = diff_date($delivery_date, $current_date);
//echo $months;echo "<br>";
$cowid = $heat_row['cowid'];
	$hcow_sql	= "SELECT cow_num FROM gd_cowreg WHERE cowid = '$cowid' AND status = '1'";
	$hcow_res	= mysql_query($hcow_sql);
	$hcow_row	= mysql_fetch_assoc($hcow_res);
	
	$days 		= (strtotime($current_date) - strtotime(date($delivery_date))) / (60 * 60 * 24);

	if($days>=$check_heatalert_days && mysql_num_rows($hcow_res)>0){
		
		$alertnum++;
	}
}
################################################################################################################
$catlenum = 0;
$catlheat_sql 		= "SELECT * FROM gd_cattle WHERE status = '1'";
$catlheat_result 	= mysql_query($catlheat_sql);

while($catlheat_row = mysql_fetch_assoc($catlheat_result)){
	$birth_date = $catlheat_row['dob'];
list($months, $dayss) = diff_date($birth_date, $current_date);
$cattle_id = $catlheat_row['cattle_id'];
$mthrcow_id = $catlheat_row['mother_id'];
//echo $months;echo "<br>";
	$cattle_sql	= "SELECT cattle_num, mother_id FROM gd_cattle WHERE cattle_id = '$cattle_id' AND status = '1'";
	$cattle_res	= mysql_query($cattle_sql);
	$cattle_row	= mysql_fetch_assoc($cattle_res);
	
	$days 		= (strtotime($current_date) - strtotime(date($birth_date))) / (60 * 60 * 24);

	if($days>=$check_cattle_heatalert_days && mysql_num_rows($cattle_res)>0){
				$catlenum++;
	}
}
#############################################################################################################
$milkstop = 0;
$preg_sql 		= "SELECT * FROM gd_pregnant WHERE status = '1' ORDER BY inj_date";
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
$lbrrm = 0;
$preg_sql1 		= "SELECT * FROM gd_pregnant WHERE status = '2' ORDER BY inj_date";
$preg_result1 	= mysql_query($preg_sql1);
$class_row1 	= 'row66';

while($preg_row1 = mysql_fetch_assoc($preg_result1)){
	$inj_date1 = $preg_row1['inj_date'];
list($months, $dayss) = diff_date($inj_date1, $current_date);
//echo $months;echo "<br>";
$cowid = $preg_row1['cowid'];
	$hcow_sql1	= "SELECT cow_num FROM gd_cowreg WHERE cowid = '$cowid' AND status = '1'";
	$hcow_res1	= mysql_query($hcow_sql1);
	$hcow_row1	= mysql_fetch_assoc($hcow_res1);
	
	$days 		= (strtotime($current_date) - strtotime(date($inj_date1))) / (60 * 60 * 24);

	if($days>=$check_labour_room_days && mysql_num_rows($hcow_res1)>0){
		
		$lbrrm++;
	}
}
?>   <span class="alert_info">ALERTS</span>
        <table>
        	<tr>
        		<td><span class="alert_error" style="width:300px; height:53px;text-align:center" onClick="Toggle('pregwarng');">PREGNANCY <br /><span style="color:#09F"> <?php if($preg_cows!=0){echo ' ( ' . $preg_cows; ?> Nos ) <?php }?></span></span></td>
        		<td><span class="alert_warning" style="width:300px; height:53px;text-align:center" onClick="Toggle('heatalert');">HEAT ALERTS <br /><span style="color:#09F"> <?php if($alertnum!=0){echo ' ( ' . $alertnum; ?> Nos )<?php }?></span></span></td>
        		<td><span class="alert_success" style="width:300px;; height:53px;text-align:center" onClick="Toggle('heatalertcattle');">HEAT ALERTS <br />(Calf)  <span style="color:#09F"> <?php if($catlenum!=0){echo ' ( ' . $catlenum; ?> Nos )<?php }?></span></span></td>
        	</tr>
        	<tr>
        		<td><span class="alert_warning" style="width:300px; height:53px;text-align:center" onClick="Toggle('milkstopping');">MILK STOPPING <br />  <span style="color:#09F"> <?php if($milkstop!=0){echo ' ( ' . $milkstop; ?> Nos )<?php }?></span></span></td>
        		<td><span class="alert_success" style="width:300px; height:53px;text-align:center" onClick="Toggle('pregfailed');">PREGNANCY FAILED LIST <br /><span style="color:#09F"> <?php if($prfldnum!=0){echo ' ( ' . $prfldnum; ?> Nos ) <?php }?></span></span></td>
        		<td><span class="alert_error" style="width:300px; height:53px;text-align:center" onClick="Toggle('labourroom');">LABOUR ROOM LIST <br /><span style="color:#09F"> <?php if($lbrrm!=0){echo ' ( ' . $lbrrm; ?> Nos ) <?php }?></span></span></td>
        	</tr>
     	</table>

</div>
<br /><br />
<div id="pregwarng">
<?php #################################PREGNANCY ALERTS##################################################?>
<h1 align="center" style="width:100%; font-size:18px;color:#008cc4;">PREGNANCY WARNING</h1>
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
    
    
    <td width="50px"> 
    <!--#############################################################################################################-->
    <div class='popbox'>
    <a class='open' href='#'>
      <img src='images/icn_alert_success.png' style='width:14px;'>
    </a>

    <div class='collapse'>
      <div class='box'>
        <div class='arrow'></div>
        <div class='arrow-border'></div>

          <p><small>If the cow is Pregnant, Please click 'Yes'. Otherwise click 'No' !</small></p>
          <a href="<?=$base_url?>/frm_process/update_Injection.php?cowid=<?=$cow_row['cowid']?>" class="close"><input type="button" name="btn" value="Yes"></a> <a href="<?=$base_url?>/frm_process/preg_failed.php?cowid=<?=$cow_row['cowid']?>" class="close"><input type="button" name="btn" value="No"></a>

      </div>
    </div>
  </div>
      <!--#############################################################################################################-->
  </td>
  </tr>
  <?php 
	}
  }?>
  <?php if($preg_cows!=0){?>
 <thead>
  <tr class="row2">
    <th><label>Sl. No</label></th><th><label>Cow Number</label></th><th><label>Last Injection Date</label></th><th><label>Days Before</label></th><th><label>action</label></th>
  </tr>
</thead>
<?php
  }?>
</table>
  <h1 align="center" style="width:100%; font-size:18px;color:#008cc4;"><?php if($preg_cows==0){?><span style="color:#C00">THERE ARE NO ITEMS IN THE PREGNANCY WARNING LIST </span><?php }?></h1>

<?php #################################PREGNANCY ALERTS##################################################?>
</div>

<div id="heatalert">
<?php ######################################HEAT ALERTS##################################################?>
<table class="Alerts_table" border="5" style="text-align:center;border:1px groove #b3b3b3" cellpadding="5" cellspacing="5" width="100%">
<h1 align="center" style="width:100%;font-size:18px;color:#008cc4;">HEAT ALERTS</h1>

<?php
$alertnum = 0;
$heat_sql 		= "SELECT * FROM gd_delivery WHERE status = '1' ORDER BY deliv_date";
$heat_result 	= mysql_query($heat_sql);
$class_row 	= 'row66';

while($heat_row = mysql_fetch_assoc($heat_result)){
	$delivery_date = $heat_row['deliv_date'];
list($months, $dayss) = diff_date($delivery_date, $current_date);
//echo $months;echo "<br>";
$cowid = $heat_row['cowid'];
	$hcow_sql	= "SELECT cow_num FROM gd_cowreg WHERE cowid = '$cowid' AND status = '1'";
	$hcow_res	= mysql_query($hcow_sql);
	$hcow_row	= mysql_fetch_assoc($hcow_res);
	
	$days 		= (strtotime($current_date) - strtotime(date($delivery_date))) / (60 * 60 * 24);

	if($days>=$check_heatalert_days && mysql_num_rows($hcow_res)>0){
		
		$alertnum++;
		
				if($class_row == 'row55'){
					$class_row 	= 'row66';
				}
				else if($class_row == 'row66'){
					$class_row 	= 'row55';
				}
	$deliv = explode('-' , $delivery_date);
global $delivmon;
switch($deliv[1]){case '01':	$delivmon = 'Jan';break;case '02':	$delivmon = 'Feb';break;case '03':	$delivmon = 'Mar';break;case '04':	$delivmon = 'Apr';break;case '05':	$delivmon = 'May';break;case '06':	$delivmon = 'Jun';break;case '07':	$delivmon = 'Jul';break;case '08':	$delivmon = 'Aug';break;case '09':	$delivmon = 'Sep';break;case '10':	$delivmon = 'Oct';break;case '11':	$delivmon = 'Nov';break;case '12':	$delivmon = 'Dec';break;}

	$delivd 	= array($deliv[2], $delivmon, $deliv[0]);
	$delivdate = implode(' - ',$delivd);

?>
  <tr class="<?=$class_row?>" style="font-weight:bold">
    <td><?=$alertnum?></td><td><?=$hcow_row['cow_num']?></td><td><?=$delivdate?></td><td><?php echo $days; echo ' days '?></td><td width="50px"> 
    <!--#############################################################################################################-->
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
  <?php if($alertnum!=0){?>
 <thead>
  <tr class="row2">
    <th><label>Sl. No</label></th><th><label>Cow Number</label></th><th><label>Last Delivery Date</label></th><th><label>Days Before</label></th><th><label>action</label></th>
  </tr>
</thead>
<?php
  }?>
</table>
<h1 align="center" style="width:100%; font-size:18px;color:#008cc4;"><?php if($alertnum==0){?><span style="color:#C00">THERE ARE NO ITEMS IN THE HEAT ALERT LIST OF COW </span><?php }?></h1>
<?php ######################################HEAT ALERTS##################################################?>
</div>
<div id="heatalertcattle">
<?php ######################################CATTLE HEAT ALERTS##################################################?>
<table class="Alerts_table" border="5" style="text-align:center;border:1px groove #b3b3b3" cellpadding="5" cellspacing="5" width="100%">
<h1 align="center" style="width:100%;font-size:18px;color:#008cc4;">HEAT ALERTS OF CALF</h1>
<?php
$catlenum = 0;
$catlheat_sql 		= "SELECT * FROM gd_cattle WHERE status = '1' ORDER BY dob";
$catlheat_result 	= mysql_query($catlheat_sql);
$class_row 	= 'row22';

while($catlheat_row = mysql_fetch_assoc($catlheat_result)){
	$birth_date = $catlheat_row['dob'];
list($months, $dayss) = diff_date($birth_date, $current_date);
$cattle_id = $catlheat_row['cattle_id'];
$mthrcow_id = $catlheat_row['mother_id'];
//echo $months;echo "<br>";
	$cattle_sql	= "SELECT cattle_num, mother_id FROM gd_cattle WHERE cattle_id = '$cattle_id' AND status = '1'";
	$cattle_res	= mysql_query($cattle_sql);
	$cattle_row	= mysql_fetch_assoc($cattle_res);
	
	$mthrcow_sql	= "SELECT cow_num FROM gd_cowreg WHERE cowid = '$cattle_row[mother_id]' AND status = '1'";
	$mthrcow_res	= mysql_query($mthrcow_sql);
	$mthrcow_row	= mysql_fetch_assoc($mthrcow_res);
	
	$days 		= (strtotime($current_date) - strtotime(date($birth_date))) / (60 * 60 * 24);

	if($days>=$check_cattle_heatalert_days && mysql_num_rows($cattle_res)>0){
				$catlenum++;
		
				if($class_row == 'row11'){
					$class_row 	= 'row22';
				}
				else if($class_row == 'row22'){
					$class_row 	= 'row11';
				}
	$birt = explode('-' , $birth_date);
switch($birt[1]){case '01':	$birtmon = 'Jan';break;case '02':	$birtmon = 'Feb';break;case '03':	$birtmon = 'Mar';break;case '04':	$birtmon = 'Apr';break;case '05':	$birtmon = 'May';break;case '06':	$birtmon = 'Jun';break;case '07':	$birtmon = 'Jul';break;case '08':	$birtmon = 'Aug';break;case '09':	$birtmon = 'Sep';break;case '10':	$birtmon = 'Oct';break;case '11':	$birtmon = 'Nov';break;case '12':	$birtmon = 'Dec';break;}

	$birtd 	= array($birt[2], $birtmon, $birt[0]);
	$birtdate = implode(' - ',$birtd);
?>
  <tr class="<?=$class_row?>" style="font-weight:bold">
    <td><?=$catlenum?></td><td><?=$cattle_row['cattle_num']?></td><td><?=$mthrcow_row['cow_num']?></td><td><?=$birtdate?></td><td><?php echo $days; echo ' days '?></td><td width="50px"> 
    <!--#############################################################################################################-->
    <div class='popbox'>
    <a class='open' href='#'>
      <img src='images/icn_alert_success.png' style='width:14px;'>
    </a>

    <div class='collapse'>
      <div class='box'>
        <div class='arrow'></div>
        <div class='arrow-border'></div>

          <p><small>If the Calf is Heat ,Please Click 'Yes' !</small></p>
          <a href="<?=$base_url?>/Meture&cattle_id=<?=$cattle_id?>&#Meture" class="close"><input type="button" name="btn" value="Yes"></a> <a href="javascript:void(0)" class="close"><input type="button" name="btn" value="No"></a>

      </div>
    </div>
  </div>
      <!--#############################################################################################################-->
  </td>
  </tr>
  <?php 
	}
  }?>
  <?php if($catlenum!=0){?>
 <thead>
  <tr class="row2">
    <th><label>Sl. No</label></th><th><label>Calf Number</label></th><th><label>Cow Number (Mother)</label></th><th><label>Birth Date</label></th><th><label>Days Before</label></th><th><label>action</label></th>
  </tr>
  
</thead>
<?php
  }?>
</table>
<h1 align="center" style="width:100%; font-size:18px;color:#008cc4;"><?php if($catlenum==0){?><span style="color:#C00">THERE ARE NO ITEMS IN THE HEAT ALERT LIST OF CALF </span><?php }?></h1>
<?php ######################################CATTLE HEAT ALERTS##################################################?>
</div>
<div id="milkstopping">
<?php ######################################MILK STOPPING ALERTS##################################################?>
<table class="Alerts_table" border="5" style="text-align:center;border:1px groove #b3b3b3" cellpadding="5" cellspacing="5" width="100%">
<h1 align="center" style="width:100%;font-size:18px;color:#008cc4;">MILK STOPPING ALERTS</h1>

<?php
$milkstop = 0;
$preg_sql 		= "SELECT * FROM gd_pregnant WHERE status = '1' ORDER BY inj_date";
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
		
				if($class_row == 'row55'){
					$class_row 	= 'row66';
				}
				else if($class_row == 'row66'){
					$class_row 	= 'row55';
				}
	$inje = explode('-' , $inj_date);
switch($inje[1]){case '01':	$injemon = 'Jan';break;case '02':	$injemon = 'Feb';break;case '03':	$injemon = 'Mar';break;case '04':	$injemon = 'Apr';break;case '05':	$injemon = 'May';break;case '06':	$injemon = 'Jun';break;case '07':	$injemon = 'Jul';break;case '08':	$injemon = 'Aug';break;case '09':	$injemon = 'Sep';break;case '10':	$injemon = 'Oct';break;case '11':	$injemon = 'Nov';break;case '12':	$injemon = 'Dec';break;}

	$injed 	= array($inje[2], $injemon, $inje[0]);
	$injedate = implode(' - ',$injed);

?>
  <tr class="<?=$class_row?>" style="font-weight:bold">
    <td><?=$milkstop?></td><td><?=$hcow_row['cow_num']?></td><td><?=$injedate?></td><td><?php echo $days; echo ' days '?></td><td width="50px"> 
    <!--#############################################################################################################-->
    <div class='popbox'>
    <a class='open' href='#'>
      <img src='images/icn_alert_success.png' style='width:14px;'>
    </a>

    <div class='collapse'>
      <div class='box'>
        <div class='arrow'></div>
        <div class='arrow-border'></div>

          <p><small>If Stopping milk of the cow , Please Click 'Yes' !</small></p>
          <a href="<?=$base_url?>/frm_process/update_pregnant.php?cowid=<?=$cowid?>" class="close"><input type="button" name="btn" value="Yes"></a> <a href="javascript:void(0)" class="close"><input type="button" name="btn" value="No"></a>

      </div>
    </div>
  </div>
      <!--#############################################################################################################-->
  </td>
  </tr>
  <?php 
	}
  }?>
  <?php if($milkstop!=0){?>
  <thead>
  <tr class="row2">
    <th><label>Sl. No</label></th><th><label>Cow Number</label></th><th><label>Last Injection Date</label></th><th><label>Days Before</label></th><th><label>action</label></th>
  </tr>
</thead>
<?php
  }?>
</table>
<h1 align="center" style="width:100%; font-size:18px;color:#008cc4;"><?php if($milkstop==0){?><span style="color:#C00">THERE ARE NO ITEMS IN THE MILK STOPPING LIST</span><?php }?></h1>

<?php ######################################MILK STOPPING ALERTS##################################################?>
</div>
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

<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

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

