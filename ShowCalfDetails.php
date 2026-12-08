    <!-- Simple tip begins -->
    <link rel="stylesheet" type="text/css" href="<?=$base_url?>/css/jquery_simpletip.css" />
    <!--[if lt IE 7]>
    <style type="text/css">
        .pngfix { behavior: url(<?=$base_url?>/pngfix/iepngfix.htc);}
        .tooltip{width:200px;};
    </style>
    <![endif]-->
    <script type="text/javascript" src="<?=$base_url?>/js/jquery.simpletip-1.3.1.pack.js"></script>
    <script type="text/javascript" src="<?=$base_url?>/js/scriptcalf.js"></script>
    <!-- Simple tip ends -->

<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
$i = 0;

	//$cow_sql	= "SELECT DISTINCT cowid FROM `gd_milkproduction` WHERE 1 ORDER BY cowid";
	$cow_sql	= "SELECT DISTINCT cattle_id FROM `gd_cattle` WHERE 1 AND status = '1' ORDER BY gender ASC , dob ASC";

	$cow_res	= mysql_query($cow_sql);?>
    
<div align="center">

<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="ShowCalfDetails">CALVES DETAILS</div>

<div align="center" style="width:100%;"><hr /></div>
<div align="center" style="width:100%; font-size:14px; font-weight:bold;color:#008cc4;">LIST OF CALVES</div>
<div align="center" style="width:100%;"><hr /></div>

<table class="cow_table" align="center" width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr class="row11">
    <th><label>Sl No:</label></th><th><label>CALF NUMBER</label></th><th><label>COW NUM(Mother)</label></th><th><label>DATE OF BIRTH</label></th><th><label>NEW BORN WEIGHT(gm)</label></th><th><label>LAST WEIGHT(gm)</label></th><th><label>GENDER</label></th><th colspan="2">ACTIONS</th>
  </tr>
<?php
$class_row 	= 'row11';
	while($cow_row = mysql_fetch_assoc($cow_res)){
		$i+=1;
		$cattle_id 		= $cow_row['cattle_id'];
		
		$cowreg_sql	= "SELECT * FROM `gd_cattle` WHERE status = '1' AND cattle_id = '$cattle_id'";
		$cowreg_res	=	mysql_query($cowreg_sql);
		$cowreg_row	=	mysql_fetch_assoc($cowreg_res);

		$cowid 		= $cowreg_row['mother_id'];

		$cowreg_sql1	= "SELECT cow_num FROM `gd_cowreg` WHERE cowid = '$cowid'";
		$cowreg_res1	=	mysql_query($cowreg_sql1);
		$cowreg_row1	=	mysql_fetch_assoc($cowreg_res1);
		
				if($class_row == 'row11'){
					$class_row 	= 'row22';
				}
				else if($class_row == 'row22'){
					$class_row 	= 'row11';
				}

		$calfbirthwt_sql	= "SELECT * FROM `gd_calf_wt` WHERE dow = '$cowreg_row[dob]' AND status = '1' AND calf_id = '$cattle_id'";
		$calfbirthwt_res	=	mysql_query($calfbirthwt_sql);
		
		if(mysql_num_rows($calfbirthwt_res)>0){
			$calfbirthwt_row	= mysql_fetch_assoc($calfbirthwt_res);
			$newbornwt 			= $calfbirthwt_row['weight'];
		}
		else{
			$newbornwt = '-';	
		}

		$calflastwt_sql	= "SELECT * FROM `gd_calf_wt` WHERE status = '1' AND calf_id = '$cattle_id' ORDER BY dow DESC LIMIT 1";
		$calflastwt_res	=	mysql_query($calflastwt_sql);
		
		if(mysql_num_rows($calflastwt_res)>0){
			$calflastwt_row	= mysql_fetch_assoc($calflastwt_res);
			$lastwt 			= $calflastwt_row['weight'];
		}
		else{
			$lastwt = '-';	
		}

$dop = explode('-' , $cowreg_row['dob']);
switch($dop[1]){case '01':	$dopmon = 'Jan';break;case '02':	$dopmon = 'Feb';break;case '03':	$dopmon = 'Mar';break;case '04':	$dopmon = 'Apr';break;case '05':	$dopmon = 'May';break;case '06':	$dopmon = 'Jun';break;case '07':	$dopmon = 'Jul';break;case '08':	$dopmon = 'Aug';break;case '09':	$dopmon = 'Sep';break;case '10':	$dopmon = 'Oct';break;case '11':	$dopmon = 'Nov';break;case '12':	$dopmon = 'Dec';break;}

$dopd 	= array($dop[2], $dopmon, $dop[0]);
$dobirth = implode(' - ',$dopd);

?>
  <tr valign="middle" align="center" class="<?=$class_row?>" style="line-height:40px">
    <td><label><?=$i?></label></td><td><label><?=$cowreg_row['cattle_num']?></label></td><td><label><?=$cowreg_row1['cow_num']?></label></td><td><label><?=$dobirth?></label></td><td><label><?=$newbornwt?></label></td><td><label><?=$lastwt?></label></td><td><label><?php if($cowreg_row['gender']==0){ echo "FEMALE";} else if($cowreg_row['gender']==1){ echo "Male";}?></label></td><td><span class="product"><img src="images/wt.png" width="20px" alt="<?=htmlspecialchars($cattle_id)?>" class="pngfix" /></span><a href="EditCalfDetails&calfid=<?=$cattle_id?>#EditCalfDetails"><img src="images/b_edit.png" alt="Edit Calf Details" title="Edit Calf Details" /></a>&nbsp;&nbsp;&nbsp;&nbsp;<a href="<?=$base_url?>/frm_process/delete_calf.php?cattle_id=<?=$cattle_id?>" onclick="return confirm_del();"><img src="images/b_drop.png" alt="Delete Calf Details" title="Delete Calf Details" /></a></td>
  </tr>
<?php	}

?>
</table>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

</div>		
<script language="javascript">
function confirm_del()
{
	if(confirm("Are you sure ?"))
	{ return true;}
  	else
	{ return false;}
}
</script>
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
<?php }
////////////////////////////////////////////////
?>