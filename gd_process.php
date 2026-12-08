<?php
switch($gd_act)
{	

	case 'Home':
		include("CowRegistration.php");
		break;
	case 'backup':
		include("CowRegistration.php");
		break;
	case 'Alerts':
		include("Alerts.php");
		break;
	case 'Constants':
		include("Constants.php");
		break;
		
	case 'ManageMilk':
		include("ManageMilk.php");
		break;
	case 'MilkPrice':
		include("MilkPrice.php");
		break;
	case 'MilkPayment':
		include("MilkPayment.php");
		break;
	case 'show_MilkPymnt':
		include("show_MilkPymnt.php");
		break;
	case 'NewBuyer':
		include("NewBuyer.php");
		break;
	case 'MilkSale':
		include("MilkSale.php");
		break;
	case 'MilkProduction':
		include("MilkProduction.php");
		break;
	case 'SuspendCustomer':
		include("SuspendCustomer.php");
		break;
	case 'NewMilkRate':
		include("NewMilkRate.php");
		break;
	case 'EditRateDetails':
		include("EditRateDetails.php");
		break;
	case 'ShowCustomerDetails':
		include("ShowCustomerDetails.php");
		break;
	case 'EditCustomerDetails':
		include("EditCustomerDetails.php");
		break;

	case 'ManageStaff':
		include("ManageStaff.php");
		break;
	case 'NewStaff':
		include("NewStaff.php");
		break;
	case 'Attendance':
		include("Attendance.php");
		break;
	case 'ShowStaffDetails':
		include("ShowStaffDetails.php");
		break;
	case 'StaffSalary':
		include("StaffSalary.php");
		break;
	case 'EditStaffDetails':
		include("EditStaffDetails.php");
		break;
	case 'ShowSalaryReceipt':
		include("ShowSalaryReceipt.php");
		break;

		
	case 'ManageCow':
		include("ManageCow.php");
		break;
	case 'CowRegistration':
		include("CowRegistration.php");
		break;
	case 'CattleRegistration':
		include("CattleRegistration.php");
		break;
	case 'ShowCowDetails':
		include("ShowCowDetails.php");
		break;
	case 'EditCowDetails':
		include("EditCowDetails.php");
		break;
	case 'ShowCalfDetails':
		include("ShowCalfDetails.php");
		break;
	case 'EditCalfDetails':
		include("EditCalfDetails.php");
		break;
	case 'CalfSale':
		include("CalfSale.php");
		break;
	case 'CalfSaleincome':
		include("CalfSaleincome.php");
		break;
	case 'CalfDetails':
		include("CalfDetails.php");
		break;
	case 'CurrentCalfDetails':
		include("CurrentCalfDetails.php");
		break;
	case 'MeturedCalfDetails':
		include("MeturedCalfDetails.php");
		break;
	case 'SoldCalfDetails':
		include("SoldCalfDetails.php");
		break;
	case 'Meture':
		include("Meture.php");
		break;
	case 'DoctorsVisit':
		include("DoctorsVisit.php");
		break;
	case 'Injection':
		include("Injection.php");
		break;
	case 'Delivery':
		include("Delivery.php");
		break;
	case 'CowDetails':
		include("CowDetails.php");
		break;
	case 'CalfWeight':
		include("CalfWeight.php");
		break;

		
	case 'FoodList':
		include("FoodList.php");
		break;

	case 'ManageFarm':
		include("ManageFarm.php");
		break;
	case 'Expence':
		include("Expence.php");
		break;
	case 'Income':
		include("Income.php");
		break;
	case 'FarmAddress':
		include("FarmAddress.php");
		break;
	case 'PDFfooter':
		include("pdffooter.php");
		break;

	case 'Reports':
		include("Reports.php");
		break;

	case 'show_MnthlySaleReport':
		include("show_MnthlySaleReport.php");
		break;
	case 'show_SaleReport':
		include("show_SaleReport.php");
		break;
	case 'show_MilkDetails':
		include("show_MilkDetails.php");
		break;
	case 'show_CowSummary':
		include("show_CowSummary.php");
		break;
	case 'show_MedicalDetails':
		include("show_MedicalDetails.php");
		break;
	case 'show_Expence':
		include("show_Expence.php");
		break;
	case 'show_Income':
		include("show_Income.php");
		break;
	case 'show_PrftLoss':
		include("show_PrftLoss.php");
		break;
	case 'show_Cashflow':
		include("show_Cashflow.php");
		break;
	case 'ShowAvailableSalary':
		include("ShowAvailableSalary.php");
		break;

	case 'forshow_AvailSalary':
		include("forshow_AvailSalary.php");
		break;
	case 'forshow_CowSummary':
		include("forshow_CowSummary.php");
		break;
	case 'forshow_MilkDetails':
		include("forshow_MilkDetails.php");
		break;
	case 'forshow_MedicalDetails':
		include("forshow_MedicalDetails.php");
		break;
	case 'forshow_Expence':
		include("forshow_Expence.php");
		break;
	case 'forshow_Income':
		include("forshow_Income.php");
		break;
	case 'forshow_PrftLoss':
		include("forshow_PrftLoss.php");
		break;
	case 'forshow_cashflow':
		include("forshow_cashflow.php");
		break;
	case 'forshow_SaleReport':
		include("forshow_SaleReport.php");
		break;
	case 'forshow_MnthlySaleReport':
		include("forshow_MnthlySaleReport.php");
		break;
	case 'forshow_SaleReportbyDate':
		include("forshow_SaleReportbyDate.php");
		break;
	case 'forwaitchart':
		include("forwaitchart.php");
		break;
		
		
	case 'PDF_MnthlySaleReport':
		include("PDF_MnthlySaleReport.php");
		break;
	case 'PDF_SaleReport':
		include("PDF_SaleReport.php");
		break;
	case 'PDF_MilkPymnt':
		include("PDF_MilkPymnt.php");
		break;
	case 'PDF_SalaryReceipt':
		include("PDF_SalaryReceipt.php");
		break;
	case 'PDF_Cashflow':
		include("PDF_Cashflow.php");
		break;
	case 'PDF_PrftLoss':
		include("PDF_PrftLoss.php");
		break;
	case 'PDF_Expence':
		include("PDF_Expence.php");
		break;
	case 'PDF_Income':
		include("PDF_Income.php");
		break;
	case 'PDF_MedicalDetails':
		include("PDF_MedicalDetails.php");
		break;
	case 'PDF_MilkDetails':
		include("PDF_MilkDetails.php");
		break;
	case 'PDF_CowSummary':
		include("PDF_CowSummary.php");
		break;
	case 'PDF_FoodList':
		include("PDF_FoodList.php");
		break;
	case 'PDF_SoldCalfDetails':
		include("PDF_SoldCalfDetails.php");
		break;
	case 'PDF_CurrentCalfDetails':
		include("PDF_CurrentCalfDetails.php");
		break;
	case 'PDF_MeturedCalfDetails':
		include("PDF_MeturedCalfDetails.php");
		break;
	case 'PDF_Pregnancy_report':
		include("PDF_Pregnancy_report.php");
		break;
	case 'PDF_CowDetails':
		include("PDF_CowDetails.php");
		break;
	case 'PDF_DailySaleReport':
		include("PDF_DailySaleReport.php");
		break;
		
		
	case 'daily_ProductionSummary':
		include("daily_ProductionSummary.php");
		break;
	case 'daily_Summary':
		include("daily_Summary.php");
		break;
	case 'PDF_DailyProductionSummary':
		include("PDF_DailyProductionSummary.php");
		break;
	case 'daily_SalesSummary':
		include("daily_SalesSummary.php");
		break;
	case 'daily_SummarySales':
		include("daily_SummarySales.php");
		break;
	case 'daily_Sales':
		include("daily_Sales.php");
		break;
	case 'show_pregnancy_report':
		include("show_pregnancy_report.php");
		break;
	case 'show_calfWeightChart':
		include("show_calfWeightChart.php");
		break;
	case 'PDF_CalfWeightChart':
		include("PDF_CalfWeightChart.php");
		break;
	case 'forshow_milkyield':
		include("forshow_milkyield.php");
		break;
	case 'show_milkyield':
		include("show_milkyield.php");
		break;
	case 'PDF_Milkyield':
		include("PDF_Milkyield.php");
		break;
	case 'FeedingCalfDetails':
		include("FeedingCalfDetails.php");
		break;
	case 'PDF_FeedingCalfDetails':
		include("PDF_FeedingCalfDetails.php");
		break;
	case 'showNonProductiveCows':
		include("showNonProductiveCows.php");
		break;
	case 'PDF_Nonproductivecows':
		include("PDF_Nonproductivecows.php");
		break;
	case 'PDF_Farmstatistics':
		include("PDF_Farmstatistics.php");
		break;

	case 'FarmStatistics':
		include("FarmStatistics.php");
		break;
		
	
	
	default:
		include("Alerts.php");
		break;

}?>