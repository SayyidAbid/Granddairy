<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{?>
<table align="center" cellpadding="5" cellspacing="5" id="ManageStaff">
	<tr>
		<td><a href="NewStaff&#NewStaff"><input class="orangebutton" type="image" src="images/newstaff.png" onmouseover="src='images/newstaff_over.png'" onmouseout="src='images/newstaff.png'"></a></td>
		<td><a href="Attendance&#Attendance"><input class="orangebutton" type="image" src="images/attendance.png" onmouseover="src='images/attendance_over.png'" onmouseout="src='images/attendance.png'"></a></td>
		<td><a href="ShowStaffDetails&#ShowStaffDetails"><input class="orangebutton" type="image" src="images/staffdetail.png" onmouseover="src='images/staffdetail_over.png'" onmouseout="src='images/staffdetail.png'"></a></td>
		<td><a href="StaffSalary&#StaffSalary"><input class="orangebutton" type="image" src="images/staffsalary.png" onmouseover="src='images/staffsalary_over.png'" onmouseout="src='images/staffsalary.png'"></a></td>
		<td><a href="forshow_AvailSalary&#forshow_AvailSalary"><input class="orangebutton" type="image" src="images/avil_salry.png" onmouseover="src='images/avil_salry_over.png'" onmouseout="src='images/avil_salry.png'"></a></td>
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