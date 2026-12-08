<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{?>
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
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="NewBuyer">CUSTOMER REGISTRATION</div>
<form action="<?=$base_url?>/frm_process/insert_buyer.php" method="post" class="buyer_form" name="buyer_form"  id="buyer_form" enctype="multipart/form-data">

<table class="buyer_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">
<?php 
	$sqlq  = "SELECT buyer_num FROM gd_buyer order by pid DESC";
	$resq  = mysql_query($sqlq);
	$rowsq = mysql_fetch_assoc($resq);
	
	?>

 <tr class="row2">
    <td><label>CUSTOMER NAME</label></td>
    <td width="25">:</td>
    <td><input type="text" name="txtName" autocomplete="off" id="txtName" class="validate[required]" style="width:150px"/></td>
    <td><label>CUSTOMER NUMBER</label></td>
    <td>:</td>
    <td><input type="text" name="txtnum" autocomplete="off" id="txtnum" class="validate[required]" value="<?php echo $rowsq['buyer_num']+1?>" style="width:150px;" readonly=""/></td>
  </tr>
  
  <tr class="row2"  style="vertical-align:middle">
    <td><label>PHONE</label></td>
    <td>:</td>
    <td><input type="text" name="txtph" autocomplete="off" id="txtph" style="width:150px;"/></td>
    <td style="vertical-align:middle"><label>ADDRESS</label></td>
    <td style="vertical-align:middle">:</td>
    <td><textarea name="txtAddr" id="txtAddr" style="width:150px; text-align:left" rows="2"></textarea></td>
    
  </tr>


  <tr class="row2">
    <td><label>JOINING DATE</label></td>
    <td width="25">:</td>
    <td><input type="text" name="jdate" autocomplete="off" id="jdate" value="<?=date("d - M - Y")?>" style="width:150px;"/></td>
    <td><label>SELECT MILK RATE</label></td>
    <td>:</td>
    <td><select name="rate_id" id="rate_id" style="width:150px" class="validate[required]">
    <?php  			$rsql = "SELECT * FROM gd_milkrate ORDER BY rate_name";
	  				$rres = mysql_query($rsql);
				
					while($rrow = mysql_fetch_array($rres))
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
 <tr class="row2" align="center">
    <th><label>MORNING</label></th>
    <th><input type="text" name="txtmrngqty" autocomplete="off" id="txtmrngqty" style="width:100px" value="0" onfocus="if(this.value=='0')this.value=''" onblur="if(this.value=='')this.value='0'" /></th>
  </tr>
 <tr class="row2" align="center">
    <th><label>EVENING</label></th>
    <th><input type="text" name="txtevngqty" autocomplete="off" id="txtevngqty" style="width:100px" value="0" onfocus="if(this.value=='0')this.value=''" onblur="if(this.value=='')this.value='0'"/></th>
  </tr>
</table>
<table class="buyer_table" align="right" width="650" border="0" cellpadding="0" cellspacing="0">
  <tr class="row2">
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SAVE CUSTOMER" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</form>

<br /><br /><br /><input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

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

