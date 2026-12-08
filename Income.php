<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
$sql = "SELECT DISTINCT Particular FROM gd_income_particular ";
$result = mysql_query($sql);

$unit_sql = "SELECT DISTINCT Unit FROM gd_unit";
$unit_result = mysql_query($unit_sql);

?>

<script type="text/javascript">
var availableTags = [<?php while ($row = mysql_fetch_array($result)){?>"<?=$row['Particular']?>",<?php }?>];

$(function() {	
    $( "#particu" ).live("focus",function(){
		$("#particu").autocomplete({
        source: availableTags
    });});
	
});

var availableUnits = [<?php while ($unit_row = mysql_fetch_array($unit_result)){?>"<?=$unit_row['Unit']?>",<?php }?>];

$(function() {	
    $( "#unit" ).live("focus",function(){
		$("#unit").autocomplete({
        source: availableUnits
    });});
	
});

$(function() {
	$( "#txtdoi" ).datepicker({
		changeMonth: true,
		changeYear: true,
		//yearRange: '-10'

	});
});

function Calculate_Income_rate()
{
	
	var amnt	=	document.getElementById("amount").value;
	var qty		=	document.getElementById("qty").value;
	
	var tot		= 	(amnt*qty);	
	document.getElementById("totamount").value	=	tot.toFixed(2);
}
$(document).ready(function() {			
	$("#income_form").validationEngine()
});

</script>
<style>
.ui-menu .ui-menu-item {
	font-size:10px;
}

