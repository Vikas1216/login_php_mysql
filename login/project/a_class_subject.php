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
<style>
td{
	 padding:10px;
}
</style>
</head>
<body>
<?php include "top.php"; ?>
				<h2 class="title"><a href="#">Manage Class Wise Subjects</a></h2>
				
				<div class="entry">
<?php 
$classid=1;
 $csid=1;
 $subjectid=0;
 
if(isset($_REQUEST['show']))
{
	extract($_REQUEST);
	$sql="Select * from class_subject where csid=$csid";
	$rs=my_select($sql);
	if($rs!=false)
	{
	$row=mysqli_fetch_array($rs);
	$csid=$row[0];
	$sid=$row[1];
	$classid=$row[2];
	}
	//echo "<br />Class level is $class_level";
}
?>
<form method='post'>
<table border='0' align='center' cellspacing='0' cellpadding='14' width='400'>
<tr>
<td>Class </td>
<td>
<?php 
$sql="Select classid,classname from class order by classid";
$rs=my_select($sql);
if($rs==false)
	echo "<Br />Define Class First";
else
{
?>
<select name='classid' id='classid'>

<?php 
while($row=mysqli_fetch_array($rs))
{
	$x=($classid==$row[0]?'selected':'');
echo "<option value='$row[0]'
$x
>$row[1]</option>";
	
}
?>
</select>
<?php 
}
?>

</td>
</tr>
<tr>
<td>Subject</td>
<td>
<?php 
$sql="Select sid,subjectname from subject order by subjectname";
$rs=my_select($sql);
if($rs==false)
	echo "<Br />Define Subject First";
else
{
?>
<select name='sid' id='sid'>

<?php 
while($row=mysqli_fetch_array($rs))
{
	$x=($sid==$row[0]?'selected':'');
	echo "<option value='$row[0]' $x>$row[1]</option>";
	
}
?>
</select>
<?php 
}
?>
<input type='hidden' name='csid' id='csid' value='<?php echo $csid; ?>' />
</td>
</tr>
 

<td colspan='2'>
<input type='submit' name='submit' id='submit' value='Save' />
<input type='submit' name='submit' id='submit' value='Modify' />
<input type='submit' name='submit' id='submit' value='Remove' />
<input type='submit' name='submit' id='submit' value='Display' />
</td></tr>
</table>
</form>
<?php 

	if(isset($_REQUEST['submit']))
	{
		extract($_REQUEST);
		
		
		switch($_REQUEST['submit'])
		{
			
			case "Save":
			$sql="INSERT INTO class_subject (sid,classid) VALUES ($sid,$classid)";
			//echo "$sql";
			$n=my_iud($sql);
			if($n==false)
					echo "<br />Failed to save, try again later";
				else
					echo "<br />Record successfully saved";
			break;
				
			case "Modify":
			$sql="update class_subject set classid=$classid, sid=$sid where csid=$csid";
			$n=my_iud($sql);
				
				if($n==false)
					echo "<br />Failed to modify, try again later";
				else
					echo "<br />Record successfully Modified";
				break;
			
			case "Remove":
			$sql="delete from class_subject where csid=$csid";
			$n=my_iud($sql);
				
				if($n==false)
					echo "<br />Failed to remove, try again later";
				else
					echo "<br />Record successfully Removed";
				break;	
			 
			
	}
		
			}
			
			
	$sql="select * from class_subject where classid=$classid";
		$classname=my_one("select classname from class where classid=$classid");
		$rs=my_select($sql);
		if($rs==false)
		{
			
			echo "<br />No Subjects defined for class $classname";
		}
		else{
			$n=mysqli_num_rows($rs);
			echo "<br />$n subjects defined for class $classname";
			echo "<table border='1' align='center' cellspacing='0' cellpadding='4' width='400'>";
			echo "<tr><th>Class</th><th>Subject</th></tr>";
			while($row=mysqli_fetch_array($rs))
			{
				$classname=my_one("select classname from class where classid=$row[2]");
				$subjectname=my_one("select subjectname from subject where sid=$row[1]");
			echo "<tr><td>$classname</td><td><a href='a_class_subject.php?csid=$row[0]&show=yes'>$subjectname</a></td></tr>";
			}
			echo "</table>";
		}
?>
				</div>
<?php include "bottom.php"; ?>
</body>
</html>
