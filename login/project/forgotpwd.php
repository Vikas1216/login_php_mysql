<?php 
include_once  "dbconfig.php";
$login_msg=page_level('anonymousonly');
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
				<h2 class="title"><a href="#">Forgot Password </a></h2>
				<p class="meta"><span class="date"><?php echo date('F d, Y'); ?></span><span class="posted">Existing user can recover <a href="#">password here</a></span></p>
				<div style="clear: both;">&nbsp;</div>
				<div class="entry">
				<form method='post'>
<table border='0' align='center' cellspacing='0' cellpadding='5' width='400'>
<tr>
<td>Enter Username</td>
<td><input type='text' name='username' id='username' /></td>
</tr>
 
<tr>
<td>Select Hint Question</td>
<td><select name='hintq' id='hintq'>
<option value='0'>Select One</option>
<option value='1'>What is your favourite food?</option>
<option value='2'>What is name of your first pet?</option>
<option value='3'>Which is your favourite place?</option>
<option value='4'>Which is your favourite book?</option>
<option value='5'>What is your favourite thing?</option>
</select>
</td>
</tr>
<tr bgcolor='#eeeeee'>
<td>Enter Hint Answer</td>
<td><input type='text' name='hinta' id='hinta' /></td>
</tr>



<tr>
<td colspan='2' align='center'>
<input type='submit' name='save' id='save' value='Recover Password' />

</td>
</tr>
</table>
</form>
<?php 
if(isset($_REQUEST['save']))
{
	$username=$_REQUEST['username'];
	$hintq=$_REQUEST['hintq'];
	$hinta=$_REQUEST['hinta'];
	 
	$sql="select pwd from siteuser where username='$username' and hintq='$hintq' and hinta='$hinta'";
	$pwd=my_one($sql);
if($pwd==false || strlen($pwd)==0)
		echo "<br />Invalid Security credentials";
	else
		echo "<br />Your password is $pwd";
}

 
?>
				</div>
<?php include "bottom.php"; ?>
</body>
</html>
