<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{?>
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
    <style>

	</style>
   <div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="NewStaff">STAFF REGISTRATION</div>
<form action="<?=$base_url?>/frm_process/insert_staff.php" method="post" class="staff_form" name="staff_form"  id="staff_form" enctype="multipart/form-data">
<table class="staff_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td><label>EMPLOYEE NAME</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtName" autocomplete="off" id="txtName" class="validate[required]" value=""/></td>
  </tr>
  <tr class="row2">
    <td><label>EMPLOYEE ID</label></td>
    <td width="50">:</td>
    <td><input type="text" name="empid" autocomplete="off" id="empid" class="validate[required]" value=""/></td>
  </tr>
  
  <tr class="row2">
    <td><label>STAFF TYPE</label></td>
    <td width="50">:</td>
    <td>	
		<table><tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" checked="checked" name="radstaff" autocomplete="off" value="1" id="radpur"/>Diary Staff&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td><td><input type="radio" name="radstaff" autocomplete="off" value="0" id="radown"/>Non-Diary Staff&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr></table>    
    </td>
  </tr>
  
  <tr class="row2">
    <td style="vertical-align:middle"><label>ADDRESS</label></td>
    <td>:</td>
    <td><textarea name="txtAddr" id="txtAddr" style="width:250px; text-align:left" autocomplete="off" rows="4" class="validate[required,length[6,300]] text-input" ></textarea></td>
  </tr>
 
  
  <tr class="row2">
    <td><label>PHONE</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtph" autocomplete="off" id="txtph"value=""/></td>
  </tr>
  <tr class="row2">
    <td><label>DAILY SALARY</label></td>
    <td width="50">:</td>
    <td><input type="text" name="salary" autocomplete="off" id="salary" class="validate[required]" value=""/></td>
  </tr>
  <tr class="row2">
    <td><label>JOINING DATE</label></td>
    <td width="50">:</td>
    <td><input type="text" name="jdate" autocomplete="off" id="jdate" class="validate[required]" value="<?=date("d - M - Y")?>"/></td>
  </tr>
  
  
  
  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SAVE STAFF" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</form>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

</div>

<?php
}
else{
		$msg = "User Name / Password is not currect . Please type right user name / password and try again...";
		$_SESSION['gd_msg'] = $msg;
		header("Location:../index.php");
}?>