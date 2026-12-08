<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
?>
<table align="center" cellpadding="5" cellspacing="5" style="margin-top:0px" id="Reports">
      <tr>
          <td><a href="FarmStatistics&#FarmStatistics"><input class="orangebutton" type="image" src="images/statistics.png" onmouseover="src='images/statistics_over.png'" onmouseout="src='images/statistics.png'"></a></td>
          <td><a href="forwaitchart&#forwaitchart"><input class="orangebutton" type="image" src="images/wt_chart.png" onmouseover="src='images/wt_chart_over.png'" onmouseout="src='images/wt_chart.png'"></a></td>
          <td><a href="FeedingCalfDetails&#FeedingCalfDetails"><input class="orangebutton" type="image" src="images/feeding.png" onmouseover="src='images/feeding_over.png'" onmouseout="src='images/feeding.png'"></a></td>
          <td><a href="showNonProductiveCows&#showNonProductiveCows"><input class="orangebutton" type="image" src="images/non_cows.png" onmouseover="src='images/non_cows_over.png'" onmouseout="src='images/non_cows.png'"></a></td>
          <td><a href="forshow_milkyield&#forshow_milkyield"><input class="orangebutton" type="image" src="images/milk_yield.png" onmouseover="src='images/milk_yield_over.png'" onmouseout="src='images/milk_yield.png'"></a></td>
      </tr>
      <tr>
          <td><a href="forshow_CowSummary&#forshow_CowSummary"><input class="orangebutton" type="image" src="images/cowsummary.png" onmouseover="src='images/cowsummary_over.png'" onmouseout="src='images/cowsummary.png'"></a></td>
          <td><a href="forshow_MilkDetails&#forshow_MilkDetails"><input class="orangebutton" type="image" src="images/milkdetails_deldate.png" onmouseover="src='images/milkdetails_deldate_over.png'" onmouseout="src='images/milkdetails_deldate.png'"></a></td>
          <td><a href="forshow_MedicalDetails&#forshow_MedicalDetails"><input class="orangebutton" type="image" src="images/medical_details.png" onmouseover="src='images/medical_details_over.png'" onmouseout="src='images/medical_details.png'"></a></td>
          <td><a href="CalfDetails&#CalfDetails"><input class="orangebutton" type="image" src="images/calf_details.png" onmouseover="src='images/calf_details_over.png'" onmouseout="src='images/calf_details.png'"></a></td>
          <td><a href="CowDetails&#CowDetails"><input class="orangebutton" type="image" src="images/cowdetails.png" onmouseover="src='images/cowdetails_over.png'" onmouseout="src='images/cowdetails.png'"></a></td>
      </tr>
      <tr>
          <td><a href="forshow_Expence&#forshow_Expence"><input class="orangebutton" type="image" src="images/expence.png" onmouseover="src='images/expence_over.png'" onmouseout="src='images/expence.png'"></a></td>
          <td><a href="forshow_Income&#forshow_Income"><input class="orangebutton" type="image" src="images/income.png" onmouseover="src='images/income_over.png'" onmouseout="src='images/income.png'"></a></td>
          <td><a href="show_pregnancy_report&#show_pregnancy_report"><input class="orangebutton" type="image" src="images/pregnancy_report.png" onmouseover="src='images/pregnancy_report_over.png'" onmouseout="src='images/pregnancy_report.png'"></a></td>
          <td><a href="forshow_cashflow&#forshow_cashflow"><input class="orangebutton" type="image" src="images/cashflow.png" onmouseover="src='images/cashflow_over.png'" onmouseout="src='images/cashflow.png'"></a></td>
          <td><a href="forshow_PrftLoss&#forshow_PrftLoss"><input class="orangebutton" type="image" src="images/prft_loss.png" onmouseover="src='images/prft_loss_over.png'" onmouseout="src='images/prft_loss.png'"></a></td>
      </tr>
      <tr>
          <td><a href="forshow_SaleReport&#forshow_SaleReport"><input class="orangebutton" type="image" src="images/salereport.png" onmouseover="src='images/salereport_over.png'" onmouseout="src='images/salereport.png'"></a></td>
          <td><a href="forshow_MnthlySaleReport&#forshow_MnthlySaleReport"><input class="orangebutton" type="image" src="images/mnthlysalereport.png" onmouseover="src='images/mnthlysalereport_over.png'" onmouseout="src='images/mnthlysalereport.png'"></a></td>
          <td><a href="daily_ProductionSummary&#daily_Summary"><input class="orangebutton" type="image" src="images/production_summary.png" onmouseover="src='images/production_summary_over.png'" onmouseout="src='images/production_summary.png'"></a></td>
          <td><a href="daily_SalesSummary&#daily_Summary"><input class="orangebutton" type="image" src="images/sale_summary.png" onmouseover="src='images/sale_summary_over.png'" onmouseout="src='images/sale_summary.png'"></a></td>
          <td><a href="forshow_SaleReportbyDate&#forshow_SaleReportbyDate"><input class="orangebutton" type="image" src="images/salereport_bydate.png" onmouseover="src='images/salereport_bydateover.png'" onmouseout="src='images/salereport_bydate.png'"></a></td>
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
