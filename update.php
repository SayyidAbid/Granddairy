<?php
require_once("includes/config.php");

$days_for_delivery = 300;
?>
<div id="labourroom">
<?php ######################################LABOUR ROOM##################################################?>
<table class="Alerts_table" border="5" style="text-align:center;border:1px groove #b3b3b3" cellpadding="5" cellspacing="5" width="100%">
<h1 align="center" style="width:100%;font-size:18px;color:#008cc4;">LABOUR ROOM ALERT</h1>

<?php
$lbrrm = 0;
$preg_sql 		= "SELECT * FROM gd_pregnant ORDER BY inj_date";
$preg_result 	= mysql_query($preg_sql);

while($preg_row = mysql_fetch_assoc($preg_result)){
	$inj_date = $preg_row['inj_date'];
list($months, $dayss) = diff_date($inj_date, $current_date);
 $cowid = $preg_row['cowid'];
	$hcow_sql	= "SELECT cow_num FROM gd_cowreg WHERE cowid = '$cowid'";
	$hcow_res	= mysql_query($hcow_sql);
	$hcow_row	= mysql_fetch_assoc($hcow_res);
	
	$days 		= (strtotime($current_date) - strtotime(date($inj_date))) / (60 * 60 * 24);

	if($days>=$days_for_delivery && mysql_num_rows($hcow_res)>0){
		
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
  </td>
  </tr>
  <tr>
  <td colspan="5">
  <?php 
echo $pregnant_sql	= "UPDATE gd_pregnant SET status = '3' WHERE cowid = '$cowid'";
	$pregnant_res	=	mysql_query($pregnant_sql);
echo "</td>";
	}
  }?>
  <?php if($lbrrm!=0){?>
  <thead>
  <tr class="row2">
    <th><label>Sl. No</label></th><th><label>Cow Number</label></th><th><label>Last Injection Date</label></th><th><label>Days Before</label></th>
  </tr>
</thead>
<?php
  }?>
</table>
<h1 align="center" style="width:100%; font-size:18px;color:#008cc4;"><?php if($lbrrm==0){?><span style="color:#C00">THERE ARE NO ITEMS IN THE MILK STOPPING LIST</span><?php }?></h1>

<?php ######################################LABOUR ROOM##################################################?>
</div>