<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$sql 		= "SELECT name FROM gd_buyer WHERE status = '1'";
	$result 	= mysql_query($sql);
	$query 		= "SELECT buyer_num FROM gd_buyer WHERE status = '1'";
	$res 		= mysql_query($query);
	
	$sqlrate 	= "SELECT * FROM gd_milkrate";
	$resultrate = mysql_query($sqlrate);
	$rowrate 	= mysql_fetch_array($resultrate);
	$milkprice 	= $rowrate['milkrate'];
?>
<script type="text/javascript">
var availableNames = [<?php while ($row = mysql_fetch_assoc($result)){?>"<?=$row['name']?>",<?php }?>];

$(function() {	
    $( "#txtName" ).live("focus",function(){
		$("#txtName").autocomplete({
        source: availableNames
    });});
});
var availableNum = [<?php while ($ro = mysql_fetch_assoc($res)){?>"<?=$ro['buyer_num']?>",<?php }?>];

$(function() {	
    $( "#txtnum" ).live("focus",function(){
		$("#txtnum").autocomplete({
        source: availableNum
    });});
});

		
function showUserName(str){
$.ajax({
	   type: "GET",
	   url: "ajax/shownameajax.php",
	   	   data: "q="+str,
   success: function(msg){
	  // alert('fsdf');
   // document.getElementById("unitidu").innerHTML=msg;
	 var arr=msg.split('~',7);
	 //alert(arr);
	 document.getElementById("txtnum").value = arr[0];
	 document.getElementById("purch_id").value = arr[1];
	 document.getElementById("txtAddr").value = arr[2];
	 document.getElementById("txtph").value = arr[3];
	 document.getElementById("txtqtylit").value = arr[6];
	 var amnt = (parseFloat(arr[4])).toFixed(2);
	 document.getElementById("txtunitamnt").value = amnt;
	 
	var element = document.getElementById("rate_id");
	element.value = arr[5];
	document.getElementById("txtamnt").value = (parseFloat(arr[4]) * parseFloat(arr[6])).toFixed(2);

	//var txtBox = document.getElementById("txtqtylit" );
		//if (txtBox!=null ) txtBox.focus();
	 }	 
});
}
function showUserNum(str){
$.ajax({
	   type: "GET",
	   url: "ajax/shownumajax.php",
	   	   data: "q="+str,
   success: function(msg){
   // document.getElementById("unitidu").innerHTML=msg;
	 var arr=msg.split('~',7);
	 document.getElementById("txtName").value = arr[0];
	 document.getElementById("purch_id").value = arr[1];
	 document.getElementById("txtAddr").value = arr[2];
	 document.getElementById("txtph").value = arr[3];
	 document.getElementById("txtqtylit").value = arr[6];
	 var amnt = (parseFloat(arr[4])).toFixed(2);
	 document.getElementById("txtunitamnt").value = amnt;
//	var abc = (arr[4]).toFixed(2);
	//alert(abc);
	var element = document.getElementById("rate_id");
	element.value = arr[5];
	document.getElementById("txtamnt").value = (parseFloat(arr[4]) * parseFloat(arr[6])).toFixed(2);
	 
	 }	 
});
}
///////////
function showChangeamnt(){
	var rate_id = document.getElementById('rate_id').value;
	var qty 	= document.getElementById('txtqtylit').value;
$.ajax({
	   type: "GET",
	   url: "ajax/showChangeamnt.php",
		   data: "rate_id="+rate_id+"&qty="+qty,
		success: function(msg){
			
		var arr=msg.split('~',3);
	 	document.getElementById("txtunitamnt").value = parseFloat(arr[0]).toFixed(2);
		var qntity = arr[1];
		var total_amnt	= (parseFloat(qntity) * parseFloat(arr[0])).toFixed(2);
		document.getElementById("txtamnt").value = total_amnt;
	 }	 
});
}
		
	$(function() {
		$( "#txtdop" ).datepicker({
			changeMonth: true,
			changeYear: true,
			//yearRange: '-10'

		});
	});
	$(function() {
		$( "#txtdopcash" ).datepicker({
			changeMonth: true,
			changeYear: true,
			//yearRange: '-10'

		});
	});
function calculate_milk_price()
{
	var amnt	= document.getElementById("txtunitamnt").value;
	var ltr		= document.getElementById("txtqtylit").value;
	//var ml		=document.getElementById("txtqtymlit").value;
	
	var tot	= (amnt*ltr);	
	document.getElementById("txtamnt").value=tot.toFixed(2);
}
$(document).ready(function() {			
	$("#milksale_form").validationEngine()
});


function radpaytypefn()
{
	for (var i=0; i < document.milksale_form.radpaytype.length; i++)
   	{
   		if (document.milksale_form.radpaytype[i].checked)
      	{
      		var paytype = document.milksale_form.radpaytype[i].value;
      	}
   	}	
//var branch  = $('#branch').val();
$.ajax({
type: "POST",
url: "ajax/ajaxloadsalepaytype.php",
data: {
//branch  : branch,
paytype	: paytype,
},
success: function(data) {
$("#byPayType").html(data);

},
error: function(data) {
alert('loading.......Please wait.....');
}
});


}


