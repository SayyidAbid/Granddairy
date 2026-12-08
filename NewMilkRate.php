<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{?>
<div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="NewMilkRate">NEW MILK RATE</div>
<form action="<?=$base_url?>/frm_process/insert_milkrate.php" method="post" class="MilkRate_form" name="MilkRate_form"  id="MilkRate_form" enctype="multipart/form-data">
<table class="MilkRate_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td><label>MILK RATE NAME</label></td>
    <td>:</td>
    <td><input type="text" name="txtratename" autocomplete="off" id="txtratename" class="validate[required]" style="width:150px;"/></td>
  </tr>
  <tr class="row2">
    <td><label>MILK RATE</label></td>
    <td>:</td>
    <td><input type="text" name="txtrate" autocomplete="off" id="txtrate" class="validate[required,custom[onlyNumber]] text-input" style="width:150px;"/></td>
  </tr>
  
  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SAVE" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</form>
</div>
<br />
<br />
<div><hr /></div>
<style>
.ratetable td{
	font-size:18px;
}
</style>
<div align="center">
<div align="center" style="width:100%;font-size:18px; font-weight:bold;color:#008cc4;">MILK RATE DETAILS</div>
<div><hr /></div>
<table class="ratetable" align="center" width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr class="row11">
    <th><label>Sl No:</label></th><th><label>MILK RATE NAME</label></th><th><label>MILK RATE</label></th><th colspan="2" style="width:10px">ACTIONS</th>
  </tr>
<?php
$i = 0;
$class_row 	= 'row11';
		$rate_sql	= "SELECT * FROM `gd_milkrate` WHERE status = '1'";
		$rate_res	=	mysql_query($rate_sql);
		while($rate_row	=	mysql_fetch_assoc($rate_res)){
		$i+=1;
		$rateid = $rate_row['rateid'];
				if($class_row == 'row11'){
					$class_row 	= 'row22';
				}
				else if($class_row == 'row22'){
					$class_row 	= 'row11';
				}
?>
  <tr style="line-height:75px;" valign="middle" align="center" class="<?=$class_row?>">
    <td><label><?=$i?></label></td><td><label><?=$rate_row['rate_name']?></label></td><td><label><?=number_format($rate_row['milkrate'],2,'.','')?></label></td><td><a href="EditRateDetails&rateid=<?=$rateid?>#EditRateDetails"><img src="images/b_edit.png" alt="Edit Milk Rate Details" title="Edit Milk Rate Details" /></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="<?=$base_url?>/frm_process/delete_milkrate.php?rateid=<?=$rateid?>" onclick="return confirm_del();"><img src="images/b_drop.png" alt="Delete Milk Rate Details" title="Delete Milk Rate Details" /></a></td>
  </tr>
<?php	}

?>
</table>
</div>		

<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

<script language="javascript">
$(document).ready(function() {			
	$("#MilkRate_form").validationEngine()
});

function confirm_del()
{
	if(confirm("Are you sure ?"))
	{ return true;}
  	else
	{ return false;}
}
</script>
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

