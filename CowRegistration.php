<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{?>
<script>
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
	$( "#txtdop" ).datepicker({
		changeMonth: true,
		changeYear: true,
		//yearRange: '-10'

	});
});

$(function() {
	$( "#txtinjdat" ).datepicker({
		changeMonth: true,
		changeYear: true,
		//yearRange: '-10'

	});
});
$(document).ready(function() {			
	$("#cow_form").validationEngine()
});
function CheckCownum(){
	var txtCowNum = document.getElementById('txtCowNum').value;
$.ajax({
	   type: "GET",
	   url: "ajax/CheckCownum.php",
		   data: "txtCowNum="+txtCowNum,
		success: function(msg){
			
		var arr=msg.split('~',1);
		if(arr[0]==1){
			
			jAlert('This Cow Number is already Exists. Please Choose another Cow number');
			document.getElementById('txtCowNum').value="";
		}
		if(arr[0]==3){
			jAlert('This Cow Number was choose for a Calf . Please Choose another Cow number...');
			document.getElementById('txtCowNum').value="";
		}
		if(arr[0]==2){
			//jAlert('This Cow Number is correct . Please continue...');
		}
		if(arr[0]==0){
			jAlert('This Cow Number is not correct . Please try another Cow number....');
			document.getElementById('txtCowNum').value="";
		}
	 }	 
});
}
</script>

   <div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="CowRegistration">COW REGISTRATION</div>
<form action="<?=$base_url?>/frm_process/insert_cow.php" method="post" class="cow_form" name="cow_form"  id="cow_form" enctype="multipart/form-data">
<table class="cow_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td width="250px"><label>COW NUMBER</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtCowNum" autocomplete="off" id="txtCowNum" onblur="CheckCownum()" onchange="CheckCownum()" class="validate[required]" value=""/></td>
  </tr>
  <tr class="row2">
    <td><label>IS PURCHASE</label></td>
    <td width="50">:</td>
    <td>	
		<table><tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" checked="checked" name="radpurch" onclick="radcheck_purch()" autocomplete="off" value="1" id="radpur"/>Purchase&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td><td><input onclick="radcheck_purch()" type="radio" name="radpurch" autocomplete="off" value="0" id="radown"/>Own&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr></table>    
    </td>
  </tr>
  <tbody id="purchasecow">
  <tr class="row2">
    <td><label>DATE OF PURCHASE</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtdop" autocomplete="off" id="txtdop" value="<?=date('d - M - Y')?>"/></td>
  </tr>
  
  <tr class="row2">
    <td style="vertical-align:middle"><label>FROM ADDRESS</label></td>
    <td>:</td>
    <td><textarea name="txtAddr" id="txtAddr" style="width:250px; text-align:left" autocomplete="off" rows="4" class="validate[required,length[6,300]] text-input" ></textarea></td>
  </tr>
  <tr class="row2"></tr>
  <tr class="row2">
    <td><label>AMOUNT</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtamnt" maxlength="10" autocomplete="off" id="txtamnt" class="validate[required,custom[onlyNumber],length[0,10]] text-input" value=""/></td>
  </tr>
  
  
  <tr class="row2">
    <td><label>MISCELLANEOUS CHARGES</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtmisc" autocomplete="off" id="txtmisc" value="0" onfocus="if(this.value=='0')this.value=''" onblur="if(this.value=='')this.value='0'"/></td>
  </tr>
</tbody>

  <tr class="row2">
    <td><label>IS PREGNANT</label></td>
    <td width="50">:</td>
    <td>	
		<table><tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" checked="checked" name="radpreg" onclick="radinjec_deliv()" autocomplete="off" value="1" id="radys"/>Yes&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td><td><input onclick="radinjec_deliv()" type="radio" name="radpreg" autocomplete="off" value="0" id="radno"/>No&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr></table>    
    </td>
  </tr>
 
  <tbody id="injec_delivdate">
  <tr class="row2">
    <td><label>INJECTION DATE</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtinjdat" autocomplete="off" id="txtinjdat" value="<?=date('d - M - Y')?>"/></td>
  </tr>
 </tbody>
  <tr class="row2">
    <td><label>WITH CATTLE</label></td>
    <td width="50">:</td>
    <td>	
		<table><tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" name="radcattle" autocomplete="off" onclick="radnum_cattle()" value="1" id="rad_yss"/>Yes&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td><td><input type="radio" onclick="radnum_cattle()" checked="checked" name="radcattle" autocomplete="off" value="0" id="rad_noo"/>No&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr></table>    
    </td>
  </tr>
  <tbody id="numofcattle">
  <!--Number of cattle-->
  </tbody>
  <tr class="row2">
    <td style="vertical-align:middle"><label>OTHER CONDITION</label></td>
    <td>:</td>
    <td><textarea name="txtothr" id="txtothr" style="width:250px; text-align:left" autocomplete="off" rows="4" onfocus="if(this.value==' ')this.value=''" onblur="if(this.value==' ')this.value=''"> </textarea></td>
  </tr>
  <tr class="row2">
    <td><label>PHOTO</label></td>
    <td width="50">:</td>
    <td style="padding-left:15px"><input type="file" name="photo" autocomplete="off" id="photo" /></td>
  </tr>
  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="REGISTER" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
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
	$_SESSION['gd_msg'] = "User Name / Password is not currect . Please type right user name / password and try again...";
?>
<script type="text/javascript">
<!--
window.location = "<?=$base_url?>/"
//-->
</script>
<?php }?>

<script>
function radinjec_deliv()
{
	for (var i=0; i < document.cow_form.radpreg.length; i++)
   	{
   		if (document.cow_form.radpreg[i].checked)
      	{
      		var preg = document.cow_form.radpreg[i].value;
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
	for (var i=0; i < document.cow_form.radpurch.length; i++)
   	{
   		if (document.cow_form.radpurch[i].checked)
      	{
      		var purch = document.cow_form.radpurch[i].value;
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
	for (var i=0; i < document.cow_form.radcattle.length; i++)
   	{
   		if (document.cow_form.radcattle[i].checked)
      	{
      		var cattlenum = document.cow_form.radcattle[i].value;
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