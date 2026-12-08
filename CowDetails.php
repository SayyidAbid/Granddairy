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
	$cow_sql	= "SELECT DISTINCT cowid FROM `gd_cowreg` WHERE 1 AND status = '1' ORDER BY ABS(cow_num)";

	$cow_res	= mysql_query($cow_sql);?>
    
<div align="center">

<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="CowDetails">COW DETAILS</div>

<div align="center" style="width:100%;"><hr /></div>
<div align="center" style="width:100%; font-size:14px; font-weight:bold;color:#008cc4;">LIST OF COWS</div>
<div align="center" style="width:100%;"><hr /></div>

<table class="cow_table" align="center" width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr class="row11">
    <th><label>Sl No:</label></th><th><label>COW NUMBER</label></th><th><label>LAST DELIVERY DATE</label></th><th><label>LAST INJECTION DATE</label></th><th><label>LAST DATE OF MILK PRODUCTION</label></th><th><label>MILK OF LAST DAY</label></th><th><label>TOTAL MILK</label></th>
  </tr>
<?php
$class_row 	= 'row11';
	while($cow_row = mysql_fetch_assoc($cow_res)){
		$i+=1;
		$cowid = $cow_row['cowid'];
		
		$cowreg_sql1	= "SELECT cow_num FROM `gd_cowreg` WHERE cowid = '$cowid'";
		$cowreg_res1	=	mysql_query($cowreg_sql1);
		$cowreg_row1	=	mysql_fetch_assoc($cowreg_res1);
		
				if($class_row == 'row11'){
					$class_row 	= 'row22';
				}
				else if($class_row == 'row22'){
					$class_row 	= 'row11';
				}
$inj_date_res = mysql_query("SELECT inj_date FROM gd_injection WHERE cowid = '$cowid' ORDER BY inj_id DESC LIMIT 1 ");
$inj_date_row = mysql_fetch_assoc($inj_date_res);

$del_date_res = mysql_query("SELECT deliv_date FROM gd_delivery WHERE cowid = '$cowid' ORDER BY deliv_id DESC LIMIT 1 ");
$del_date_row = mysql_fetch_assoc($del_date_res);

if(mysql_num_rows($inj_date_res)>0){
	$injdate = date('d - M - Y',strtotime($inj_date_row['inj_date']));
}
else{
	$injdate = '-';
}
if(mysql_num_rows($del_date_res)>0){
	$deldate = date('d - M - Y',strtotime($del_date_row['deliv_date']));
}
else{
	$deldate = '-';
}

$date_sql = "SELECT DISTINCT pdctn_date FROM gd_milkproduction WHERE status = '1' AND cowid = '$cowid' ORDER BY pdctn_date DESC limit 10";
$date_res = mysql_query($date_sql);
$date_row = mysql_fetch_assoc($date_res);

$fdate = $date_row['pdctn_date'];

if(mysql_num_rows($date_res)>0){
	$pdctndate = date('d - M - Y',strtotime($fdate));
}
else{
	$pdctndate = '-';
}

$tday_milk = 0;
	  $total=0;

      $sql_tot = "SELECT lit from gd_milkproduction where status='1' AND cowid='$cowid'";
	  $result_tot = mysql_query($sql_tot);
	  while($rows_tot = mysql_fetch_assoc($result_tot)){
		  
	  	$total += $rows_tot['lit'];
	  }
      $sql1="SELECT lit from gd_milkproduction where status='1' AND cowid='$cowid' AND pdctn_time='1' AND pdctn_date='".$fdate."' ORDER BY pdctnid DESC LIMIT 0,1";
      $sql2="SELECT lit from gd_milkproduction where status='1' AND cowid='$cowid' AND pdctn_time='2' AND pdctn_date='".$fdate."' ORDER BY pdctnid DESC LIMIT 0,1";
	  $res1 = mysql_query($sql1);
	  $res2 = mysql_query($sql2);
	  
	  if(mysql_num_rows($res1)>0){
		  $row1 = mysql_fetch_assoc($res1);
		  $tday_milk += $row1['lit'];
	  }
	  if(mysql_num_rows($res2)>0){
		  $row2 = mysql_fetch_assoc($res2);
		  $tday_milk += $row2['lit'];
	  }
	  
	//  $total=$total+$rows1['lit'];
//	  $morning_total=$morning_total+$rows1['lit'];

?>
  <tr valign="middle" align="center" class="<?=$class_row?>" style="line-height:40px">
    <td><label><?=$i?></label></td><td><label><?=$cowreg_row1['cow_num']?></label></td><td><label><?=$deldate?></label></td><td><label><?=$injdate?></label></td><td><label><?=$pdctndate?></label></td><td><label><?=$tday_milk?></label></td><td><label><?=$total?></label></td>
  </tr>
<?php	}

?>
</table>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
<a href="PDF_CowDetails"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>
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
