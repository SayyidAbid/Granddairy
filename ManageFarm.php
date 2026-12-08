<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{?>
<table align="center" cellpadding="5" cellspacing="5" id="ManageFarm">

	<tr>
		<td><a href="FarmAddress&#FarmAddress"><input class="orangebutton" type="image" src="images/farmadr.png" onmouseover="src='images/farmadr_over.png'" onmouseout="src='images/farmadr.png'"></a></td>
		<td><a href="PDFfooter&#PDFfooter"><input class="orangebutton" type="image" src="images/pdffooter.png" onmouseover="src='images/pdffooter_over.png'" onmouseout="src='images/pdffooter.png'"></a></td>
		<td><a href="Constants&#Constants"><input class="orangebutton" type="image" src="images/constants.png" onmouseover="src='images/constants_over.png'" onmouseout="src='images/constants.png'"></a></td>
		<td><a href="Expence&#Expence"><input class="orangebutton" type="image" src="images/expence.png" onmouseover="src='images/expence_over.png'" onmouseout="src='images/expence.png'"></a></td>
		<td><a href="Income&#Income"><input class="orangebutton" type="image" src="images/income.png" onmouseover="src='images/income_over.png'" onmouseout="src='images/income.png'"></a></td>
     </tr>
</table>        
        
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