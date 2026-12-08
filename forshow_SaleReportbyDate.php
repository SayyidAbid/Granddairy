<?php

require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
		
	?>
<script type="text/javascript">
$(function() {
	$( "#rdate" ).datepicker({
		changeMonth: true,
		changeYear: true,
		//yearRange: '-10'

	});
});
</script>
<style>
a
{
	text-decoration:none;
}
.buttonsize input {
	font-weight:bold;
	height:55px;
	width:175px;
}

.ui-menu .ui-menu-item {
	font-size:10px;
}
</style>
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="forshow_SaleReportbyDate">ENTER DATE</div>
    <form action="daily_Sales&#daily_Sales" method="post">
<table  align="center" style="width:450px; margin-top:30px; " border="0" cellpadding="0" cellspacing="0" >
  <tr class="row2">
    <td height="35" style="padding-left:10px;"><label>Sale Date</label></td><td align="center"><label>:</label></td>
    <td><input type="text" name="rdate"  id="rdate" value="<?=date('d - M - Y')?>" readonly style="width:100px;" autocomplete="off"/></td>
  </tr>
    <tr class="row2">
    <td colspan="3"><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SHOW DAILY SALES REPORT" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>

</table>  
</form>   
</div>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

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
