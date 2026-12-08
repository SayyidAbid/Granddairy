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




	// increase the default animation speed to exaggerate the effect
	$.fx.speeds._default = 1500;
	$(function() {
		$( "#cow_details" ).dialog({
			autoOpen: false,
			show: "blind",
			position:['right',0],
			hide: "explode"
		});

		$( "#show_pdction_details" ).click(function() {
		
		$.ajax({
		type: "POST",
		url: "ajax/ajaxloadmilkpdctndetails.php",
		data: {
		//branch  : branch,
		//cow_num	: cow_num
		},
		success: function(data) {
		$("#cow_details").html(data);
		
		},
		error: function(data) {
		alert('loading.......Please wait.....');
		}
		});
											
											
											
											
											
		$( "#cow_details" ).dialog( "open" );
			return false;
		});
		

	});

</script>
<?php
$adr_sql = "SELECT * FROM gd_farmadress WHERE status = '1'";
$adr_res = mysql_query($adr_sql);
$adr_row = mysql_fetch_assoc($adr_res);
 ?>	
    <div id="cow_details" title="<?=$adr_row['farmname']?>">
    </div>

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
<div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="daily_Summary">ENTER DATE</div>
<div align="center" style="width:100%; float:left; margin-top:20px">

    <form action="daily_Summary&#daily_Summary" method="post">
<table  align="center" style="width:450px; margin-top:30px; " border="0" cellpadding="0" cellspacing="0" >
  <tr class="row2">
    <td height="35" style="padding-left:10px;"><label>Date</label></td><td align="center"><label>:</label></td>
    <td><input type="text" name="rdate"  id="rdate" value="<?=date('d - M - Y')?>" readonly style="width:100px;" autocomplete="off"/></td>
  </tr>
    <tr class="row2">
    <td colspan="3"><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SHOW DAILY PRODUCTION REPORT" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>

</table>  
</form>   
</div>
     <div align="center" style="width:200px; margin-right:400px; float:right">
        <table class="milkpayment_table" align="" width="150" border="0" cellpadding="0" cellspacing="0">
				<tr><td><input type="image" style="border:none" id="show_pdction_details" src="images/milkpdction10days.png" onmouseover="src='images/milkpdction10days_over.png'" onmouseout="src='images/milkpdction10days.png'">
                
                <!--<input type="button" style="height:170px; width:150px" id="show_pymnt_details" value="Click here to show last 10 transactions" />--></td></tr>
			</table>
      </div>            
</div>
<div style="float:left; width:100%"><input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back"></div>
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
