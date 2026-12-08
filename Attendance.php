<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{?>
<script type="text/javascript">
$(function() {
	$( "#attendancedate" ).datepicker({
		changeMonth: true,
		changeYear: true,
		//yearRange: '-10'

	});
});
$(document).ready(function() {			
	$("#attendance_form").validationEngine()
});
</script>

   <div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="Attendance">ATTENDANCE</div>
<form action="<?=$base_url?>/frm_process/insert_attendance.php" method="post" class="attendance_form" name="attendance_form"  id="attendance_form" enctype="multipart/form-data">
<table class="attendance_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td><label>ATTENDANCE DATE</label></td>
    <td width="50">:</td>
    <td><input type="text" name="attendancedate" autocomplete="off" id="attendancedate" value="<?=date('d - M - Y')?>" style="width:150px;"/></td>
  </tr>
  <tr class="row2">
	<td colspan="3">
    	<table>
        	<tr>
            	<th colspan="5"><hr /></th>
            </tr>
            <tr>
                <th width="200px"><label>EMPLOYEE NAME</label></th>
                <th width="50px"></th>
                <th width="100px"><label>PRESENT</label></th>
                <th width="100px"><label>HALF DAY</label></th>
                <th width="100px"><label>ABSENT</label></th>
            </tr>
        	<tr>
            	<th colspan="5"><hr /></th>
            </tr>
  <?php
  $attendance_sql = "SELECT * FROM gd_staff WHERE 1 AND status = '1'";
  $attendance_res = mysql_query($attendance_sql);
  while($attendance_row = mysql_fetch_assoc($attendance_res)){?>
            <tr>
                <td><label><?=$attendance_row['name']?></label></td>
                <td width="50">:</td>
                <td align="center"><input type="radio" name="<?=$attendance_row['staff_id']?>" checked="checked" value="1" /></td>
                <td align="center"><input type="radio" name="<?=$attendance_row['staff_id']?>" value="2" /></td>
                <td align="center"><input type="radio" name="<?=$attendance_row['staff_id']?>" value="0" /></td>
            </tr>
<?php
  }?>
  		</table>
    </td>
  </tr>
  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SAVE" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</form>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

</div>
	 <?php	 
        if(isset($_SESSION['gd_msg'])){?>
        	<script type="text/javascript" language="javascript">
			alert('<?=$_SESSION['gd_msg']?>');
			</script>
        <?php
        }		
		unset($_SESSION['gd_msg']); 
		?>

<?php
}
else{
		$msg = "User Name / Password is not currect . Please type right user name / password and try again...";
		$_SESSION['gd_msg'] = $msg;
		header("Location:../index.php");
}?>

