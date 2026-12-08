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
    $( "#txtCowNum" ).live("focus",function(){
		$("#txtCowNum").autocomplete({
        source: availableNum
    });});
});
function CheckCownum(){
	var txtCowNum = document.getElementById('txtCowNum').value;
$.ajax({
	   type: "GET",
	   url: "ajax/CheckCownum.php",
		   data: "txtCowNum="+txtCowNum,
		success: function(msg){
			
		var arr=msg.split('~',1);
		if(arr[0]==0 || arr[0]==2){
			
			jAlert('This Cow Number is not correct . Please try another Mnumber')
			document.getElementById('txtCowNum').value="";
			document.getElementById("txtCowNum").focus();

		}
	 }	 
});
}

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
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="forshow_CowSummary">ENTER COW NUMBER FOR SHOW DETAILS</div>
    <form action="show_CowSummary&#show_CowSummary" method="post">
<table  align="center" style="width:450px; margin-top:30px; " border="0" cellpadding="0" cellspacing="0" >
  <tr class="row2">
    <td height="35" style="padding-left:10px;"><label>Cow Number</label></td><td align="center"><label>:</label></td>
    <td><input type="text" name="cownum" class="txtcownum" onchange="CheckCownum()" id="txtCowNum" style="width:100px;" autocomplete="off"/></td>
  </tr>
    <tr class="row2">
    <td colspan="3"><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SHOW COW DETAILS" onclick="CheckCownum()"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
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
