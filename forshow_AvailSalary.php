<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$sql 		= "SELECT name FROM gd_staff";
	$result 	= mysql_query($sql);
	$query 		= "SELECT emp_id FROM gd_staff";
	$res 		= mysql_query($query);
?>
<script type="text/javascript">
var availableNames = [<?php while ($row = mysql_fetch_assoc($result)){?>"<?=$row['name']?>",<?php }?>];

$(function() {	
    $( "#Name" ).live("focus",function(){
		$("#Name").autocomplete({
        source: availableNames
    });});
});
var availableNum = [<?php while ($ro = mysql_fetch_assoc($res)){?>"<?=$ro['emp_id']?>",<?php }?>];

$(function() {	
    $( "#emp_id" ).live("focus",function(){
		$("#emp_id").autocomplete({
        source: availableNum
    });});
});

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
function showSalaryNameajax(){
	var name  = document.getElementById('Name').value;
$.ajax({
	   type: "GET",
	   url: "ajax/showsalarynameajax.php",
		   data: 'name='+name,
		success: function(msg){
		var arr=msg.split('~',11);
	 document.getElementById("emp_id").value=arr[0];
	 document.getElementById("staff_id").value=arr[9];
		}
});
}
$(document).ready(function() {			
	$("#staffsalary_form").validationEngine()
});

//((tax/100)*qty*unitprice).toFixed(2);
function showSalaryIDajax(){
	var empid = document.getElementById('emp_id').value;
$.ajax({
	   type: "GET",
	   url: "ajax/showsalaryempidajax.php",
		   data: "empid="+empid,
		success: function(msg){
		var arr=msg.split('~',11);
	 document.getElementById("Name").value=arr[0];
	 document.getElementById("staff_id").value=arr[9];
		}
});
}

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
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="forshow_AvailSalary">ENTER STAFF NAME / ID  AND DATES  FOR SHOW AVAILABLE SALARY DETAILS</div>
<form action="ShowAvailableSalary&#ShowAvailableSalary" method="post" class="staffsalary_form" name="staffsalary_form" id="staffsalary_form">
<table class="staffsalary_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">
  <tr class="row2">
    <td><label>STAFF NAME</label></td>
    <td>:</td>
    <td><input type="text" name="Name" autocomplete="off" id="Name" class="validate[required]" onchange="showSalaryNameajax()" onblur="showSalaryNameajax()" onUnfocus="showSalaryNameajax()" style="width:150px"/></td>
    <td><label>EMPLOYEE ID</label></td>
    <td>:</td>
    <td><input type="text" name="emp_id" autocomplete="off" id="emp_id" class="validate[required]"  onchange="showSalaryIDajax()" onblur="showSalaryIDajax()" onUnfocus="showSalaryIDajax()" style="width:150px;"/></td>
  </tr>
  <tr class="row2">
    <td height="35" style="padding-left:10px;"><label>Start Date</label></td><td align="center"><label>:</label></td>
    <td><input type="text" name="start_date" id="start_date" class="validate[required]" style="width:100px;" value="<?=date('d - M - Y')?>" autocomplete="off"/></td>
    <td height="35" style="padding-left:10px;"><label>End Date</label></td><td align="center"><label>:</label></td>
    <td><input type="text" name="end_date" id="end_date" style="width:100px;" class="validate[required]" autocomplete="off" value="<?=date('d - M - Y')?>"/></td>
  </tr><input type="hidden" name="staff_id" id="staff_id"/>
    <tr class="row2">
    <td colspan="6" align="center"><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SHOW AVAILABLE SALARY"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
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
