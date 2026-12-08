<?php
error_reporting(E_ERROR);
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	
//if(!empty($_POST['rdate'])){
$date_sql = "SELECT DISTINCT pdctn_date FROM gd_milkproduction WHERE status = '1' ORDER BY pdctn_date DESC limit 5";
$date_res = mysql_query($date_sql);
  	  $cnt = 0;
?>
<table class="milkdetails_table" align="" width="500px" border="0" cellpadding="0" cellspacing="0" style="border:solid 1px;">
  <tr><th> Sl.No.</th>    <th>Production Date</th>    <th>Morning</th>    <th>Evening</th> <th>Total</th> </tr>
<?php
while($date_row = mysql_fetch_assoc($date_res)){
      $morning_total=0;
	  $evening_total=0;
		$cnt++;                    
	$pdctn_date	=	$date_row['pdctn_date'];
$fdate = date('Y-m-d',strtotime($pdctn_date));


$sql    = "SELECT mp.cowid,cow.cow_num from gd_milkproduction mp left join gd_cowreg cow on mp.cowid=cow.cowid where mp.pdctn_date='".$fdate."' AND mp.status='1' ORDER BY ABS(cow.cow_num)";
$result = mysql_query($sql);
$num    = mysql_num_rows($result);	
if($num>0){

	?>	
  
  <?php 
      while ($rows=mysql_fetch_assoc($result)){
		  
	  if($nowcow == $rows['cowid']){
		continue;  
	  }
	  $nowcow=$rows['cowid'];
	  ?>
    <?php 
	  $total=0;
      $sql1="SELECT lit from gd_milkproduction where status='1' AND cowid='".$rows['cowid']."' AND pdctn_time='1' AND pdctn_date='".$fdate."' ORDER BY pdctnid DESC LIMIT 0,1";
	  $result1 = mysql_query($sql1);
	  $rows1=mysql_fetch_assoc($result1);
	  $total=$total+$rows1['lit'];
	  $morning_total=$morning_total+$rows1['lit'];
	  ?>
      <?php 
      $sql2="SELECT lit from gd_milkproduction where status='1' AND cowid='".$rows['cowid']."' AND pdctn_time='2' AND pdctn_date='".$fdate."' ORDER BY pdctnid DESC LIMIT 0,1";
	  $result2 = mysql_query($sql2);
	  $rows2=mysql_fetch_assoc($result2);
	  $total=$total+$rows2['lit'];
	  $evening_total=$evening_total+$rows2['lit'];
	  ?>
      <?php
	  }?>
  <tr>   <th><?=$cnt?></th> <th style="font-size:15px;"><?=$pdctn_date?></th>    <th style="font-size:15px;"><?php echo $morning_total;?></th>    <th style="font-size:15px;"><?php echo $evening_total;?></th> <th style="font-size:15px;"><?php echo $grand_total= $morning_total+$evening_total;?></th> </tr>
   
    
<?php
}}
?>
</table>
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
<?php }?>
