<div class="footer_mid">
<div class="footer_top">
<div class="content_box1">
        <h3>Milk Sale</h3>
        <div class="social_links">
        <ul>
        <li><a href="MilkSale&#MilkSale">Milk Sale</a></li>
         <li><a href="NewBuyer&#NewBuyer">Add New Buyer</a></li>
        <li><a href="MilkPrice&#MilkPrice">Set Milk Price</a></li>
        </ul>
        </div>
      </div>
        <div class="content_box1">
        <h3>Milk Production</h3>
        <div class="social_links">
        <ul>
        <li><a href="MilkProduction&#MilkProduction">Milk Production</a></li>
        </ul>
        </div>
      </div>
        <div class="content_box1">
        <h3><a href="Purchase&#Purchase">Miscellaneous Purchase</a></h3>
        <div class="social_links">
        <ul>
        <li><a href="Purchase&#Purchase">Miscellaneous Purchase</a></li>
        </ul>
        </div>
        </div><div class="content_box1">
        <h3>System</h3>
        <div class="social_links">
        <ul>
        <li><a href="<?=$base_url?>/frm_process/backup.php" onclick="return confirm_backup();">Complete Backup</a></li>
        <li><a href="<?=$base_url?>/frm_process/backup_sql.php" onclick="return confirm_sqlbackup();">DataBase Backup</a></li>
        <li><a href="<?=$base_url?>/frm_process/logout.php" onclick="return confirm_logout();">LogOut</a></li>
        </ul>
        </div>
        </div>
<div class="footer_right">
</div>
</div>

<div class="footer_left">
All Contents &copy; <?=date('Y')?> <a href="#">Grand Diary Farm</a> All rights Reserved.<br><br>
Powered by <a href="#">Technocuz Software Solutions (P) Ltd.</a><br>
<!--http://www.technocuz.com/-->
</div>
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
<script language="javascript">
function confirm_backup()
{
	if(confirm("Are you sure to full backup?"))
	{ return true;}
  	else
	{ return false;}
}

function confirm_sqlbackup()
{
	if(confirm("Are you sure to database backup?"))
	{ return true;}
  	else
	{ return false;}
}

function confirm_logout()
{
	if(confirm("Are you sure to signing out?"))
	{ return true;}
  	else
	{ return false;}
}
</script>
