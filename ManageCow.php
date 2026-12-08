<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{?>
<table align="center" cellpadding="5" cellspacing="5" id="ManageCow">
	<tr>
		<td><a href="CowRegistration&#CowRegistration"><input class="orangebutton" type="image" src="images/cowreg.png" onmouseover="src='images/cowreg_over.png'" onmouseout="src='images/cowreg.png'"></a></td>
		<td><a href="CattleRegistration&#CattleRegistration"><input class="orangebutton" type="image" src="images/cattlereg.png" onmouseover="src='images/cattlereg_over.png'" onmouseout="src='images/cattlereg.png'"></a></td>
		<td><a href="ShowCowDetails&#ShowCowDetails"><input class="orangebutton" type="image" src="images/cowdetail.png" onmouseover="src='images/cowdetail_over.png'" onmouseout="src='images/cowdetail.png'"></a></td>
		<td><a href="ShowCalfDetails&#ShowCalfDetails"><input class="orangebutton" type="image" src="images/cattledetail.png" onmouseover="src='images/cattledetail_over.png'" onmouseout="src='images/cattledetail.png'"></a></td>
		<td><a href="FoodList&#FoodList"><input class="orangebutton" type="image" src="images/foodlist.png" onmouseover="src='images/foodlist_over.png'" onmouseout="src='images/foodlist.png'"></a></td>
     </tr>

	<tr>
		<td><a href="DoctorsVisit&#DoctorsVisit"><input class="orangebutton" type="image" src="images/doctorvisit.png" onmouseover="src='images/doctorvisit_over.png'" onmouseout="src='images/doctorvisit.png'"></a></td>
		<td><a href="Injection&#Injection"><input class="orangebutton" type="image" src="images/injdate.png" onmouseover="src='images/injdate_over.png'" onmouseout="src='images/injdate.png'"></a></td>
		<td><a href="Delivery&#Delivery"><input class="orangebutton" type="image" src="images/delivdate.png" onmouseover="src='images/delivdate_over.png'" onmouseout="src='images/delivdate.png'"></a></td>
		<td><a href="CalfSale&#CalfSale"><input class="orangebutton" type="image" src="images/calfsale.png" onmouseover="src='images/calfsale_over.png'" onmouseout="src='images/calfsale.png'"></a></td>
		<td><a href="CalfWeight&#CalfWeight"><input class="orangebutton" type="image" src="images/calfwt.png" onmouseover="src='images/calfswt_over.png'" onmouseout="src='images/calfwt.png'"></a></td>
     </tr>
</table>        
        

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