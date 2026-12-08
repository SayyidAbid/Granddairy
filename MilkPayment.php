<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	if(isset($_REQUEST['p_id'] , $_REQUEST['b_id'])){?>
	<input type="hidden" name="pymnt_id" id="pymnt_id" value="<?=$_REQUEST['p_id']?>"/>
    <input type="hidden" name="b_id" id="b_id" value="<?=$_REQUEST['b_id']?>"/>
<script>
	var pymnt_id 	= document.getElementById("pymnt_id").value;
	var b_id 		= document.getElementById("b_id").value;
	window.open('Print_MilkPymnt.php?pymnt_id='+pymnt_id+'&b_id='+b_id,'_blank');
 </script>
<?php
}

	$sql 		= "SELECT name FROM gd_buyer";
	$result 	= mysql_query($sql);
	$query 		= "SELECT buyer_num FROM gd_buyer";
	$res 		= mysql_query($query);
?>
<script type="text/javascript">
var availableNames = [<?php while ($row = mysql_fetch_assoc($result)){?>"<?=$row['name']?>",<?php }?>];

$(function() {	
    $( "#Name" ).live("focus",function(){
		$("#Name").autocomplete({
        source: availableNames
    });});
});
var availableNum = [<?php while ($ro = mysql_fetch_assoc($res)){?>"<?=$ro['buyer_num']?>",<?php }?>];

$(function() {	
    $( "#buyer_num" ).live("focus",function(){
		$("#buyer_num").autocomplete({
        source: availableNum
    });});
});
		
 	$(function() {
		$( "#txtpymntdate" ).datepicker({
			changeMonth: true,
			changeYear: true,
			//yearRange: '-10'

		});
	});


///////////////////////Date picker with an ajax function//////////////
    $(document).ready(function()
{   
    $("#txtpaymnth").datepicker({
        dateFormat: 'M yy',
        changeMonth: true,
        changeYear: true,
        showButtonPanel: true,

        onClose: function(dateText, inst) {
            var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
            var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
            $(this).val($.datepicker.formatDate('M yy', new Date(year, month, 1)));
//////////////////////////////////////////////////////////////////////////////////////////////////////////////			
	var buyer_num = document.getElementById('buyer_num').value;
	var mnth  = document.getElementById('txtpaymnth').value;

$.ajax({
	   type: "GET",
	   url: "ajax/showpymntnumajax.php",
		   data: "buyer_num="+buyer_num+"&mnth="+mnth,
		success: function(msg){
		var arr=msg.split('~',11);
		if(arr[10]==2){
		jAlert(arr[0]);	
		}
		else{
		   document.getElementById("Name").value=arr[0];
		   document.getElementById("txtAddr").value=arr[1];
		   document.getElementById("txtph").value=arr[2];
		   document.getElementById("doj").value=arr[3];
		   document.getElementById("txtprevamnt").value=arr[4];
		   document.getElementById("txtmnthlyamnt").value=arr[5];
		   document.getElementById("txtavailamnt").value=arr[6];
		   document.getElementById("txtpaidamnt").value=arr[7];
		   document.getElementById("txtbalamnt").value=arr[8];
		   document.getElementById("pid").value=arr[9];
		}
		}
});
///////////////////////////////////////////////////////////////////////////////////////	
        }
    });

    $("#txtpaymnth").focus(function () {
        $(".ui-datepicker-calendar").hide();
        $("#ui-datepicker-div").position({
            my: "center top",
            at: "center bottom",
            of: $(this)
        });
    });
});

////////////////////////Date picker with an ajx function///////////

function showPymntNameajax(){
	var name  = document.getElementById('Name').value;
	var mnth  = document.getElementById('txtpaymnth').value;

$.ajax({
	   type: "GET",
	   url: "ajax/showpymntnameajax.php",
		   data: "name="+name+"&mnth="+mnth,
		success: function(msg){
		var arr=msg.split('~',11);
		//alert(arr);
		if(arr[10]==2){
		jAlert(arr[0]);	
		}
		else{
		   document.getElementById("buyer_num").value=arr[0];
		   document.getElementById("txtAddr").value=arr[1];
		   document.getElementById("txtph").value=arr[2];
		   document.getElementById("doj").value=arr[3];
		   document.getElementById("txtprevamnt").value=arr[4];
		   document.getElementById("txtmnthlyamnt").value=arr[5];
		   document.getElementById("txtavailamnt").value=arr[6];
		   document.getElementById("txtpaidamnt").value=arr[7];
		   document.getElementById("txtbalamnt").value=arr[8];
		   document.getElementById("pid").value=arr[9];
		}
		}
});
}

