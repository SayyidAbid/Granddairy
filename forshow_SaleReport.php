<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$sql 		= "SELECT name FROM gd_buyer WHERE status = '1'";
	$result 	= mysql_query($sql);
	$query 		= "SELECT buyer_num FROM gd_buyer WHERE status = '1'";
	$res 		= mysql_query($query);
	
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
	 document.getElementById("txtnum").value = arr[0];
	 document.getElementById("purch_id").value = arr[1];
	 document.getElementById("txtph").value = arr[3];
	 document.getElementById("txtAddr").value = arr[2];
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
	 document.getElementById("txtph").value = arr[3];
	 document.getElementById("txtAddr").value = arr[2];
	 }	 
});
}

$(document).ready(function() {			
	$("#salereport_form").validationEngine()
});

///////////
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


</script>
<div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="forshow_SaleReport">ENTER CUSTOMER DETAILS AND MONTH</div>
<form action="show_SaleReport&#show_SaleReport" method="post" class="salereport_form" name="salereport_form" id="salereport_form" enctype="multipart/form-data">
<table class="salereport_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">
  <input type="hidden" name="purch_id" id="purch_id"/>

  <tr class="row2">
    <td><label>CUSTOMER NAME</label></td>
    <td>:</td>
    <td><input type="text" name="txtName" autocomplete="off" id="txtName" class="validate[required]" onchange="showUserName(this.value)" onblur="showUserName(this.value)" onUnfocus="showUserName(this.value)" style="width:150px"/></td>
    <td><label>CUSTOMER NUMBER</label></td>
    <td>:</td>
    <td><input type="text" name="txtnum" autocomplete="off" id="txtnum" class="validate[required]"  onchange="showUserNum(this.value)" onblur="showUserNum(this.value)" onUnfocus="showUserNum(this.value)" style="width:150px;"/></td>
  </tr>
    <tr class="row2">
    <td><label>PHONE</label></td>
    <td>:</td>
    <td><input type="text" name="txtph" readonly="readonly" autocomplete="off" id="txtph" style="width:150px;"/></td>
    <td style="vertical-align:middle"><label>ADDRESS</label></td>
    <td>:</td>
    <td><textarea name="txtAddr" id="txtAddr" readonly="readonly" style="width:150px; text-align:left" rows="2"></textarea></td>
    
  </tr>

              <tr class="row2">
                <td><label>PAY MONTH</label></td>
                <td width="50">:</td>
				<?php
				$last_month_time = mktime(0, 0, 0, date("m")-1, date("d"),   date("Y"));
				$last_month = date('M Y', $last_month_time);  ?>
                <td><input type="text" name="txtpaymnth" autocomplete="off" id="txtpaymnth" style="width:100px" class="validate[required]" value="<?=$last_month?>"/></td>
                <td colspan="3"></td>
              </tr>
</table>
<table class="milksale_table" align="right" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SHOW SALE REPORT"/><!--<input type="submit" class="sbmt_btn" name="reg_sbmt" value="SAVE" onclick="return check_validat();"/>-->&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
</td>
  </tr>
</table>
</form>
<br><br><br><br><input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

</div>
<?php
}?>