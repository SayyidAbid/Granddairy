<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{
	$query = "SELECT DISTINCT dr_name FROM gd_doctorvisit";
	$res = mysql_query($query);

	$sql = "SELECT cow_num FROM gd_cowreg";
	$result = mysql_query($sql);
	
	?>
<script type="text/javascript">
var availableNum = [<?php while ($ro = mysql_fetch_assoc($result)){?>"<?=$ro['cow_num']?>",<?php }?>];

$(function() {	
    $( ".txtcownum" ).live("focus",function(){
		$(".txtcownum").autocomplete({
        source: availableNum		
									 });
											});
		   });


var availableNames = [<?php while ($row = mysql_fetch_assoc($res)){?>"<?=$row['dr_name']?>",<?php }?>];

$(function() {	
    $( "#txtName" ).live("focus",function(){
		$("#txtName").autocomplete({
        source: availableNames
    });});
});
	$(document).ready(function() {			
		$("#doctorvisit_form").validationEngine()
	});

$(function() {
	$( "#txtvd" ).datepicker({
		changeMonth: true,
		changeYear: true,
		//yearRange: '-10'

	});
});
</script>
<div align="center">
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="DoctorsVisit">DOCTOR'S VISIT</div>
<form action="<?=$base_url?>/frm_process/insert_doctorvisit.php" method="post" class="doctorvisit_form" name="doctorvisit_form"  id="doctorvisit_form" enctype="multipart/form-data">
<table class="doctorvisit_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">

  <tr class="row2">
    <td><label>DOCTOR's NAME</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtName" autocomplete="off" id="txtName" style="width:150px" class="validate[required]" value=""/></td>
  </tr>
  
  <tr class="row2">
    <td><label>VISIT DATE</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtvd" autocomplete="off" id="txtvd" style="width:150px" class="validate[required] text-input" value="<?=date('d - M - Y')?>"/></td>
  </tr>
  <tr class="row2">
    <td><label>FEES</label></td>
    <td width="50">:</td>
    <td><input type="text" name="txtfee" autocomplete="off" id="txtfee" value="" style="width:150px" class="validate[required,custom[onlyNumber],length[0,10]] text-input"/></td>
  </tr>
  <tr class="row2">
    <td><label>HOW MANY COWS ARE TREATED</label></td>
    <td width="50">:</td>
    <td><input type="text" name="cownos" autocomplete="off" id="cownos" onkeyup="showCownos(this.value)" style="width:150px" value="" class="validate[required,custom[onlyNumber],length[0,10]] text-input"/></td>
  </tr>
 <!--
  <tr class="row2" style="line-height:50px">
    <td style="vertical-align:middle">
    	<table>
        
          <tr class="row2">
    		<td><label>Cow Number</label></td>
    		<td width="10">:</td>
    		<td><input type="text" name="txtcownum[]" class="txtcownum" style="width:100px; text-align:left"/></td>
  		  </tr>
		</table>    
    </td>
    <td style="vertical-align:middle">:</td>
    <td style="vertical-align:middle">
    	<table>
        
          <tr class="row2">
    		<td style="vertical-align:middle"><label>Purpose</label></td>
    		<td width="10"  style="vertical-align:middle">:</td>
    		<td style="vertical-align:middle"><textarea name="txtpurpose[]" style="width:180px; text-align:left" autocomplete="off" rows="2"></textarea></td>
  		  </tr>
		</table>    
    
    
    </td>
  </tr>-->
  </table>
   <!--///////////////////////////////////////////////////////////-->
<table id="cownumbers" class="doctorvisit_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">
     
   
	</table>
    
    
    
           <script>
//    function generateRow() {
		
	//var txt = "<tbody><tr class='row2' style='line-height:50px'><td style='vertical-align:middle'><table><tr class='row2'><td><label>Cow Number</label></td><td width='10'>:</td><td><input type='text' name='txtcownum[]' class='txtcownum' style='width:100px;text-align:left'/></td></tr></table></td><td style='vertical-align:middle;width:50px'>:</td><td style='vertical-align:middle'><table><tr class='row2'><td width='50' style='vertical-align:middle'><label>Purpose</label></td><td width='10' style='vertical-align:middle'>:</td><td style='vertical-align:middle'><textarea name='txtpurpose[]' style='width:180px;text-align:left' autocomplete='off' rows='2'></textarea></td></tr></table></td></tr></tbody>";
	//var newtext = document.createTextNode(txt);
	//var t = newtext.toHtmlObject;
	
	//document.getElementById('div').appendChild(newtext);
//$('#div').html($('#div').text().toHtmlObject);
		
  //  var d=document.getElementById("div");

//	d.innerHTML+="<tbody><tr class='row2' style='line-height:50px'><td style='vertical-align:middle'><table><tr class='row2'><td><label>Cow Number</label></td><td width='10'>:</td><td><input type='text' name='txtcownum[]' class='txtcownum' style='width:100px;text-align:left'/></td></tr></table></td><td style='vertical-align:middle;width:50px'>:</td><td style='vertical-align:middle'><table><tr class='row2'><td width='50' style='vertical-align:middle'><label>Purpose</label></td><td width='10' style='vertical-align:middle'>:</td><td style='vertical-align:middle'><textarea name='txtpurpose[]' style='width:180px;text-align:left' autocomplete='off' rows='2'></textarea></td></tr></table></td></tr></tbody>";

	//$('#div').appendChild("<tr class='row2' style='line-height:110px'><td style='vertical-align:middle'><table><tr class='row2'><td><label>Cow Number</label></td><td width='10'>:</td><td><input type='text' name='txtcownum[]' class='txtcownum' style='width:100px;text-align:left'/></td></tr></table></td><td style='vertical-align:middle;width:50px'>:</td><td style='vertical-align:middle'><table><tr class='row2'><td width='50' style='vertical-align:middle'><label>Purpose</label></td><td width='10' style='vertical-align:middle'>:</td><td style='vertical-align:middle'><textarea name='txtpurpose[]' style='width:180px;text-align:left' autocomplete='off' rows='2'></textarea></td></tr></table></td></tr>)";
  //  }
    </script>


    
    <table class="doctorvisit_table" align="center" width="650" border="0" cellpadding="0" cellspacing="0">
  	<tr class="row2">
    <td width="200px"></td>
    <td></td>
    <td><input type="submit" class="sbmt_btn" name="reg_sbmt" value=" SAVE " onclick="return check_validat();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" class="sbmt_btn" name="reg_rst" id="reg_rst"><!--<input type="image"	name="submit" src="images/submit.png" onclick="return check_validat();" onmouseover="images/submit.png'" onmouseout="images/submitover.png'"/>--><!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" value="Add" onClick="generateRow()" class="sbmt_btn"/>
--></td>
  </tr>
</table>
</form>
<input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">

</div>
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

<script type="text/javascript">
function showCownos(str)
{
if (str=="")
  {
  document.getElementById("cownumbers").innerHTML="";
  return;
  }
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("cownumbers").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","ajax/ajaxcownumbers.php?q="+str,true);
xmlhttp.send();
}
</script>