function radpaytimefn()
{
	for (var i=0; i < document.milksale_form.bradtime.length; i++)
   	{
   		if (document.milksale_form.bradtime[i].checked)
      	{
      		var paytime = document.milksale_form.bradtime[i].value;
      	}
   	}
		
//var branch  = $('#branch').val();

$.ajax({
type: "POST",
url: "ajax/ajaxloadpaytime.php",
data: {
//branch  : branch,
paytime	: paytime,
},
success: function(data) {
$("#change_by_time").html(data);

},
error: function(data) {
alert('loading.......Please wait.....');
}
});


}

function radpaytimesinglefn()
{
	for (var i=0; i < document.milksale_form.radtime.length; i++)
   	{
   		if (document.milksale_form.radtime[i].checked)
      	{
      		var paytime = document.milksale_form.radtime[i].value;
      	}
   	}	
var buyerid  = $('#purch_id').val();
$.ajax({
type: "POST",
url: "ajax/ajaxloadbuyerpaytime.php",
data: {
buyerid  : buyerid,
paytime	: paytime,
},
success: function(data) {
$("#change_by_singletime").html(data);

},
error: function(data) {
alert('loading.......Please wait.....');
}
});


}

</script>
<style>
.ui-menu .ui-menu-item {
	font-size:11px;
}
.ui-widget {font-size: 100%;}
.ui-widget {font-family: "Trebuchet MS", "Helvetica", "Arial",  "Verdana", "sans-serif";}

</style>
   <div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="MilkSale">MILK SALE</div>
<form action="<?=$base_url?>/frm_process/insert_milksale.php" method="post" class="milksale_form" name="milksale_form"  id="milksale_form" enctype="multipart/form-data">

				<table class="milksale_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">
 					<tr class="row2">
    					<td width="150px"><label>PAYMENT METHOD</label></td><td align="center" width="50"><label>:</label></td>
						<td>
    						<table>
                            	<tr>
                                	<td><input type="radio" name="radpaytype" autocomplete="off" value="2" id="radbycash" onclick="radpaytypefn()"/>by cash</td><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" name="radpaytype" autocomplete="off" value="1" id="radbycredit"  onclick="radpaytypefn()"/>by individual creditparties</td><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" name="radpaytype" checked="checked" autocomplete="off" value="3" id="radbybulkcredit" onclick="radpaytypefn()"/>by bulk creditparties
                                    </td>
                        		</tr>
                        	</table>
						</td>
  					</tr>
				</table>
                
<br />
<br />
<div id="byPayType">
<?php ############################################ 
?>

<table class="milksale_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">
  <tr class="row2">
    <td width="150px"><label>DATE OF PURCHASE</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtdopbulk" autocomplete="off" id="txtdopbulk" value="<?=date('d - M - Y')?>" style="width:150px"/></td>
  </tr>
  <tr class="row2">
    <td><label>PURCHASE TIME</label></td>
    <td width="50">:</td>
    <td>
    	<table><tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" <?php if(date('A')=='AM'){?> checked="checked" <?php }?> name="bradtime" autocomplete="off" value="1" id="bradmrng" onclick="radpaytimefn()"/>Morning&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td><td><input type="radio" <?php if(date('A')=='PM'){?> checked="checked" <?php }?> name="bradtime" autocomplete="off" value="2" id="bradevng" onclick="radpaytimefn()"/>Evening</td></table>
    </td>
  </tr>
  <!--///////////////////////////////////-->
  </table>
<div align="center" style="width:100%;"><hr /></div>
<div align="center" style="width:100%; font-size:14px; font-weight:bold;color:#008cc4;">LIST OF CUSTOMERS</div>
<div align="center" style="width:100%;"><hr /></div>
<div id="change_by_time">
<?php
$i = 0;

	//$cow_sql	= "SELECT DISTINCT cowid FROM `gd_milkproduction` WHERE 1 ORDER BY cowid";

	$custom_sql	= "SELECT * FROM `gd_buyer` WHERE 1 AND status = '1'";
					if(date('A')=='AM'){
						$custom_sql	.= " AND mrng_qty != '0'";
					}
					else if(date('A')=='PM'){
						$custom_sql	.= " AND evng_qty != '0'";
					}
	$custom_sql	.=	" ORDER BY name";

	$custom_res	= mysql_query($custom_sql);?>

