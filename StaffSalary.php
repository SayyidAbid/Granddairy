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
		$( "#txtsaldate" ).datepicker({
			changeMonth: true,
			changeYear: true,
			//yearRange: '-10'

		});
	});
	
   
function showSalaryNameajax(){
	var name  = document.getElementById('Name').value;
	var saldate  = document.getElementById('txtsaldate').value;
$.ajax({
	   type: "GET",
	   url: "ajax/showsalarynameajax.php",
		   data: 'name='+name+'&saldate='+saldate,
		success: function(msg){
		var arr=msg.split('~',11);
	 document.getElementById("emp_id").value=arr[0];
	 document.getElementById("txtAddr").value=arr[1];
	 document.getElementById("txtph").value=arr[2];
	 document.getElementById("txtsalary").value=arr[3];
	 document.getElementById("doj").value=arr[4];
	 document.getElementById("txtprevamnt").value=arr[5];
	 document.getElementById("txtavailamnt").value=arr[6];
	 document.getElementById("txtpaidamnt").value=arr[7];
	 document.getElementById("txtbalamnt").value=arr[8];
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
	var saldate  = document.getElementById('txtsaldate').value;
$.ajax({
	   type: "GET",
	   url: "ajax/showsalaryempidajax.php",
		   data: "empid="+empid+'&saldate='+saldate,
		success: function(msg){
		var arr=msg.split('~',11);
	 document.getElementById("Name").value=arr[0];
	 document.getElementById("txtAddr").value=arr[1];
	 document.getElementById("txtph").value=arr[2];
	 document.getElementById("txtsalary").value=arr[3];
	 document.getElementById("doj").value=arr[4];
	 document.getElementById("txtprevamnt").value=arr[5];
	 document.getElementById("txtavailamnt").value=arr[6];
	 document.getElementById("txtpaidamnt").value=arr[7];
	 document.getElementById("txtbalamnt").value=arr[8];
	 document.getElementById("staff_id").value=arr[9];
		}
});
}

function showSalaryDateajax(){
	var staffid = document.getElementById('staff_id').value;
	var saldate  = document.getElementById('txtsaldate').value;
$.ajax({
	   type: "GET",
	   url: "ajax/showsalarydateajax.php",
		   data: "staffid="+staffid+'&saldate='+saldate,
		success: function(msg){
		var arr=msg.split('~',5);
	 document.getElementById("txtprevamnt").value=arr[0];
	 document.getElementById("txtavailamnt").value=arr[1];
	 document.getElementById("txtpaidamnt").value=arr[2];
	 document.getElementById("txtbalamnt").value=arr[3];
		}
});
}
function calculateSalary()
{
	var prevamnt	= document.getElementById("txtprevamnt").value;
	var availamnt	= document.getElementById("txtavailamnt").value;
	var paidamnt	= document.getElementById("txtpaidamnt").value;
	//var balamnt 	= document.getElementById("txtbalamnt").value;
	var balamnt 	= parseFloat(prevamnt) + (parseFloat(availamnt) - parseFloat(paidamnt));

	document.getElementById("txtbalamnt").value=(balamnt);
	
}
/////////////////////////////////////////////////////////////////////////////////////////////////
	// increase the default animation speed to exaggerate the effect
	$.fx.speeds._default = 1500;
	$(function() {
		$( "#salary_details" ).dialog({
			autoOpen: false,
			show: "blind",
			position:['right',0],
			hide: "explode"
		});

		$( "#show_salary_details" ).click(function() {
											
		var staff_id = document.getElementById('staff_id').value;
		
		$.ajax({
		type: "POST",
		url: "ajax/ajaxloadsalarydetails.php",
		data: {
		//branch  : branch,
		staff_id	: staff_id
		},
		success: function(data) {
		$("#salary_details").html(data);
		
		},
		error: function(data) {
		alert('loading.......Please wait.....');
		}
		});
											
											
											
											
											
		$( "#salary_details" ).dialog( "open" );
			return false;
		});
		

	});

////////////////////////////////////////////////////////////////////////////////////////////////////
</script>

<style>
.ui-menu .ui-menu-item {
	font-size:11px;
}
.ui-widget {font-size: 100%;}
.ui-widget {font-family: "Trebuchet MS", "Helvetica", "Arial",  "Verdana", "sans-serif";}
</style>
    <div id="salary_details" title="GRAND DIARY FARM">
    </div>

<div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="StaffSalary">STAFF SALARY</div>
<form action="<?=$base_url?>/frm_process/insert_staffsalary.php" method="post" class="staffsalary_form" name="staffsalary_form" id="staffsalary_form">
<table class="staffsalary_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">
  <tr class="row2">
    <td><label>STAFF NAME</label></td>
    <td>:</td>
    <td><input type="text" name="Name" autocomplete="off" id="Name" class="validate[required]" onchange="showSalaryNameajax()" onblur="showSalaryNameajax()" onUnfocus="showSalaryNameajax()" style="width:150px"/></td>
    <td><label>EMPLOYEE ID</label></td>
    <td>:</td>
    <td><input type="text" name="emp_id" autocomplete="off" id="emp_id" class="validate[required]"  onchange="showSalaryIDajax()" onblur="showSalaryIDajax()" onUnfocus="showSalaryIDajax()" style="width:150px;"/></td>
  </tr>
  
  <tr class="row2">
    <td><label>PHONE</label></td>
    <td>:</td>
    <td><input type="text" name="txtph" readonly="readonly" autocomplete="off" id="txtph" style="width:150px;"/></td>
    <td style="vertical-align:middle"><label>ADDRESS</label></td>
    <td>:</td>
    <td><textarea name="txtAddr" id="txtAddr" readonly="readonly" style="width:150px; text-align:left" rows="2"></textarea></td>
    
  </tr>
  <tr class="row2">
    <td><label>DAILY SALARY</label></td>
    <td>:</td>
    <td><input type="text" name="txtsalary" readonly="readonly" autocomplete="off" id="txtsalary" style="width:150px;"/></td>
    <td style="vertical-align:middle"><label>JOINING DATE</label></td>
    <td>:</td>
    <td><input type="text" name="doj" readonly="readonly" autocomplete="off" id="doj" style="width:150px;"/></td>
    
  </tr>
  <input type="hidden" name="staff_id" id="staff_id"/>

</table>
<div align="center" style="width:650px; margin-top:20px">
	<div style="width:500px; float:left">
            <table class="staffsalary_table" align="" width="500" border="0" cellpadding="0" cellspacing="0">
              <tr class="row2">
                <td><label>SALARY DATE</label></td>
                <td width="50">:</td>
                <td><input type="text" name="txtsaldate" autocomplete="off" id="txtsaldate" style="width:150px" onchange="showSalaryDateajax()" onUnfocus="showSalaryDateajax()" value="<?=date('d - M - Y')?>"/></td>
              </tr>
              <tr class="row2">
                <td><label>PREVIOUS BALANCE</label></td>
                <td width="50">:</td>
                <td><input type="text" name="txtprevamnt" autocomplete="off" id="txtprevamnt" readonly="readonly" style="width:150px" value=""/></td>
              </tr>
            
              <tr class="row2">
                <td><label>AVAILABLE SALARY</label></td>
                <td width="50">:</td>
                <td><input type="text" name="txtavailamnt" autocomplete="off" id="txtavailamnt" readonly="readonly" style="width:150px" value=""/></td>
              </tr>
              <tr class="row2">
                <td><label>PAID AMOUNT</label></td>
                <td width="50">:</td>
                <td><input type="text" name="txtpaidamnt" autocomplete="off" id="txtpaidamnt" class="validate[required,custom[onlyNumber]] text-input" onkeyup="calculateSalary()" onchange="calculateSalary()" style="width:150px" value=""/></td>
              </tr>
                <tr class="row2">
                <td><label>BALANCE</label></td>
                <td width="50">:</td>
                <td><input type="text" name="txtbalamnt" autocomplete="off" id="txtbalamnt" onkeyup="calculateSalary()" onchange="calculateSalary()" style="width:150px" value=""/></td>
              </tr>
              
            </table>
		</div>
        <div style="width:150px; float:right">
        <table class="staffsalary_table" align="" width="150" border="0" cellpadding="0" cellspacing="0">
				<tr><td><input type="image" style="border:none" id="show_salary_details" src="images/last.png" onmouseover="src='images/last_over.png'" onmouseout="src='images/last.png'">
                
                <!--<input type="button" style="height:170px; width:150px" id="show_salary_details" value="Click here to show last 10 transactions" />--></td></tr>
			</table>
        </div>            
</div>
<div align="center" style="width:650px; float:left; margin-left:300px; margin-top:20px">

<table class="staffsalary_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="PAID" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</div>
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

