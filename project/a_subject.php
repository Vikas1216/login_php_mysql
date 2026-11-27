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
				<h2 class="title"><a href="#">Manage Subjects</a></h2>
				<div class="entry">
				
<?php 
$sid=1;
$subjectname='';
if(isset($_REQUEST['show']))
{
	extract($_REQUEST);
	$sid=$_REQUEST['sid'];
	$sql="Select * from subject where sid=$sid";
	$rs=my_select($sql);
	if($rs!=false)
	{
	$row=mysqli_fetch_array($rs);
	$subjectname=$row[1];
	}
	//echo "<br />Class level is $class_level";
}
?>				
<form method='post'>
<table border='0' align='center' cellspacing='0' cellpadding='14' width='400'>
<tr>
<td>Subject</td>
<td>
<input type='hidden' name='sid' id='sid' 
value='<?php echo $sid; ?>'  />
<input type='text' name='subjectname' id='subjectname' 
value='<?php echo $subjectname; ?>' 
/></td>
</tr>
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
				$sql="INSERT INTO subject (subjectname) VALUES ('$subjectname')";
				$n=my_iud($sql);
				
				if($n==false)
					echo "<br />Failed to save, try again later";
				else
					echo "<br />Record successfully saved";
				break;
			case "Modify":
			$sql="update subject set subjectname='$subjectname' where sid=$sid";
			$n=my_iud($sql);
				
				if($n==false)
					echo "<br />Failed to modify, try again later";
				else
					echo "<br />Record successfully Modified";
				break;
			
			case "Remove":
			$sql="delete from subject where sid=$sid";
			$n=my_iud($sql);
				
				if($n==false)
					echo "<br />Failed to remove, try again later";
				else
					echo "<br />Record successfully Removed";
				break;	
			case "Display":
			$sql="select * from subject ";
			$rs=my_select($sql);
				
				if($rs==false)
					echo "<br />No Data found";
				else{
					$n=mysqli_num_rows($rs);
					echo "<br />$n records found";
					echo "<table border='1' align='center' cellspacing='0' cellpadding='4' width='400'>";
					echo "<tr>
					<th>Subjects</th>
					</tr>";
					while($row=mysqli_fetch_array($rs))
					{
						echo "<tr>
					
						<td><a href='a_subject.php?sid=$row[0]&show=yes'>$row[1]</a></td>
						</tr>";
						
					}
					echo "</table>";
				}
				break;	
			
	}
		
			}
?>

				</div>
<?php include "bottom.php"; ?>
</body>
</html>