<table class="milksale_table" align="" width="100%" border="0" cellpadding="0" cellspacing="0">
 <tr class="row11">
    <th><label>SL NO.</label></th>
    <th><label>CUSTOMER NAME</label></th>
    <th><label>CUSTOMER NUMBER</label></th>
    <th><label>MILK RATE</label></th>
    <th><label>UNIT AMOUNT</label></th>
    <th><label>Qty</label></th>
    <th><label>TOTAL AMOUNT</label></th>
    <th><label>Buy / Not</label></th>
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
?>
<script>
	var element = document.getElementById("rate_id<?=$i?>");
	element.value = <?=$custom_row['milkrate_id']?>;
	
	function calculate_milk_price<?=$i?>()
{
	var amnt	= document.getElementById("txtunitamnt<?=$i?>").value;
	var ltr		= document.getElementById("txtqtylit<?=$i?>").value;
	//var ml		=document.getElementById("txtqtymlit").value;
	
	var tot	= (amnt*ltr);	
	document.getElementById("txtamnt<?=$i?>").value=tot.toFixed(2);
}
function showChangeamnt<?=$i?>(){
	var rate_id = document.getElementById('rate_id<?=$i?>').value;
	var qty 	= document.getElementById('txtqtylit<?=$i?>').value;
$.ajax({
	   type: "GET",
	   url: "ajax/showChangeamnt.php",
		   data: "rate_id="+rate_id+"&qty="+qty,
		success: function(msg){
			
		var arr=msg.split('~',3);
	 	document.getElementById("txtunitamnt<?=$i?>").value = parseFloat(arr[0]).toFixed(2);
		var qntity = arr[1];
		var total_amnt	= (parseFloat(qntity) * parseFloat(arr[0])).toFixed(2);
		document.getElementById("txtamnt<?=$i?>").value = total_amnt;
	 }	 
});
}

</script>
  <tr valign="middle" style="line-height:50px" class="<?=$class_row?>">
		<td align="center"><label><?=$i?></label></td><td><label><?=$custom_row['name']?></label></td><td align="center"><label><?=$custom_row['buyer_num']?></label></td>
          <input type="hidden" value="<?=$custom_row['pid']?>" name="purch_id<?=$i?>" id="purch_id<?=$i?>"/>

        <td align="center" style="text-align:center"><label><select name="rate_id" id="rate_id<?=$i?>" style="width:125px" class="validate[required]" onchange="showChangeamnt<?=$i?>();">
        
        
    <?php  			$rsql = "SELECT * FROM gd_milkrate WHERE rateid = '$milkrate_id' ORDER BY rate_name";
	  				$rres = mysql_query($rsql);
				
					while($rrow = mysql_fetch_array($rres))
					{?>		
      			<option value="<?=$rrow['rateid']?>"><?=$rrow['rate_name']?>&nbsp;&nbsp;&nbsp;&nbsp;( <?=number_format($rrow['milkrate'],2,'.','')?> )</option>
     <?php } 
	 				$rsql1 = "SELECT * FROM gd_milkrate WHERE rateid != '$milkrate_id' ORDER BY rate_name";
	  				$rres1 = mysql_query($rsql1);
				
					while($rrow1 = mysql_fetch_array($rres1))
					{?>		
      			<option value="<?=$rrow1['rateid']?>"><?=$rrow1['rate_name']?>&nbsp;&nbsp;&nbsp;&nbsp;( <?=number_format($rrow1['milkrate'],2,'.','')?> )</option>
     <?php } ?> 
    		</select></label></td>
    <?php  			$ratesql = "SELECT * FROM gd_milkrate WHERE rateid = '$milkrate_id'";
	  				$rateres = mysql_query($ratesql);
					$raterow = mysql_fetch_array($rateres);
					
					$mirate = $raterow['milkrate'];
					
					if(date('A')=='AM'){
						$qnty = $custom_row['mrng_qty'];
					}
					else if(date('A')=='PM'){
						$qnty = $custom_row['evng_qty'];
					}
					$tot_milk = $mirate * $qnty;
					?>            
            <td align="center" style="text-align:center"><input type="text" name="txtunitamnt<?=$i?>" autocomplete="off" id="txtunitamnt<?=$i?>" class="validate[required,custom[onlyNumber]] text-input"  style="width:70px" onkeyup="calculate_milk_price<?=$i?>()" onchange="calculate_milk_price<?=$i?>()" value="<?=number_format($mirate,2,'.','')?>"/></td>
            
            <td><input type="text" name="txtqtylit<?=$i?>" autocomplete="off" id="txtqtylit<?=$i?>" style="width:60px" onfocus="if(this.value=='0')this.value=''" onblur="if(this.value=='')this.value='0'" onkeyup="calculate_milk_price<?=$i?>()" onchange="calculate_milk_price<?=$i?>()" value="<?=number_format($qnty,3,'.','')?>"/>
</td>

			<td><input type="text" name="txtamnt<?=$i?>" autocomplete="off" id="txtamnt<?=$i?>" class="validate[required,custom[onlyNumber]] text-input" readonly="readonly" style="width:100px" value="<?=number_format($tot_milk,2,'.','')?>"/></td>
            
            <td><input type="checkbox" name="checkd<?=$i?>" autocomplete="off" id="checkd<?=$i?>" checked="checked"/></td>
 </tr>
 

<?php
	}?>
    </table>
        </div>

<?php ############################################
?>
  </div>

  <input type="hidden" name="purch_id" id="purch_id"/>
<table class="milksale_table" align="right" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SAVE"/><!--<input type="submit" class="sbmt_btn" name="reg_sbmt" value="SAVE" onclick="return check_validat();"/>-->&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</form>


</div>
<br /><br /><br /><input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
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

