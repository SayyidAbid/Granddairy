<?php
require_once("includes/config.php");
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
    <span style="margin-top:20px;font-size:18px;">FARM STATISTICS</span>
    </div>
  <br/>   
  <br/>   
  <br/>   
  <br/>   
<div style="width:100%" align="center">  

    <table cellspacing="20" cellpadding="10" style="width: 100%; text-align: left; font-size: 11pt;">
  <tr><th style="width: 50%;">TOTAL ANIMALS</th>  <th style="width: 10%;">:</th><th style="width: 30%;"><?php echo $_SESSION['totalanimals'];?></th>   </tr>
  <tr><th style="width: 40%;">TOTAL COW</th>  <th style="width: 10%;">:</th><th style="width: 40%;"><?php echo $_SESSION['totalcows'];?></th>   </tr>
  <tr><th style="width: 40%;">TOTAL CALF</th>  <th style="width: 10%;">:</th><th style="width: 40%;"><?php echo $_SESSION['totalcalf'];?></th>   </tr>
  <tr><th style="width: 40%;">PREGNANCY CONFIRM COWS</th>  <th style="width: 10%;">:</th><th style="width: 40%;"><?php echo $_SESSION['pregconfirm'];?></th>   </tr>
  <tr><th style="width: 40%;">YET TO CONFIRM COWS</th>  <th style="width: 10%;">:</th><th style="width: 40%;"><?php echo $_SESSION['yettoconfirm'];?></th>   </tr>
  <tr><th style="width: 40%;">NON PRODUCTIVE COWS</th>  <th style="width: 10%;">:</th><th style="width: 40%;"><?php echo $_SESSION['nonpdctivecow'];?></th>   </tr>
  <tr><th style="width: 40%;">MILKING COWS</th>  <th style="width: 10%;">:</th><th style="width: 40%;"><?php echo $_SESSION['milkingcows'];?></th>   </tr>
  <tr><th style="width: 40%;">NON MILKING COWS</th>  <th style="width: 10%;">:</th><th style="width: 40%;"><?php echo $_SESSION['nonmilkingcows'];?></th>   </tr>






      <tr>
    	<td colspan="3"> <hr /></td>
    </tr>    
      <tr>
    	<td colspan="3"> <hr /></td>
    </tr>    

</table>
</div>
</page>