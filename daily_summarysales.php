<?php
error_reporting(E_ERROR);
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	
if(!empty($_POST['rdate'])){
	
$date  = $_POST['rdate'];	
$fdate = date('Y-m-d',strtotime($date));

$sql    = "SELECT mp.cowid from gd_milkproduction mp where mp.pdctn_date='".$fdate."' AND mp.status='1' ORDER BY mp.cowid ";
$result = mysql_query($sql);
$num    = mysql_num_rows($result);	

if($num>0){

	?>	
<div align="center" style="width:100%; height:50px;font-size:18px; font-weight:bold;color:#008cc4;" id="daily_Summary">
		MILK PRODUCTION-SALES REPORT FOR <?=$date?>
    </div>   
    
  <div align="center">            
  
  <?php 
  
      $morning_total=0;
	  $evening_total=0;
      while ($rows=mysql_fetch_assoc($result)){
	  if($nowcow ==$rows['cowid']){
		continue;  
	  }
	  $nowcow=$rows['cowid'];
	  $total=0;
      $sql1="SELECT lit from gd_milkproduction where status='1' AND cowid='".$rows['cowid']."' AND pdctn_time='1' AND pdctn_date='".$fdate."' ORDER BY pdctnid DESC LIMIT 0,1";
	  $result1 = mysql_query($sql1);
	  $rows1=mysql_fetch_assoc($result1);
	  $total=$total+$rows1['lit'];
	  $morning_total=$morning_total+$rows1['lit'];
	  
	  $sql2="SELECT lit from gd_milkproduction where status='1' AND cowid='".$rows['cowid']."' AND pdctn_time='2' AND pdctn_date='".$fdate."' ORDER BY pdctnid DESC LIMIT 0,1";
	  $result2 = mysql_query($sql2);
	  $rows2=mysql_fetch_assoc($result2);
	  $total=$total+$rows2['lit'];
	  $evening_total=$evening_total+$rows2['lit'];
	  ?>
	  <?php
	  }
	  $grand_total=$morning_total+$evening_total;
	  
	  $sql_sales1    = "SELECT lit  from gd_milksale ms where ms.dop='".$fdate."' AND ms.status='1' AND purchase_time='1'";
      $result_sales1 = mysql_query($sql_sales1);
      $morning_sales = 0;
	  while ($rows_sales1=mysql_fetch_assoc($result_sales1)){
      $morning_sales = $morning_sales+$rows_sales1['lit'];
	  }
	  
	  $sql_sales2    = "SELECT lit from gd_milksale ms where ms.dop='".$fdate."' AND ms.status='1' AND purchase_time='2'";
      $result_sales2 = mysql_query($sql_sales2);
      $evening_sales = 0;
	  while ($rows_sales2=mysql_fetch_assoc($result_sales2)){
      $evening_sales = $evening_sales+$rows_sales2['lit'];
	  }
	  $total_sales   =  $morning_sales+$evening_sales;
	  
	  
	  $sql_cash1    = "SELECT amnt  from gd_milksale ms where ms.dop='".$fdate."' AND ms.status='1' AND type='2' AND purchase_time='1'";
      $result_cash1 = mysql_query($sql_cash1);
      $morning_cash = 0;
	  while ($rows_cash1=mysql_fetch_assoc($result_cash1)){
      $morning_cash = $morning_cash+$rows_cash1['amnt'];
	  }
	  
	  $sql_cash2    = "SELECT amnt from gd_milksale ms where ms.dop='".$fdate."' AND ms.status='1' AND type='2' AND purchase_time='2'";
      $result_cash2 = mysql_query($sql_cash2);
      $evening_cash = 0;
	  while ($rows_cash2=mysql_fetch_assoc($result_cash2)){
      $evening_cash = $evening_cash+$rows_cash2['amnt'];
	  }
	  $total_cash=$morning_cash+$evening_cash;
	  
	  $sql_credit1    = "SELECT amnt  from gd_milksale ms where ms.dop='".$fdate."' AND ms.status='1' AND (type='1' or type='3') AND purchase_time='1'";
      $result_credit1 = mysql_query($sql_credit1);
      $morning_credit = 0;
	  while ($rows_credit1=mysql_fetch_assoc($result_credit1)){
      $morning_credit = $morning_credit+$rows_credit1['amnt'];
	  }
	  
	  $sql_credit2    = "SELECT amnt from gd_milksale ms where ms.dop='".$fdate."' AND ms.status='1' AND (type='1' or type='3') AND purchase_time='2'";
      $result_credit2 = mysql_query($sql_credit2);
      $evening_credit = 0;
	  while ($rows_credit2=mysql_fetch_assoc($result_credit2)){
      $evening_credit = $evening_credit+$rows_credit2['amnt'];
	  }
	  $total_credit=$morning_credit+$evening_credit;
	  
	  ?>
   <div style="width:100%">
  <hr />   <span><strong><strong>MORNING</strong></strong></span>  <hr />    </div>
  <table class="milkdetails_table" align="" width="500px" border="0" cellpadding="0" cellspacing="0">
  <tr><th>Morning Production</th><th>Morning Sales</th><th>Morning Cash</th><th>Morning Credit</th></tr>
    
  <tr> <td align="center"><?php echo $morning_total;?></td><td align="center"><?php echo $morning_sales;?></td><td align="center"><?php echo $morning_cash;?></td><td align="center"><?php echo $morning_credit;?></td></tr>
  </table>	
  
  <div style="width:100%">
  <hr />   <span><strong><strong>EVENING</strong></strong></span>  <hr />    </div>   

  <table class="milkdetails_table" align="" width="500px" border="0" cellpadding="0" cellspacing="0">
  <tr><th>Evening Production</th><th>Evening Sales</th><th>Evening Cash</th><th>Evening Credit</th> </tr>
    
  <tr> <td align="center"><?php echo $evening_total;?></td><td align="center"><?php echo $evening_sales;?></td><td align="center"><?php echo $evening_cash;?></td><td align="center"><?php echo $evening_credit;?></td></tr>
  </table>
  
  <div style="width:100%">
  <hr />   <span><strong><strong>TOTAL</strong></strong></span>  <hr />    </div>   

  <table class="milkdetails_table" align="" width="500px" border="0" cellpadding="0" cellspacing="0">
  <tr><th>Total Production</th><th>Total Sales</th><th>Total Cash</th><th>Total Credit</th></tr>
    
  <tr> <td align="center"><?php echo $grand_total?></td><td align="center"><?php echo $total_sales;?></td><td align="center"><?php echo $total_cash;?></td><td align="center"><?php echo $total_credit;?></td></tr>
  </table>
  
  
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
  	</div>
   
    
<?php
}else{?>
<div align="center" style="width:100%; height:50px;font-size:18px; font-weight:bold;color:#008cc4;" id="daily_Summary">
		NO RESULTS AVAILABLE FOR THE DATE <?=$date?>
        
        <input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

    </div>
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
