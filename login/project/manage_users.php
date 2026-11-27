<?php 
include_once "dbconfig.php";
$login_msg=page_level("authorised","admin");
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
				<h2 class="title"><a href="#">Manage Users </a></h2>
				<p class="meta"><span class="date"><?php echo date('F d, Y'); ?></span><span class="posted">To be used by <a href="#">Admin</a></span></p>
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
<td>Select Role</td>
<td>
<input type='radio' name='role' id='role' value='student' checked />Student | 
<input type='radio' name='role' id='role' value='faculty' />Faculty | 
<input type='radio' name='role' id='role' value='admin' />Admin

</td>
</tr>
<tr bgcolor='#eeeeee'>
<td>Active</td>
<td><input type='checkbox' name='active' id='active' value='yes' /></td>
</tr>
<tr>
<td colspan='2' align='center'>
<input type='submit' name='save' id='save' value='save' />
<input type='submit' name='modify' id='modify' value='modify' />
<input type='submit' name='remove' id='remove' value='remove' />
<input type='submit' name='display' id='display' value='display' />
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
	$role=$_REQUEST['role'];
	if(isset($_REQUEST['active']))
		$active='yes';
	else
		$active='no';
	
	echo "<br />$username,$pwd,$fname,$lname,$dob,$gender,$email,$contact,$hintq,$hinta,$role,$active";
	
	$sql="insert into siteuser values ('$username','$pwd','$fname','$lname','$dob','$gender','$email','$contact','$hintq','$hinta','$role','$active')";
	$n=my_iud($sql);
	if($n==false)
		echo "<br />No data saved";
	else
		echo "<br />$n record saved";
}


if(isset($_REQUEST['modify']))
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
	$role=$_REQUEST['role'];
	if(isset($_REQUEST['active']))
		$active='yes';
	else
		$active='no';
	
	echo "<br />$username,$pwd,$fname,$lname,$dob,$gender,$email,$contact,$hintq,$hinta,$role,$active";
	
	$sql="update siteuser set pwd='$pwd',fname='$fname',lname='$lname',dob='$dob',gender='$gender',email='$email',contact='$contact',hintq='$hintq',hinta='$hinta',role='$role',active='$active' where username='$username'";
	$n=my_iud($sql);
	if($n==false)
		echo "<br />No data modified";
	else
		echo "<br />$n record modified";
}



if(isset($_REQUEST['remove']))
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
	$role=$_REQUEST['role'];
	if(isset($_REQUEST['active']))
		$active='yes';
	else
		$active='no';
	
	echo "<br />$username,$pwd,$fname,$lname,$dob,$gender,$email,$contact,$hintq,$hinta,$role,$active";
	
	$sql="delete from siteuser where username='$username'";
	$n=my_iud($sql);
	if($n==false)
		echo "<br />No data removed";
	else
		echo "<br />$n record removed";
}



if(isset($_REQUEST['display']))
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
	$role=$_REQUEST['role'];
	if(isset($_REQUEST['active']))
		$active='yes';
	else
		$active='no';
	
	echo "<br />$username,$pwd,$fname,$lname,$dob,$gender,$email,$contact,$hintq,$hinta,$role,$active";
	
	$sql="select * from siteuser";
	$rs=my_select($sql);
	if($rs==false)
		echo "<br />No data modified";
	else
	{
		$n=mysqli_num_rows($rs);
		echo "<br />$n record found";
		echo "<div style='width:600;overflow:scroll'>";
		echo "<table border='1' align='center' cellspacing='0' cellpadding='4' width='800'>";
		echo "<tr>
		<th>Username</th>
		<th>Password</th>
		<th>First Name</th>
		<th>Last Name</th>
		<th>Date of Birth</th>
		<th>Gender</th>
		<th>E-mail</th>
		<th>Contact</th>
		<th>Hint Question</th>
		<th>Hint Answer</th>
		<th>Role</th>
		<th>Active</th>
		</tr>";
		while($row=mysqli_fetch_array($rs))
		{
			echo "<tr>";
			echo "<td>$row[0]</td>";
			echo "<td>$row[1]</td>";
			echo "<td>$row[2]</td>";
			echo "<td>$row[3]</td>";
			echo "<td>$row[4]</td>";
			echo "<td>$row[5]</td>";
			echo "<td>$row[6]</td>";
			echo "<td>$row[7]</td>";
			echo "<td>$row[8]</td>";
			echo "<td>$row[9]</td>";
			echo "<td>$row[10]</td>";
			echo "<td>$row[11]</td>";
			echo "</tr>";
		}
		echo "</table>";
		echo "</div>";
		
		
		
	}
}
?>
				</div>
<?php include "bottom.php"; ?>
</body>
</html>
