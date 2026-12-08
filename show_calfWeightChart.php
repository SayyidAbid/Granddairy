<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$calf_num  = addslashes(trim($_REQUEST['calf_number']));	

$row=mysql_fetch_assoc(mysql_query("SELECT * FROM gd_cattle WHERE cattle_num='".$calf_num."'"));
if($row){

$dob = $row['dob'];


		$calfbirthwt_sql	= "SELECT * FROM `gd_calf_wt` WHERE dow = '$dob' AND status = '1' AND calf_id = '$row[cattle_id]'";
		$calfbirthwt_res	=	mysql_query($calfbirthwt_sql);
		$wtcount = mysql_num_rows($calfbirthwt_res);

		$calfbirthwt_row	= mysql_fetch_assoc($calfbirthwt_res);


		$calflastwt_sql	= "SELECT * FROM `gd_calf_wt` WHERE status = '1' AND calf_id = '$row[cattle_id]' AND dow != '$dob' ORDER BY dow ASC";
$calflastwt_res = mysql_query($calflastwt_sql);

	$bdate   = date('d - M - Y',strtotime($dob));
$i = 0;
?>
	<div align="center" style="width:100%; margin-top:10px; height:50px;font-size:18px; font-weight:bold;color:#008cc4;" id="show_calfWeightChart">
		WEIGHT CHART OF CALF NUMBER : <?=$row['cattle_num']?>
    </div>
	<div align="center" style="width:100%">
    <style>
	.row2 td{
	line-height:25px;
	vertical-align:middle;
}

	</style>
<table class="milkdetails_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <th width="250px">DATE OF BIRTH</th>
 	<th width="50">:</th>
    <th><?=$bdate?></th>
  </tr>
  <tr>
    <th>New Born Weight</th>
	<th width="50">:</th>
    <th><?=$calfbirthwt_row["weight"].' gm'?></th>
  </tr>
  <tr>
  	<td colspan="3"><hr /></td>
  </tr>
</table>
<?php
if(mysql_num_rows($calflastwt_res)>0){
?>            
<table class="milkdetails_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr>
    <th>Sl No:</th>
    <th>Date</th>
    <th>Weight</th>
  </tr>
  <tr>
 <td colspan="3"><hr /></td>
 </tr>
<?php
while($calflastwt_row = mysql_fetch_assoc($calflastwt_res)) 
{
	$i++;
?>
  <tr>
    <td align="center"><?=$i?></td>
    <td align="center"><?=date('d - M - Y',strtotime($calflastwt_row['dow']))?></td>
    <td align="center"><?=$calflastwt_row['weight'].' gm'?></td>
  </tr>
<?php
}?>
</table>

<?php
}
?>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'" onclick="goBack()" align="right" alt="Go back" title="Go back">
<a href="PDF_CalfWeightChart&calfid=<?=$row['cattle_id']?>"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>

</div>
<?php
}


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