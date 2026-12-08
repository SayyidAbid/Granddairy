<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$cattle_id		= addslashes(trim($_REQUEST['cattle_id']));	
	
	$calf_sql 		= "SELECT * FROM gd_cattle WHERE cattle_id = '$cattle_id' ";
	$calf_result 	= mysql_query($calf_sql);
	$calf_row 		= mysql_fetch_assoc($calf_result);
	
	$cowid			= $calf_row['mother_id'];
	
	$cow_sql 		= "SELECT * FROM gd_cowreg WHERE cowid = '$cowid' ";
	$cow_result 	= mysql_query($cow_sql);
	$cow_row 		= mysql_fetch_assoc($cow_result);
	

	
	$gender 		=	$calf_row['gender'];


$dop = explode('-' , $calf_row['dob']);
switch($dop[1]){case '01':	$dopmon = 'Jan';break;case '02':	$dopmon = 'Feb';break;case '03':	$dopmon = 'Mar';break;case '04':	$dopmon = 'Apr';break;case '05':	$dopmon = 'May';break;case '06':	$dopmon = 'Jun';break;case '07':	$dopmon = 'Jul';break;case '08':	$dopmon = 'Aug';break;case '09':	$dopmon = 'Sep';break;case '10':	$dopmon = 'Oct';break;case '11':	$dopmon = 'Nov';break;case '12':	$dopmon = 'Dec';break;}

$dopd 	= array($dop[2], $dopmon, $dop[0]);
$dopurchase = implode(' - ',$dopd);
?>

<script type="text/javascript">

$(function() {
	$( "#txtdoi" ).datepicker({
		changeMonth: true,
		changeYear: true,
		//yearRange: '-10'

	});
});

/*function Calculate_Income_rate()
{
	
	var amnt	=	document.getElementById("amount").value;
	var qty		=	document.getElementById("qty").value;
	
	var tot		= 	(amnt*qty);	
	document.getElementById("totamount").value	=	tot.toFixed(2);
}
*/$(document).ready(function() {			
	$("#income_form").validationEngine()
});

</script>
<style>
.ui-menu .ui-menu-item {
	font-size:10px;
}

</style>
	
   <div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="CalfSaleincome">SELL A CALF</div>
<form action="<?=$base_url?>/frm_process/insert_calfsail.php" method="post" class="income_form" name="income_form" id="income_form" enctype="multipart/form-data" >

<table align="center" style="width:650px; padding-top:30px;" border="0px" cellpadding="0px" cellspacing="0px">
  <tr class="row2">
    <td width="100" height="35" style="padding-left:10px;" ><label>Calf Number</label></td><td align="center"><label>:</label></td>
    <td width="400px"><input type="text" class="validate[required]" name="calfnum" id="calfnum" value="<?=$calf_row['cattle_num']?>" style="width:150px;" autocomplete="off"/>
</td>    
  </tr>
  <input type="hidden" name="calfid" id="calfid" value="<?=$calf_row['cattle_id']?>" />
  <tr class="row2">
    <td width="150" height="35" style="padding-left:10px;" ><label>Gender</label></td><td align="center"><label>:</label></td>
    <td width="400px"><input type="text" class="validate[required]" readonly="readonly" name="gender" id="gender" <?php if( $gender == 0){ ?> value="Female" <?php } else if( $gender == 1){?> value="Male" <?php } ?> style="width:150px;" autocomplete="off"/>
</td>    
  </tr>
  <tr class="row2">
    <td width="150" height="35" style="padding-left:10px;" ><label>Cow Number (mother)</label></td><td align="center"><label>:</label></td>
    <td width="400px"><input type="text" class="validate[required]" name="cownum" id="cownum" value="<?=$cow_row['cow_num']?>" style="width:150px;" autocomplete="off"/>
</td>    
  </tr>
  <tr class="row2">
    <td width="100" height="35" style="padding-left:10px;" ><label>Date</label></td><td align="center"><label>:</label></td>
    <td><input type="text" name="txtdoi" id="txtdoi" class="validate[required]" value="<?=date('d - M - Y')?>" style="width:150px;" autocomplete="off"/></td>
</td>    
  </tr>
  <tr class="row2">
    <td width="100" height="35" style="padding-left:10px;" ><label>Amount</label></td><td align="center"><label>:</label></td>
    <td width="400px"><input name="amount" type="text" class="validate[required,custom[onlyNumber]] text-input" class="bgcolor" id="amount" style="width:150px;" autocomplete="off" value="0" onfocus="if(this.value=='0')this.value=''" onblur="if(this.value=='')this.value='0'" onkeyup="Calculate_Income_rate()"/></td>
  </tr>
</table>

<table align="center" style="width:650px; padding-top:30px;" border="0px" cellpadding="0px" cellspacing="0px">
  <tr class="row2" style="height:40px;">
  
    <td  height="35" style="padding-left:80px;" >&nbsp;</td>
    <td class="instyle"><input type="submit" class="sbmt_btn" name="Add_Income" id="Add_Income" value="Sell the Calf" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reset_item" value="Reset Form"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    
    
    
    
  </tr>
  
  </table></form>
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
else{
	$_SESSION['gd_msg'] = "User Name / Password is not currect . Please type right user name / password and try again...";
?>
<script type="text/javascript">
<!--
window.location = "<?=$base_url?>/"
//-->
</script>
<?php }?>
