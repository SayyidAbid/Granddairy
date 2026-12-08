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

<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="ShowCowDetails">COW DETAILS</div>

<div align="center" style="width:100%;"><hr /></div>
<div align="center" style="width:100%; font-size:14px; font-weight:bold;color:#008cc4;">LIST OF COWS</div>
<div align="center" style="width:100%;"><hr /></div>

<table class="cow_table" align="center" width="100%" border="0" cellpadding="10px" cellspacing="0">

  <tr class="row11">
    <th><label>Sl No:</label></th><th><label>COW NUMBER</label></th><th><label>DATE OF PURCHASE</label></th><th><label>PURCHASE ADDRESS</label></th><th><label>AMOUNT</label></th><th><label>MISC CHARGE</label></th><th></th><th colspan="2">ACTIONS</th>
  </tr>
<?php
$class_row 	= 'row11';
	while($cow_row = mysql_fetch_assoc($cow_res)){
		$i+=1;
		$cowid 		= $cow_row['cowid'];
		
		$cowreg_sql	= "SELECT * FROM `gd_cowreg` WHERE status = '1' AND cowid = '$cowid'";
		$cowreg_res	=	mysql_query($cowreg_sql);
		$cowreg_row	=	mysql_fetch_assoc($cowreg_res);
				if($class_row == 'row11'){
					$class_row 	= 'row22';
				}
				else if($class_row == 'row22'){
					$class_row 	= 'row11';
				}



$dop = explode('-' , $cowreg_row['dop']);
switch($dop[1]){case '01':	$dopmon = 'Jan';break;case '02':	$dopmon = 'Feb';break;case '03':	$dopmon = 'Mar';break;case '04':	$dopmon = 'Apr';break;case '05':	$dopmon = 'May';break;case '06':	$dopmon = 'Jun';break;case '07':	$dopmon = 'Jul';break;case '08':	$dopmon = 'Aug';break;case '09':	$dopmon = 'Sep';break;case '10':	$dopmon = 'Oct';break;case '11':	$dopmon = 'Nov';break;case '12':	$dopmon = 'Dec';break;}

$dopd 	= array($dop[2], $dopmon, $dop[0]);
$dopurchase = implode(' - ',$dopd);

?>
  <tr valign="middle" align="center" class="<?=$class_row?>">
    <td><label><?=$i?></label></td><td><label><?=$cowreg_row['cow_num']?></label></td><td><label><?=$dopurchase?></label></td><td align="left"><label><?=$cowreg_row['frm']?></label></td><td><label><?=$cowreg_row['amount']?></label></td><td><label><?=$cowreg_row['misc']?></label></td><td><span class="product"><img align="right" src="cowphotos/<?=$cowreg_row['photo']?>" alt="<?=htmlspecialchars($cowreg_row['cow_num'])?>" width="75" height="75" class="pngfix" /></span></td><td><a href="EditCowDetails&cowid=<?=$cowid?>#EditCowDetails"><img src="images/b_edit.png" alt="Edit Cow Details" title="Edit Cow Details" /></a></td><td><a href="<?=$base_url?>/frm_process/delete_cow.php?cowid=<?=$cowid?>" onclick="return confirm_del();"><img src="images/b_drop.png" alt="Delete Cow Details" title="Delete Cow Details" /></a></td>
  </tr>
<?php	}

?>
</table>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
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
