<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$rateid   = addslashes(trim($_REQUEST['rateid']));
	
	$rate_sql	= "SELECT * FROM `gd_milkrate` WHERE status = '1' AND rateid = '$rateid'";
	$rate_res	=	mysql_query($rate_sql);
	$rate_row	=	mysql_fetch_assoc($rate_res);
	
	?>
<script>
		$(document).ready(function() {			
			$("#MilkRate_form").validationEngine()
		});
</script>
<div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="EditRateDetails">EDIT MILK RATE</div>
<form action="<?=$base_url?>/frm_process/update_milkrate.php" method="post" class="MilkRate_form" name="MilkRate_form"  id="MilkRate_form" enctype="multipart/form-data">
<table class="MilkRate_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td><label>MILK RATE NAME</label></td>
    <td>:</td>
    <td><input type="text" name="txtratename" autocomplete="off" id="txtratename" class="validate[required]" style="width:150px;" value="<?=$rate_row['rate_name']?>"/></td>
  </tr>
  <input type="hidden" name="rateid" id="rateid" value="<?=$rate_row['rateid']?>"/>
  <tr class="row2">
    <td><label>MILK RATE</label></td>
    <td>:</td>
    <td><input type="text" name="txtrate" autocomplete="off" id="txtrate" class="validate[required,custom[onlyNumber]] text-input" style="width:150px;" value="<?=number_format($rate_row['milkrate'],2,'.','')?>"/></td>
  </tr>
  
  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="UPDATE MILK RATE" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</form>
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
		$msg = "User Name / Password is not currect . Please type right user name / password and try again...";
		$_SESSION['gd_msg'] = $msg;
		header("Location:../index.php");
}?>

