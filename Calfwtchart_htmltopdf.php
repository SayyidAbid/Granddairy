<?php
//error_reporting(0);
require_once("includes/config.php");
	$calfid 	= $_SESSION['calfid'];	
	
	

$row=mysql_fetch_assoc(mysql_query("SELECT * FROM gd_cattle WHERE cattle_id='".$calfid."'"));
$dob = $row['dob'];
	$calf_num  = $row['cattle_num'];	


		$calfbirthwt_sql	= "SELECT * FROM `gd_calf_wt` WHERE dow = '$dob' AND status = '1' AND calf_id = '$row[cattle_id]'";
		$calfbirthwt_res	=	mysql_query($calfbirthwt_sql);
		$wtcount = mysql_num_rows($calfbirthwt_res);

		$calfbirthwt_row	= mysql_fetch_assoc($calfbirthwt_res);


		$calflastwt_sql	= "SELECT * FROM `gd_calf_wt` WHERE status = '1' AND calf_id = '$row[cattle_id]' AND dow != '$dob' ORDER BY dow ASC";
$calflastwt_res = mysql_query($calflastwt_sql);

	$bdate   = date('d - M - Y',strtotime($dob));
$i = 0;

$adr_sql = "SELECT * FROM gd_farmadress WHERE status = '1'";
$adr_res = mysql_query($adr_sql);
$adr_row = mysql_fetch_assoc($adr_res);
?>	

<page backtop="10mm" backbottom="10mm" backleft="20mm" backright="10mm">	    
	<div align="center" style="width:100%; text-align:center; float:left; font-weight:bold;">
    <span style="font-size:24px;"><?=$adr_row['farmname']?></span><br />
    <span style="font-size:18px;"><?=$adr_row['adr1']?></span><br />
    <span style="font-size:14px;"><?=$adr_row['adr2']?></span><br />
    <span style="margin-top:20px;font-size:18px;">WEIGHT CHART OF CALF NUMBER <?=$calf_num?></span>
    </div>

	<div align="center" style="width:100%; text-align:center; float:left; font-weight:bold;">
		<table class="cow_table" align="center" width="100%" border="0" cellpadding="15" cellspacing="15">

          <tr class="row2">
              <td width="250px"><label>DATE OF BIRTH</label></td>
              <td width="50">:</td>
              <td><label><?=$bdate?></label></td>
          </tr>
          <tr class="row2">
              <td width="250px"><label>NEW BORN WEIGHT</label></td>
              <td width="50">:</td>
              <td><label><?=$calfbirthwt_row["weight"].' gm'?></label></td>
          </tr>
  <tr>
  	<td colspan="3"><hr /></td>
  </tr></table>
</div>
	

<div style="width:100%">  <hr />   <span><strong>CALF WEIGHT DETAILS</strong></span>  <hr />    </div>

	<div align="left" style="width:100%;float:left;">
		<table class="cow_table" align="left" width="100%" border="0" cellpadding="15" cellspacing="15">
  <tr>    <th width="25%">Sl No:</th>      <th width="50%">Date</th>  <th width="25%">Weight</th>  </tr>

<?php
while($calflastwt_row = mysql_fetch_assoc($calflastwt_res)) 
{
	$i++;
?>

  <tr>    <td align="center"><?=$i?></td><td align="center"><?=date('d - M - Y',strtotime($calflastwt_row['dow']))?></td><td><?=$calflastwt_row['weight'].' gm'?></td></tr>
<?php
	}?>
	</table>
    </div>

</page>