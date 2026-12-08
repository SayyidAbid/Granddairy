<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
$i = 0;

	//$cow_sql	= "SELECT DISTINCT cowid FROM `gd_milkproduction` WHERE 1 ORDER BY cowid";
	$staff_sql	= "SELECT DISTINCT staff_id FROM `gd_staff` WHERE 1 AND status = '1' ORDER BY type DESC";

	$staff_res	= mysql_query($staff_sql);?>
    
<div align="center">

<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="ShowStaffDetails">STAFF DETAILS</div>

<div align="center" style="width:100%;"><hr /></div>
<div align="center" style="width:100%; font-size:14px; font-weight:bold;color:#008cc4;">LIST OF STAFFS</div>
<div align="center" style="width:100%;"><hr /></div>

<table class="cow_table" align="center" width="100%" border="0" cellpadding="5" cellspacing="0">

  <tr class="row11">
    <th><label>Sl No:</label></th><th><label>NAME</label></th><th><label>EMPLOYEE ID</label></th><th><label>EMPLOYEE TYPE</label></th><th><label>ADDRESS</label></th><th><label>PHONE</label></th><th><label>DAILY SALARY</label></th><th><label>JOINING DATE</label></th><th>ACTIONS</th>
  </tr>
<?php
$class_row 	= 'row11';
	while($staff_row = mysql_fetch_assoc($staff_res)){
		$i+=1;
		$staffid 		= $staff_row['staff_id'];
		
		$staffreg_sql	= "SELECT * FROM `gd_staff` WHERE status = '1' AND staff_id = '$staffid'";
		$staffreg_res	=	mysql_query($staffreg_sql);
		$staffreg_row	=	mysql_fetch_assoc($staffreg_res);
				if($class_row == 'row11'){
					$class_row 	= 'row22';
				}
				else if($class_row == 'row22'){
					$class_row 	= 'row11';
				}



$doj = explode('-' , $staffreg_row['joindate']);
switch($doj[1]){case '01':	$dojmon = 'Jan';break;case '02':	$dojmon = 'Feb';break;case '03':	$dojmon = 'Mar';break;case '04':	$dojmon = 'Apr';break;case '05':	$dojmon = 'May';break;case '06':	$dojmon = 'Jun';break;case '07':	$dojmon = 'Jul';break;case '08':	$dojmon = 'Aug';break;case '09':	$dojmon = 'Sep';break;case '10':	$dojmon = 'Oct';break;case '11':	$dojmon = 'Nov';break;case '12':	$dojmon = 'Dec';break;}

$dojd 	= array($doj[2], $dojmon, $doj[0]);
$dojoin = implode(' - ',$dojd);

?>
  <tr style="line-height:15px" valign="middle" align="center" class="<?=$class_row?>">
  	<td colspan="9">&nbsp;</td>
  </tr>
  <tr valign="middle" align="center" class="<?=$class_row?>">
    <td><label><?=$i?></label></td><td><label><?=$staffreg_row['name']?></label></td><td align="left"><label><?=$staffreg_row['emp_id']?></label></td><td><label><?php if($staffreg_row['type']=='1'){ echo 'DIARY STAFF';}else if($staffreg_row['type']=='0'){ echo 'NON-DIARY STAFF';}?></label></td><td><label><?=$staffreg_row['address']?></label></td><td><label><?=$staffreg_row['phone']?></label></td><td><label><?=$staffreg_row['salary']?></label></td><td><label><?=$dojoin?></label></td><td><a href="EditStaffDetails&staffid=<?=$staffid?>#EditStaffDetails"><img src="images/b_edit.png" alt="Edit Staff Details" title="Edit Staff Details" /></a>&nbsp;&nbsp;&nbsp;<a href="<?=$base_url?>/frm_process/delete_staff.php?staffid=<?=$staffid?>" onclick="return confirm_del();"><img src="images/b_drop.png" alt="Delete Staff Details" title="Delete Staff Details" /></a></td>
  </tr>
  <tr style="line-height:15px" valign="middle" align="center" class="<?=$class_row?>">
  	<td colspan="9">&nbsp;</td>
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