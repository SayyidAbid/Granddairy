<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$sql = "SELECT cowid , cow_num FROM gd_cowreg";
	$result = mysql_query($sql);
	
	?>
<script type="text/javascript">
var availableNum = [<?php while ($ro = mysql_fetch_assoc($result)){?>"<?=$ro['cow_num']?>",<?php }?>];

$(function() {	
    $( "#txtcownum" ).live("focus",function(){
		$("#txtcownum").autocomplete({
        source: availableNum
    });});
});
		$(document).ready(function() {			
			$("#Injection_form").validationEngine()
		});
		
function showUserNum(str){
$.ajax({
	   type: "GET",
	   url: "ajax/showcownumajax.php",
	   	   data: "q="+str,
   success: function(msg){
   // document.getElementById("unitidu").innerHTML=msg;
	 var arr=msg.split('~',2);
	 document.getElementById("cow_id").value = arr[0];
   }
});
}
		
	$(function() {
		$( "#txtinjd" ).datepicker({
			changeMonth: true,
			changeYear: true,
			//yearRange: '-10'

		});
	});

function CheckCownum(){
	var txtCowNum = document.getElementById('txtcownum').value;
$.ajax({
	   type: "GET",
	   url: "ajax/CheckCownum.php",
		   data: "txtCowNum="+txtCowNum,
		success: function(msg){
			
		var arr=msg.split('~',2);
		if(arr[0]==1){
			
			//jAlert('This Cow Number is Exists. Please continue........');
			document.getElementById("cow_id").value = arr[1];
			//document.getElementById("txtCowNum").focus();

		}
		if(arr[0]==2){
			jAlert('This Cow Number is not available. Please enter available cow number and continue...');
			document.getElementById("txtcownum").value = "";
		}
		if(arr[0]==0){
			jAlert('This Cow Number is not valid. Please enter available cow number and continue...');
			document.getElementById("txtcownum").value = "";
		}
	 }	 
});
}
</script>
<style>
.ui-menu .ui-menu-item {
	font-size:11px;
}
.ui-widget {font-size: 100%;}
.ui-widget {font-family: "Trebuchet MS", "Helvetica", "Arial",  "Verdana", "sans-serif";}
</style>
<div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="Injection">ARTIFICIAL INSEMINATION</div>
<?php
if(isset($_REQUEST['cowid'])){
	$cowid	= $_REQUEST['cowid'];
	$sql 	= "SELECT cowid , cow_num FROM gd_cowreg WHERE cowid = '$cowid'";
	$result = mysql_query($sql);
	$row	= mysql_fetch_assoc($result);
	
	?>
<form action="<?=$base_url?>/frm_process/insert_Injection.php" method="post" class="Injection_form" name="Injection_form"  id="Injection_form" enctype="multipart/form-data">
<table class="Injection_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td><label>COW NUMBER</label></td>
    <td>:</td>
    <td><input type="text" name="txtcownum" autocomplete="off" id="txtcownum" class="validate[required]" style="width:150px;" readonly="readonly" value="<?=$row['cow_num']?>"/></td>
  </tr>
  
  <input type="hidden" name="cow_id" id="cow_id" value="<?=$row['cowid']?>"/>

  <tr class="row2">
    <td><label><b>( A I )</b> DATE</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtinjd" autocomplete="off" id="txtinjd" value="<?=date('d - M - Y')?>" style="width:150px;"/></td>
  </tr>
  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SAVE" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</form>
<?php
}
else{?>
<form action="<?=$base_url?>/frm_process/insert_Injection.php" method="post" class="Injection_form" name="Injection_form"  id="Injection_form" enctype="multipart/form-data">
<table class="Injection_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td><label>COW NUMBER</label></td>
    <td>:</td>
    <td><input type="text" name="txtcownum" autocomplete="off" id="txtcownum" class="validate[required]" onchange="showUserNum(this.value); CheckCownum();" onblur="showUserNum(this.value);CheckCownum();" onUnfocus="showUserNum(this.value);CheckCownum();" style="width:150px;"/></td>
  </tr>
  
  <input type="hidden" name="cow_id" id="cow_id"/>

  <tr class="row2">
    <td><label><b>( A I )</b> DATE</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtinjd" autocomplete="off" id="txtinjd" value="<?=date('d - M - Y')?>" style="width:150px;"/></td>
  </tr>
  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SAVE" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</form>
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
}?>
</div>

<?php
}
else{
		$msg = "User Name / Password is not currect . Please type right user name / password and try again...";
		$_SESSION['gd_msg'] = $msg;
		header("Location:../index.php");
}?>

