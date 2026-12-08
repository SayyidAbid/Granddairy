<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	
	$constant_sql = "SELECT * FROM gd_constants";
	$constant_res = mysql_query($constant_sql);
	$constant_row = mysql_fetch_assoc($constant_res);
	?>
<div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="Constants">EDIT CONSTATNS</div>
<form action="<?=$base_url?>/frm_process/update_constants.php" method="post" class="MilkRate_form" name="MilkRate_form"  id="MilkRate_form" enctype="multipart/form-data">
<table class="MilkRate_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td><label>CHECK PREGNANCY (after Injection date)</label></td>
    <td>:</td>
    <td><input type="text" name="txtpregdays" autocomplete="off" id="txtpregdays" class="validate[required,custom[onlyNumber]] text-input" style="width:150px;" value="<?=$constant_row['pregnancy_days']?>"/></td>
  </tr>
  <tr class="row2">
    <td><label>HEAT ALERT (after Delivery date)</label></td>
    <td>:</td>
    <td><input type="text" name="txtheatalert" autocomplete="off" id="txtheatalert" class="validate[required,custom[onlyNumber]] text-input" style="width:150px;" value="<?=$constant_row['heatalert_days']?>"/></td>
  </tr>
  <tr class="row2">
    <td><label>CALF HEAT ALERT (after birth date)</label></td>
    <td>:</td>
    <td><input type="text" name="txtcalfheatalert" autocomplete="off" id="txtcalfheatalert" class="validate[required,custom[onlyNumber]] text-input" style="width:150px;" value="<?=$constant_row['calf_heatalert_days']?>"/></td>
  </tr>
  <tr class="row2">
    <td><label>MILK STOPING (after Injection date)</label></td>
    <td>:</td>
    <td><input type="text" name="txtmilkstoping" autocomplete="off" id="txtmilkstoping" class="validate[required,custom[onlyNumber]] text-input" style="width:150px;" value="<?=$constant_row['milkstoping_days']?>"/></td>
  </tr>
  <tr class="row2">
    <td><label>LABOUR ROOM LIST (after Injection date)</label></td>
    <td>:</td>
    <td><input type="text" name="txtlabourroom" autocomplete="off" id="txtlabourroom" class="validate[required,custom[onlyNumber]] text-input" style="width:150px;" value="<?=$constant_row['labour_room_days']?>"/></td>
  </tr>
  <tr class="row2">
    <td><label>TENTATIVE DAYS (after Injection date)</label></td>
    <td>:</td>
    <td><input type="text" name="txttentative" autocomplete="off" id="txttentative" class="validate[required,custom[onlyNumber]] text-input" style="width:150px;" value="<?=$constant_row['tentative_days']?>"/></td>
  </tr>
  <tr class="row2">
    <td><label>FEEDING DAYS (calf)</label></td>
    <td>:</td>
    <td><input type="text" name="txtfeeding" autocomplete="off" id="txtfeeding" class="validate[required,custom[onlyNumber]] text-input" style="width:150px;" value="<?=$constant_row['feeding_days']?>"/></td>
  </tr>
  
  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="UPDATE" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</form>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

</div>
<style>
.ratetable td{
	font-size:18px;
}
</style>
		
<script language="javascript">
$(document).ready(function() {			
	$("#MilkRate_form").validationEngine()
});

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
		$msg = "User Name / Password is not currect . Please type right user name / password and try again...";
		$_SESSION['gd_msg'] = $msg;
		header("Location:../index.php");
}?>

