<?php
error_reporting(0);
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{

	$cowid 		= $_REQUEST['cowid'];
	$prev_date 	= $_REQUEST['prevdat'];
	$next_date 	= $_REQUEST['nextdat'];
	
	$cowreg_sql	= "SELECT * FROM `gd_cowreg` WHERE status = '1' AND cowid = '$cowid'";
	$cowreg_res	=	mysql_query($cowreg_sql);
	$cowreg_row	=	mysql_fetch_assoc($cowreg_res);
?>
    
<div align="center" style="width:100%; height:50px;font-size:18px; font-weight:bold;color:#008cc4;" id="show_MedicalDetails">
		<img src="cowphotos/<?=$cowreg_row['photo']?>" alt="<?=$cowreg_row['photo']?>" width="150" align="left"/>MEDICAL DETAILS OF COW NUMBER <?=$cowreg_row['cow_num']?>
    </div>

<?php

//////////////////
$InjDates  = '' ;
	$inj_sql="SELECT * FROM gd_previnjection WHERE cowid = '$cowid' AND inj_date >= '$prev_date' AND inj_date <= '$next_date'";$inj_res=mysql_query($inj_sql);
	while($inj_row	=	mysql_fetch_assoc($inj_res)){
		$inj_date = $inj_row['inj_date'];$Inj = explode('-' , $inj_date);
		switch($Inj[1]){case '01':	$Injmon = 'Jan';break;case '02':	$Injmon = 'Feb';break;case '03':	$Injmon = 'Mar';break;case '04':	$Injmon = 'Apr';break;case '05':	$Injmon = 'May';break;case '06':	$Injmon = 'Jun';break;case '07':	$Injmon = 'Jul';break;case '08':	$Injmon = 'Aug';break;case '09':	$Injmon = 'Sep';break;case '10':	$Injmon = 'Oct';break;case '11':	$Injmon = 'Nov';break;case '12':	$Injmon = 'Dec';break;}

		$Injd 		= array($Inj[2], $Injmon, $Inj[0]);	$injDate 	= implode(' - ',$Injd);	$InjDates  .= $injDate . ', ';
	}
   $inj_sql1	=	"SELECT * FROM gd_injection WHERE cowid = '$cow_id' AND  inj_date >= '$prev_date' AND inj_date <= '$next_date'";	$inj_res1	=	mysql_query($inj_sql1);
		
	while($inj_row1	=	mysql_fetch_assoc($inj_res1)){
	
		$inj_date1 = $inj_row1['inj_date'];	$Inj1 = explode('-' , $inj_date1);
		switch($Inj[1]){case '01':	$Injmon = 'Jan';break;case '02':	$Injmon = 'Feb';break;case '03':	$Injmon = 'Mar';break;case '04':	$Injmon = 'Apr';break;case '05':	$Injmon = 'May';break;case '06':	$Injmon = 'Jun';break;case '07':	$Injmon = 'Jul';break;case '08':	$Injmon = 'Aug';break;case '09':	$Injmon = 'Sep';break;case '10':	$Injmon = 'Oct';break;case '11':	$Injmon = 'Nov';break;case '12':	$Injmon = 'Dec';break;}
		$Injd1		= array($Inj1[2], $Injmon, $Inj1[0]);$injDate1 	= implode(' - ',$Injd1);$InjDates  .= $injDate1 . ', ';
	}?>
    <div style="width:100%">
     	<hr />
        <span><strong>INJECTION DATES :</strong> <?=$InjDates?></span>
        <hr />
  	</div>

<?php
////////////////////
?>
<div style="width:100%">
  <hr />   <span><strong><strong>DOCTOR's VISIT DETAILS</strong></strong></span>  <hr />    </div>

<div align="center">            
<table class="milkdetails_table" border="0" cellpadding="0" cellspacing="0">
  <tr>    <th width="150px">Treatment Date</th>      <th width="200px">Doctor's Name</th>  <th>Purpose</th>  </tr>

<?php		
	$treat_sql="SELECT * FROM gd_treatment WHERE cow_id = '$cowid' AND treatment_date >= '$prev_date' AND treatment_date <= '$next_date'";$treat_res=mysql_query($treat_sql);
	while($treat_row	=	mysql_fetch_assoc($treat_res)){
		$treat_date = $treat_row['treatment_date'];$Tret = explode('-' , $treat_date);
		switch($Tret[1]){case '01':	$Tretmon = 'Jan';break;case '02':	$Tretmon = 'Feb';break;case '03':	$Tretmon = 'Mar';break;case '04':	$Tretmon = 'Apr';break;case '05':	$Tretmon = 'May';break;case '06':	$Tretmon = 'Jun';break;case '07':	$Tretmon = 'Jul';break;case '08':	$Tretmon = 'Aug';break;case '09':	$Tretmon = 'Sep';break;case '10':	$Tretmon = 'Oct';break;case '11':	$Tretmon = 'Nov';break;case '12':	$Tretmon = 'Dec';break;}

		$Tretd 		= array($Tret[2], $Tretmon, $Tret[0]);	$treatDate 	= implode(' - ',$Tretd);
		
		
		
		?>

  <tr>    <td align="center"><?=$treatDate?></td><td align="center"><?=$treat_row['dr_name']?></td><td align="center"><?=$treat_row['purpose']?></td></tr>
<?php
	}?>
	</table>
    </div>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
<a href="PDF_MedicalDetails&prevdat=<?=$prev_date?>&nextdat=<?=$next_date?>&cowid=<?=$cowid?>&injdates=<?=$InjDates?>"><img src="<?=$base_url?>/images/pdf-icon.png" title="Generate PDF" align="right" /></a>

		</div>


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
?>

