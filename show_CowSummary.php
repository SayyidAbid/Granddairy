<?php
error_reporting(0);
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$cow_num 	= $_POST['cownum'];	
	$cow_sql 	= "SELECT * FROM gd_cowreg WHERE cow_num = '$cow_num' AND status = '1'";
	$cow_res 	= mysql_query($cow_sql);
	$cow_row 	= mysql_fetch_assoc($cow_res);
	$cow_id	 	= $cow_row['cowid'];	
	$i 			= 0;


$Tot_num_date	= 0;
$Gtot_mng_milk	= 0;
$Gtot_evg_milk	= 0;
$Gtot_Milk		= 0;
$Gtot_Avg_Milk	= 0;


	$purchase_date 	= $cow_row['dop'];
	$Pur 			= explode('-' , $purchase_date);
	switch($Pur[1]){case '01':	$Purmon = 'Jan';break;case '02':	$Purmon = 'Feb';break;case '03':	$Purmon = 'Mar';break;case '04':	$Purmon = 'Apr';break;case '05':	$Purmon = 'May';break;case '06':	$Purmon = 'Jun';break;case '07':	$Purmon = 'Jul';break;case '08':	$Purmon = 'Aug';break;case '09':	$Purmon = 'Sep';break;case '10':	$Purmon = 'Oct';break;case '11':	$Purmon = 'Nov';break;case '12':	$Purmon = 'Dec';break;}

	$Purd	 		= array($Pur[2], $Purmon, $Pur[0]);
	$purchaseDate 	= implode(' - ',$Purd);

?>	
	
	    
	<div align="center" style="width:100%; height:50px;font-size:18px; font-weight:bold;color:#008cc4;" id="show_CowSummary">
		<img src="cowphotos/<?=$cow_row['photo']?>" alt="<?=$cow_row['photo']?>" width="150" align="left"/>SUMMARY OF COW NUMBER <?=$cow_num?>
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
              <td width="250px"><label>DATE OF PURCHASE</label></td>
              <td width="50">:</td>
              <td><label><?=$purchaseDate?></label></td>
          </tr>
          <tr class="row2">
              <td width="250px"><label>PURCHASE ADDRESS</label></td>
              <td width="50">:</td>
              <td><label><?=$cow_row['frm']?></label></td>
          </tr>
          <tr class="row2">
              <td width="250px"><label>PURCHASE RATE</label></td>
              <td width="50">:</td>
              <td><label><?=$cow_row['amount']?></label></td>
          </tr>
          <tr class="row2">
              <td width="250px"><label>MISCELLANEOUS CHARGE</label></td>
              <td width="50">:</td>
              <td><label><?=$cow_row['misc']?></label></td>
          </tr>
      
        <tr align="center" style="line-height:50px;" class="row2">
          <td colspan="8"><span style="color:#FFF"></span></td>
        </tr>
      </table>
</div>
	
<?php	
	$deliv_sql	= "SELECT deliv_date FROM gd_prevdelivery WHERE cowid = '$cow_id' ";
	$deliv_res	=	mysql_query($deliv_sql);
	$delivdatecount = 0;
	$delivdatecount += mysql_num_rows($deliv_res);
	
	if(mysql_num_rows($deliv_res)>0){
		while($deliv_row	=	mysql_fetch_assoc($deliv_res)){
			$i++;
    		$deliv_date	=	$deliv_row['deliv_date'];
			$deli_date = explode('-' , $deliv_date);
			switch($deli_date[1]){case '01':	$deli_mon = 'Jan';break;case '02':	$deli_mon = 'Feb';break;case '03':	$deli_mon = 'Mar';break;case '04':	$deli_mon = 'Apr';break;case '05':	$deli_mon = 'May';break;case '06':	$deli_mon = 'Jun';break;case '07':	$deli_mon = 'Jul';break;case '08':	$deli_mon = 'Aug';break;case '09':	$deli_mon = 'Sep';break;case '10':	$deli_mon = 'Oct';break;case '11':	$deli_mon = 'Nov';break;case '12':	$deli_mon = 'Dec';break;}

			$dedate 	= array($deli_date[2] , $deli_mon , $deli_date[0]);
			$delivery_date = implode(' - ' ,$dedate);
			
			$delivrydate .= $delivery_date .'~';
			$deliver_date .= $deliv_date .'~';
		}
	}
	$deliv_sql1		= "SELECT deliv_date FROM gd_delivery WHERE cowid = '$cow_id' ";
	$deliv_res1		=	mysql_query($deliv_sql1);
	$delivdatecount += mysql_num_rows($deliv_res1);
	$delivtotnum 	= mysql_num_rows($deliv_res1);
		
		if($delivtotnum>0){
			for($k=0;$k<$delivtotnum;$k++){
				$i++;
				$deliv_row1	=	mysql_fetch_assoc($deliv_res1);

				$deliv_date	=	$deliv_row1['deliv_date'];
				$deli_date = explode('-' , $deliv_date);
				switch($deli_date[1]){case '01':	$deli_mon = 'Jan';break;case '02':	$deli_mon = 'Feb';break;case '03':	$deli_mon = 'Mar';break;case '04':	$deli_mon = 'Apr';break;case '05':	$deli_mon = 'May';break;case '06':	$deli_mon = 'Jun';break;case '07':	$deli_mon = 'Jul';break;case '08':	$deli_mon = 'Aug';break;case '09':	$deli_mon = 'Sep';break;case '10':	$deli_mon = 'Oct';break;case '11':	$deli_mon = 'Nov';break;case '12':	$deli_mon = 'Dec';break;}

				$dedate 	= array($deli_date[2] , $deli_mon , $deli_date[0]);
				$delivery_date = implode(' - ' ,$dedate);
					
				$delivrydate .= $delivery_date;
				if($delivtotnum=$k){
					$delivrydate .= '~';
				}
					
				$deliver_date .= $deliv_date;
				if($delivtotnum=$k){
					$deliver_date .= '~';
				}

			}
		}
