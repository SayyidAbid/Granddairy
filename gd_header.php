<div class="header_img">
<div class="header_icon"><img src="<?=$base_url?>/images/header_icon.png" alt="icon" width="142" height="153" border="0" /></div>
<a href="MilkPrice&#MilkPrice">
<div class="header_price">	
<?php
$sqlrate = "SELECT * FROM gd_milkrate";
$resultrate = mysql_query($sqlrate);
$rowrate = mysql_fetch_array($resultrate);
?>

Milk Price : <span class="WebRupee">Rs. </span><?=number_format(($rowrate['milkrate']),2)?></div></a>

<div class="banner_area">
<div class="banner_text">
<div class="banner_text1">
<h1><a href="FoodList&#FoodList">Food List</a></h1>
<!--   Fusce feugiat malesuease 
dionegra loremssuabersa edipasislit 
    aurerme nadum sereasead ma.
--><br />
<!--<div class="banner_btn">
<span class="btn_txt"><a href="#">more...</a></span>
</div>
--></div>
<div class="banner_text2">
<h1><a href="MilkProduction&#MilkProduction">Milk Production</a></h1>
<!--   Fusce feugiat malesuease 
dionegra loremssuabersa edipasislit 
    aurerme nadum sereasead ma.
--><br />
<!--<div class="banner_btn">
<span class="btn_txt"><a href="#">more...</a></span>
</div>
--></div>
<div class="banner_text3">
<h1><a href="MilkSale&#MilkSale">Milk Sale</a></h1>
<!--   Fusce feugiat malesuease 
dionegra loremssuabersa edipasislit 
    aurerme nadum sereasead ma.
--><br />
<!--<div class="banner_btn">
<span class="btn_txt"><a href="#">more...</a></span>
</div>
--></div>
</div>
</div>
</div>
