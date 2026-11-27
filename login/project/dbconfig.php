<?php 
session_start();
$dbserver="127.0.0.1";
$dbuser="root";
$dbpwd="";
$dbname="qgenerator";

function my_iud($sql)
{
	global $dbserver,$dbuser,$dbpwd,$dbname;
	$conn=mysqli_connect($dbserver,$dbuser,$dbpwd,$dbname) or die('try again');
	mysqli_query($conn,$sql);
	$n=mysqli_affected_rows($conn);
	mysqli_close($conn);
	if($n>0)
		return $n;
	else 
		return false;
}


function my_select($sql)
{
	global $dbserver,$dbuser,$dbpwd,$dbname;
	$conn=mysqli_connect($dbserver,$dbuser,$dbpwd,$dbname) or die('try again');
	$rs=mysqli_query($conn,$sql);
	$n=mysqli_num_rows($rs);
	mysqli_close($conn);
	
	if($n>0)
		return $rs;
	else 
		return false;
}



function my_one($sql)
{
	global $dbserver,$dbuser,$dbpwd,$dbname;
	$conn=mysqli_connect($dbserver,$dbuser,$dbpwd,$dbname) or die('try again');
	$rs=mysqli_query($conn,$sql);
	$n=mysqli_num_rows($rs);
	mysqli_close($conn);
	
	if($n==1)
	{
		$row=mysqli_fetch_array($rs);
		return $row[0];
	}
	else 
		return false;
}

function verifyuser()
{
	$un="";
	$pwd="";
	if(isset($_COOKIE['cun']) && isset($_COOKIE['cpwd']))
	{
		$un=$_COOKIE['cun'];
		$pwd=$_COOKIE['cpwd'];
	}
	else if(isset($_SESSION['sun']) && isset($_SESSION['spwd']))
	{
		$un=$_SESSION['sun'];
		$pwd=$_SESSION['spwd'];
	}
	else 
		return false;
	
	$sql="select count(*) from siteuser where username='$un' and pwd='$pwd'";
	$n=my_one($sql);
	if($n==1)
		return true;
	else 
		return false;
}



function fetchusername()
{
	$un="";
	$pwd="";
	if(isset($_COOKIE['cun']) && isset($_COOKIE['cpwd']))
	{
		$un=$_COOKIE['cun'];
		$pwd=$_COOKIE['cpwd'];
	}
	else if(isset($_SESSION['sun']) && isset($_SESSION['spwd']))
	{
		$un=$_SESSION['sun'];
		$pwd=$_SESSION['spwd'];
	}
	else 
		return false;
	
	$sql="select count(*) from siteuser where username='$un' and pwd='$pwd'";
	$n=my_one($sql);
	if($n==1)
		return $un;
	else 
		return false;
}



function fetchrole()
{
	$un="";
	$pwd="";
	if(isset($_COOKIE['cun']) && isset($_COOKIE['cpwd']))
	{
		$un=$_COOKIE['cun'];
		$pwd=$_COOKIE['cpwd'];
	}
	else if(isset($_SESSION['sun']) && isset($_SESSION['spwd']))
	{
		$un=$_SESSION['sun'];
		$pwd=$_SESSION['spwd'];
	}
	else 
		return false;
	
	$sql="select count(*) from siteuser where username='$un' and pwd='$pwd'";
	$n=my_one($sql);
	if($n==1)
	{
		$sql="select role from siteuser where username='$un' and pwd='$pwd'";
		$role=my_one($sql);
		return $role;
	}
	else 
		return false;
}

function page_level($ptype,$prole='abc')
{
	$login_msg="";
	switch($ptype)
	{
		case "anonymousonly":
		if(verifyuser())
		{
			header("Location:logged_in.php");
		}
		else{
			$login_msg="Welcome Guest";
			$login_msg.="<br />New User <a href='signup.php'>Signup</a>";
			$login_msg.="<br />Existing User <a href='signin.php'>SignIn</a>";
		}
		break;
case "anyone":
		if(verifyuser())
		{
			$login_msg="Welcome ".fetchusername();
			$login_msg.=", <a href='signout.php'>Signout</a>";
		}
		else{
			$login_msg="Welcome Guest";
			$login_msg.="<br />New User <a href='signup.php'>Signup</a>";
			$login_msg.="<br />Existing User <a href='signin.php'>SignIn</a>";
		}
		break;

case "authentic":
		if(verifyuser())
		{
			$login_msg="Welcome ".fetchusername();
			$login_msg.=", <a href='signout.php'>Signout</a>";
		}
		else{
			header("Location:login_error.php");
		}
		break;

case "authorised":
		if(verifyuser())
		{
			if($prole==fetchrole())
			{
			$login_msg="Welcome ".fetchusername();
			$login_msg.=", <a href='signout.php'>Signout</a>";
			}
			else{
				header("Location:priviledge_error.php");
			}
		}
		else{
			header("Location:login_error.php");
		}
		break;		
	
	}
	
	return $login_msg;
}
?>