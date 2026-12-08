<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	
		$cowid 		= addslashes(trim($_REQUEST['cowid']));

		$cowreg_sql	= "SELECT * FROM `gd_cowreg` WHERE status = '1' AND cowid = '$cowid'";
		$cowreg_res	=	mysql_query($cowreg_sql);
		$cowreg_row	=	mysql_fetch_assoc($cowreg_res);
		
		
		
$dop = explode('-' , $cowreg_row['dop']);
switch($dop[1]){case '01':	$dopmon = 'Jan';break;case '02':	$dopmon = 'Feb';break;case '03':	$dopmon = 'Mar';break;case '04':	$dopmon = 'Apr';break;case '05':	$dopmon = 'May';break;case '06':	$dopmon = 'Jun';break;case '07':	$dopmon = 'Jul';break;case '08':	$dopmon = 'Aug';break;case '09':	$dopmon = 'Sep';break;case '10':	$dopmon = 'Oct';break;case '11':	$dopmon = 'Nov';break;case '12':	$dopmon = 'Dec';break;}

$dopd 	= array($dop[2], $dopmon, $dop[0]);
$dopurchase = implode(' - ',$dopd);

$purch_type = $cowreg_row['type'];

?>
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
	$( "#txtdob" ).datepicker({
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
	var cowid = <?=$cowid?>;
$.ajax({
	   type: "GET",
	   url: "ajax/EditCownum.php",
		   data: "txtCowNum="+txtCowNum+"&cowid="+cowid,

		success: function(msg){
			
		var arr=msg.split('~',2);
		
		
		if(arr[0]==1){
			
			jAlert('This Cow Number is already Exists. Please Choose another Cow number');
			document.getElementById('txtCowNum').value="";
			//document.getElementById("txtCowNum").focus();

		}
		if(arr[0]==2){
			//jAlert('This Cow Number is correct . Please continue...');
		}
		if(arr[0]==3){
			jAlert('This Cow Number was choose for a Calf . Please Choose another Cow number...');
			document.getElementById('txtCowNum').value="";
		}
		if(arr[0]==4){
			//The Given Cow number;
		}
		if(arr[0]==0){
			jAlert('This Cow Number is not correct . Please try another Mnumber');
			document.getElementById('txtCowNum').value="";
		}
	 }	 
});
}

function showDiv()
{
	document.getElementById('show').style.display="block";
	document.getElementById('hide').style.display="none";
 }

</script>
<style>
#hide{
	cursor:pointer;
	vertical-align:middle;
}
</style>


   <div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="EditCowDetails">Edit Cow Details</div>
<form action="<?=$base_url?>/frm_process/update_cow.php" method="post" class="cow_form" name="cow_form"  id="cow_form" enctype="multipart/form-data">
<table class="cow_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">
<input type="hidden" id="cowid" value="<?=$cowid?>" name="cowid" />
  <tr class="row2">
    <td width="250px"><label>COW NUMBER</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtCowNum" autocomplete="off" id="txtCowNum" onblur="CheckCownum()" onchange="CheckCownum()" class="validate[required]" value="<?=$cowreg_row['cow_num']?>"/></td>
  </tr>
  <tr class="row2">
    <td><label>IS PURCHASE</label></td>
    <td width="50">:</td>
    <td>	
		<table><tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" <?php if($purch_type=='1'){?> checked="checked" <?php }?> name="radpurch" onclick="radcheck_purch()" autocomplete="off" value="1" id="radpur"/>Purchase&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td><td><input onclick="radcheck_purch()" type="radio" name="radpurch" autocomplete="off" value="0" id="radown" <?php if($purch_type=='0'){?> checked="checked" <?php }?>/>Own&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr></table>    
    </td>
  </tr>
  <tbody id="purchasecow">
 <?php 
  if($purch_type=="1"){	
?>    
  <tr class="row2">
    <td><label>DATE OF PURCHASE</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtdop" autocomplete="off" id="txtdop" value="<?=$dopurchase?>"/></td>
  </tr>
  
  <tr class="row2">
    <td style="vertical-align:middle"><label>FROM ADDRESS</label></td>
    <td>:</td>
    <td><textarea name="txtAddr" id="txtAddr" style="width:250px; text-align:left" autocomplete="off" rows="4" class="validate[required,length[6,300]] text-input" ><?=$cowreg_row['frm']?></textarea></td>
  </tr>
  <tr class="row2"></tr>
  <tr class="row2">
    <td><label>AMOUNT</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtamnt" maxlength="10" autocomplete="off" id="txtamnt" class="validate[required,custom[onlyNumber],length[0,10]] text-input" value="<?=$cowreg_row['amount']?>"/></td>
  </tr>
  
  
  <tr class="row2">
    <td><label>MISCELLANEOUS CHARGES</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtmisc" autocomplete="off" id="txtmisc" value="<?=$cowreg_row['misc']?>"/></td>
  </tr>
<?php
}
else if($purch_type=="0"){	
?>    
  <tr class="row2">
    <td><label>DATE OF BIRTH</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtdob" autocomplete="off" id="txtdob" value="<?=$dopurchase?>"/></td>
  </tr>
  <tr class="row2">
    <td style="vertical-align:middle"><label>ADDRESS</label></td>
    <td>:</td>
    <td><textarea name="txtOwnAddr" id="txtOwnAddr" readonly="readonly" style="width:250px; text-align:left" autocomplete="off" rows="4" class="validate[required,length[6,300]] text-input"><?=$cowreg_row['frm']?></textarea></td>
  </tr>

<?php
}?>
  
  
  
</tbody>

  <tr class="row2">
    <td style="vertical-align:middle"><label>OTHER CONDITION</label></td>
    <td>:</td>
    <td><textarea name="txtothr" id="txtothr" style="width:250px; text-align:left" autocomplete="off" rows="4" onfocus="if(this.value==' ')this.value=''" onblur="if(this.value==' ')this.value=''"> <?=$cowreg_row['othr_cndtion']?></textarea></td>
  </tr>
  <tr class="row2">
    <td><label>PHOTO</label></td>
    <td width="50">:</td>
<?php /*?>    <td style="padding-left:15px"><input type="file" name="photo" autocomplete="off" id="photo" /></td>
<?php */?>    <td style="padding-left:15px"><div id="hide" onclick="showDiv();" ><img align="left" src="cowphotos/<?=$cowreg_row['photo']?>" alt="<?=htmlspecialchars($cowreg_row['cow_num'])?>" width="75" height="75" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; If change image Click here</div><div id="show" style="display:none"><input type="file" name="photo" autocomplete="off" id="photo" /></div></td>
  </tr>
  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="UPDATE" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</form>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
</div>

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