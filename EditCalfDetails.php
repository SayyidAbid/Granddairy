<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	
		$calfid 		= addslashes(trim($_REQUEST['calfid']));

		$calfreg_sql	= "SELECT * FROM `gd_cattle` WHERE status = '1' AND cattle_id = '$calfid'";
		$calfreg_res	=	mysql_query($calfreg_sql);
		$calfreg_row	=	mysql_fetch_assoc($calfreg_res);

		$cowreg_sql	= "SELECT * FROM `gd_cowreg` WHERE status = '1' AND cowid = '$calfreg_row[mother_id]'";
		$cowreg_res	=	mysql_query($cowreg_sql);
		$cowreg_row	=	mysql_fetch_assoc($cowreg_res);
		
		$cowwt_sql	= "SELECT * FROM `gd_calf_wt` WHERE status = '1' AND dow = '$calfreg_row[dob]' AND calf_id = '$calfid'";
		$cowwt_res	=	mysql_query($cowwt_sql);
		$cowwt_row	=	mysql_fetch_assoc($cowwt_res);
		
		
$dop = explode('-' , $calfreg_row['dob']);
switch($dop[1]){case '01':	$dopmon = 'Jan';break;case '02':	$dopmon = 'Feb';break;case '03':	$dopmon = 'Mar';break;case '04':	$dopmon = 'Apr';break;case '05':	$dopmon = 'May';break;case '06':	$dopmon = 'Jun';break;case '07':	$dopmon = 'Jul';break;case '08':	$dopmon = 'Aug';break;case '09':	$dopmon = 'Sep';break;case '10':	$dopmon = 'Oct';break;case '11':	$dopmon = 'Nov';break;case '12':	$dopmon = 'Dec';break;}

$dopd 	= array($dop[2], $dopmon, $dop[0]);
$dobirth = implode(' - ',$dopd);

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


function EditCalfnum(){
	var txtCattleNum = document.getElementById('txtCattleNum').value;
	var calfid = <?=$calfid?>;
$.ajax({
	   type: "GET",
	   url: "ajax/EditCalfnum.php",
		   data: "txtCattleNum="+txtCattleNum+"&calfid="+calfid,

		success: function(msg){
			
		var arr=msg.split('~',2);
		
		
		if(arr[0]==1){
			jAlert('This Calf Number was choose for a Cow . Please Choose another Calf number...');
			document.getElementById('txtCattleNum').value="";
			//document.getElementById("txtCattleNum").focus();

		}
		if(arr[0]==2){
			//jAlert('This Cow Number is correct . Please continue...');
		}
		if(arr[0]==3){
			jAlert('This Calf Number is already Exists. Please Choose another Calf number');
			document.getElementById('txtCattleNum').value="";
		}
		if(arr[0]==4){
			//The Given Cow number;
		}
		if(arr[0]==0){
			jAlert('This Calf Number is not correct . Please try another Calf Number');
			document.getElementById('txtCattleNum').value="";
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
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="EditCalfDetails">Edit Calf Details</div>
<form action="<?=$base_url?>/frm_process/update_calf.php" method="post" class="cow_form" name="cow_form"  id="cow_form" enctype="multipart/form-data">
<table class="cow_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">
<input type="hidden" id="calfid" value="<?=$calfid?>" name="calfid" />
<input type="hidden" id="cow_id" name="cow_id" value="<?=$calfreg_row['mother_id']?>"/>
  <tr class="row2">
    <td width="250px"><label>COW NUMBER (MOTHER)</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtCowNum" autocomplete="off" id="txtcownum" onchange="CheckCownum()" onblur="CheckCownum()" onUnfocus="CheckCownum()" style="width:150px;" value="<?=$cowreg_row['cow_num']?>"/></td>
  </tr>
  <tr class="row2">
    <td><label>CALF NUMBER</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtCattleNum" onchange="EditCalfnum()" onblur="EditCalfnum()" onUnfocus="EditCalfnum()" autocomplete="off" id="txtCattleNum" style="width:150px;" class="validate[required]" value="<?=$calfreg_row['cattle_num']?>"/></td>
  </tr>
  


  <tr class="row2">
    <td><label>DATE OF BIRTH</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtdob" autocomplete="off" id="txtdob" value="<?=$dobirth?>" style="width:150px;"/></td>
  </tr>

  <tr class="row2">
    <td><label>GENDER</label></td>
    <td width="50">:</td>
    <td>	
		<table><tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" <?php if($calfreg_row['gender']==1){?> checked="checked" <?php }?> name="radgend" autocomplete="off" value="1" id="radm"/>Male&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td><td><input type="radio" <?php if($calfreg_row['gender']==0){?> checked="checked" <?php }?> name="radgend" autocomplete="off" value="0" id="radf"/>Female&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr></table>    
    </td>
  </tr>
 
  <tr class="row2">
    <td><label>BIRTH WEIGHT OF CALF</label></td>
    <td width="50">:</td>
    <td><table><tr><td><input type="number" name="txtweight" autocomplete="off" id="txtweight " <?php if($cowwt_row['weight'] == 0 || $cowwt_row['weight']==''){?> value="0" <?php }else {?> value="<?php echo $cowwt_row['weight'];?>" <?php }?>onfocus="if(this.value=='0')this.value=''" onblur="if(this.value=='')this.value='0'" style="width:100px;"/></td><td>gm</td></tr></table></td>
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