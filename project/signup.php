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
				<h2 class="title"><a href="#">Signup </a></h2>
				<p class="meta"><span class="date"><?php echo date('F d, Y'); ?></span><span class="posted">New user can register <a href="#">here</a></span></p>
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
<td>Enter First Name</td>
<td><input type='text' name='fname' id='fname' /></td>
</tr>
<tr bgcolor='#eeeeee'>
<td>Enter Last Name</td>
<td><input type='text' name='lname' id='lname' /></td>
</tr>

<tr>
<td>Enter Date of Birth</td>
<td><input type='date' name='dob' id='dob' /></td>
</tr>
<tr bgcolor='#eeeeee'>
<td>Select Gender</td>
<td><input type='radio' name='gender' id='gender' value='male' checked />Male
<input type='radio' name='gender' id='gender' value='female' />Female

</td>
</tr>

<tr>
<td>Enter E-mail</td>
<td><input type='email' name='email' id='email' /></td>
</tr>
<tr bgcolor='#eeeeee'>
<td>Enter Contact</td>
<td><input type='text' name='contact' id='contact' /></td>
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
<input type='submit' name='save' id='save' value='signup' />

</td>
</tr>
</table>
</form>
<?php 

if(isset($_REQUEST['save']))
{
	$username=$_REQUEST['username'];
	$pwd=$_REQUEST['pwd'];
	$fname=$_REQUEST['fname'];
	$lname=$_REQUEST['lname'];
	$dob=$_REQUEST['dob'];
	$gender=$_REQUEST['gender'];
	$email=$_REQUEST['email'];
	$contact=$_REQUEST['contact'];
	$hintq=$_REQUEST['hintq'];
	$hinta=$_REQUEST['hinta'];
	$role='student';
	$active='yes';
	 
	
	$sql="insert into siteuser values ('$username','$pwd','$fname','$lname','$dob','$gender','$email','$contact','$hintq','$hinta','$role','$active')";
	$n=my_iud($sql);
	if($n==false)
		echo "<br />No data saved";
	else
		echo "<br />Signup Successful.<br /><a href='signin.php'>SignIn</a> to continue";
}

 
?>
				</div>
<?php include "bottom.php"; ?>
</body>
</html>
