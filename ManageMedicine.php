<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{?>
<table align="center" cellpadding="10" cellspacing="10" style="margin-top:50px" id="ManageMedicine">
	<tr>
		<td><a href="DoctorsVisit&#DoctorsVisit"><input type="image" src="images/doctorvisit.png" onmouseover="src='images/doctorvisit_over.png'" onmouseout="src='images/doctorvisit.png'"></a></td>
		<td><a href="Injection&#Injection"><input type="image" src="images/injdate.png" onmouseover="src='images/injdate_over.png'" onmouseout="src='images/injdate.png'"></a></td>
		<td><a href="Delivery&#Delivery"><input type="image" src="images/delivdate.png" onmouseover="src='images/delivdate_over.png'" onmouseout="src='images/delivdate.png'"></a></td>
     </tr>
</table>        
        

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