<?php 
include_once  "dbconfig.php";
$login_msg=page_level('anonymousonly');
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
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
				<h2 class="title"><a href="#">SignIn </a></h2>
				<p class="meta"><span class="date"><?php echo date('F d, Y'); ?></span><span class="posted">user can get authenticated here</span></p>
				<div style="clear: both;">&nbsp;</div>
				<div class="entry">
				<form method='post'>
<table border='0' align='center' cellspacing='0' cellpadding='5' width='400'>
<tr>
<td>Enter Username</td>
<td><input type='text' name='username' id='username' /></td>
</tr>
<tr bgcolor='#eeeeee'>
<td>Enter Password</td>
<td><input type='password' name='pwd' id='pwd' /></td>
</tr>

<tr>
<td>Remember me</td>
<td><input type='checkbox' name='remme' id='remme' value='yes' /></td>
</tr>
<tr>
<td colspan='2' align='center'>
<input type='submit' name='save' id='save' value='SignIn' />

</td>
</tr>
</table>
</form>
<?php 
if(isset($_REQUEST['save']))
{
	$username=$_REQUEST['username'];
	$pwd=$_REQUEST['pwd'];
	if(isset($_REQUEST['remme']))
		$remme='yes';		
	else 
		$remme='no';	
	$sql="select count(*) from siteuser where username='$username' and pwd='$pwd'";
	$n=my_one($sql);
	if($n!=1)
		header("Location:login_error.php");
	else
	{
		$_SESSION['sun']=$username;
		$_SESSION['spwd']=$pwd;
		if($remme=='yes')
		{
		setcookie('cun',$username,time()+60*60*24*7);		
		setcookie('cpwd',$pwd,time()+60*60*24*7);
		}
		$sql="select role from siteuser where username='$username' and pwd='$pwd'";
		$role=my_one($sql);
		$target=$role."_db.php";
		header("Location:$target");
	}
}

 
?>
				</div>
<?php include "bottom.php"; ?>
</body>
</html>
