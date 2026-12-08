<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	
$sqlrate = "SELECT * FROM gd_milkrate";
$resultrate = mysql_query($sqlrate);
?>

<script>
		$(document).ready(function() {			
			$("#milkprice_form").validationEngine()
		});
	</script>
	   <div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="MilkPrice">SET MILK PRICE ( milk price for 1 Litre )</div>
<form action="<?=$base_url?>/frm_process/insert_milkprice.php" method="post" class="milkprice_form" name="milkprice_form"  id="milkprice_form" enctype="multipart/form-data">
<table class="milkprice_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">
<?php
while($rowrate = mysql_fetch_array($resultrate)){
	$rate_name = $rowrate['rate_name'];
	?>
<input type="hidden" name="txtname[]" value="<?=$rate_name?>"/>
  <tr class="row2">
    <td><label><?=$rate_name?></label></td>
    <td width="50">:</td>
    <td style="vertical-align:middle"><span style="font-size:35px; float:left; vertical-align:middle;color:#000;" class="WebRupee">Rs. </span><input type="text" style="width:100px; margin-left:25px; margin-top:5px;" name="txtPrice[]" autocomplete="off" id="<?=$rowrate['rate_name']?>" class="validate[required,custom[onlyNumber]]" value="<?=number_format(($rowrate['milkrate']),2)?>"/></td>
  </tr>
      <tr class="row1"><td>&nbsp;</td>
  </tr> 
<?php
}?>
  
  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SET MILK PRICE" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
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

