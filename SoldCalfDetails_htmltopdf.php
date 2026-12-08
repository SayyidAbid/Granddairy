<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
$i = 0;

	//$cow_sql	= "SELECT DISTINCT cowid FROM `gd_milkproduction` WHERE 1 ORDER BY cowid";
	$cow_sql	= "SELECT DISTINCT cattle_id FROM `gd_cattle` WHERE 1 AND status = '3' ORDER BY gender ASC , dob ASC";

	$cow_res	= mysql_query($cow_sql);?>
<style>
td{border:none;}
th{border:none; color:#309}
.row2 td{
	line-height:25px;
	vertical-align:middle;
}
.row3 td{
	color:#F00;
	font-weight:bold;
	font-size:18px;
	line-height:25px;
	vertical-align:middle;
}
</style>
<?php
$adr_sql = "SELECT * FROM gd_farmadress WHERE status = '1'";
$adr_res = mysql_query($adr_sql);
$adr_row = mysql_fetch_assoc($adr_res);
?>	
	
<page backtop="5mm" backbottom="5mm" backleft="5mm" backright="5mm">
	    
	<div align="center" style="width:100%; font-weight:bold;color:#008cc4;" id="show_MilkPymnt">
    <span style="font-size:24px;"><?=$adr_row['farmname']?></span><br />
    <span style="font-size:18px;"><?=$adr_row['adr1']?></span><br />
    <span style="font-size:14px;"><?=$adr_row['adr2']?></span><br />
    </div>
    

<div style="width:100%">
  <hr />   <span><strong><strong>SOLD CALVES DETAILS</strong></strong></span>  <hr />    </div>
<div align="center">
    <table cellspacing="5" style="width: 100%; text-align: center; font-size: 11pt;">
  <tr><th style="width: 5%;">Sl.No.</th>    <th style="width: 15%;">CALF NUMBER</th>   <th  style="width: 15%;">COW NUMBER (Mother)</th>    <th style="width: 20%;">DATE OF BIRTH</th>   <th style="width: 20%;">DATE OF SALE</th>  <th style="width: 10%;">GENDER</th>  <th style="width: 15%;">AMOUNT</th>     </tr>
      <tr>
    	<td colspan="7"> <hr /></td>
    </tr>    
<?php
$class_row 	= 'row11';
	while($cow_row = mysql_fetch_assoc($cow_res)){
		$i+=1;
		$cattle_id 		= $cow_row['cattle_id'];
		
		$cowreg_sql	= "SELECT * FROM `gd_cattle` WHERE status = '3' AND cattle_id = '$cattle_id'";
		$cowreg_res	=	mysql_query($cowreg_sql);
		$cowreg_row	=	mysql_fetch_assoc($cowreg_res);

		$cowid 		= $cowreg_row['mother_id'];

		$cowreg_sql1	= "SELECT cow_num FROM `gd_cowreg` WHERE cowid = '$cowid'";
		$cowreg_res1	=	mysql_query($cowreg_sql1);
		$cowreg_row1	=	mysql_fetch_assoc($cowreg_res1);
		
		
		$calf_sql1	= "SELECT * FROM `gd_caff_brief_detail` WHERE caff_id = '$cattle_id'";
		$calf_res1	=	mysql_query($calf_sql1);
		$calf_row1	=	mysql_fetch_assoc($calf_res1);
		
		$income_meture_id = $calf_row1['income_meture_id'];
		
		$income_sql1	= "SELECT total,incomedate FROM `gd_income` WHERE income_ID = '$income_meture_id'";
		$income_res1	=	mysql_query($income_sql1);
		$income_row1	=	mysql_fetch_assoc($income_res1);

				if($class_row == 'row11'){
					$class_row 	= 'row22';
				}
				else if($class_row == 'row22'){
					$class_row 	= 'row11';
				}



$dop = explode('-' , $cowreg_row['dob']);
switch($dop[1]){case '01':	$dopmon = 'Jan';break;case '02':	$dopmon = 'Feb';break;case '03':	$dopmon = 'Mar';break;case '04':	$dopmon = 'Apr';break;case '05':	$dopmon = 'May';break;case '06':	$dopmon = 'Jun';break;case '07':	$dopmon = 'Jul';break;case '08':	$dopmon = 'Aug';break;case '09':	$dopmon = 'Sep';break;case '10':	$dopmon = 'Oct';break;case '11':	$dopmon = 'Nov';break;case '12':	$dopmon = 'Dec';break;}

$dopd 	= array($dop[2], $dopmon, $dop[0]);
$dobirth = implode(' - ',$dopd);

$dos = explode('-' , $income_row1['incomedate']);
switch($dos[1]){case '01':	$dosmon = 'Jan';break;case '02':	$dosmon = 'Feb';break;case '03':	$dosmon = 'Mar';break;case '04':	$dosmon = 'Apr';break;case '05':	$dosmon = 'May';break;case '06':	$dosmon = 'Jun';break;case '07':	$dosmon = 'Jul';break;case '08':	$dosmon = 'Aug';break;case '09':	$dosmon = 'Sep';break;case '10':	$dosmon = 'Oct';break;case '11':	$dosmon = 'Nov';break;case '12':	$dosmon = 'Dec';break;}

$dosd 	= array($dos[2], $dosmon, $dos[0]);
$dosale = implode(' - ',$dosd);

?>
  <tr valign="middle" align="center" class="<?=$class_row?>" style="line-height:40px">
    <td><label><?=$i?></label></td><td><label><?=$cowreg_row['cattle_num']?></label></td><td><label><?=$cowreg_row1['cow_num']?></label></td><td><label><?=$dobirth?></label></td><td><label><?=$dosale?></label></td><td><label><?php if($cowreg_row['gender']==0){ echo "FEMALE";} else if($cowreg_row['gender']==1){ echo "Male";}?></label></td><td><label><?=number_format($income_row1['total'],2,'.',',')?></label></td>
  </tr>
<?php	}

?>
      <tr>
    	<td colspan="7"> <hr /></td>
    </tr>    
</table>
</div>		
</page>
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
<?php }
////////////////////////////////////////////////
?>
