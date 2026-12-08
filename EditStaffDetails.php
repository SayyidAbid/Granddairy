<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$staffid   		= addslashes(trim($_REQUEST['staffid']));
	
	$staffreg_sql	= "SELECT * FROM `gd_staff` WHERE status = '1' AND staff_id = '$staffid'";
	$staffreg_res	=	mysql_query($staffreg_sql);
	$staffreg_row	=	mysql_fetch_assoc($staffreg_res);
	
	$doj = explode('-' , $staffreg_row['joindate']);
switch($doj[1]){case '01':	$dojmon = 'Jan';break;case '02':	$dojmon = 'Feb';break;case '03':	$dojmon = 'Mar';break;case '04':	$dojmon = 'Apr';break;case '05':	$dojmon = 'May';break;case '06':	$dojmon = 'Jun';break;case '07':	$dojmon = 'Jul';break;case '08':	$dojmon = 'Aug';break;case '09':	$dojmon = 'Sep';break;case '10':	$dojmon = 'Oct';break;case '11':	$dojmon = 'Nov';break;case '12':	$dojmon = 'Dec';break;}

$dojd 	= array($doj[2], $dojmon, $doj[0]);
$dojoin = implode(' - ',$dojd);

	?>
<script>
		$(document).ready(function() {			
			$("#staff_form").validationEngine()
		});
		$(function() {
	$( "#jdate" ).datepicker({
		changeMonth: true,
		changeYear: true,
		//yearRange: '-10'

	});
});

	</script>
   <div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="EditStaffDetails">EDIT STAFF DETAILS</div>
<form action="<?=$base_url?>/frm_process/update_staff.php" method="post" class="staff_form" name="staff_form"  id="staff_form" enctype="multipart/form-data">
<table class="staff_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">
<input type="hidden" name="staffid" id="staffid" value="<?=$staffreg_row['staff_id']?>"/>
  <tr class="row2">
    <td><label>EMPLOYEE NAME</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtName" autocomplete="off" id="txtName" class="validate[required]" value="<?=$staffreg_row['name']?>"/></td>
  </tr>
  <tr class="row2">
    <td><label>EMPLOYEE ID</label></td>
    <td width="50">:</td>
    <td><input type="text" name="empid" autocomplete="off" id="empid" class="validate[required]" value="<?=$staffreg_row['emp_id']?>"/></td>
  </tr>
  
  <tr class="row2">
    <td><label>STAFF TYPE</label></td>
    <td width="50">:</td>
    <td>	
		<table><tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" <?php if($staffreg_row['type']=='1'){?> checked="checked" <?php }?> name="radstaff" autocomplete="off" value="1" id="radpur"/>Diary Staff&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td><td><input type="radio" name="radstaff" autocomplete="off" <?php if($staffreg_row['type']=='0'){?> checked="checked" <?php }?> value="0" id="radown"/>Non-Diary Staff&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr></table>    
    </td>
  </tr>
  <tr class="row2">
    <td style="vertical-align:middle"><label>ADDRESS</label></td>
    <td>:</td>
    <td><textarea name="txtAddr" id="txtAddr" style="width:250px; text-align:left" autocomplete="off" rows="4" class="validate[required,length[6,300]] text-input" ><?=$staffreg_row['address']?></textarea></td>
  </tr>
 
  
  <tr class="row2">
    <td><label>PHONE</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtph" autocomplete="off" id="txtph" value="<?=$staffreg_row['phone']?>"/></td>
  </tr>
  <tr class="row2">
    <td><label>DAILY SALARY</label></td>
    <td width="50">:</td>
    <td><input type="text" name="salary" autocomplete="off" id="salary" class="validate[required]" value="<?=$staffreg_row['salary']?>"/></td>
  </tr>
  <tr class="row2">
    <td><label>JOINING DATE</label></td>
    <td width="50">:</td>
    <td><input type="text" name="jdate" autocomplete="off" id="jdate" class="validate[required]" value="<?=$dojoin?>"/></td>
  </tr>
  
  
  
  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="UPDATE STAFF" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</form>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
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
		$msg = "User Name / Password is not currect . Please type right user name / password and try again...";
		$_SESSION['gd_msg'] = $msg;
		header("Location:../index.php");
}?>

