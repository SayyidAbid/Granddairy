<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{?>
<style>
.ui-menu .ui-menu-item {
	font-size:11px;
}
.ui-widget {font-size: 100%;}
.ui-widget {font-family: "Trebuchet MS", "Helvetica", "Arial",  "Verdana", "sans-serif";}

</style>
<script language="javascript">
function confirm_del()
{
	if(confirm("Are you sure to delete the customer?"))
	{ return true;}
  	else
	{ return false;}
}
</script>

   <div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="ShowCustomerDetails">CUSTOMER DETAILS</div>

<div align="center" style="width:100%;"><hr /></div>
<div align="center" style="width:100%; font-size:14px; font-weight:bold;color:#008cc4;">LIST OF CUSTOMERS</div>
<div align="center" style="width:100%;"><hr /></div>
<div id="change_by_time">
<?php
$i = 0;

	//$cow_sql	= "SELECT DISTINCT cowid FROM `gd_milkproduction` WHERE 1 ORDER BY cowid";

	$custom_sql	= "SELECT * FROM `gd_buyer` WHERE 1 AND status = '1'";
	$custom_sql	.=	" ORDER BY name";

	$custom_res	= mysql_query($custom_sql);?>

<table class="milksale_table" align="center" style="text-align:center" width="100%" border="0" cellpadding="5" cellspacing="0">
 <tr class="row11">
    <th><label>SL NO.</label></th>
    <th><label>Name</label></th>
    <th><label>Number</label></th>
    <th><label>Rate Name</label></th>
    <th><label>Unit Amnt</label></th>
    <th><label>Mrng Qty</label></th>
    <th><label>Evng Qty</label></th>
    <th><label>TOTAL Qty</label></th>
    <th><label>TOTAL AMOUNT</label></th>
    <th><label>ACTIONS</label></th>
  </tr>
  <?php
  $class_row 	= 'row11';
	while($custom_row = mysql_fetch_assoc($custom_res)){
		$i+=1;
		$milkrate_id = $custom_row['milkrate_id'];
				if($class_row == 'row11'){
					$class_row 	= 'row22';
				}
				else if($class_row == 'row22'){
					$class_row 	= 'row11';
				}
				$customerid = $custom_row['pid'];
?>
  <tr valign="middle" style="line-height:50px" class="<?=$class_row?>">
		<td align="center"><label><?=$i?></label></td><td align="left"><label><?=$custom_row['name']?></label></td><td align="center"><label><?=$custom_row['buyer_num']?></label></td>

        <td>
    <?php  			$rsql = "SELECT * FROM gd_milkrate WHERE rateid = '$milkrate_id' ORDER BY rate_name";
	  				$rres = mysql_query($rsql);
				
					$rrow = mysql_fetch_array($rres);
					?><label><?=$rrow['rate_name']?></label></td>
    <?php  			$ratesql = "SELECT * FROM gd_milkrate WHERE rateid = '$milkrate_id'";
	  				$rateres = mysql_query($ratesql);
					$raterow = mysql_fetch_array($rateres);
					
					$mirate = $raterow['milkrate'];
					
						$mrng_qty = $custom_row['mrng_qty'];
						$evng_qty = $custom_row['evng_qty'];
						$qnty 	  = $evng_qty + $mrng_qty;
					$tot_rate = $mirate * $qnty;
					?>            
            <td><label><?=number_format($mirate,2,'.','')?></label></td>
            
            <td><label><?php if($mrng_qty == 0){ echo "-"; } else { echo number_format($mrng_qty,3,'.','');}?></label></td>
            
            <td><label><?php if($evng_qty == 0){ echo "-"; } else { echo number_format($evng_qty,3,'.','');}?></label></td>
            
            <td><label><?php if($qnty == 0){ echo "-"; } else { echo number_format($qnty,3,'.','');}?></label></td>
            
			<td><label><?=number_format($tot_rate,2,'.','')?></label></td>
            
<td><a href="EditCustomerDetails&customerid=<?=$customerid?>#EditCustomerDetails"><img src="images/b_edit.png" alt="Edit Customer Details" title="Edit Customer Details" /></a>&nbsp;&nbsp;&nbsp;<a href="<?=$base_url?>/frm_process/delete_customer.php?customerid=<?=$customerid?>" onclick="return confirm_del();"><img src="images/b_drop.png" alt="Delete Customer Details" title="Delete Customer Details" /></a></td> </tr>
 

<?php
	}?>
    </table>
    </div>


</div>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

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
		$msg = "User Name / Password is not currect . Please type right user name / password and try again...";
		$_SESSION['gd_msg'] = $msg;
		header("Location:../index.php");
}?>

