<?php
session_start();
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$start_date 	= $_REQUEST['start_date'];
	$end_date	= $_REQUEST['end_date'];
	$arr = $_SESSION['milk_yield'];
?><style>
td{border:none;}
th{border:none; color:#309}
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
	    
	<div align="center" style="width:100%; font-weight:bold;color:#008cc4;" id="show_MilkPymnt">
    <span style="font-size:24px;"><?=$adr_row['farmname']?></span><br />
    <span style="font-size:18px;"><?=$adr_row['adr1']?></span><br />
    <span style="font-size:14px;"><?=$adr_row['adr2']?></span><br />
	</div>

<div style="width:100%">
  <hr />   <span><strong><strong>MILK YIELD REPORT ( <?=$start_date?> to <?=$end_date?> ) - high to low</strong></strong></span>  <hr />    </div>
<div align="center">
    <table cellspacing="5" style="width: 100%; text-align: center; font-size: 11pt;">
  <tr><th style="width: 10%;">Sl.No.</th>    <th style="width: 20%;">COW NUMBER</th>  <th style="width: 20%;">TOTAL MILK</th>   <th  style="width: 25%;">HIGHEST MILK (in one day)</th>    <th style="width: 25%;">LOWEST MILK (in one day)</th></tr>
      <tr>
    	<td colspan="5"> <hr /></td>
    </tr>    

<?php
$i=0;
foreach($arr as $value){
	$i++;
		?>

  <tr valign="middle" align="center">
    <td><label><?=$i?></label></td><td><label><?=$value['cow_num']?></label></td><td><label><?php if($value['tot_milk']==''){echo '-';}else{ echo number_format($value['tot_milk'],3,'.','') . ' lit';}?></label></td><td><label><?php if($value['high_milk']==''){echo '-';}else{ echo number_format($value['high_milk'],3,'.','') . ' lit';}?></label></td><td><label><?php if($value['low_milk']==''){echo '-';}else{ echo number_format($value['low_milk'],3,'.','') . ' lit';}?></label></td>
  </tr>

<?php
	}
?>

      <tr>
    	<td colspan="5"> <hr /></td>
    </tr>    
</table>
</div>		
</page>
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
