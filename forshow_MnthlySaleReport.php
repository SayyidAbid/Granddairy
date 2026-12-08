<?php
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{?>    
<script type="text/javascript">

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
<div align="center" style="width:100%; height:50px;font-size:18px;color:#008cc4;" id="forshow_MnthlySaleReport">SELECT A MONTH FOR SALE REPORT OF ALL CUSTOMERS</div>
<form action="show_MnthlySaleReport&#show_MnthlySaleReport" method="post" class="salereport_form" name="salereport_form" id="salereport_form" enctype="multipart/form-data">
<table class="salereport_table" align="" width="650" border="0" cellpadding="0" cellspacing="0">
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
<br><br><br><br><input type="image" src="images/go-back-icon.png" onmouseover="src='images/go-back-icon.png'" onmouseout="src='images/go-back-icon.png'"onclick="goBack()" align="right" alt="Go back" title="Go back">
</div>
<?php
}?>