//((tax/100)*qty*unitprice).toFixed(2);
function showPymntNumajax(){
	var buyer_num = document.getElementById('buyer_num').value;
	var mnth  = document.getElementById('txtpaymnth').value;

$.ajax({
	   type: "GET",
	   url: "ajax/showpymntnumajax.php",
		   data: "buyer_num="+buyer_num+"&mnth="+mnth,
		success: function(msg){
		var arr=msg.split('~',11);
		//alert(arr);
		if(arr[10]==2){
		jAlert(arr[0]);	
		}
		else{
		   document.getElementById("Name").value=arr[0];
		   document.getElementById("txtAddr").value=arr[1];
		   document.getElementById("txtph").value=arr[2];
		   document.getElementById("doj").value=arr[3];
		   document.getElementById("txtprevamnt").value=arr[4];
		   document.getElementById("txtmnthlyamnt").value=arr[5];
		   document.getElementById("txtavailamnt").value=arr[6];
		   document.getElementById("txtpaidamnt").value=arr[7];
		   document.getElementById("txtbalamnt").value=arr[8];
		   document.getElementById("pid").value=arr[9];
		}
		}
});
}
$(document).ready(function() {			
	$("#milkpayment_form").validationEngine()
});

function calculatePymnt()
{
//	var prevamnt	= document.getElementById("txtprevamnt").value;
//	var prevamnt	= document.getElementById("txtprevamnt").value;
	var availamnt	= document.getElementById("txtavailamnt").value;
	var paidamnt	= document.getElementById("txtpaidamnt").value;
	//var balamnt 	= document.getElementById("txtbalamnt").value;
	var balamnt 	= (parseFloat(availamnt) - parseFloat(paidamnt));

	document.getElementById("txtbalamnt").value=(balamnt).toFixed(2);
	
}
/////////////////////////////////////////////////////////////////////////////////////////////////
	// increase the default animation speed to exaggerate the effect
	$.fx.speeds._default = 1500;
	$(function() {
		$( "#payment_details" ).dialog({
			autoOpen: false,
			show: "blind",
			position:['right',0],
			width:430,
			hide: "explode"
		});

		$( "#show_pymnt_details" ).click(function() {
											
		var pid = document.getElementById('pid').value;
		
		$.ajax({
		type: "POST",
		url: "ajax/ajaxloadpymntdetails.php",
		data: {
		//branch  : branch,
		pid	: pid
		},
		success: function(data) {
		$("#payment_details").html(data);
		
		},
		error: function(data) {
		alert('loading.......Please wait.....');
		}
		});
											
											
											
											
											
		$( "#payment_details" ).dialog( "open" );
			return false;
		});
		

	});

////////////////////////////////////////////////////////////////////////////////////////////////////
</script>

<style>
.ui-menu .ui-menu-item {
	font-size:11px;
}
.ui-widget {font-size: 100%;}
.ui-widget {font-family: "Trebuchet MS", "Helvetica", "Arial",  "Verdana", "sans-serif";}
</style>
    <div id="payment_details" title="GRAND DIARY FARM">
    </div>

<div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="MilkPayment">MILK PAYMENT</div>
<form action="<?=$base_url?>/frm_process/insert_milkpayment.php" method="post" class="milkpayment_form" name="milkpayment_form" id="milkpayment_form">
<table class="milkpayment_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">
  <tr class="row2">
    <td><label>CUSTOMER NAME</label></td>
    <td>:</td>
    <td><input type="text" name="Name" autocomplete="off" id="Name" class="validate[required]" onchange="showPymntNameajax()" onblur="showPymntNameajax()" onUnfocus="showPymntNameajax()" style="width:150px"/></td>
    <td><label>CUSTOMER NUMBER</label></td>
    <td>:</td>
    <td><input type="text" name="buyer_num" autocomplete="off" id="buyer_num" class="validate[required]"  onchange="showPymntNumajax()" onblur="showPymntNumajax()" onUnfocus="showPymntNumajax()" style="width:150px;"/></td>
  </tr>
  
  <tr class="row2">
    <td><label>PHONE</label></td>
    <td>:</td>
    <td><input type="text" name="txtph" readonly="readonly" autocomplete="off" id="txtph" style="width:150px;"/></td>
    <td style="vertical-align:middle"><label>JOINING DATE</label></td>
    <td>:</td>
    <td><input type="text" name="doj" readonly="readonly" autocomplete="off" id="doj" style="width:150px;"/></td>
  </tr>
  <tr class="row2">
    <td style="vertical-align:middle"><label>ADDRESS</label></td>
    <td>:</td>
    <td><textarea name="txtAddr" id="txtAddr" readonly="readonly" style="width:150px; text-align:left" rows="2"></textarea></td>
    
    <td></td>
    <td></td>
    <td></td>
    
  </tr>
  <input type="hidden" name="pid" id="pid"/>