</style>
<?php
if(isset($_REQUEST['cattle_id'])){
	
	
	$cattle_id		= addslashes(trim($_REQUEST['cattle_id']));	
	
	$calf_sql 		= "SELECT * FROM gd_cattle WHERE cattle_id = '$cattle_id' ";
	$calf_result 	= mysql_query($calf_sql);
	$calf_row 		= mysql_fetch_assoc($calf_result);
	
	?>
	
   <div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="Income">SELL CALF</div>
<form action="<?=$base_url?>/frm_process/insert_calfsail.php" method="post" class="income_form" name="income_form" id="income_form" enctype="multipart/form-data" >

<table align="center" style="width:650px; padding-top:30px;" border="0px" cellpadding="0px" cellspacing="0px">
  <tr class="row2">
    <td width="100" height="35" style="padding-left:10px;" ><label>Particular</label></td><td align="center"><label>:</label></td>
    <td width="400px"><input type="text" class="validate[required]" readonly="readonly" value="Sold the Calf ( NUMBER : <?=$calf_row['cattle_num']?> )" name="particu" id="particu" style="width:200px;" autocomplete="off"/>
</td>    
  </tr>
    <input type="hidden" name="calfid" id="calfid" value="<?=$calf_row['cattle_id']?>" />

  <tr class="row2">
    <td width="100" height="35" style="padding-left:10px;" ><label>Date</label></td><td align="center"><label>:</label></td>
    <td><input type="text" name="txtdoi" id="txtdoi" class="validate[required]" value="<?=date('d - M - Y')?>" style="width:200px;" autocomplete="off"/></td>
</td>    
  </tr>
  <tr class="row2">
    <td width="100" height="35" style="padding-left:10px;" ><label>Quantity</label></td><td align="center"><label>:</label></td>
    <td width="400px"><input type="text" readonly="readonly" name="qty" class="validate[required,custom[onlyNumber]] text-input" id="qty" style="width:200px;" autocomplete="off" value="1" onkeyup="Calculate_Income_rate()"/>
</td>    
  </tr>
  <tr class="row2">
    <td width="100" height="35" style="padding-left:10px;" ><label>Unit</label></td><td align="center"><label>:</label></td>
    <td width="400px"><input type="text" name="unit" readonly="readonly" value="Nos" class="validate[required]" id="unit" style="width:200px;" autocomplete="off"/>
</td>    
  </tr>
  <tr class="row2">
    <td width="100" height="35" style="padding-left:10px;" ><label>Amount / Unit</label></td><td align="center"><label>:</label></td>
    <td width="400px"><input name="amount" type="text" class="validate[required,custom[onlyNumber]] text-input" class="bgcolor" id="amount" style="width:200px;" autocomplete="off" value="0" onfocus="if(this.value=='0')this.value=''" onblur="if(this.value=='')this.value='0'" onkeyup="Calculate_Income_rate()"/></td>
  </tr>
  <tr class="row2">
    <td width="100" height="35" style="padding-left:10px;" ><label>Total</label></td><td align="center"><label>:</label></td>
    <td width="400px"><input type="text" name="totamount" readonly="readonly" id="totamount" style="width:200px;" autocomplete="off"/></td>
  </tr>
</table>

<table align="center" style="width:650px; padding-top:30px;" border="0px" cellpadding="0px" cellspacing="0px">
  <tr class="row2" style="height:40px;">
  
    <td  height="35" style="padding-left:80px;" >&nbsp;</td>
    <td class="instyle"><input type="submit" class="sbmt_btn" name="Add_Income" id="Add_Income" value="Sell Calf" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reset_item" value="Reset Form"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    
    
    
    
  </tr>
  
  </table></form>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
</div>
    
    
<?php
}
else{?>
   <div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="Income">ADD INCOME</div>
<form action="<?=$base_url?>/frm_process/insert_income.php" method="post" class="income_form" name="income_form" id="income_form" enctype="multipart/form-data" >

<table align="center" style="width:650px; padding-top:30px;" border="0px" cellpadding="0px" cellspacing="0px">
  <tr class="row2">
    <td width="100" height="35" style="padding-left:10px;" ><label>Particular</label></td><td align="center"><label>:</label></td>
    <td width="400px"><input type="text" class="validate[required]" name="particu" id="particu" style="width:200px;" autocomplete="off"/>
</td>    
  </tr>
  <tr class="row2">
    <td width="100" height="35" style="padding-left:10px;" ><label>Date</label></td><td align="center"><label>:</label></td>
    <td><input type="text" name="txtdoi" id="txtdoi" class="validate[required]" value="<?=date('d - M - Y')?>" style="width:200px;" autocomplete="off"/></td>
</td>    
  </tr>
  <tr class="row2">
    <td width="100" height="35" style="padding-left:10px;" ><label>Quantity</label></td><td align="center"><label>:</label></td>
    <td width="400px"><input type="text" name="qty" class="validate[required,custom[onlyNumber]] text-input" id="qty" style="width:200px;" autocomplete="off" value="0" onfocus="if(this.value=='0')this.value=''" onblur="if(this.value=='')this.value='0'" onkeyup="Calculate_Income_rate()"/>
</td>    
  </tr>
  <tr class="row2">
    <td width="100" height="35" style="padding-left:10px;" ><label>Unit</label></td><td align="center"><label>:</label></td>
    <td width="400px"><input type="text" name="unit" class="validate[required]" id="unit" style="width:200px;" autocomplete="off"/>
</td>    
  </tr>
  <tr class="row2">
    <td width="100" height="35" style="padding-left:10px;" ><label>Amount / Unit</label></td><td align="center"><label>:</label></td>
    <td width="400px"><input name="amount" type="text" class="validate[required,custom[onlyNumber]] text-input" class="bgcolor" id="amount" style="width:200px;" autocomplete="off" value="0" onfocus="if(this.value=='0')this.value=''" onblur="if(this.value=='')this.value='0'" onkeyup="Calculate_Income_rate()"/></td>
  </tr>
  <tr class="row2">
    <td width="100" height="35" style="padding-left:10px;" ><label>Total</label></td><td align="center"><label>:</label></td>
    <td width="400px"><input type="text" name="totamount" readonly="readonly" id="totamount" style="width:200px;" autocomplete="off"/></td>
  </tr>
</table>

<table align="center" style="width:650px; padding-top:30px;" border="0px" cellpadding="0px" cellspacing="0px">
  <tr class="row2" style="height:40px;">
  
    <td  height="35" style="padding-left:80px;" >&nbsp;</td>
    <td class="instyle"><input type="submit" class="sbmt_btn" name="Add_Income" id="Add_Income" value="Add Income" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reset_item" value="Reset Form"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    
    
    
    
  </tr>
  
  </table></form>
  
  <input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

</div>

<style>
.ui-menu .ui-menu-item {
	font-size:10px;
}
a
{
	text-decoration:none;
}
</style>

<?php
}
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
