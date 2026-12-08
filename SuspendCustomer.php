<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$sql 		= "SELECT name FROM gd_buyer WHERE status = '1'";
	$result 	= mysql_query($sql);
	$query 		= "SELECT buyer_num FROM gd_buyer WHERE status = '1'";
	$res 		= mysql_query($query);
	
?>
<script type="text/javascript">
var availableNames = [<?php while ($row = mysql_fetch_assoc($result)){?>"<?=$row['name']?>",<?php }?>];

$(function() {	
    $( "#txtName" ).live("focus",function(){
		$("#txtName").autocomplete({
        source: availableNames
    });});
});
var availableNum = [<?php while ($ro = mysql_fetch_assoc($res)){?>"<?=$ro['buyer_num']?>",<?php }?>];

$(function() {	
    $( "#txtnum" ).live("focus",function(){
		$("#txtnum").autocomplete({
        source: availableNum
    });});
});

function showUserName(str){
$.ajax({
	   type: "GET",
	   url: "ajax/shownameajax.php",
	   	   data: "q="+str,
   success: function(msg){
	  // alert('fsdf');
   // document.getElementById("unitidu").innerHTML=msg;
	 var arr=msg.split('~',7);
	 document.getElementById("txtnum").value = arr[0];
	 document.getElementById("purch_id").value = arr[1];
	 document.getElementById("txtAddr").value = arr[2];
	 document.getElementById("txtph").value = arr[3];
	 }	 
});
}
function showUserNum(str){
$.ajax({
	   type: "GET",
	   url: "ajax/shownumajax.php",
	   	   data: "q="+str,
   success: function(msg){
   // document.getElementById("unitidu").innerHTML=msg;
	 var arr=msg.split('~',7);
	 
	 document.getElementById("txtName").value = arr[0];
	 document.getElementById("purch_id").value = arr[1];
	 document.getElementById("txtAddr").value = arr[2];
	 document.getElementById("txtph").value = arr[3];
	 
	 }	 
});
}
///////////
$(document).ready(function() {			
	$("#suspend_form").validationEngine()
});
function confirm_del()
{
	if(confirm("Are you sure to delete the customer?"))
	{ return true;}
  	else
	{ return false;}
}
function confirm_activate()
{
	if(confirm("Are you sure to activate the customer ?"))
	{ return true;}
  	else
	{ return false;}
}
</script>
<div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px; font-weight:bold;color:#008cc4; margin-top:20px" id="SuspendCustomer">SUSPEND CUSTOMER</div>
<form action="<?=$base_url?>/frm_process/insert_suspend.php" method="post" class="suspend_form" name="suspend_form"  id="suspend_form" enctype="multipart/form-data">
<table class="suspend_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td><label>CUSTOMER NAME</label></td>
    <td>:</td>
    <td><input type="text" name="txtName" autocomplete="off" id="txtName" class="validate[required]" onchange="showUserName(this.value)" onblur="showUserName(this.value)" onUnfocus="showUserName(this.value)" style="width:150px"/></td>
    <td><label>CUSTOMER NUMBER</label></td>
    <td>:</td>
    <td><input type="text" name="txtnum" autocomplete="off" id="txtnum" class="validate[required]"  onchange="showUserNum(this.value)" onblur="showUserNum(this.value)" onUnfocus="showUserNum(this.value)" style="width:150px;"/></td>
  </tr>
  
  <tr class="row2">
    <td><label>PHONE</label></td>
    <td>:</td>
    <td><input type="text" name="txtph" readonly="readonly" autocomplete="off" id="txtph" style="width:150px;"/></td>
    <td style="vertical-align:middle"><label>ADDRESS</label></td>
    <td>:</td>
    <td><textarea name="txtAddr" id="txtAddr" readonly="readonly" style="width:150px; text-align:left" rows="2"></textarea></td>
    
  </tr>
  <input type="hidden" name="purch_id" id="purch_id"/>
  <tr class="row2">
    <td colspan="6" align="center"><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SUSPEND CUSTOMER"/><!--<input type="submit" class="sbmt_btn" name="reg_sbmt" value="SAVE" onclick="return check_validat();"/>-->&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</form>

</div>		



<?php
$i = 0;
?>
    
<div align="center"><br /><br />
<div align="center" style="width:100%; height:50px;font-size:14px; font-weight:bold;color:#008cc4;"><hr />SUSPENDED CUSTOMERS<hr /></div>
<table class="custom_table" align="center" width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr class="row11">
    <th><label>Sl No:</label></th><th><label>CUSTOMER NAME</label></th><th><label>CUSTOMER NUMBER</label></th><th><label>ADDRESS</label></th><th><label>PHONE</label></th><th colspan="2">ACTIONS</th>
  </tr>
<?php
$class_row 	= 'row11';
	$custom_sql	= "SELECT * FROM `gd_buyer` WHERE status = '2'";
	$custom_res	=	mysql_query($custom_sql);

	while($custom_row = mysql_fetch_assoc($custom_res)){
		$i+=1;
		

		$custom_id 	= $custom_row['pid'];

		if($class_row == 'row11'){
					$class_row 	= 'row22';
				}
				else if($class_row == 'row22'){
					$class_row 	= 'row11';
				}


?>
  <tr style="line-height:50px" valign="middle" align="center" class="<?=$class_row?>">
    <td><label><?=$i?></label></td><td><label><?=$custom_row['name']?></label></td><td><label><?=$custom_row['buyer_num']?></label></td><td><label><?=$custom_row['address']?></label></td><td><label><?=$custom_row['ph']?></label></td><td colspan="2"><a href="<?=$base_url?>/frm_process/activate_customer.php?custom_id=<?=$custom_id?>" onclick="return confirm_activate();"><img src="<?=$base_url?>/images/icn_alert_success.png" alt="Activate Customer" title="Activate Customer" /></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="<?=$base_url?>/frm_process/delete_customer.php?custom_id=<?=$custom_id?>" onclick="return confirm_del();"><img src="<?=$base_url?>/images/b_drop.png" alt="Delete Customer Details" title="Delete Customer Details" /></a></td>
  </tr>
<?php	}

?>
</table>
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
		$msg = "User Name / Password is not currect . Please type right user name / password and try again...";
		$_SESSION['gd_msg'] = $msg;
		header("Location:../index.php");
}?>