</table>
<div align="center" style="width:650px; margin-top:20px">
	<div style="width:500px; float:left">
            <table class="milkpayment_table" align="" width="500" border="0" cellpadding="0" cellspacing="0">
              <tr class="row2">
                <td><label>PAY MONTH</label></td>
                <td width="50">:</td>
				<?php
				$last_month_time = mktime(0, 0, 0, date("m")-1, date("d"),   date("Y"));
				$last_month = date('M Y', $last_month_time);  ?>
                <td><input type="text" name="txtpaymnth" autocomplete="off" id="txtpaymnth" style="width:150px" value="<?=$last_month?>"/></td>
              </tr>
              <tr class="row2">
                <td><label>PAYMENT DATE</label></td>
                <td width="50">:</td>
                <td><input type="text" name="txtpymntdate" autocomplete="off" id="txtpymntdate" style="width:150px" value="<?=date('d - M - Y')?>"/></td>
              </tr>
              <tr class="row2">
                <td><label>PREVIOUS BALANCE</label></td>
                <td width="50">:</td>
                <td><input type="text" name="txtprevamnt" autocomplete="off" id="txtprevamnt" readonly="readonly" style="width:150px" value="0"/></td>
              </tr>
              <tr class="row2">
                <td><label>MONTHLY AMOUNT</label></td>
                <td width="50">:</td>
                <td><input type="text" name="txtmnthlyamnt" autocomplete="off" id="txtmnthlyamnt" readonly="readonly" style="width:150px" value="0"/></td>
              </tr>
            
              <tr class="row2">
                <td><label>AVAILABLE AMOUNT</label></td>
                <td width="50">:</td>
                <td><input type="text" name="txtavailamnt" autocomplete="off" id="txtavailamnt" readonly="readonly" style="width:150px" value="0"/></td>
              </tr>
              <tr class="row2">
                <td><label>PAID AMOUNT</label></td>
                <td width="50">:</td>
                <td><input type="text" name="txtpaidamnt" class="validate[required,custom[onlyNumber]] text-input" autocomplete="off" id="txtpaidamnt" onkeyup="calculatePymnt()" onchange="calculatePymnt()" style="width:150px" value="0"/></td>
              </tr>
                <tr class="row2">
                <td><label>BALANCE</label></td>
                <td width="50">:</td>
                <td><input type="text" name="txtbalamnt" autocomplete="off" id="txtbalamnt" onkeyup="calculatePymnt()" onchange="calculatePymnt()" style="width:150px" value="0"/></td>
              </tr>
              
            </table>
		</div>
        <div style="width:150px; float:right">
        <table class="milkpayment_table" align="" width="150" border="0" cellpadding="0" cellspacing="0">
				<tr><td><input type="image" style="border:none" id="show_pymnt_details" src="images/lasttransaction.png" onmouseover="src='images/lasttransaction_over.png'" onmouseout="src='images/lasttransaction.png'">
                
                <!--<input type="button" style="height:170px; width:150px" id="show_pymnt_details" value="Click here to show last 10 transactions" />--></td></tr>
			</table>
        </div>            
</div>
<div align="center" style="width:650px; float:left; margin-left:300px; margin-top:20px">

<table class="milkpayment_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="COLLECT" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</div>
</form>
</div>

<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

<?php
}
else{
		$msg = "User Name / Password is not currect . Please type right user name / password and try again...";
		$_SESSION['gd_msg'] = $msg;
		header("Location:../index.php");
}?>

