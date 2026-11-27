<?php 
include_once "dbconfig.php";
$login_msg=page_level("authorised","faculty");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<!--
Design by TEMPLATED
http://templated.co
Released for free under the Creative Commons Attribution License

Name       : WildFlowers 
Description: A two-column, fixed-width design with dark color scheme.
Version    : 1.0
Released   : 20120902

-->
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<?php include "head.php"; ?>
</head>
<body>
<?php include "top.php"; ?>
				<h2 class="title"><a href="#">Faculty Dashboard </a></h2>
				<p class="meta"><span class="date"><?php echo date('F d, Y'); ?></span><span class="posted">Posted by <a href="#">Ajay</a></span></p>
				<div style="clear: both;">&nbsp;</div>
				<div class="entry">
					<p> Page Details</p>
				</div>
<?php include "bottom.php"; ?>
</body>
</html>
