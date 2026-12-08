<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$sql = "SELECT cattle_id , cattle_num FROM gd_cattle";
	$result = mysql_query($sql);
	
	?>
<script type="text/javascript">
var availableNum = [<?php while ($ro = mysql_fetch_assoc($result)){?>"<?=$ro['cattle_num']?>",<?php }?>];

$(function() {	
    $( "#calf_number" ).live("focus",function(){
		$("#calf_number").autocomplete({
        source: availableNum
    });});
});
function CheckCownum(){
	var txtCowNum = document.getElementById('calf_number').value;
$.ajax({
	   type: "GET",
	   url: "ajax/CheckCownum.php",
		   data: "txtCowNum="+txtCowNum,
		success: function(msg){
			
		var arr=msg.split('~',1);
		if(arr[0]==1 || arr[0]==0 || arr[0]==2){
			
			jAlert('This Calf Number is not correct . Please try another Calf number')
			document.getElementById('calf_number').value="";
			document.getElementById("calf_number").focus();

		}
	 }	 
});

}

	// increase the default animation speed to exaggerate the effect
	$.fx.speeds._default = 1500;
	$(function() {
		$( "#calf_details" ).dialog({
			autoOpen: false,
			show: "blind",
			position:['right',0],
			hide: "explode"
		});

		$( "#calf_number" ).change(function() {
											
		var calf_num = document.getElementById('calf_number').value;
		
		$.ajax({
		type: "POST",
		url: "ajax/ajaxloadwtlist.php",
		data: {
		//branch  : branch,
		calf_num	: calf_num
		},
		success: function(data) {
		$("#calf_details").html(data);
		
		},
		error: function(data) {
		alert('loading.......Please wait.....');
		}
		});
											
											
											
											
											
		$( "#calf_details" ).dialog( "open" );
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
    <div id="calf_details" title="<?=$adr_row['farmname']?>">
    </div>

<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="forwaitchart">ENTER CALF NUMBER FOR SHOW WEIGHT CHART</div>
    <form action="show_calfWeightChart&#show_calfWeightChart" method="post">
<table  align="center" style="width:450px; " border="0" cellpadding="0" cellspacing="0" >
  <tr class="row2">
    <td colspan="2"><label>Calf Number</label></td><td align="center"><label>:</label></td>
    <td><input type="text" name="calf_number" id="calf_number" class="txtcalfnum" style="width:125px;" onchange="CheckCownum()"  onblur="showUserNum(this.value)" onUnfocus="showUserNum(this.value)" autocomplete="off"/></td>
   </tr>   
    <tr class="row2">
    <td colspan="4"><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SHOW CALF WEIGHT CHART" onclick="CheckCownum()"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst">
</td>
  </tr>
</table>
</form>

</div>

<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'" onclick="goBack()" align="right" alt="Go back" title="Go back">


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
