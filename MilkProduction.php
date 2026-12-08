<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$sql = "SELECT cowid , cow_num FROM gd_cowreg";
	$result = mysql_query($sql);
	
	?>
<script type="text/javascript">

var availableNum = [<?php while ($ro = mysql_fetch_assoc($result)){?>"<?=$ro['cow_num']?>",<?php }?>];

$(function() {	
    $( "#txtcownum" ).live("focus",function(){
		$("#txtcownum").autocomplete({
        source: availableNum		
									 });
											});
		   });



		$(document).ready(function() {			
			$("#milkproduction_form").validationEngine()
		});
		

		
	$(function() {
		$( "#txtdop" ).datepicker({
			changeMonth: true,
			changeYear: true,
			//yearRange: '-10'

		});
	});
	


	// increase the default animation speed to exaggerate the effect
	$.fx.speeds._default = 1500;
	$(function() {
		$( "#cow_details" ).dialog({
			autoOpen: false,
			show: "blind",
			position:['right',0],
			hide: "explode"
		});

		$( "#show_pdction_details" ).click(function() {
											
		var cow_num = document.getElementById('txtcownum').value;
		
		$.ajax({
		type: "POST",
		url: "ajax/ajaxloadmilkdetails.php",
		data: {
		//branch  : branch,
		cow_num	: cow_num
		},
		success: function(data) {
		$("#cow_details").html(data);
		
		},
		error: function(data) {
		alert('loading.......Please wait.....');
		}
		});
											
											
											
											
											
		$( "#cow_details" ).dialog( "open" );
			return false;
		});
		

	});
		

function showUserNum(str){
$.ajax({
	   type: "GET",
	   url: "ajax/showcownumajax.php",
	   	   data: "q="+str,
   success: function(msg){
   // document.getElementById("unitidu").innerHTML=msg;
	 var arr=msg.split('~',2);
	 document.getElementById("cow_id").value = arr[0];
	 }	 
});
}

function CheckCownum(){
	var txtCowNum = document.getElementById('txtcownum').value;
$.ajax({
	   type: "GET",
	   url: "ajax/CheckCownum.php",
		   data: "txtCowNum="+txtCowNum,
		success: function(msg){
			
		var arr=msg.split('~',2);
		//if(arr[0]==1){
			
			//jAlert('This Cow Number is Exists. Please continue........');
			//document.getElementById("cow_id").value = arr[1];
			//document.getElementById("txtCowNum").focus();

		//}
		if(arr[0]==2){
			jAlert('This Cow Number is not available. Please enter available cow number and continue...');
			document.getElementById("txtcownum").value = "";
		}
		if(arr[0]==0){
			jAlert('This Cow Number is not valid. Please enter available cow number and continue...');
			document.getElementById("txtcownum").value = "";
//			document.getElementById("txtCowNum").focus();
		}
	 }	 
});
}

</script>
    <div id="cow_details" title="GRAND DIARY FARM"></div>

<style>
.ui-menu .ui-menu-item {
	font-size:11px;
}
.row2{
	width:30px;
}
.ui-widget {font-size: 100%;}
.ui-widget {font-family: "Trebuchet MS", "Helvetica", "Arial",  "Verdana", "sans-serif";}
</style>

<div align="center">
	<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="MilkProduction">MILK PRODUCTION</div>

		<div align="center" style="width:650px; margin-top:20px">
			<div style="width:500px; float:left">

		      <form action="<?=$base_url?>/frm_process/insert_milkproduction.php" method="post" class="milkproduction_form" name="milkproduction_form"  id="milkproduction_form" enctype="multipart/form-data">
	      		<table class="milkproduction_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">
      
                    <tr class="row2">
                      <td><label>COW NUMBER</label></td>
                      <td>:</td>
                      <td><input type="text" name="txtcownum" id="txtcownum" class="validate[required]" onselect="showUserNum(this.value); CheckCownum();"  onchange="showUserNum(this.value); CheckCownum();" onblur="showUserNum(this.value); CheckCownum();" autofocus="autofocus" onUnfocus="showUserNum(this.value); CheckCownum();" style="width:150px;"/></td>
                    </tr>
                    
                    <input type="hidden" name="cow_id" id="cow_id"/>
                  
                    <tr class="row2">
                      <td><label>DATE OF PRODUCTION</label></td>
                      <td width="50">:</td>
                      <td><input type="text" name="txtdop" autocomplete="off" id="txtdop" value="<?=date('d - M - Y')?>" style="width:150px;"/></td>
                    </tr>
                    <tr class="row2">
                      	<td><label>PRODUCTION TIME</label></td>
                      <td width="50">
                      </td>
                      <td>
                       		<table><tr><td colspan="2"><?php echo str_repeat('&nbsp;' , 10);?>A M</td><td colspan="2"><?php echo str_repeat('&nbsp;' , 30);?>P M</td></tr></table>
                      </td>
                    </tr>
                    <tr class="row2">
                      <td><label>QUANTITY</label></td>
                      <td width="50">:</td>
                      <td>
                          <table><tr><td><input type="text" name="txtqtylitam" autocomplete="off" id="txtqtylitam" style="width:50px" value="0" onfocus="if(this.value=='0')this.value=''" onblur="if(this.value=='')this.value='0'" /></td><td>Litre</td><td><input type="text" name="txtqtylitpm" autocomplete="off" id="txtqtylitpm" style="width:50px" value="0" onfocus="if(this.value=='0')this.value=''" onblur="if(this.value=='')this.value='0'" /></td><td>Litre</td></tr></table>
                      </td>
                    </tr>
                    <tr class="row2">
                      <td></td>
                      <td></td>
                      <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value="SAVE" onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>-->
                  </td>
                    </tr>
              </table>
              </form>
	 </div>
     <div style="width:150px; float:right">
        <table class="milkpayment_table" align="" width="150" border="0" cellpadding="0" cellspacing="0">
				<tr><td><input type="image" style="border:none" id="show_pdction_details" src="images/milkpdction.png" onmouseover="src='images/milkpdction_over.png'" onmouseout="src='images/milkpdction.png'">
                
                <!--<input type="button" style="height:170px; width:150px" id="show_pymnt_details" value="Click here to show last 10 transactions" />--></td></tr>
			</table>
      </div>            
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

