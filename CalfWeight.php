<?php
require_once("includes/config.php");
error_reporting(0);
if(isset($_SESSION['gd_admin']))
{	$sql = "SELECT cattle_id , cattle_num FROM gd_cattle WHERE status=1";
	$result = mysql_query($sql);
	
	?>
<script type="text/javascript">
var availableNum = [<?php while ($ro = mysql_fetch_assoc($result)){?>"<?=$ro['cattle_num']?>",<?php }?>];

$(function() {	
    $( "#txtCattleNum" ).live("focus",function(){
		$("#txtCattleNum").autocomplete({
        source: availableNum
    });});
});

$(function() {
	$( "#txtdow" ).datepicker({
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


function CheckCalfnum(){
	var txtCowNum = document.getElementById('txtCattleNum').value;
$.ajax({
	   type: "GET",
	   url: "ajax/CheckCownum.php",
		   data: "txtCowNum="+txtCowNum,
		success: function(msg){
			
		var arr=msg.split('~',2);
		if(arr[0]==1){
			
			jAlert('This is a cow number. Please Choose another Calf number');
			document.getElementById('txtCattleNum').value="";
			//document.getElementById("txtCowNum").focus();

		}
		if(arr[0]==3){
			document.getElementById("cattle_id").value = arr[1];
			//jAlert('This Calf Number is already Exists. Please Choose another Calf number');
			//document.getElementById('txtCattleNum').value="";
		}
		if(arr[0]==2){
			jAlert('This Calf Number is not available. Please Choose another Calf number');
			document.getElementById('txtCattleNum').value="";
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
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="CalfWeight">CALF WEIGHT</div>
<form action="<?=$base_url?>/frm_process/insert_calf_wt.php" method="post" class="cattle_form" name="cattle_form"  id="cattle_form" enctype="multipart/form-data">
<table class="cattle_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td><label>CALF NUMBER</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtCattleNum"  autocomplete="off" id="txtCattleNum" style="width:150px;" class="validate[required]"  onchange="CheckCalfnum()" onblur="CheckCalfnum()" onUnfocus="CheckCalfnum()"/></td>
  </tr>
  
  <input type="hidden" name="cattle_id" id="cattle_id" value="<?=$row['cattle_id']?>"/>
  
  <tr class="row2">
    <td><label>WEIGHT DATE</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtdow" autocomplete="off" id="txtdow" value="<?=date('d - M - Y')?>" style="width:150px;"/></td>
  </tr>
  

  <tr class="row2">
    <td><label>WEIGHT OF CALF</label></td>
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
