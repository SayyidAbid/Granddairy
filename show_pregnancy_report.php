<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$constant_sql = "SELECT tentative_days FROM gd_constants";
	$constant_res = mysql_query($constant_sql);
	$constant_row = mysql_fetch_assoc($constant_res);
$i = 0;
$tentativedays = $constant_row['tentative_days'];

	//$cow_sql	= "SELECT DISTINCT cowid FROM `gd_milkproduction` WHERE 1 ORDER BY cowid";
	$pregnant_sql	= "SELECT * FROM gd_pregnant  WHERE status = '1' OR status = '2' ORDER BY inj_date ASC ";
	$pregnant_res	=	mysql_query($pregnant_sql);
	?>
<div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="show_pregnancy_report">PREGNANT COW DETAILS</div>
<table class="cow_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <th><label>Sl No:</label></th><th><label>COW NUMBER</label></th><th><label>INJECTION DATE</label></th><th><label>TENTATIVE DATE</label></th>
  </tr>
<?php
	while($pregnant_row = mysql_fetch_assoc($pregnant_res)){
		$i+=1;
		$cowid 		= $pregnant_row['cowid'];
		
		$cownum_sql = "SELECT cow_num FROM `gd_cowreg` WHERE `cowid` = '$cowid'";
		$cownum_res	= mysql_query($cownum_sql);
		$cownum_row	= mysql_fetch_assoc($cownum_res);
		
		$cownumber	= $cownum_row['cow_num'];
		
		$inj_date 	= $pregnant_row['inj_date'];
		$Inj 		= explode('-' , $inj_date);
		switch($Inj[1]){case '01':	$Injmon = 'Jan';break;case '02':	$Injmon = 'Feb';break;case '03':	$Injmon = 'Mar';break;case '04':	$Injmon = 'Apr';break;case '05':	$Injmon = 'May';break;case '06':	$Injmon = 'Jun';break;case '07':	$Injmon = 'Jul';break;case '08':	$Injmon = 'Aug';break;case '09':	$Injmon = 'Sep';break;case '10':	$Injmon = 'Oct';break;case '11':	$Injmon = 'Nov';break;case '12':	$Injmon = 'Dec';break;}

		$Injd 		= array($Inj[2], $Injmon, $Inj[0]);	
		$injDate 	= implode(' - ',$Injd);
		
		

		$tentative_date =  date('Y-m-d', strtotime($inj_date. ' + '.$tentativedays.' days'));
		$Tentative 					= explode('-' , $tentative_date);
		switch($Tentative[1]){case '01':	$Tentativemon = 'Jan';break;case '02':	$Tentativemon = 'Feb';break;case '03':	$Tentativemon = 'Mar';break;case '04':	$Tentativemon = 'Apr';break;case '05':	$Tentativemon = 'May';break;case '06':	$Tentativemon = 'Jun';break;case '07':	$Tentativemon = 'Jul';break;case '08':	$Tentativemon = 'Aug';break;case '09':	$Tentativemon = 'Sep';break;case '10':	$Tentativemon = 'Oct';break;case '11':	$Tentativemon = 'Nov';break;case '12':	$Tentativemon = 'Dec';break;}

		$Tentatived 		= array($Tentative[2], $Tentativemon, $Tentative[0]);	
		$TentativeDate 	= implode(' - ',$Tentatived);
		
		
		
		$date_before_15days	= date('Y-m-d', strtotime($tentative_date. ' - 15 days'));
		$date_before_30days	= date('Y-m-d', strtotime($tentative_date. ' - 30 days'));
		
		if(date('Y-m-d')>$date_before_15days)
		{?>
        
			<style>
			.fonts_15days td label{
				color:#F00;
			}
			</style>
		<?php
			//echo "<tr><td><h1>" . "Tentative date before 15 days" . "</h1></td></tr>";
		}
		else if(date('Y-m-d')>=$date_before_30days && date('Y-m-d')<=$date_before_15days)
		{?>
        
			<style>
			.font_30days td label{
				color:#F60;
			}
			</style>
		<?php
		
			//echo "<tr><td><h1>" . "Tentative date before 30 days" . "</h1></td></tr>";
		}?>
  <tr align="center" <?php if(date('Y-m-d') > $date_before_15days){?> class="fonts_15days" <?php } else if(date('Y-m-d') >= $date_before_30days && date('Y-m-d') <= $date_before_15days){?> class="font_30days" <?php }?> >
    <td><label><?=$i?></label></td><td><label><?=$cownumber?></label></td><td><label><?=$injDate?></label></td><td><label><?=$TentativeDate?></label></td>
  </tr>
<?php	}

?>
</table>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
<a href="PDF_Pregnancy_report"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>
</div>		

<style>
tr{
	line-height:40px;
}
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