#################################
#								#
#	START PRINT ALL DETAILS		#
#								#
#################################
	
	if(count($delivrydate)>0){
		$deldate_withmon 		= explode('~' , $delivrydate);
		$deldate_outmon 		= explode('~' , $deliver_date);
		$count_of_delivmonth 	= count($deldate_withmon);
		
		/////////////////////////////////////////////////////////
		//////////////START BEFORE FIRST DELIVERY////////////////
		////////////////////////////////////////////////////////
#################################
#								#
#START DOCTOR'S VISIT DETAILS	#
#								#
#################################
?>
<div style="width:100%">
  <hr />   <span><strong><strong>DOCTOR's VISIT DETAILS</strong></strong></span>  <hr />    </div>

<div align="center">            
<table class="milkdetails_table" border="0" cellpadding="0" cellspacing="0">
  <tr>    <th width="150px">Treatment Date</th>      <th width="200px">Doctor's Name</th>  <th>Purpose</th>  </tr>

<?php		
	$treat_sql="SELECT * FROM gd_treatment WHERE cow_id = '$cow_id' AND treatment_date <= '$deldate_outmon[0]'";$treat_res=mysql_query($treat_sql);
	while($treat_row	=	mysql_fetch_assoc($treat_res)){
		$treat_date = $treat_row['treatment_date'];$Tret = explode('-' , $treat_date);
		switch($Tret[1]){case '01':	$Tretmon = 'Jan';break;case '02':	$Tretmon = 'Feb';break;case '03':	$Tretmon = 'Mar';break;case '04':	$Tretmon = 'Apr';break;case '05':	$Tretmon = 'May';break;case '06':	$Tretmon = 'Jun';break;case '07':	$Tretmon = 'Jul';break;case '08':	$Tretmon = 'Aug';break;case '09':	$Tretmon = 'Sep';break;case '10':	$Tretmon = 'Oct';break;case '11':	$Tretmon = 'Nov';break;case '12':	$Tretmon = 'Dec';break;}

		$Tretd 		= array($Tret[2], $Tretmon, $Tret[0]);	$treatDate 	= implode(' - ',$Tretd);
		
		
		
		?>

  <tr>    <td align="center"><?=$treatDate?></td><td align="center"><?=$treat_row['dr_name']?></td><td align="left"><?=$treat_row['purpose']?></td></tr>
<?php
	}?>
	</table>
    </div>
<?php		
#################################
#								#
#END DOCTOR'S VISIT DETAILS 	#
#								#
#################################
#################################
#								#
#START PRINT INJECTION DETAILS	#
#								#
#################################
		$InjDates  = ''; 
	$inj_sql="SELECT * FROM gd_previnjection WHERE cowid = '$cow_id' AND inj_date <= '$deldate_outmon[0]'";$inj_res=mysql_query($inj_sql);
	while($inj_row	=	mysql_fetch_assoc($inj_res)){
		$inj_date = $inj_row['inj_date'];$Inj = explode('-' , $inj_date);
		switch($Inj[1]){case '01':	$Injmon = 'Jan';break;case '02':	$Injmon = 'Feb';break;case '03':	$Injmon = 'Mar';break;case '04':	$Injmon = 'Apr';break;case '05':	$Injmon = 'May';break;case '06':	$Injmon = 'Jun';break;case '07':	$Injmon = 'Jul';break;case '08':	$Injmon = 'Aug';break;case '09':	$Injmon = 'Sep';break;case '10':	$Injmon = 'Oct';break;case '11':	$Injmon = 'Nov';break;case '12':	$Injmon = 'Dec';break;}

		$Injd 		= array($Inj[2], $Injmon, $Inj[0]);	$injDate 	= implode(' - ',$Injd);	$InjDates  .= $injDate . ', ';
	}
   	$inj_sql1	=	"SELECT * FROM gd_injection WHERE cowid = '$cow_id' AND inj_date <= '$deldate_outmon[0]'";	$inj_res1	=	mysql_query($inj_sql1);
		
	while($inj_row1	=	mysql_fetch_assoc($inj_res1)){
	
		$inj_date1 = $inj_row1['inj_date'];	$Inj1 = explode('-' , $inj_date1);
		switch($Inj1[1]){case '01':	$Injmon = 'Jan';break;case '02':	$Injmon = 'Feb';break;case '03':	$Injmon = 'Mar';break;case '04':	$Injmon = 'Apr';break;case '05':	$Injmon = 'May';break;case '06':	$Injmon = 'Jun';break;case '07':	$Injmon = 'Jul';break;case '08':	$Injmon = 'Aug';break;case '09':	$Injmon = 'Sep';break;case '10':	$Injmon = 'Oct';break;case '11':	$Injmon = 'Nov';break;case '12':	$Injmon = 'Dec';break;}
		
		$Injd1		= array($Inj1[2], $Injmon, $Inj1[0]);$injDate1 	= implode(' - ',$Injd1);$InjDates  .= $injDate1 . ', ';
	}?>
    <div style="width:100%">
     	<hr />
        <span>AI DATES : <?=$InjDates?></span>
        <hr />
  	</div>
		
<?php		
#################################
#								#
#END PRINT INJECTION DETAILS	#
#								#
#################################
#################################
#								#
#		START MILK DETAILS		#
#								#
#################################
$tot_mng_milk	= 0;
$tot_evg_milk	= 0;
$num_date		= 0;
$tot_milk		= 0;
$grand_tot_milk	= 0;
$tot_avg_milk	= 0;
////####

?>
<div style="width:100%">
  <hr />   <span><strong><strong>MILK PRODUCTION DETAILS</strong></strong></span>  <hr />    </div>

<div align="center">            
<table class="milkdetails_table" align="" width="290px" border="0" cellpadding="0" cellspacing="0">
  <tr>    <th>Date</th>    <th>Morning</th>    <th>Evening</th>    <th>Total</th>  </tr>
<?php
$date_sql = "SELECT DISTINCT pdctn_date FROM gd_milkproduction WHERE cowid = '$cow_id' AND pdctn_date <= '$deldate_outmon[0]' AND status = '1' ORDER BY pdctnid DESC";
$date_res = mysql_query($date_sql);

$num_date = mysql_num_rows($date_res);////####
$Tot_num_date += $num_date;

while($date_row = mysql_fetch_assoc($date_res)){
                    
	$pdctn_date	=	$date_row['pdctn_date'];$pdtn_date = explode('-' , $pdctn_date);
	switch($pdtn_date[1]){case '01':	$pdtn_mon = 'Jan';break;case '02':	$pdtn_mon = 'Feb';break;case '03':	$pdtn_mon = 'Mar';break;case '04':	$pdtn_mon = 'Apr';break;case '05':	$pdtn_mon = 'May';break;case '06':	$pdtn_mon = 'Jun';break;case '07':	$pdtn_mon = 'Jul';break;case '08':	$pdtn_mon = 'Aug';break;case '09':	$pdtn_mon = 'Sep';break;case '10':	$pdtn_mon = 'Oct';break;case '11':	$pdtn_mon = 'Nov';break;case '12':	$pdtn_mon = 'Dec';break;}
	$pdate 	= array($pdtn_date[2] , $pdtn_mon , $pdtn_date[0]);	$prdctn_date = implode(' - ' ,$pdate);?>

  <tr>    <td align="center"><?=$prdctn_date?></td>
<?php
$milk_sql = "SELECT * FROM gd_milkproduction WHERE cowid = '$cow_id' AND pdctn_date = '$pdctn_date' AND pdctn_time = '1' AND status = '1'";
$milk_res = mysql_query($milk_sql);$milk_row = mysql_fetch_assoc($milk_res);
if(mysql_num_rows($milk_res) == 0){ $mrng_milk = '0';}else{ $mrng_milk = number_format($milk_row['lit'],3,'.','');}?>
    <td align="center"><?=$mrng_milk?></td>
<?php
$milk_sql2 = "SELECT * FROM gd_milkproduction WHERE cowid = '$cow_id' AND pdctn_date = '$pdctn_date' AND pdctn_time = '2' AND status = '1'";
$milk_res2 = mysql_query($milk_sql2);$milk_row2 = mysql_fetch_assoc($milk_res2);
if(mysql_num_rows($milk_res2) == 0){ $evng_milk = '0';}else{ $evng_milk = number_format($milk_row2['lit'],3,'.','');}?>
    <td align="center"><?=$evng_milk?></td>  


<?php
$tot_milk = $mrng_milk + $evng_milk;////####
?>
<td align="center"><?=number_format($tot_milk,3,'.','')?></td>  </tr>
<?php 
$tot_mng_milk += $mrng_milk;////####
$tot_evg_milk += $evng_milk;////####

}

$Gtot_mng_milk += $tot_mng_milk;
$Gtot_evg_milk += $tot_evg_milk;
 
 if($num_date==0){$num_date=1;}


$grand_tot_milk = $tot_mng_milk + $tot_evg_milk;////####
$tot_avg_milk = ((($tot_mng_milk/$num_date)+($tot_evg_milk/$num_date))/2);

?>
<tr><td colspan="4"><hr /></td></tr>
  <tr>    <th>Grand Total</th>    <th><?=number_format($tot_mng_milk,3,'.','')?></th>    <th><?=number_format($tot_evg_milk,3,'.','')?></th>  <th><?=number_format($grand_tot_milk,3,'.','')?></th>  </tr>
  
  <tr><td colspan="4"><hr /><hr /></td></tr>

  <tr class="avgclass">    <th>Average</th>    <th><?=number_format(($tot_mng_milk/$num_date),2,'.','')?></th>    <th><?=number_format(($tot_evg_milk/$num_date),2,'.','')?></th>  <th><?=number_format($tot_avg_milk,2,'.','')?></th>  </tr>
</table>		</div>

<?php
#################################
#								#
#		END MILK DETAILS		#
#								#
#################################


		/////////////////////////////////////////////////////////
		//////////////END BEFORE FIRST DELIVERY/////////////////
		////////////////////////////////////////////////////////
		
		///////////////////START////////////////////////////////
		///AFTER FIRST DELIVERY AND BEFORE LATS DELIVERY////////
		////////////////////////////////////////////////////////
		
		
		for( $a=0,$b=1 ; $a < $count_of_delivmonth-1 ; $a++,$b++ ){
			$InjDates = '';
	        ?>
			<hr />
			<span style="font-size:14px; color:#F00; font-weight:bold">DELIVERY DATE : <?=$deldate_withmon[$a]?></span>
			<hr />
        <?php
			//if($check_firstdelivery == 1){//check Only one Delivery	
			
#################################
#								#
#START DOCTOR'S VISIT DETAILS	#
#								#
#################################
?>
<div style="width:100%">
  <hr />   <span><strong><strong>DOCTOR's VISIT DETAILS</strong></strong></span>  <hr />    </div>

<div align="center">            
<table class="milkdetails_table" border="0" cellpadding="0" cellspacing="0">
  <tr>    <th width="150px">Treatment Date</th>      <th width="200px">Doctor's Name</th>  <th>Purpose</th>  </tr>

<?php		
	$treat_sql="SELECT * FROM gd_treatment WHERE cow_id = '$cow_id' AND treatment_date >= '$deldate_outmon[$a]' AND treatment_date <= '$deldate_outmon[$b]'";$treat_res=mysql_query($treat_sql);
	while($treat_row	=	mysql_fetch_assoc($treat_res)){
		$treat_date = $treat_row['treatment_date'];$Tret = explode('-' , $treat_date);
		switch($Tret[1]){case '01':	$Tretmon = 'Jan';break;case '02':	$Tretmon = 'Feb';break;case '03':	$Tretmon = 'Mar';break;case '04':	$Tretmon = 'Apr';break;case '05':	$Tretmon = 'May';break;case '06':	$Tretmon = 'Jun';break;case '07':	$Tretmon = 'Jul';break;case '08':	$Tretmon = 'Aug';break;case '09':	$Tretmon = 'Sep';break;case '10':	$Tretmon = 'Oct';break;case '11':	$Tretmon = 'Nov';break;case '12':	$Tretmon = 'Dec';break;}

		$Tretd 		= array($Tret[2], $Tretmon, $Tret[0]);	$treatDate 	= implode(' - ',$Tretd);
		
		
		
		?>

  <tr>    <td align="center"><?=$treatDate?></td><td align="center"><?=$treat_row['dr_name']?></td><td align="left"><?=$treat_row['purpose']?></td></tr>
<?php
	}?>
	</table>
    </div>
<?php		
#################################
#								#
#END DOCTOR'S VISIT DETAILS 	#
#								#
#################################
			
#################################
#								#
#START PRINT INJECTION DETAILS	#
#								#
#################################
		
	$inj_sql="SELECT * FROM gd_previnjection WHERE cowid = '$cow_id' AND inj_date >= '$deldate_outmon[$a]' AND inj_date <= '$deldate_outmon[$b]'";$inj_res=mysql_query($inj_sql);
	while($inj_row	=	mysql_fetch_assoc($inj_res)){
		$inj_date = $inj_row['inj_date'];$Inj = explode('-' , $inj_date);
		switch($Inj[1]){case '01':	$Injmon = 'Jan';break;case '02':	$Injmon = 'Feb';break;case '03':	$Injmon = 'Mar';break;case '04':	$Injmon = 'Apr';break;case '05':	$Injmon = 'May';break;case '06':	$Injmon = 'Jun';break;case '07':	$Injmon = 'Jul';break;case '08':	$Injmon = 'Aug';break;case '09':	$Injmon = 'Sep';break;case '10':	$Injmon = 'Oct';break;case '11':	$Injmon = 'Nov';break;case '12':	$Injmon = 'Dec';break;}

		$Injd 		= array($Inj[2], $Injmon, $Inj[0]);	$injDate 	= implode(' - ',$Injd);	$InjDates  .= $injDate . ', ';
	}
   $inj_sql1	=	"SELECT * FROM gd_injection WHERE cowid = '$cow_id' AND  inj_date >= '$deldate_outmon[$a]' AND inj_date <= '$deldate_outmon[$b]'";	$inj_res1	=	mysql_query($inj_sql1);
		
	while($inj_row1	=	mysql_fetch_assoc($inj_res1)){
	
		$inj_date1 = $inj_row1['inj_date'];	$Inj1 = explode('-' , $inj_date1);
		switch($Inj1[1]){case '01':	$Injmon = 'Jan';break;case '02':	$Injmon = 'Feb';break;case '03':	$Injmon = 'Mar';break;case '04':	$Injmon = 'Apr';break;case '05':	$Injmon = 'May';break;case '06':	$Injmon = 'Jun';break;case '07':	$Injmon = 'Jul';break;case '08':	$Injmon = 'Aug';break;case '09':	$Injmon = 'Sep';break;case '10':	$Injmon = 'Oct';break;case '11':	$Injmon = 'Nov';break;case '12':	$Injmon = 'Dec';break;}
		$Injd1		= array($Inj1[2], $Injmon, $Inj1[0]);$injDate1 	= implode(' - ',$Injd1);$InjDates  .= $injDate1 . ', ';
	}?>
    <div style="width:100%">
     	<hr />
        <span>AI DATES : <?=$InjDates?></span>
        <hr />
  	</div>
		
<?php		
#################################
#								#
#END PRINT INJECTION DETAILS	#
#								#
#################################
#################################
#								#
#		START MILK DETAILS		#
#								#
#################################
?>
<div style="width:100%">
  <hr />   <span><strong><strong>MILK PRODUCTION DETAILS</strong></strong></span>  <hr />    </div>

<div align="center">            
<table class="milkdetails_table" align="" width="290px" border="0" cellpadding="0" cellspacing="0">
  <tr>    <th>Date</th>    <th>Morning</th>    <th>Evening</th>  <th>Total</th>  </tr>
<?php
$tot_mng_milk	= 0;
$tot_evg_milk	= 0;
$num_date		= 0;
$tot_milk		= 0;
$grand_tot_milk	= 0;
$tot_avg_milk	= 0;


$date_sql = "SELECT DISTINCT pdctn_date FROM gd_milkproduction WHERE cowid = '$cow_id' AND pdctn_date >= '$deldate_outmon[$a]' AND pdctn_date <= '$deldate_outmon[$b]' AND status = '1' ORDER BY pdctnid DESC";
$date_res = mysql_query($date_sql);

$num_date = mysql_num_rows($date_res);////####
$Tot_num_date += $num_date;

while($date_row = mysql_fetch_assoc($date_res)){
                    
	$pdctn_date	=	$date_row['pdctn_date'];$pdtn_date = explode('-' , $pdctn_date);
	switch($pdtn_date[1]){case '01':	$pdtn_mon = 'Jan';break;case '02':	$pdtn_mon = 'Feb';break;case '03':	$pdtn_mon = 'Mar';break;case '04':	$pdtn_mon = 'Apr';break;case '05':	$pdtn_mon = 'May';break;case '06':	$pdtn_mon = 'Jun';break;case '07':	$pdtn_mon = 'Jul';break;case '08':	$pdtn_mon = 'Aug';break;case '09':	$pdtn_mon = 'Sep';break;case '10':	$pdtn_mon = 'Oct';break;case '11':	$pdtn_mon = 'Nov';break;case '12':	$pdtn_mon = 'Dec';break;}
	$pdate 	= array($pdtn_date[2] , $pdtn_mon , $pdtn_date[0]);	$prdctn_date = implode(' - ' ,$pdate);?>

  <tr>    <td align="center"><?=$prdctn_date?></td>
<?php
$milk_sql = "SELECT * FROM gd_milkproduction WHERE cowid = '$cow_id' AND pdctn_date = '$pdctn_date' AND pdctn_time = '1' AND status = '1'";
$milk_res = mysql_query($milk_sql);$milk_row = mysql_fetch_assoc($milk_res);
if(mysql_num_rows($milk_res) == 0){ $mrng_milk = '0';}else{ $mrng_milk = number_format($milk_row['lit'],3,'.','');}?>
    <td align="center"><?=$mrng_milk?></td>
<?php
$milk_sql2 = "SELECT * FROM gd_milkproduction WHERE cowid = '$cow_id' AND pdctn_date = '$pdctn_date' AND pdctn_time = '2' AND status = '1'";
$milk_res2 = mysql_query($milk_sql2);$milk_row2 = mysql_fetch_assoc($milk_res2);
if(mysql_num_rows($milk_res2) == 0){ $evng_milk = '0';}else{ $evng_milk = number_format($milk_row2['lit'],3,'.','');}?>
    <td align="center"><?=$evng_milk?></td>  
<?php
$tot_milk = $mrng_milk + $evng_milk;////####
?>
<td align="center"><?=number_format($tot_milk,3,'.','')?></td>  </tr>
<?php 
$tot_mng_milk += $mrng_milk;////####
$tot_evg_milk += $evng_milk;////####

}

$Gtot_mng_milk += $tot_mng_milk;
$Gtot_evg_milk += $tot_evg_milk;

$grand_tot_milk = $tot_mng_milk + $tot_evg_milk;////####
$tot_avg_milk = ((($tot_mng_milk/$num_date)+($tot_evg_milk/$num_date))/2);

?>
<tr><td colspan="4"><hr /></td></tr>
  <tr>    <th>Grand Total</th>    <th><?=number_format($tot_mng_milk,3,'.','')?></th>    <th><?=number_format($tot_evg_milk,3,'.','')?></th>  <th><?=number_format($grand_tot_milk,3,'.','')?></th>  </tr>
  
  <tr><td colspan="4"><hr /><hr /></td></tr>

  <tr class="avgclass">    <th>Average</th>    <th><?=number_format(($tot_mng_milk/$num_date),2,'.','')?></th>    <th><?=number_format(($tot_evg_milk/$num_date),2,'.','')?></th>  <th><?=number_format($tot_avg_milk,2,'.','')?></th>  </tr>

</table>		</div>

<?php
#################################
#								#
#		END MILK DETAILS		#
#								#
#################################
		
        }
        


		//////////////////////END////////////////////////////////
		///AFTER FIRST DELIVERY AND BEFORE LATS DELIVERY////////
		////////////////////////////////////////////////////////

		//////////////////////START////////////////////////////////
		///////////////AFTER LAST DELIVERY////////////////////////
		////////////////////////////////////////////////////////
	?>		<hr />
			<span style="font-size:14px; color:#F00; font-weight:bold">DELIVERY DATE : <?=$deldate_withmon[$count_of_delivmonth-1]?></span>
			<hr />

<?php

$last_delivery_date = $deldate_outmon[$count_of_delivmonth-1];
#################################
#								#
#START DOCTOR'S VISIT DETAILS	#
#								#
#################################
?>
<div style="width:100%">
  <hr />   <span><strong><strong>DOCTOR's VISIT DETAILS</strong></strong></span>  <hr />    </div>

<div align="center">            
<table class="milkdetails_table" border="0" cellpadding="0" cellspacing="0">
  <tr>    <th width="150px">Treatment Date</th>      <th width="200px">Doctor's Name</th>  <th>Purpose</th>  </tr>

<?php		
	$treat_sql="SELECT * FROM gd_treatment WHERE cow_id = '$cow_id' AND treatment_date >= '$last_delivery_date'";$treat_res=mysql_query($treat_sql);
	while($treat_row	=	mysql_fetch_assoc($treat_res)){
		$treat_date = $treat_row['treatment_date'];$Tret = explode('-' , $treat_date);
		switch($Tret[1]){case '01':	$Tretmon = 'Jan';break;case '02':	$Tretmon = 'Feb';break;case '03':	$Tretmon = 'Mar';break;case '04':	$Tretmon = 'Apr';break;case '05':	$Tretmon = 'May';break;case '06':	$Tretmon = 'Jun';break;case '07':	$Tretmon = 'Jul';break;case '08':	$Tretmon = 'Aug';break;case '09':	$Tretmon = 'Sep';break;case '10':	$Tretmon = 'Oct';break;case '11':	$Tretmon = 'Nov';break;case '12':	$Tretmon = 'Dec';break;}

		$Tretd 		= array($Tret[2], $Tretmon, $Tret[0]);	$treatDate 	= implode(' - ',$Tretd);
		
		
		
		?>

  <tr>    <td align="center"><?=$treatDate?></td><td align="center"><?=$treat_row['dr_name']?></td><td align="left"><?=$treat_row['purpose']?></td></tr>
<?php
	}?>
	</table>
    </div>
<?php		
#################################
#								#
#END DOCTOR'S VISIT DETAILS 	#
#								#
#################################
#################################
#								#
#START PRINT INJECTION DETAILS	#
#								#
#################################
		$InjDates  = ''; 
	$inj_sql="SELECT * FROM gd_previnjection WHERE cowid = '$cow_id' AND inj_date >= '$last_delivery_date'";$inj_res=mysql_query($inj_sql);
	while($inj_row	=	mysql_fetch_assoc($inj_res)){
		$inj_date = $inj_row['inj_date'];$Inj = explode('-' , $inj_date);
		switch($Inj[1]){case '01':	$Injmon = 'Jan';break;case '02':	$Injmon = 'Feb';break;case '03':	$Injmon = 'Mar';break;case '04':	$Injmon = 'Apr';break;case '05':	$Injmon = 'May';break;case '06':	$Injmon = 'Jun';break;case '07':	$Injmon = 'Jul';break;case '08':	$Injmon = 'Aug';break;case '09':	$Injmon = 'Sep';break;case '10':	$Injmon = 'Oct';break;case '11':	$Injmon = 'Nov';break;case '12':	$Injmon = 'Dec';break;}

		$Injd 		= array($Inj[2], $Injmon, $Inj[0]);	$injDate 	= implode(' - ',$Injd);	$InjDates  .= $injDate . ', ';
	}
   	$inj_sql1	=	"SELECT * FROM gd_injection WHERE cowid = '$cow_id' AND inj_date >= '$last_delivery_date'";	$inj_res1	=	mysql_query($inj_sql1);
		
	while($inj_row1	=	mysql_fetch_assoc($inj_res1)){
	
		$inj_date1 = $inj_row1['inj_date'];	$Inj1 = explode('-' , $inj_date1);
		switch($Inj1[1]){case '01':	$Injmon = 'Jan';break;case '02':	$Injmon = 'Feb';break;case '03':	$Injmon = 'Mar';break;case '04':	$Injmon = 'Apr';break;case '05':	$Injmon = 'May';break;case '06':	$Injmon = 'Jun';break;case '07':	$Injmon = 'Jul';break;case '08':	$Injmon = 'Aug';break;case '09':	$Injmon = 'Sep';break;case '10':	$Injmon = 'Oct';break;case '11':	$Injmon = 'Nov';break;case '12':	$Injmon = 'Dec';break;}
		$Injd1		= array($Inj1[2], $Injmon, $Inj1[0]);$injDate1 	= implode(' - ',$Injd1);$InjDates  .= $injDate1 . ', ';
	}?>
    <div style="width:100%">
     	<hr />
        <span>AI DATES : <?=$InjDates?></span>
        <hr />
  	</div>
		
<?php		
#################################
#								#
#END PRINT INJECTION DETAILS	#
#								#
#################################
#################################
#								#
#		START MILK DETAILS		#
#								#
#################################
?>
<div style="width:100%">
  <hr />   <span><strong><strong>MILK PRODUCTION DETAILS</strong></strong></span>  <hr />    </div>

<div align="center">            
<table class="milkdetails_table" align="" width="290px" border="0" cellpadding="0" cellspacing="0">
  <tr>    <th>Date</th>    <th>Morning</th>    <th>Evening</th>  <th>Total</th>  </tr>
<?php
$tot_mng_milk	= 0;
$tot_evg_milk	= 0;
$num_date		= 0;
$tot_milk		= 0;
$grand_tot_milk	= 0;
$tot_avg_milk	= 0;


$date_sql = "SELECT DISTINCT pdctn_date FROM gd_milkproduction WHERE cowid = '$cow_id' AND pdctn_date >= '$last_delivery_date' AND status = '1' ORDER BY pdctnid DESC";
$date_res = mysql_query($date_sql);

$num_date = mysql_num_rows($date_res);////####
$Tot_num_date += $num_date;

while($date_row = mysql_fetch_assoc($date_res)){
                    
	$pdctn_date	=	$date_row['pdctn_date'];$pdtn_date = explode('-' , $pdctn_date);
	switch($pdtn_date[1]){case '01':	$pdtn_mon = 'Jan';break;case '02':	$pdtn_mon = 'Feb';break;case '03':	$pdtn_mon = 'Mar';break;case '04':	$pdtn_mon = 'Apr';break;case '05':	$pdtn_mon = 'May';break;case '06':	$pdtn_mon = 'Jun';break;case '07':	$pdtn_mon = 'Jul';break;case '08':	$pdtn_mon = 'Aug';break;case '09':	$pdtn_mon = 'Sep';break;case '10':	$pdtn_mon = 'Oct';break;case '11':	$pdtn_mon = 'Nov';break;case '12':	$pdtn_mon = 'Dec';break;}
	$pdate 	= array($pdtn_date[2] , $pdtn_mon , $pdtn_date[0]);	$prdctn_date = implode(' - ' ,$pdate);?>

  <tr>    <td align="center"><?=$prdctn_date?></td>
<?php
$milk_sql = "SELECT * FROM gd_milkproduction WHERE cowid = '$cow_id' AND pdctn_date = '$pdctn_date' AND pdctn_time = '1' AND status = '1'";
$milk_res = mysql_query($milk_sql);$milk_row = mysql_fetch_assoc($milk_res);
if(mysql_num_rows($milk_res) == 0){ $mrng_milk = '0';}else{ $mrng_milk = number_format($milk_row['lit'],3,'.','');}?>
    <td align="center"><?=$mrng_milk?></td>
<?php
$milk_sql2 = "SELECT * FROM gd_milkproduction WHERE cowid = '$cow_id' AND pdctn_date = '$pdctn_date' AND pdctn_time = '2' AND status = '1'";
$milk_res2 = mysql_query($milk_sql2);$milk_row2 = mysql_fetch_assoc($milk_res2);
if(mysql_num_rows($milk_res2) == 0){ $evng_milk = '0';}else{ $evng_milk = number_format($milk_row2['lit'],3,'.','');}?>
    <td align="center"><?=$evng_milk?></td>
<?php
$tot_milk = $mrng_milk + $evng_milk;////####
?>
<td align="center"><?=number_format($tot_milk,3,'.','')?></td>  </tr>
<?php 
$tot_mng_milk += $mrng_milk;////####
$tot_evg_milk += $evng_milk;////####

}

$Gtot_mng_milk += $tot_mng_milk;
$Gtot_evg_milk += $tot_evg_milk;

$grand_tot_milk = $tot_mng_milk + $tot_evg_milk;////####
$tot_avg_milk = ((($tot_mng_milk/$num_date)+($tot_evg_milk/$num_date))/2);

?>
<tr><td colspan="4"><hr /></td></tr>
  <tr>    <th>Grand Total</th>    <th><?=number_format($tot_mng_milk,3,'.','')?></th>    <th><?=number_format($tot_evg_milk,3,'.','')?></th>  <th><?=number_format($grand_tot_milk,3,'.','')?></th>  </tr>
  
  <tr><td colspan="4"><hr /><hr /></td></tr>

  <tr class="avgclass">    <th>Average</th>    <th><?=number_format(($tot_mng_milk/$num_date),2,'.','')?></th>    <th><?=number_format(($tot_evg_milk/$num_date),2,'.','')?></th>  <th><?=number_format($tot_avg_milk,2,'.','')?></th>  </tr>

</table>		</div>

<?php
#################################
#								#
#		END MILK DETAILS		#
#								#
#################################


		//////////////////////END////////////////////////////////
		////////////////AFTER LAST DELIVERY///////////////////////
		////////////////////////////////////////////////////////

#################################
#								#
#	  END PRINT ALL DETAILS		#
#								#
#################################


$Gtot_Milk = $Gtot_mng_milk + $Gtot_evg_milk;
?>
<div style="width:100%; margin-top:40px">  <hr />   <span style="color:#390; font-weight:bold; font-size:24px">CONCLUTION OF MILK PRODUCTION DETAILS</span>  <hr />    </div>

<div align="center">            
<table class="conclution_table" border="0" cellpadding="15" cellspacing="20">
  <tr>    <th></th>  <th>MORNING</th>  <th>EVENING</th>  <th>TOTAL</th>  </tr>
  <tr><th colspan="4"><hr /></th></tr>
  <tr>    <th>TOTAL MILK</th>  <th><?=number_format($Gtot_mng_milk,3,'.','')?></th>  <th><?=number_format($Gtot_evg_milk,3,'.','')?></th>  <th><?=number_format($Gtot_Milk,3,'.','')?></th>  </tr>
  <tr>    <th>AVERAGE MILK</th>  <th><?=number_format(($Gtot_mng_milk/$Tot_num_date),2,'.','')?></th>  <th><?=number_format(($Gtot_evg_milk/$Tot_num_date),2,'.','')?></th>  <th><?=number_format(($Gtot_Milk/$Tot_num_date),2,'.','')?></th>  </tr>
  <tr><th colspan="4"><hr /><hr /></th></tr>
</table>
</div>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'" onclick="goBack()" align="right" alt="Go back" title="Go back">
<a href="PDF_CowSummary&cowid=<?=$cow_id?>"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>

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