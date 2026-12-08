<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{?>
<table align="center" cellpadding="5" cellspacing="5" id="ManageMilk">
	<tr>
		<td><a href="MilkSale&#MilkSale"><input class="orangebutton" type="image" src="images/milksale.png" onmouseover="src='images/milksale_over.png'" onmouseout="src='images/milksale.png'"></a></td>
		<td><a href="MilkProduction&#MilkProduction"><input class="orangebutton" type="image" src="images/milkprdctn.png" onmouseover="src='images/milkprdctn_over.png'" onmouseout="src='images/milkprdctn.png'"></a></td>
        <td><a href="MilkPayment&#MilkPayment"><input class="orangebutton" type="image" src="images/milkpayment.png" onmouseover="src='images/milkpayment_over.png'" onmouseout="src='images/milkpayment.png'"></a></td>
		<td><a href="NewMilkRate&#NewMilkRate"><input class="orangebutton" type="image" src="images/newmilkrate.png" onmouseover="src='images/newmilkrate_over.png'" onmouseout="src='images/newmilkrate.png'"></a></td>
		<td><a href="MilkPrice&#MilkPrice"><input class="orangebutton" type="image" src="images/milkprice.png" onmouseover="src='images/milkprice_over.png'" onmouseout="src='images/milkprice.png'"></a></td>
    	<td></td>
     </tr>
	<tr>
		<td><a href="NewBuyer&#NewBuyer"><input class="orangebutton" type="image" src="images/newbuyer.png" onmouseover="src='images/newbuyer_over.png'" onmouseout="src='images/newbuyer.png'"></a></td>
		<td><a href="ShowCustomerDetails&#ShowCustomerDetails"><input class="orangebutton" type="image" src="images/customerdetail.png" onmouseover="src='images/customerdetail_over.png'" onmouseout="src='images/customerdetail.png'"></a></td>
		<td><a href="SuspendCustomer&#SuspendCustomer"><input class="orangebutton" type="image" src="images/suspend_customer.png" onmouseover="src='images/suspend_customer_over.png'" onmouseout="src='images/suspend_customer.png'"></a></td>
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