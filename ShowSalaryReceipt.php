<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	 $salary_id	= $_SESSION['salary_id'];
	 $staff_id	= $_SESSION['staff_id'];
	
	
	$staff_sql = "SELECT * FROM gd_staff WHERE staff_id = '$staff_id' AND status = '1'";
	$staff_res = mysql_query($staff_sql);
	$staff_row = mysql_fetch_assoc($staff_res);
	
	$pymnt_sql = "SELECT * FROM gd_staffsalary WHERE salary_id = '$salary_id' AND staff_id = '$staff_id' AND status = '1' ORDER BY staff_id DESC
    LIMIT 1";
	
	$pymnt_res = mysql_query($pymnt_sql);
	$pymnt_row 	= mysql_fetch_assoc($pymnt_res);
	
	
					
					
					$join_date	=	$staff_row['joindate'];
					$jo_date = explode('-' , $join_date);
					switch($jo_date[1]){case '01':	$jo_mon = 'Jan';break;case '02':	$jo_mon = 'Feb';break;case '03':	$jo_mon = 'Mar';break;case '04':	$jo_mon = 'Apr';break;case '05':	$jo_mon = 'May';break;case '06':	$jo_mon = 'Jun';break;case '07':	$jo_mon = 'Jul';break;case '08':	$jo_mon = 'Aug';break;case '09':	$jo_mon = 'Sep';break;case '10':	$jo_mon = 'Oct';break;case '11':	$jo_mon = 'Nov';break;case '12':	$jo_mon = 'Dec';break;}

					$jdate 	= array($jo_date[2] , $jo_mon , $jo_date[0]);
					$joining_date = implode(' - ' ,$jdate);
					
					$py_date	=	$pymnt_row['salary_date'];
					$pyment_date = explode('-' , $py_date);
					switch($pyment_date[1]){case '01':	$pyment_mon = 'Jan';break;case '02':	$pyment_mon = 'Feb';break;case '03':	$pyment_mon = 'Mar';break;case '04':	$pyment_mon = 'Apr';break;case '05':	$pyment_mon = 'May';break;case '06':	$pyment_mon = 'Jun';break;case '07':	$pyment_mon = 'Jul';break;case '08':	$pyment_mon = 'Aug';break;case '09':	$pyment_mon = 'Sep';break;case '10':	$pyment_mon = 'Oct';break;case '11':	$pyment_mon = 'Nov';break;case '12':	$pyment_mon = 'Dec';break;}

					$pdate 	= array($pyment_date[2] , $pyment_mon , $pyment_date[0]);
					$pymnt_date = implode(' - ' ,$pdate);
?>	
<div style="width:100%">
  <hr />   <span><strong><strong>STAFF SALARY DETAILS</strong></strong></span>  <hr />    </div>
	
	    
	<div align="center" style="width:100%;font-size:16px; ">
    
<table class="milkdetails_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">
          <tr class="row2">
              <td><label>STAFF NAME</label></td>
              <td width="50">:</td>
              <td><label><?=$staff_row['name']?></label></td>
              <td><label>EMPLOYEE ID</label></td>
              <td width="50">:</td>
              <td><label><?=$staff_row['emp_id']?></label></td>
          </tr>
          <tr class="row2">
              <td><label>ADDRESS</label></td>
              <td width="50">:</td>
              <td><label><?=$staff_row['address']?></label></td>
              <td><label>PHONE</label></td>
              <td width="50">:</td>
              <td><label><?=$staff_row['phone']?></label></td>
          </tr>
          <tr class="row2">
              <td><label>DAILY SALARY</label></td>
              <td width="50">:</td>
              <td><label><?=$staff_row['salary']?></label></td>
              <td><label>JOINING DATE</label></td>
              <td width="50">:</td>
              <td><label><?=$joining_date?></label></td>
          </tr>
     </table>
<table class="milkdetails_table" align="center" width="100%" border="0" cellpadding="0" cellspacing="0">
          
          <tr class="row2">
              <td colspan="3"><hr /><hr /></td>
          </tr>
</table>
<table class="milkdetails_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">
          <tr class="row2">
              <td><label>SALARY DATE</label></td>
              <td width="50">:</td>
              <td><label><?=$pymnt_date?></label></td>
          </tr>

          <tr class="row2">
              <td><label>PREVIOUS BALANCE</label></td>
              <td width="50">:</td>
              <td><label><?=number_format($pymnt_row['prev_balance'],2,'.','')?></label></td>
          </tr>
          <tr class="row2">
              <td><label>AVAILABLE AMOUNT</label></td>
              <td width="50">:</td>
              <td><label><?=number_format($pymnt_row['avail_salary'],2,'.','')?></label></td>
          </tr>
          <tr class="row2">
              <td><label>PAID AMOUNT</label></td>
              <td width="50">:</td>
              <td style="color:#F00; font-size:18px; font-weight:bold"><label><?=number_format($pymnt_row['paid_amnt'],2,'.','')?></label></td>
          </tr>
          <tr class="row2">
              <td><label>BALANCE</label></td>
              <td width="50">:</td>
              <td><label><?=number_format($pymnt_row['balance'],2,'.','')?></label></td>
          </tr>
      
        <tr align="center" style="line-height:50px;" class="row2">
          <td colspan="8"><span style="color:#FFF"></span></td>
        </tr>
      </table>
</div>
	
<a href="PDF_SalaryReceipt"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>


	 <?php	 
        if(isset($_SESSION['gd_msg'])){?>
        	<script type="text/javascript" language="javascript">
			alert('<?=$_SESSION['gd_msg']?>');
			</script>
        <?php
        }		
		unset($_SESSION['gd_msg']); 



}

else{
	$_SESSION['gd_msg'] = "User Name / Password is not currect . Please type right user name / password and try again...";
?>
<script type="text/javascript">
<!--
window.location = "<?=$base_url?>/"
//-->
</script>
<?php }
////////////////////////////////////////////////
?>

