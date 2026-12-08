<?php
error_reporting(0);
require_once("includes/sessions.php");
require_once("includes/config.php");
if(isset($_SESSION['gd_admin']))
{?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Grand Diary Farm</title>
<link href="<?=$base_url?>/css/style.css" rel="stylesheet" type="text/css" />

<link href="<?=$base_url?>/images/cow-head.ico" rel="shortcut icon" type="image/x-icon"/>
<script src="<?=$base_url?>/js/jquery-1.7.2.js"></script>


<script type="text/javascript" src="<?=$base_url?>/js/cufon-yui2.js"></script>
<script type="text/javascript" src="<?=$base_url?>/js/Myriad_Pro_400.font.js" ></script>
<script type="text/javascript" src="<?=$base_url?>/js/Myriad_Pro_700.font.js" ></script>
<script type="text/javascript" src="<?=$base_url?>/js/cufon-replace.js"></script>


	<link rel="stylesheet" href="<?=$base_url?>/themes/sunny/jquery.ui.all.css">
	<script src="<?=$base_url?>/js/ui/jquery.ui.core.js"></script>
	<script src="<?=$base_url?>/js/ui/jquery.ui.widget.js"></script>
	<script src="<?=$base_url?>/js/ui/jquery.ui.datepicker.js"></script>
	<script src="<?=$base_url?>/js/ui/jquery.ui.autocomplete.js"></script>
	<script src="<?=$base_url?>/js/ui/jquery.ui.position.js"></script>
	<link rel="stylesheet" href="<?=$base_url?>/css/ui_jquery.css">
    
    
    
    
	<script src="<?=$base_url?>/js/ui/jquery.ui.mouse.js"></script>
	<script src="<?=$base_url?>/js/ui/jquery.ui.draggable.js"></script>
	<script src="<?=$base_url?>/js/ui/jquery.ui.position.js"></script>
	<script src="<?=$base_url?>/js/ui/jquery.ui.resizable.js"></script>
	<script src="<?=$base_url?>/js/ui/jquery.ui.dialog.js"></script>
	<script src="<?=$base_url?>/js/ui/jquery.effects.core.js"></script>
	<script src="<?=$base_url?>/js/ui/jquery.effects.blind.js"></script>
	<script src="<?=$base_url?>/js/ui/jquery.effects.explode.js"></script>


    
    

    <!-- Validation begins -->
    <script src="<?=$base_url?>/js/jquery.validationEngine-en.js"></script>
    <script src="<?=$base_url?>/js/jquery.validationEngine.js"></script>
	<link href="<?=$base_url?>/css/validationEngine.jquery.css" rel="stylesheet" type="text/css" />
    <!-- Validation ends -->
    
    <!-- JQuery Alert begins -->
    <script src="<?=$base_url?>/js/jquery.alerts.js"></script>
	<link href="<?=$base_url?>/css/jquery.alerts.css" rel="stylesheet" type="text/css" />
    <!-- JQuery Alert ends -->
    
    <!-- Pagination begins -->
	<link href="<?=$base_url?>/css/pagination.css" rel="stylesheet" type="text/css" />
    <link href="<?=$base_url?>/css/B_blue.css" rel="stylesheet" type="text/css" />
    <!-- Pagination ends -->
    
    <!-- Rupee begins -->
    <script src="<?=$base_url?>/js/rupee.js"></script>
    <!-- Rupee ends -->
    
    <!-- History back starts -->
    <script src="<?=$base_url?>/js/go_back.js"></script>
    <!-- History back ends -->
    
    <!-- Popup box begins -->
  	<link rel='stylesheet' href='<?=$base_url?>/css/popbox.css' type='text/css' media='screen' charset='utf-8'>
  	<script type='text/javascript' charset='utf-8' src='<?=$base_url?>/js/popbox.js'></script>
    <!-- Popup box ends -->
    
    


</head>
<body>
<!-- Page Wrapper Start -->
<div class="Page_wrapper">
<!-- Top Area Start -->
<div class="top_area">
	<?php
		include("gd_menu.php");
	?>
<!-- Top Area End -->
</div>
<!-- Header Area Start -->
<div class="header_area">
	<?php
		include("gd_header.php");
	?>
<!-- Header Area End -->
</div>
<!-- Body Area Start -->
<div class="body_area">

	<?php	
    if(isset($_REQUEST['gd_act'])){
		$gd_act = $_REQUEST['gd_act'];
		include("gd_process.php");
    }
    else
    {
    	include("Alerts.php");
  	}
    ?>
<!-- Body Area End -->
</div>




<!-- Page Wrapper End -->
</div>
<!-- Footer Start -->
<div class="footer">
	<?php
		include("gd_footer.php");
	?>
<!-- Footer end -->
</div>
</body>
</html>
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
<?php }?>