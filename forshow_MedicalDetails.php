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
    $( "#cow_number" ).live("focus",function(){
		$("#cow_number").autocomplete({
        source: availableNum
    });});
});
function CheckCownum(){
	var txtCowNum = document.getElementById('cow_number').value;
$.ajax({
	   type: "GET",
	   url: "ajax/CheckCownum.php",
		   data: "txtCowNum="+txtCowNum,
		success: function(msg){
			
		var arr=msg.split('~',1);
		if(arr[0]==0 || arr[0]==2){
			
			jAlert('This Cow Number is not correct . Please try another Mnumber')
			document.getElementById('cow_number').value="";
			document.getElementById("cow_number").focus();

		}
	 }	 
});

///////////////////////////////////
$.ajax({
type: "POST",
url: "ajax/ajaxmedical_deliverydate.php",
data: {
//branch  : branch,
txtCowNum	: txtCowNum,
},
success: function(data) {
$("#link_delivdate").html(data);

},
error: function(data) {
alert('loading.......Please wait.....');
}
});

///////////////////////////////////
}


	// increase the default animation speed to exaggerate the effect
	$.fx.speeds._default = 1500;
	$(function() {
		$( "#cow_details" ).dialog({
			autoOpen: false,
			show: "blind",
			position:['right',0],
			hide: "explode"
		});

		$( "#cow_number" ).change(function() {
											
		var cow_num = document.getElementById('cow_number').value;
		
		$.ajax({
		type: "POST",
		url: "ajax/ajaxloaddeliverydates.php",
		data: {
		//branch  : branch,
		cow_num	: cow_num
		},
		success: function(data) {
		$("#cow_details").html(data);
		
		},
		error: function(data) {
		alert('loading.......Please wait.....');
		}
		});
											
											
											
											
											
		$( "#cow_details" ).dialog( "open" );
			return false;
		});
		

	});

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
<?php
$adr_sql = "SELECT * FROM gd_farmadress WHERE status = '1'";
$adr_res = mysql_query($adr_sql);
$adr_row = mysql_fetch_assoc($adr_res);
 ?>	
    <div id="cow_details" title="<?=$adr_row['farmname']?>">
    </div>

<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="forshow_MedicalDetails">ENTER COW NUMBER FOR SHOW MEDICAL DETAILS</div>
    <form action="show_DeliveryDetails&#show_DeliveryDetails" method="post">
<table  align="center" style="width:450px; " border="0" cellpadding="0" cellspacing="0" >
  <tr class="row2">
    <td colspan="3"><label>Cow NUmber</label></td><td align="center"><label>:</label></td>
    <td><input type="text" name="cow_number" id="cow_number" class="txtcownum" style="width:125px;" onchange="CheckCownum()"  onblur="showUserNum(this.value)" onUnfocus="showUserNum(this.value)" autocomplete="off"/></td><td colspan="3"></td>
   </tr>   
   
</table>
<table  align="center" style="width:100%;" border="0" cellpadding="0" cellspacing="0" >
<tbody id="link_delivdate">
  <tr class="row2" align="center">
<td><strong>Please Enter A Valid Cow Number</strong></td>    
  </tr>
  </tbody>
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
