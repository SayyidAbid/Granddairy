<?php
error_reporting(0);
require_once("includes/sessions.php");
require_once("includes/config.php");
if(!isset($_SESSION['gd_admin'])){?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title>GRAND DIARY FARM</title>
<link href="<?=$base_url?>/images/cow-head.ico" rel="shortcut icon" type="image/x-icon"/>
<script src="<?=$base_url?>/js/jquery.js"></script>
<script src="<?=$base_url?>/js/jquery-1.7.2.js"></script>
<link rel="stylesheet" href="<?=$base_url?>/css/screen.css" type="text/css" media="screen" title="default" />

<!--JQuery Alerts Starts-->        
<link rel="stylesheet" href="<?=$base_url?>/css/jquery.alerts.css" type="text/css" media="screen" title="no title" charset="utf-8" /><script src="<?=$base_url?>/js/jquery.alerts.js" type="text/javascript"></script>
<!--JQuery Alerts Ends-->
</head>

<script type="text/javascript">
function check_valid(){
		var uname 	= document.getElementById('uname').value;
		var pwd 	= document.getElementById('pwd').value;
		if(uname == '' || uname == null){
			//jAlert('Please Enter user name');
			document.getElementById('usernam').style.display="block";
			document.getElementById('pdw').style.display="none";
			return false;
		}
		else if(pwd == '' || pwd == null){
			//jAlert('Please enter Password');
			document.getElementById('pdw').style.display="block";
			document.getElementById('usernam').style.display="none";
			return false;
		}
		else{
			return true;
		}
}

function focuslogin(){
	document.getElementById('uname').focus();
}
	</script>
<body id="login-bg" onload="focuslogin()"> 
<!-- Start: login-holder -->
<div id="login-holder">
	<!-- start logo -->
	<div id="logo-login">
		<a href="index.html"><img src="<?=$base_url?>/images/logo.jpg" width="156" height="40" alt="" /></a>
	</div>
	<!-- end logo -->
	<div class="clear"></div>
	<!--  start loginbox ................................................................................. -->
	<div id="loginbox">
     <p id="usernam" style="padding-left:50px; display:none; color:#F00;" class="forgot-pwd"><blink><?php echo "Please enter user name"; ?></blink></p>
      <p id="pdw" style="padding-left:50px; display:none;color:#F00;" class="forgot-pwd"><blink><?php echo 'Please enter Password'; ?></blink></p>
	 <?php	 
        if(isset($_SESSION['gd_msg'])){?>
        <p style="padding-left:40px;color:#F00;" class="forgot-pwd"><blink><?=$_SESSION['gd_msg']?></blink></p>
        <?php }		
		unset($_SESSION['gd_msg']); 
		?>
	<!--  start login-inner -->
	<div id="login-inner">
    <form action="frm_process/login_check.php" name="login_frm" id="login_frm" onsubmit="return check_valid();" enctype="multipart/form-data">
   
		<table border="0" cellpadding="0" cellspacing="0">
		<tr>
			<th>Username</th>
			<td><input type="text" autocomplete="off" name="uname" id="uname" class="login-inp"/></td>
		</tr>
		<tr>
			<th>Password</th>
			<td><input type="password"  autocomplete="off"name="pwd" id="pwd" class="login-inp"/></td>
		</tr>
		<tr>
			<th></th>
			<td valign="top"></td>
		</tr>
		<tr>
			<th></th>
			<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="submit" class="submit-login" id="sbmt" name="sbmt" /></td>
		</tr>
		</table>
	</form>        
	</div>
 	<!--  end login-inner -->
	<div class="clear"></div>
	
 </div>
<!--onclick="document.location.href='index.html'"-->
</div>
</body>
</html>
<?php
}
else
{
	header("location:Reports");
}?>