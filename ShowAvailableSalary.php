<?php
require_once("includes/config.php");		
	$staff_id	= addslashes(trim($_REQUEST['staff_id']));
	$stdate		= addslashes(trim($_REQUEST['start_date']));
	$eddate		= addslashes(trim($_REQUEST['end_date']));
	//$saldate	= '18 - Dec - 2012';
				$full_sal = 0;$half_sal = 0;$avail_sal = 0;$paid_amnt = 0;
	
	$sdate 		= explode(' - ' , $stdate);
	switch($sdate[1]){case 'Jan':	$sdatemon = '01';break;case 'Feb':	$sdatemon = '02';break;case 'Mar':	$sdatemon = '03';break;case 'Apr':	$sdatemon = '04';break;case 'May':	$sdatemon = '05';break;case 'Jun':	$sdatemon = '06';break;case 'Jul':	$sdatemon = '07';break;case 'Aug':	$sdatemon = '08';break;case 'Sep':	$sdatemon = '09';break;case 'Oct':	$sdatemon = '10';break;case 'Nov':	$sdatemon = '11';break;case 'Dec':	$sdatemon = '12';break;}
	$sdated 	= array($sdate[2], $sdatemon, $sdate[0]);
	$start_date= implode('-',$sdated);

	$edate 		= explode(' - ' , $eddate);
	switch($edate[1]){case 'Jan':	$edatemon = '01';break;case 'Feb':	$edatemon = '02';break;case 'Mar':	$edatemon = '03';break;case 'Apr':	$edatemon = '04';break;case 'May':	$edatemon = '05';break;case 'Jun':	$edatemon = '06';break;case 'Jul':	$edatemon = '07';break;case 'Aug':	$edatemon = '08';break;case 'Sep':	$edatemon = '09';break;case 'Oct':	$edatemon = '10';break;case 'Nov':	$edatemon = '11';break;case 'Dec':	$edatemon = '12';break;}
	$edated 	= array($edate[2], $edatemon, $edate[0]);
	$end_date= implode('-',$edated);

	
		$staffname_sql 	= "SELECT * FROM gd_staff WHERE staff_id = '$staff_id'";
		$staffname_res	= mysql_query($staffname_sql);
		$num_rows		= mysql_num_rows($staffname_res);
		if($num_rows > 0){
			$staffname_row	=	mysql_fetch_assoc($staffname_res);
			
			$empID		= $staffname_row['emp_id'];
			
			$name 			= $staffname_row['name']; 
			$address 		= $staffname_row['address'];
			$phone			= $staffname_row['phone'];
			$salary			= $staffname_row['salary'];
			
			$doj 			= explode('-' , $staffname_row['joindate']);

			switch($doj[1]){case '01':	$dojmon = 'Jan';break;case '02':	$dojmon = 'Feb';break;case '03':	$dojmon = 'Mar';break;case '04':	$dojmon = 'Apr';break;case '05':	$dojmon = 'May';break;case '06':	$dojmon = 'Jun';break;case '07':	$dojmon = 'Jul';break;case '08':	$dojmon = 'Aug';break;case '09':	$dojmon = 'Sep';break;case '10':	$dojmon = 'Oct';break;case '11':	$dojmon = 'Nov';break;case '12':	$dojmon = 'Dec';break;}

			$dojd 			= array($doj[2], $dojmon, $doj[0]);
			$dojoin 		= implode(' - ',$dojd);
			
			
				$fatte_query		= mysql_fetch_assoc(mysql_query("SELECT COUNT(attendance) as full_attendance FROM gd_staffattendance WHERE staff_id = '$staff_id' AND attendance = '1' AND attendance_date >= '$start_date' AND attendance_date <= '$end_date' AND status = '1'"));
				$hatte_query		= mysql_fetch_assoc(mysql_query("SELECT COUNT(attendance) as half_attendance FROM gd_staffattendance WHERE staff_id = '$staff_id' AND attendance = '2' AND attendance_date >= '$start_date' AND attendance_date <= '$end_date' AND status = '1'"));
				
				$full_atte_count 	= $fatte_query['full_attendance'];
				$half_atte_count 	= $hatte_query['half_attendance'];
				
				$prev_bal			= 0;
				$full_sal			= $full_atte_count * $salary;
				$half_sal			= $half_atte_count * ($salary / 2);
				$avail_sal			= $full_sal + $half_sal;
				$paid_amnt			= $avail_sal;
				$balance			= 0;
					
		}

	?>
 <div align="center">
<div align="center" style="width:100%;"><hr></div>
<div align="center" style="width:100%;font-size:18px;color:#008cc4;" id="ShowAvailableSalary">AVAILABLE STAFF SALARY from <?=$stdate?> to <?=$eddate?></div>
<div align="center" style="width:100%;"><hr></div>
<table class="staffsalary_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">
  <tr class="row2">
    <td><label>STAFF NAME</label></td>
    <td width="50px">:</td>
    <td><?=$name?></td>
    <td><label>EMPLOYEE ID</label></td>
    <td width="50px">:</td>
    <td><?=$empID?></td>
  </tr>
  
  <tr class="row2">
    <td><label>PHONE</label></td>
    <td>:</td>
    <td><?=$phone?></td>
    <td style="vertical-align:middle"><label>ADDRESS</label></td>
    <td>:</td>
    <td><?=$address?></td>
    
  </tr>
  <tr class="row2">
    <td><label>DAILY SALARY</label></td>
    <td>:</td>
    <td><?=number_format($salary,2,'.','')?></td>
    <td style="vertical-align:middle"><label>JOINING DATE</label></td>
    <td>:</td>
    <td><?=$dojoin?></td>
    
  </tr>
  <input type="hidden" name="staff_id" id="staff_id"/>

</table>
<div align="center" style="width:650px; margin-top:20px">
	<div style="width:500px; float:left">
            <table class="staffsalary_table" align="" width="400" border="0" cellpadding="0" cellspacing="0">
              <tr class="row2">
                <td><label>FULL DAY ATTENDANCE</label></td>
                <td width="50">:</td>
                <td><?=$full_atte_count?> days</td>
              </tr>
              <tr class="row2">
                <td><label>HALF DAY ATTENDANCE</label></td>
                <td width="50">:</td>
                <td><?=$half_atte_count?> days</td>
              </tr>
              <tr class="row2">
                <td><label>FULL DAY SALARY</label></td>
                <td width="50">:</td>
                <td><?=number_format($full_sal,2,'.','')?></td>
              </tr>
              <tr class="row2">
                <td><label>HALF DAY SALARY</label></td>
                <td width="50">:</td>
                <td><?=number_format($half_sal,2,'.','')?></td>
              </tr>
            
              <tr class="row2">
                <td><label>AVAILABLE SALARY</label></td>
                <td width="50">:</td>
                <td><?=number_format($avail_sal,2,'.','')?></td>
              </tr>
              
            </table>
		</div>
</div>

</div>

<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
