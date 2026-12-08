<?php
error_reporting(E_ERROR);
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	
if(!empty($_POST['rdate'])){
	
$date  = $_POST['rdate'];	
$fdate = date('Y-m-d',strtotime($date));

$sql    = "SELECT mp.cowid,cow.cow_num from gd_milkproduction mp left join gd_cowreg cow on mp.cowid=cow.cowid where mp.pdctn_date='".$fdate."' AND mp.status='1' ORDER BY ABS(cow.cow_num)";
$result = mysql_query($sql);
$num    = mysql_num_rows($result);	
if($num>0){

	?>	
<div align="center" style="width:100%; height:50px;font-size:18px; font-weight:bold;color:#008cc4;" id="daily_Summary">
		MILK PRODUCTION REPORT FOR <?=$date?>
    </div>   
    <div style="width:100%">
  <hr />   <span><strong><strong>MILK PRODUCTION DETAILS</strong></strong></span>  <hr />    </div>
  <div align="center">            
<table class="milkdetails_table" align="" width="500px" border="0" cellpadding="0" cellspacing="0" style="border:solid 1px;">
  <tr><th> Sl.No.</th>    <th>Cow Number</th>    <th>Morning</th>    <th>Evening</th> <th>Total</th> </tr>
  
  <?php 
  	  $cnt = 0;
      $morning_total=0;
	  $evening_total=0;
      while ($rows=mysql_fetch_assoc($result)){
		  
	  if($nowcow == $rows['cowid']){
		continue;  
	  }
	  $cnt++;
	  $nowcow=$rows['cowid'];
	  ?>
	<tr>
    <td align="center"><?php echo $cnt; ?></td>  
    <td align="center"><?php echo $rows['cow_num']; ?></td> 
    <?php 
	  $total=0;
      $sql1="SELECT lit from gd_milkproduction where status='1' AND cowid='".$rows['cowid']."' AND pdctn_time='1' AND pdctn_date='".$fdate."' ORDER BY pdctnid DESC LIMIT 0,1";
	  $result1 = mysql_query($sql1);
	  $rows1=mysql_fetch_assoc($result1);
	  $total=$total+$rows1['lit'];
	  $morning_total=$morning_total+$rows1['lit'];
	  ?>
	  <td align="center"><?php echo $rows1['lit']; ?></td>
      <?php 
      $sql2="SELECT lit from gd_milkproduction where status='1' AND cowid='".$rows['cowid']."' AND pdctn_time='2' AND pdctn_date='".$fdate."' ORDER BY pdctnid DESC LIMIT 0,1";
	  $result2 = mysql_query($sql2);
	  $rows2=mysql_fetch_assoc($result2);
	  $total=$total+$rows2['lit'];
	  $evening_total=$evening_total+$rows2['lit'];
	  ?>
	  <td align="center"><?php echo $rows2['lit']; ?></td>
      <td align="center"><?php echo $total; ?></td>
      </tr>
      <?php
	  }?>
      <tr><td colspan="5"><hr /></td></tr>
  <tr>    <th colspan="2" style="font-size:15px;">GRAND TOTAL</th>    <th style="font-size:15px;"><?php echo $morning_total;?></th>    <th style="font-size:15px;"><?php echo $evening_total;?></th> <th style="font-size:15px;"><?php echo $grand_total= $morning_total+$evening_total;?></th> </tr>
  <tr><td colspan="5"><hr /></td></tr>
  <tr><td colspan="5"><hr /></td></tr>
</table>		</div>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
 <a href="PDF_DailyProductionSummary&date=<?=$fdate?>"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>
   
    
<?php
}else{?>
<div align="center" style="width:100%; height:50px;font-size:18px; font-weight:bold;color:#008cc4;" id="daily_Summary">
		NO RESULTS AVAILABLE FOR THE DATE <?=$date?>
        
    </div>
    <input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

<?php
}}}
else{
	$_SESSION['gd_msg'] = "User Name / Password is not currect . Please type right user name / password and try again...";
?>
<script type="text/javascript">
<!--
window.location = "<?=$base_url?>/"
//-->
</script>
<?php }?>
