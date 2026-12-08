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
/*function check_validat()
{
	var txtdob = document.getElementById("txtdob").value;
		if(txtdob == '' || txtdob == null){
			jAlert('Please select date of birth');
			document.getElementById('txtdob').focus();
			return false;
			//document.getElementById('txtdob').focus();
		}
		else{
			return true;
		}
}
*/	
$(function() {
	$( "#txtdeldat" ).datepicker({
		changeMonth: true,
		changeYear: true,
		//yearRange: '-10'

	});
});
$(document).ready(function() {			
	$("#delivery_form").validationEngine()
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
	 var txtBox = document.getElementById("txtqtylit" );
		if (txtBox!=null) txtBox.focus();
	 
	 }	 
});
}

function CheckCownum(){
	var txtCowNum = document.getElementById('txtcownum').value;
$.ajax({
	   type: "GET",
	   url: "ajax/CheckCownum.php",
		   data: "txtCowNum="+txtCowNum,
		success: function(msg){
			
		var arr=msg.split('~',2);
		if(arr[0]==1){
			
			jAlert('This Cow Number is Exists. Please continue........');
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

   <div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="Delivery">DELIVERY</div>

<?php
if(isset($_REQUEST['cowid'])){
	$cowid	= $_REQUEST['cowid'];
	$sql 	= "SELECT cowid , cow_num FROM gd_cowreg WHERE cowid = '$cowid'";
	$result = mysql_query($sql);
	$row	= mysql_fetch_assoc($result);
	
	?>

<form action="<?=$base_url?>/frm_process/insert_delivery.php" method="post" class="delivery_form" name="delivery_form"  id="delivery_form" enctype="multipart/form-data">
<table class="delivery_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td width="250px"><label>COW NUMBER</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtcownum" autocomplete="off" id="txtcownum" class="validate[required]" readonly="readonly" value="<?=$row['cow_num']?>" style="width:150px;"/></td>
  </tr>
  
    <input type="hidden" name="cow_id" value="<?=$row['cowid']?>" id="cow_id"/>

  <tr class="row2">
    <td><label>DELIVERY DATE</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtdeldat" autocomplete="off" id="txtdeldat"value="<?=date('d - M - Y')?>" style="width:150px;"/></td>
  </tr>
  <tr class="row2">
    <td><label>CATTLE</label></td>
    <td width="50">:</td>
    <td>	
		<table><tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" name="radcattle" autocomplete="off" onclick="radnum_cattle()" value="1" id="rad_yss"/>Yes&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td><td><input type="radio" onclick="radnum_cattle()" checked="checked" name="radcattle" autocomplete="off" value="0" id="rad_noo"/>No&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr></table>    
    </td>
  </tr>
  <tbody id="numofcattle">
  <!--Number of cattle-->
  </tbody>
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

<form action="<?=$base_url?>/frm_process/insert_delivery.php" method="post" class="delivery_form" name="delivery_form"  id="delivery_form" enctype="multipart/form-data">
<table class="delivery_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td width="250px"><label>COW NUMBER</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtcownum" autocomplete="off" id="txtcownum" class="validate[required]"  onchange="showUserNum(this.value); CheckCownum();" onblur="showUserNum(this.value); CheckCownum();" onUnfocus="showUserNum(this.value); CheckCownum();" style="width:150px;"/></td>
  </tr>
  
    <input type="hidden" name="cow_id" id="cow_id"/>

  <tr class="row2">
    <td><label>DELIVERY DATE</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtdeldat" autocomplete="off" id="txtdeldat"value="<?=date('d - M - Y')?>" style="width:150px;"/></td>
  </tr>
  <tr class="row2">
    <td><label>CATTLE</label></td>
    <td width="50">:</td>
    <td>	
		<table><tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" name="radcattle" autocomplete="off" onclick="radnum_cattle()" value="1" id="rad_yss"/>Yes&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td><td><input type="radio" onclick="radnum_cattle()" checked="checked" name="radcattle" autocomplete="off" value="0" id="rad_noo"/>No&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr></table>    
    </td>
  </tr>
  <tbody id="numofcattle">
  <!--Number of cattle-->
  </tbody>
  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SAVE" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</form>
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
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
</div>

<?php
}
else{
		header("Location:../index.php?&msg=User Name / Password is not currect . Please type right user name / password and try again...");
}?>

<script>
function radinjec_deliv()
{
	for (var i=0; i < document.delivery_form.radpreg.length; i++)
   	{
   		if (document.delivery_form.radpreg[i].checked)
      	{
      		var preg = document.delivery_form.radpreg[i].value;
      	}
   	}	
//var branch  = $('#branch').val();

$.ajax({
type: "POST",
url: "ajax/ajaxloadreg.php",
data: {
//branch  : branch,
preg	: preg,
},
success: function(data) {
$("#injec_delivdate").html(data);

},
error: function(data) {
alert('loading.......Please wait.....');
}
});


}

function radcheck_purch()
{
	for (var i=0; i < document.delivery_form.radpurch.length; i++)
   	{
   		if (document.delivery_form.radpurch[i].checked)
      	{
      		var purch = document.delivery_form.radpurch[i].value;
      	}
   	}	
$.ajax({
type: "POST",
url: "ajax/ajaxloadpurchase.php",
data: {
//branch  : branch,
purch	: purch,
},
success: function(data) {
$("#purchasecow").html(data);

},
error: function(data) {
alert('loading.......Please wait.....');
}
});


}

function radnum_cattle()
{
	for (var i=0; i < document.delivery_form.radcattle.length; i++)
   	{
   		if (document.delivery_form.radcattle[i].checked)
      	{
      		var cattlenum = document.delivery_form.radcattle[i].value;
      	}
   	}	
$.ajax({
type: "POST",
url: "ajax/ajaxloadcattlenum.php",
data: {
//branch  : branch,
cattlenum	: cattlenum,
},
success: function(data) {
$("#numofcattle").html(data);

},
error: function(data) {
alert('loading.......Please wait.....');
}
});


}

</script>