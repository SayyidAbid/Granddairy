<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$start_date = $_REQUEST['start_date'];
	$end_date	= $_REQUEST['end_date'];

	$from_date 	= date('Y-m-d',strtotime($start_date));
	$to_date 	= date('Y-m-d',strtotime($end_date));
 	
	$i = 0;

	$cow_sql	= "SELECT DISTINCT cowid FROM `gd_cowreg` WHERE 1 AND status = '1' ORDER BY ABS(cow_num)";
	$cow_res	= mysql_query($cow_sql);?>
    
<div align="center">

<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="show_milkyield">MILK YIELD REPORT</div>

<div align="center" style="width:100%;"><hr /></div>
<div align="center" style="width:100%; font-size:14px; font-weight:bold;color:#008cc4;">MILK YIELD REPORT ( <?=$start_date?> to <?=$end_date?> ) - high to low</div>
<div align="center" style="width:100%;"><hr /></div>

<table class="cow_table" align="center" width="100%" border="0" cellpadding="10px" cellspacing="0">

  <tr class="row11">
    <th><label>Sl No:</label></th><th><label>COW NUMBER</label></th><th><label>TOTAL MILK</label></th><th><label>HIGHEST MILK (in one day)</label></th><th><label>LOWEST MILK (in one day)</label></th>
  </tr>
<?php
$class_row 	= 'row11';
	while($cow_row = mysql_fetch_assoc($cow_res)){
		$i+=1;
		$tot_milk = '';
		$cowid 		= $cow_row['cowid'];
		
		//$arr[$cowid]['sl_no'] = $i;
		$arr[$i]['sl_no'] = $i;
		
	//$cowreg_sql    = "SELECT * from gd_cowreg cow left join gd_milkproduction mp on cow.cowid=$cowid where  mp.status='1' AND mp.pdctn_date >= '$from_date' AND mp.pdctn_date <= '$to_date' ORDER BY mp.lit DESC";
		$cowreg_sql	= "SELECT * FROM `gd_cowreg` WHERE status = '1' AND cowid = '$cowid'";
		$cowreg_res	=	mysql_query($cowreg_sql);
		$cowreg_row	=	mysql_fetch_assoc($cowreg_res);
		
		
		//$arr[$cowid]['cow_num'] = 	$cowreg_row['cow_num'];
		$arr[$i]['cow_num'] = 	$cowreg_row['cow_num'];

      	$himilk_sql = "SELECT * from gd_milkproduction where status='1' AND cowid='".$cowid."' AND  pdctn_date >= '$from_date' AND pdctn_date <= '$to_date' ORDER BY lit DESC LIMIT 0,1";
		$himilk_res = mysql_query($himilk_sql);
		if(mysql_num_rows($himilk_res)>0){
			$himilk_row = mysql_fetch_assoc($himilk_res);
			$high_milk = $himilk_row['lit'];
		}
		else{
			$high_milk = '';
		}

		//$arr[$cowid]['high_milk'] = 	$high_milk;
		$arr[$i]['high_milk'] = 	$high_milk;

      	$lomilk_sql = "SELECT * from gd_milkproduction where status='1' AND cowid='".$cowid."' AND  pdctn_date >= '$from_date' AND pdctn_date <= '$to_date' ORDER BY lit ASC LIMIT 0,1";
		$lomilk_res = mysql_query($lomilk_sql);
		if(mysql_num_rows($lomilk_res)>0){
			$lomilk_row = mysql_fetch_assoc($lomilk_res);
			$low_milk = $lomilk_row['lit'];
		}
		else{
			$low_milk = '';
		}

		//$arr[$cowid]['low_milk'] = 	$low_milk;
		$arr[$i]['low_milk'] = 	$low_milk;

      	$totmilk_sql = "SELECT * from gd_milkproduction where status='1' AND cowid='".$cowid."' AND  pdctn_date >= '$from_date' AND pdctn_date <= '$to_date'";
		$totmilk_res = mysql_query($totmilk_sql);
		if(mysql_num_rows($totmilk_res)>0){
			while($totmilk_row = mysql_fetch_assoc($totmilk_res)){
				$tot_milk += $totmilk_row['lit'];
			}
		}
		else{
			$tot_milk = '';
		}

		//$arr[$cowid]['tot_milk'] = 	$tot_milk;
		$arr[$i]['tot_milk'] = 	$tot_milk;

				if($class_row == 'row11'){
					$class_row 	= 'row22';
				}
				else if($class_row == 'row22'){
					$class_row 	= 'row11';
				}
				

?>
<?php	}

function aasort (&$array, $key) {
    $sorter=array();
    $ret=array();
    reset($array);
    foreach ($array as $ii => $va) {
        $sorter[$ii]=$va[$key];
    }
    arsort($sorter);
    foreach ($sorter as $ii => $va) {
        $ret[$ii]=$array[$ii];
    }
    $array=$ret;
}

aasort($arr,'tot_milk');


$_SESSION['milk_yield'] = $arr;
$j = 0;
foreach($arr as $value){
$j++;
		?>

  <tr valign="middle" align="center" class="<?=$class_row?>">
    <td><label><?=$j?></label></td><td><label><?=$value['cow_num']?></label></td><td><label><?php if($value['tot_milk']==''){echo '-';}else{ echo number_format($value['tot_milk'],3,'.','') . ' lit';}?></label></td><td><label><?php if($value['high_milk']==''){echo '-';}else{ echo number_format($value['high_milk'],3,'.','') . ' lit';}?></label></td><td><label><?php if($value['low_milk']==''){echo '-';}else{ echo number_format($value['low_milk'],3,'.','') . ' lit';}?></label></td>
  </tr>

<?php
	}
?>
</table>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
<a href="PDF_Milkyield&start_date=<?=$start_date?>&end_date=<?=$end_date?>"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>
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
