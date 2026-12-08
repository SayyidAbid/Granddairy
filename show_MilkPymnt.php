<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	
	$pymnt_id 		= addslashes(trim($_REQUEST['p_id']));
	$buyer_id 		= addslashes(trim($_REQUEST['b_id']));
//	$pymnt_id 		= 1;
//	$buyer_id 		= 6;
	
	
	$buyer_sql = "SELECT name, buyer_num FROM gd_buyer WHERE pid = '$buyer_id'";
	$buyer_res = mysql_query($buyer_sql);
	$buyer_row = mysql_fetch_assoc($buyer_res);
	
	$pymnt_sql = "SELECT * FROM gd_milkpayment WHERE pymnt_id = '$pymnt_id' AND buyer_id = '$buyer_id' AND status = '1'";
	$pymnt_res = mysql_query($pymnt_sql);
	$pymnt_row 	= mysql_fetch_assoc($pymnt_res);
	
	
					$py_mnth			= $pymnt_row['pay_mnth'];
					$pmnt_mnth 			= explode('-' , $py_mnth);
					switch($pmnt_mnth[1]){case '01':	$pmnt_dat = 'Jan';break;case '02':	$pmnt_dat = 'Feb';break;case '03':	$pmnt_dat = 'Mar';break;case '04':	$pmnt_dat = 'Apr';break;case '05':	$pmnt_dat = 'May';break;case '06':	$pmnt_dat = 'Jun';break;case '07':	$pmnt_dat = 'Jul';break;case '08':	$pmnt_dat = 'Aug';break;case '09':	$pmnt_dat = 'Sep';break;case '10':	$pmnt_dat = 'Oct';break;case '11':	$pmnt_dat = 'Nov';break;case '12':	$pmnt_dat = 'Dec';break;}

					$pmnth 				= array($pmnt_dat , $pmnt_mnth[0]);
					$pymnt_mnth 		= implode(' ' ,$pmnth);

					$pmnth_sql 				= array($pmnt_mnth[0] , $pmnt_mnth[1]);
					$pymnt_mnth_sql 		= implode('-' ,$pmnth_sql);
					
					
					
					$py_date	=	$pymnt_row['pymnt_date'];
					$pyment_date = explode('-' , $py_date);
					switch($pyment_date[1]){case '01':	$pyment_mon = 'Jan';break;case '02':	$pyment_mon = 'Feb';break;case '03':	$pyment_mon = 'Mar';break;case '04':	$pyment_mon = 'Apr';break;case '05':	$pyment_mon = 'May';break;case '06':	$pyment_mon = 'Jun';break;case '07':	$pyment_mon = 'Jul';break;case '08':	$pyment_mon = 'Aug';break;case '09':	$pyment_mon = 'Sep';break;case '10':	$pyment_mon = 'Oct';break;case '11':	$pyment_mon = 'Nov';break;case '12':	$pyment_mon = 'Dec';break;}

					$pdate 	= array($pyment_date[2] , $pyment_mon , $pyment_date[0]);
					$pymnt_date = implode(' - ' ,$pdate);
	

?>	
	
	    
	<div align="center" style="width:100%; height:50px;font-size:18px; font-weight:bold;color:#008cc4;" id="show_MilkPymnt">
    MILK PAYMENT DETAILS FOR THE MONTH " <?=strtoupper($pymnt_mnth)?> "<br />
BUYER NAME : <?=$buyer_row['name']?> & BUYER NUMBER : <?=$buyer_row['buyer_num']?>

    </div>
	
<?php
$tot_milk		= 0;
$tot_price		= 0;
$grand_tot_milk	= 0;
$grand_tot_price = 0;
////####

?>
<div style="width:100%">
  <hr />   <span><strong><strong>MILK PAYMENT DETAILS</strong></strong></span>  <hr />    </div>

<div align="center">            
<table class="milkdetails_table" width="100%" border="1" cellpadding="0" cellspacing="0">
  <tr style="line-height:30px; background:#CCC;"><th>Sl.No.</th>    <th>Date</th>    <th>Morning</th>    <th>Evening</th>    <th>Extra</th>    <th>Total</th>  <th>Amount</th>  </tr>
<?php
$date_sql = "SELECT DISTINCT dop FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop LIKE '$pymnt_mnth_sql%' AND status = '1'";
$date_res = mysql_query($date_sql);

