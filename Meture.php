<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{	
$cattle_id = $_REQUEST['cattle_id'];
	$sql = "SELECT cattle_num FROM gd_cattle WHERE cattle_id ='$cattle_id'";
	$res = mysql_query($sql);
	$row = mysql_fetch_assoc($res);

	?>
<script type="text/javascript">

$(function() {
	$( "#txtinj" ).datepicker({
		changeMonth: true,
		changeYear: true,
		//yearRange: '-10'

	});
});

$(document).ready(function() {			
	$("#meture_form").validationEngine()
});
/*function showUserNum(str){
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


////////////////////////////////////////////////////////////////////////////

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
			//document.getElementById("txtCowNum").focus();

		}
		if(arr[0]==2){
			jAlert('This Cow Number is correct . Please continue...');
		}
		if(arr[0]==0){
			jAlert('This Cow Number is not correct . Please try another Mnumber');
		}
	 }	 
});
}
*/
</script>
   <div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="Meture">TO ADULT LIST OF THE CALF</div>
<form action="<?=$base_url?>/frm_process/insert_meture.php" method="post" class="meture_form" name="meture_form"  id="meture_form" enctype="multipart/form-data">
<table class="cattle_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td width="250px"><label>COW NUMBER</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtCowNum" readonly="readonly" autocomplete="off" id="txtCowNum" class="validate[required]" style="width:150px;" value="<?=$row['cattle_num']?>"/></td>
  </tr>
  
    <input type="hidden" name="cattle_id" id="cattle_id" value="<?=$cattle_id?>"/>

  
  
  <tr class="row2">
    <td><label><b>( A I )</b> DATE</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtinj" autocomplete="off" id="txtinj" value="<?=date('d - M - Y')?>" style="width:150px;"/></td>
  </tr>
  
  <tr class="row2">
    <td style="vertical-align:middle"><label>OTHER CONDITION</label></td>
    <td>:</td>
    <td><textarea name="txtothr" id="txtothr" style="width:250px; text-align:left" autocomplete="off" rows="4" c></textarea></td>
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
</div>

<?php
}
else{
		header("Location:../index.php?&msg=User Name / Password is not currect . Please type right user name / password and try again...");
}?>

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

</script>