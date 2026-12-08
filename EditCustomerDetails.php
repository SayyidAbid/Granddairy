<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$cutomid   		= addslashes(trim($_REQUEST['customerid']));
	
	$cutomreg_sql	= "SELECT * FROM `gd_buyer` WHERE status = '1' AND pid = '$cutomid'";
	$cutomreg_res	=	mysql_query($cutomreg_sql);
	$cutomreg_row	=	mysql_fetch_assoc($cutomreg_res);
	
	
	$milkrate_id	= $cutomreg_row['milkrate_id'];
	
	$doj = explode('-' , $cutomreg_row['jdate']);
switch($doj[1]){case '01':	$dojmon = 'Jan';break;case '02':	$dojmon = 'Feb';break;case '03':	$dojmon = 'Mar';break;case '04':	$dojmon = 'Apr';break;case '05':	$dojmon = 'May';break;case '06':	$dojmon = 'Jun';break;case '07':	$dojmon = 'Jul';break;case '08':	$dojmon = 'Aug';break;case '09':	$dojmon = 'Sep';break;case '10':	$dojmon = 'Oct';break;case '11':	$dojmon = 'Nov';break;case '12':	$dojmon = 'Dec';break;}

$dojd 	= array($doj[2], $dojmon, $doj[0]);
$dojoin = implode(' - ',$dojd);
?>
<script>
		$(document).ready(function() {			
			$("#buyer_form").validationEngine()
		});
				$(function() {
	$( "#jdate" ).datepicker({
		changeMonth: true,
		changeYear: true,
		//yearRange: '-10'

	});
});

	</script>
    <style>

	</style>
   <div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="EditCustomerDetails">EDIT CUSTOMER DETAILS</div>
<form action="<?=$base_url?>/frm_process/update_cusomer.php" method="post" class="buyer_form" name="buyer_form"  id="buyer_form" enctype="multipart/form-data">

<table class="buyer_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">
<input type="hidden" name="customid" id="customid" value="<?=$cutomreg_row['pid']?>"/>

 <tr class="row2">
    <td><label>CUSTOMER NAME</label></td>
    <td width="25">:</td>
    <td><input type="text" name="txtName" autocomplete="off" id="txtName" class="validate[required]" value="<?=$cutomreg_row['name']?>" style="width:150px"/></td>
    <td><label>CUSTOMER NUMBER</label></td>
    <td>:</td>
    <td><input type="text" name="txtnum" autocomplete="off" id="txtnum" class="validate[required]" style="width:150px;" value="<?=$cutomreg_row['buyer_num']?>"/></td>
  </tr>
  
  <tr class="row2"  style="vertical-align:middle">
    <td><label>PHONE</label></td>
    <td>:</td>
    <td><input type="text" name="txtph" autocomplete="off" id="txtph" style="width:150px;" value="<?=$cutomreg_row['ph']?>"/></td>
    <td style="vertical-align:middle"><label>ADDRESS</label></td>
    <td style="vertical-align:middle">:</td>
    <td><textarea name="txtAddr" id="txtAddr" style="width:150px; text-align:left" rows="2"><?=br2nl($cutomreg_row['address'])?></textarea></td>
    
  </tr>


  <tr class="row2">
    <td><label>JOINING DATE</label></td>
    <td width="25">:</td>
    <td><input type="text" name="jdate" autocomplete="off" id="jdate" value="<?=$dojoin?>" style="width:150px;"/></td>
    <td><label>SELECT MILK RATE</label></td>
    <td>:</td> 	
    <td><select name="rate_id" id="rate_id" style="width:150px" class="validate[required]">
    <?php  			$rsql1 = "SELECT * FROM gd_milkrate WHERE rateid = '$milkrate_id'";
	  				$rres1 = mysql_query($rsql1);
					$rrow1 = mysql_fetch_assoc($rres1);?>
      				<option selected="selected" value="<?=$rrow1['rateid']?>"><?=$rrow1['rate_name']?>  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;( <?=number_format($rrow1['milkrate'],2,'.','')?> )</option>
					<?php				
					$rsql = "SELECT * FROM gd_milkrate WHERE rateid != '$milkrate_id' ORDER BY rate_name";
	  				$rres = mysql_query($rsql);
					while($rrow = mysql_fetch_assoc($rres))
					{?>		
      			<option value="<?=$rrow['rateid']?>"><?=$rrow['rate_name']?>  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;( <?=number_format($rrow['milkrate'],2,'.','')?> )</option>
     <?php } ?> 
    		</select></td>
  </tr>
</table><br />

<table class="buyer_table" align="center" width="450" border="0" cellpadding="0" cellspacing="0">
 <tr class="row2">
    <th colspan="3"><hr /></th>
  </tr>
 <tr class="row2">
    <th><label>PURCHASE TIME</label></th>
    <th><label>QUANTITY</label></th>
  </tr>
 <tr class="row2">
    <th colspan="3"><hr /></th>
  </tr>
  <?php
  //number_format($mirate,2,'.','')
  $mrng_qty = $cutomreg_row['mrng_qty'];
  $evng_qty = $cutomreg_row['evng_qty'];
  ?>
 <tr class="row2" align="center">
    <th><label>MORNING</label></th>
    <th><input type="text" name="txtmrngqty" autocomplete="off" id="txtmrngqty" style="width:100px" <?php if($mrng_qty == '0'){?> value="0" onblur="if(this.value=='')this.value='0'" <?php } else {?> value="<?=number_format($mrng_qty,3,'.','')?>" onblur="if(this.value=='')this.value='<?=number_format($mrng_qty,3,'.','')?>'" <?php }?> onfocus="if(this.value=='0')this.value=''" /></th>
  </tr>
 <tr class="row2" align="center">
    <th><label>EVENING</label></th>
    <th><input type="text" name="txtevngqty" autocomplete="off" id="txtevngqty" style="width:100px" <?php if($evng_qty == '0'){?>  value="0" onblur="if(this.value=='')this.value='0'" <?php } else {?> value="<?=number_format($evng_qty,3,'.','')?>" onblur="if(this.value=='')this.value='<?=number_format($evng_qty,3,'.','')?>'" <?php }?> onfocus="if(this.value=='0')this.value=''"/></th>
  </tr>
</table>
<table class="buyer_table" align="right" width="650" border="0" cellpadding="0" cellspacing="0">
  <tr class="row2">
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="UPDATE CUSTOMER" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</form>
</div>
<br /><br /><br /><input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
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

