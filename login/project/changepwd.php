<?php 
include_once "dbconfig.php";
$login_msg=page_level('authentic');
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
				<h2 class="title"><a href="#">Change Password </a></h2>
				<p class="meta"><span class="date"><?php echo date('F d, Y'); ?></span><span class="posted">Change your password from time to time to make  <a href="#">your account more secure</a></span></p>
				<div style="clear: both;">&nbsp;</div>
				<div class="entry">
				<form method='post'>
<table border='0' align='center' cellspacing='0' cellpadding='5' width='400'>
<tr>
<td>Enter Username</td>
<td><input type='text' name='username' id='username' /></td>
</tr>
<tr bgcolor='#eeeeee'>
<td>Enter Current Password</td>
<td><input type='password' name='cpwd' id='cpwd' /></td>
</tr>
<tr bgcolor='#eeeeee'>
<td>Enter New Password</td>
<td><input type='password' name='npwd' id='npwd' /></td>
</tr>

<tr bgcolor='#eeeeee'>
<td>Confirm New Password</td>
<td><input type='password' name='cnpwd' id='cnpwd' /></td>
</tr>




<tr>
<td colspan='2' align='center'>
<input type='submit' name='save' id='save' value='Change Password' />

</td>
</tr>
</table>
</form>
<?php 

if(isset($_REQUEST['save']))
{
	$username=$_REQUEST['username'];
	$cpwd=$_REQUEST['cpwd'];
	$npwd=$_REQUEST['npwd'];
	$cnpwd=$_REQUEST['cnpwd'];
	if($npwd==$cnpwd)
	{
	
	$sql="update siteuser set pwd='$npwd' where username='$username' and pwd='$cpwd'";
	$n=my_iud($sql);
	if($n==false)
		echo "<br />Failed to change password, try again later";
	else
		echo "<br />Password  Successfully Changed.<br /><a href='signin.php'>SignIn</a> to continue";
	}
	else 
	{
		echo "<br />Password not confirmed";
	}
}

 
?>
				</div>
<?php include "bottom.php"; ?>
</body>
</html>
