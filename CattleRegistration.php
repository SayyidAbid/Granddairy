<?php
require_once("includes/config.php");
error_reporting(0);
if(isset($_SESSION['gd_admin']))
{	$sql = "SELECT cowid , cow_num FROM gd_cowreg";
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
*/

function check_validat(){

	var txtCattleNum = document.getElementById('txtCattleNum').value;
	var txtweight = document.getElementById('txtweight').value;
	if(txtCattleNum==''){
		jAlert('Please insert a Calf Number');
		return false;
		//document.getElementById('txtCattleNum').focus();
	}
	else if(txtweight=='' || txtweight==0){
		jAlert('Please insert the weight of Calf');
		return false;
	}
	else{
		return true;
	}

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

function CheckCalfnum(){
	var txtCowNum = document.getElementById('txtCattleNum').value;
$.ajax({
	   type: "GET",
	   url: "ajax/CheckCownum.php",
		   data: "txtCowNum="+txtCowNum,
		success: function(msg){
			
		var arr=msg.split('~',2);
		if(arr[0]==1){
			
			jAlert('This Calf Number is already Exists. Please Choose another Calf number');
			document.getElementById('txtCattleNum').value="";
			//document.getElementById("txtCowNum").focus();

		}
		if(arr[0]==3){
			jAlert('This Calf Number is already Exists. Please Choose another Calf number');
			document.getElementById('txtCattleNum').value="";
		}
		if(arr[0]==2){
			//jAlert('This Calf Number is correct . Please continue...');
		}
		if(arr[0]==0){
			jAlert('This Calf Number is not correct . Please try another Calf Number');
			document.getElementById('txtCattleNum').value="";
		}
	 }	 
});
}

</script>
   <div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="CattleRegistration">CALF REGISTRATION</div>
<form action="<?=$base_url?>/frm_process/insert_cattle.php" method="post" class="cattle_form" name="cattle_form"  id="cattle_form" enctype="multipart/form-data">
<table class="cattle_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">
<?php
//$cattle_sql = "SHOW TABLE STATUS LIKE 'gd_cattle'";
//$cattle_res = mysql_query($cattle_sql) or die(mysql_error());
//$cattle_row = mysql_fetch_array($cattle_res);
//echo 'Next auto increment number for table gd_cattle is ', $cattle_row['Auto_increment'];
//$cattle_id = $cattle_row['Auto_increment'];


$cow_sql 	= "SELECT cowid, cow_num FROM gd_cowreg WHERE cowid='$_REQUEST[cowid]' AND status = '1'";
$cow_result = mysql_query($cow_sql);
$cow_row = mysql_fetch_array($cow_result);
?>
  <tr class="row2">
    <td width="250px"><label>COW NUMBER (MOTHER)</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtcownum" autocomplete="off" id="txtcownum" class="validate[required]"  onchange="CheckCownum()" onblur="CheckCownum()" onUnfocus="CheckCownum()" style="width:150px;" value="<?=$cow_row['cow_num']?>"/></td>
  </tr>
  
    <input type="hidden" name="cow_id" id="cow_id" value="<?=$cow_row['cowid']?>"/>

  <tr class="row2">
    <td><label>CALF NUMBER</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtCattleNum"  autocomplete="off" id="txtCattleNum" style="width:150px;" class="validate[required]"  onchange="CheckCalfnum()" onblur="CheckCalfnum()" onUnfocus="CheckCalfnum()"/></td>
  </tr>
  
  
  <tr class="row2">
    <td><label>DATE OF BIRTH</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtdob" autocomplete="off" id="txtdob" value="<?=date('d - M - Y')?>" style="width:150px;"/></td>
  </tr>
  
  <tr class="row2">
    <td><label>GENDER</label></td>
    <td width="50">:</td>
    <td>	
		<table><tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" checked="checked" name="radgend" autocomplete="off" value="1" id="radm"/>Male&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td><td><input type="radio" name="radgend" autocomplete="off" value="0" id="radf"/>Female&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr></table>    
    </td>
  </tr>

  <tr class="row2">
    <td><label>BIRTH WEIGHT OF CALF</label></td>
    <td width="50">:</td>
    <td><table><tr><td><input type="number" name="txtweight" autocomplete="off" id="txtweight" value="0" onfocus="if(this.value=='0')this.value=''" onblur="if(this.value=='')this.value='0'" style="width:100px;"/></td><td>gm</td></tr></table></td>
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