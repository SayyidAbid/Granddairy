<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
?>
<table align="center" cellpadding="10" cellspacing="10" style="margin-top:50px" id="CalfDetails">
      <tr>
          <td><a href="CurrentCalfDetails&#CurrentCalfDetails"><input type="image" src="images/current_calf.png" onmouseover="src='images/current_calf_over.png'" onmouseout="src='images/current_calf.png'"></a></td>
          <td><a href="MeturedCalfDetails&#MeturedCalfDetails"><input type="image" src="images/metured_calf.png" onmouseover="src='images/metured_calf_over.png'" onmouseout="src='images/metured_calf.png'"></a></td>
          <td><a href="SoldCalfDetails&#SoldCalfDetails"><input type="image" src="images/sale_calf.png" onmouseover="src='images/sale_calf_over.png'" onmouseout="src='images/sale_calf.png'"></a></td>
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