$num_date = mysql_num_rows($date_res);

		while($date_row = mysql_fetch_assoc($date_res)){

$mrng_milk		= 0;$mrng_price 	= 0;
$evng_milk		= 0;$evng_price 	= 0;
$extra_milk		= 0;$extra_price 	= 0;


					$pur_date	=	$date_row['dop'];
					$pr_date = explode('-' , $pur_date);
					switch($pr_date[1]){case '01':	$pr_mon = 'Jan';break;case '02':	$pr_mon = 'Feb';break;case '03':	$pr_mon = 'Mar';break;case '04':	$pr_mon = 'Apr';break;case '05':	$pr_mon = 'May';break;case '06':	$pr_mon = 'Jun';break;case '07':	$pr_mon = 'Jul';break;case '08':	$pr_mon = 'Aug';break;case '09':	$pr_mon = 'Sep';break;case '10':	$pr_mon = 'Oct';break;case '11':	$pr_mon = 'Nov';break;case '12':	$pr_mon = 'Dec';break;}

					$pdate 	= array($pr_date[2] , $pr_mon , $pr_date[0]);
					$purchase_date = implode(' - ' ,$pdate);
		
					$i+=1;
?>
<tr style="line-height:30px"><th><?=$i?></th>    <th><?=$purchase_date?></th> 
<?php


$milk_sql = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$pur_date' AND purchase_time = '1' AND status = '1'";
$milk_res = mysql_query($milk_sql);
$milk_row = mysql_fetch_assoc($milk_res);

if(mysql_num_rows($milk_res) <= 0){ $mrng_milk = 0;$mrng_price = 0;?><th>-</th><?php }else{ $mrng_milk = $milk_row['lit'];$mrng_price = $milk_row['amnt'];?><th><?=number_format($mrng_milk,3,'.','')?></th><?php }

$milk_sql1 = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$pur_date' AND purchase_time = '2' AND status = '1'";
$milk_res1 = mysql_query($milk_sql1);
$milk_row1 = mysql_fetch_assoc($milk_res1);

if(mysql_num_rows($milk_res1) <= 0){ $evng_milk = 0;$evng_price = 0;?><th>-</th><?php }else{ $evng_milk = $milk_row1['lit'];$evng_price = $milk_row1['amnt'];?><th><?=number_format($evng_milk,3,'.','')?></th><?php }

$milk_sql2 = "SELECT * FROM gd_milksale WHERE purchaser_id = '$buyer_id' AND dop = '$pur_date' AND purchase_time = '3' AND status = '1'";
$milk_res2 = mysql_query($milk_sql2);
$milk_row2 = mysql_fetch_assoc($milk_res2);


if(mysql_num_rows($milk_res2) <= 0){ $extra_milk = 0;$extra_price = 0;?><th>-</th><?php }else{ $extra_milk = $milk_row2['lit'];$extra_price = $milk_row2['amnt'];?><th><?=number_format($extra_milk,3,'.','')?></th><?php }

$tot_milk	= $mrng_milk + $evng_milk + $extra_milk;
$tot_price	= $mrng_price + $evng_price + $extra_price;
$grand_tot_milk	+= $tot_milk;
$grand_tot_price+= $tot_price;

?>
            <th><?=number_format($tot_milk,3,'.','')?></th>  <th><?=number_format($tot_price,2,'.','')?></th>  </tr>
<?php
		}?>
 	<tr style="line-height:30px; background-color:#CCC">       
		<th colspan="5"></th><th style=" color:#F00; font-size:16px;"><?=number_format($grand_tot_milk,3,'.','')?></th><th style=" color:#F00; font-size:16px;"><?=number_format($grand_tot_price,2,'.','')?></th>
    </tr>
</table>
</div>
	<div align="center" style="width:100%">
		<table class="cow_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">
<style>
.conclution_table th{
	font-size:18px;
	color:#C00;
}
.row2 td{
	line-height:25px;
	vertical-align:middle;
}
.avgclass th{
	color:#F00;
	font-size:14px;
}
</style>
          <tr class="row2">
              <td width="250px"><label>PAYMENT DATE</label></td>
              <td width="50">:</td>
              <td><label><?=$pymnt_date?></label></td>
          </tr>
<?php /*?>          <tr class="row2">
              <td width="250px"><label>PAY MONTH</label></td>
              <td width="50">:</td>
              <td><label><?=strtoupper($pymnt_mnth)?></label></td>
          </tr>
<?php */?>          <tr class="row2">
              <td width="250px"><label>AMOUNT IN '<?=strtoupper($pymnt_mnth)?>'</label></td>
              <td width="50">:</td>
              <td><label><?=number_format($grand_tot_price,2,'.','')?></label></td>
          </tr>
          <tr class="row2">
              <td width="250px"><label>PREVIOUS BALANCE</label></td>
              <td width="50">:</td>
              <td><label><?=number_format($pymnt_row['prev_balance'],2,'.','')?></label></td>
          </tr>
          <tr class="row2">
              <td width="250px"><label>AVAILABLE AMOUNT</label></td>
              <td width="50">:</td>
              <td><label><?=number_format($pymnt_row['avail_amnt'],2,'.','')?></label></td>
          </tr>
          <tr class="row2">
              <td width="250px"><label>PAID AMOUNT</label></td>
              <td width="50">:</td>
              <td style="color:#F00; font-size:18px; font-weight:bold"><label><?=number_format($pymnt_row['paid_amnt'],2,'.','')?></label></td>
          </tr>
          <tr class="row2">
              <td width="250px"><label>BALANCE</label></td>
              <td width="50">:</td>
              <td><label><?=number_format($pymnt_row['balance'],2,'.','')?></label></td>
          </tr>
      
        <tr align="center" style="line-height:50px;" class="row2">
          <td colspan="8"><span style="color:#FFF"></span></td>
        </tr>
      </table>
</div>

<a href="PDF_MilkPymnt&pymnt_id=<?=$pymnt_id?>&buyer_id=<?=$buyer_id?>"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>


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

