    <!-- Simple tip begins -->
    <link rel="stylesheet" type="text/css" href="<?=$base_url?>/css/jquery_simpletip.css" />
    <!--[if lt IE 7]>
    <style type="text/css">
        .pngfix { behavior: url(<?=$base_url?>/pngfix/iepngfix.htc);}
        .tooltip{width:200px;};
    </style>
    <![endif]-->
    <script type="text/javascript" src="<?=$base_url?>/js/jquery.simpletip-1.3.1.pack.js"></script>
    <script type="text/javascript" src="<?=$base_url?>/js/script.js"></script>
    <!-- Simple tip ends -->

<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
$i = 0;

	//$cow_sql	= "SELECT DISTINCT cowid FROM `gd_milkproduction` WHERE 1 ORDER BY cowid";
	$cow_sql	= "SELECT DISTINCT cattle_id FROM `gd_cattle` WHERE 1 AND status = '3' ORDER BY gender ASC , dob ASC";

	$cow_res	= mysql_query($cow_sql);?>
    
<div align="center">

<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="SoldCalfDetails">SOLD CALVES DETAILS</div>

<div align="center" style="width:100%;"><hr /></div>
<div align="center" style="width:100%; font-size:14px; font-weight:bold;color:#008cc4;">LIST OF CALVES</div>
<div align="center" style="width:100%;"><hr /></div>

<table class="cow_table" align="center" width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr class="row11">
    <th><label>Sl No:</label></th><th><label>CALF NUMBER</label></th><th><label>COW NUMBER(Mother)</label></th><th><label>DATE OF BIRTH</label></th><th><label>DATE OF SALE</label></th><th><label>GENDER</label></th><th><label>AMOUNT</label></th>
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
</table>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

<a href="PDF_SoldCalfDetails"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>
</div>		
<script language="javascript">
function confirm_del()
{
	if(confirm("Are you sure ?"))
	{ return true;}
  	else
	{ return false;}
}
</script>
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
