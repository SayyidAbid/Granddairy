<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{?>

   <div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="PDFfooter">CHANGE PDF FOOTER</div>
<form action="<?=$base_url?>/frm_process/insert_pdffooter.php" method="post" class="cow_form" name="cow_form"  id="cow_form" enctype="multipart/form-data">
<table class="cow_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td><label>Browse PDF FOOTER image (2480px X 396px)</label></td>
    <td width="50">:</td>
    <td style="padding-left:15px"><input type="file" name="pdffooter" autocomplete="off" id="pdffooter" /></td>
  </tr>
  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SUBMIT PDF FOOTER" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</form>
</div><br /><br />
<div align="center">
<?php
		$sql  = "SELECT * FROM gd_pdffooter WHERE status = '1'";
		$res  = mysql_query($sql);
		$row  = mysql_fetch_assoc($res);	
		$pdffooterimage = $row['pdf_image'];
?>
<table class="cow_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td><label>OLD FOOTER IMAGE : </label></td>
  </tr>
  <tr class="row2">
    <td><img src="images/<?=$pdffooterimage?>" width="750px" /></td>
  </tr>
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
	$_SESSION['gd_msg'] = "User Name / Password is not currect . Please type right user name / password and try again...";
?>
<script type="text/javascript">
<!--
window.location = "<?=$base_url?>/"
//-->
</script>
<?php }?>

