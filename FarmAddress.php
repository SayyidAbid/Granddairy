<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	
	$adr_sql = "SELECT * FROM gd_farmadress";
	$adr_res = mysql_query($adr_sql);
	$adr_row = mysql_fetch_assoc($adr_res);
	?>
<div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="FarmAddress">EDIT FARM ADDRESS</div>
<form action="<?=$base_url?>/frm_process/update_address.php" method="post" class="FarmAddress_form" name="FarmAddress_form"  id="FarmAddress_form" enctype="multipart/form-data">
<table class="FarmAddress_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td><label>FARM NAME</label></td>
    <td>:</td>
    <td><input type="text" name="farmname" autocomplete="off" id="farmname" style="width:350px;" value="<?=$adr_row['farmname']?>"/></td>
  </tr>
  <tr class="row2">
    <td><label>Address (first line)</label></td>
    <td>:</td>
    <td><input type="text" name="adr1" autocomplete="off" id="adr1" style="width:350px;" value="<?=$adr_row['adr1']?>"/></td>
  </tr>
  <tr class="row2">
    <td><label>Address (second line)</label></td>
    <td>:</td>
    <td><input type="text" name="adr2" autocomplete="off" id="adr2" style="width:350px;" value="<?=$adr_row['adr2']?>"/></td>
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
.FarmAddress_table td{
	font-size:14px;
}
</style>
		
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

