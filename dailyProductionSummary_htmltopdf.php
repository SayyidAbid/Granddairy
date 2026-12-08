<?php
require_once("includes/config.php");
$nowcow ='';
	$fdate 	= $_SESSION['productionSummaryDate'];
	$date   = date('d - M - Y',strtotime($fdate));
	$sql    = "SELECT mp.cowid,cow.cow_num from gd_milkproduction mp left join gd_cowreg cow on mp.cowid=cow.cowid where mp.pdctn_date='".$fdate."' AND mp.status='1' ORDER BY ABS(cow.cow_num)";
$result = mysql_query($sql);
$num    = mysql_num_rows($result);	

	?>  
    <style>
td{border:none;}
th{border:none; color:#900}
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
	<div align="center" style="width:100%; text-align:center; float:left; font-weight:bold;">
    <span style="font-size:24px;"><?=$adr_row['farmname']?></span><br />
    <span style="font-size:18px;"><?=$adr_row['adr1']?></span><br />
    <span style="font-size:14px;"><?=$adr_row['adr2']?></span><br />
    <span style="margin-top:20px;font-size:18px;">MILK PRODUCTION REPORT FOR <?=$date?></span>
    </div>
  <br/>   
       
<div style="width:100%" align="center">  

    <table cellspacing="5" cellpadding="10" style="width: 100%; text-align: center; font-size: 11pt;">
  <tr><th style="width: 5%;">Sl.No.</th>    <th style="width: 25%;">Cow Number</th>    <th  style="width: 25%;">Morning</th>    <th style="width: 20%;">Evening</th>    <th style="width: 25%;">Total Milk</th>   </tr>
      <tr>
    	<td colspan="5"> <hr /></td>
    </tr>    


   <?php 
  
      $morning_total=0;
	  $evening_total=0;
	  $i=1;
      while ($rows=mysql_fetch_assoc($result)){
	  if($nowcow ==$rows['cowid']){
		continue;  
	  }
	  $nowcow=$rows['cowid'];
	  ?>
	<tr style="line-height:25px"> 
 
      <td><?=$i?></td> 
      <td><?php echo $rows['cow_num']; ?></td> 
       <?php
	   $i++; 
	  $total=0;
      $sql1="SELECT lit from gd_milkproduction where status='1' AND cowid='".$rows['cowid']."' AND pdctn_time='1' AND pdctn_date='".$fdate."' ORDER BY pdctnid DESC LIMIT 0,1";
	  $result1 = mysql_query($sql1);
	  $rows1=mysql_fetch_assoc($result1);
	  $total=$total+$rows1['lit'];
	  $morning_total=$morning_total+$rows1['lit'];
	  ?>
	 
        <td><?=number_format($rows1['lit'],3,'.','')?></td>
         <?php 
      $sql2="SELECT lit from gd_milkproduction where status='1' AND cowid='".$rows['cowid']."' AND pdctn_time='2' AND pdctn_date='".$fdate."' ORDER BY pdctnid DESC LIMIT 0,1";
	  $result2 = mysql_query($sql2);
	  $rows2=mysql_fetch_assoc($result2);
	  $total=$total+$rows2['lit'];
	  $evening_total=$evening_total+$rows2['lit'];
	  ?>
	  <td align="center"><?=number_format($rows2['lit'],3,'.','')?></td>
      <td align="center"><?=number_format($total,3,'.','')?></td>
      </tr>
      <?php
	  }?>
       <tr><td colspan="5"><hr /></td></tr>
       
  <tr>    <th style="font-size:14px;" colspan="2" >GRAND TOTAL</th>    <th style="font-size:20px;"><?=number_format($morning_total,3,'.','')?></th>    <th style="font-size:20px;"><?=number_format($evening_total,3,'.','')?></th> <th style="font-size:20px;"><?php $grand_total= $morning_total+$evening_total;?><?=number_format($grand_total,3,'.','')?></th> </tr>
  <tr><td colspan="5"><hr /></td></tr>
  <tr><td colspan="5"><hr /></td></tr>

     </table>		</div>

</page>   
