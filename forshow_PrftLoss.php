<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
?>
<script type="text/javascript">

$(function() {
    var dates = $( "#start_date, #end_date" ).datepicker({
        defaultDate: "+1w",
        changeMonth: true,
        changeYear: true,
        numberOfMonths: 1,
        onSelect: function( selectedDate ) {
            var option = this.id == "start_date" ? "minDate" : "maxDate",
                instance = $( this ).data( "datepicker" ),
                date = $.datepicker.parseDate(
                    instance.settings.dateFormat ||
                    $.datepicker._defaults.dateFormat,
                    selectedDate, instance.settings );
            dates.not( this ).datepicker( "option", option, date );
			
        }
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
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="forshow_PrftLoss">ENTER DATES FOR SHOW PRIFIT & LOSS DETAILS</div>
    <form action="show_PrftLoss&#show_PrftLoss" method="post">
<table  align="center" style="width:450px; margin-top:30px; " border="0" cellpadding="0" cellspacing="0" >
  <tr class="row2">
    <td height="35" style="padding-left:10px;"><label>Start Date</label></td><td align="center"><label>:</label></td>
    <td><input type="text" name="start_date" id="start_date" style="width:100px;" autocomplete="off"/></td>
  </tr>
  <tr class="row2">
    <td height="35" style="padding-left:10px;"><label>End Date</label></td><td align="center"><label>:</label></td>
    <td><input type="text" name="end_date" id="end_date" style="width:100px;" autocomplete="off"/></td>
  </tr>
    <tr class="row2">
    <td colspan="3"><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SHOW PROFIT & LOSS DETAILS"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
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
