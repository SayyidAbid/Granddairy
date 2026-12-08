<?php
require_once("includes/config.php");
$i = 0;

	//$cow_sql	= "SELECT DISTINCT cowid FROM `gd_milkproduction` WHERE 1 ORDER BY cowid";
	$cow_sql	= "SELECT DISTINCT cowid FROM `gd_cowreg` WHERE 1 AND status = '1' ORDER BY ABS(cow_num)";

	$cow_res	= mysql_query($cow_sql);?>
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
    <span style="margin-top:20px;font-size:18px;">COW DETAILS</span>
    </div>
  <br/>   
<div style="width:100%" align="center">  

    <table cellspacing="5" cellpadding="10" style="width: 100%; text-align: center; font-size: 11pt;">
  <tr><th style="width: 5%;">Sl.No.</th>    <th style="width: 10%;">Cow Number</th>    <th  style="width: 20%;">Last Delivery Date</th>    <th style="width: 20%;">Last AI Date</th>    <th style="width: 20%;">Last milk Date</th><th style="width: 12%;">Milk</th><th style="width: 13%;">Total Milk</th>   </tr>

      <tr>
    	<td colspan="7"> <hr /></td>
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
    <td><label><?=$i?></label></td><td><label><?=$cowreg_row1['cow_num']?></label></td><td><label><?=$deldate?></label></td><td><label><?=$injdate?></label></td><td><label><?=$pdctndate?></label></td><td><label><?php if($tday_milk==0){echo '-'; }else{echo number_format($tday_milk,3,'.','');}?></label></td><td><label><?php if($total==0){echo '-'; }else{echo number_format($total,3,'.','');}?></label></td>
  </tr>
<?php	}

?>
      <tr>
    	<td colspan="7"> <hr /></td>
    </tr>    
      <tr>
    	<td colspan="7"> <hr /></td>
    </tr>    

</table>
</div>
</page>