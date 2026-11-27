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
				<h2 class="title"><a href="#">Manage Level for Questions</a></h2>
				<div class="entry">
				
<?php 
$ql_id=1;
$q_level='';
if(isset($_REQUEST['show']))
{
	extract($_REQUEST);
	$ql_id=$_REQUEST['ql_id'];
	$sql="Select * from q_level where ql_id=$ql_id";
	$rs=my_select($sql);
	if($rs!=false)
	{
	$row=mysqli_fetch_array($rs);
	$q_level=$row[1];
	}
	//echo "<br />Class level is $class_level";
}
?>				
<form method='post'>
<table border='0' align='center' cellspacing='0' cellpadding='14' width='400'>
<tr>
<td>Question Level</td>
<td>
<input type='hidden' name='ql_id' id='ql_id' 
value='<?php echo $ql_id; ?>'  />
<input type='text' name='q_level' id='q_level' 
value='<?php echo $q_level; ?>' 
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
				$sql="INSERT INTO q_level (q_level) VALUES ('$q_level')";
				$n=my_iud($sql);
				
				if($n==false)
					echo "<br />Failed to save, try again later";
				else
					echo "<br />Record successfully saved";
				break;
			case "Modify":
			$sql="update q_level set q_level='$q_level' where ql_id=$ql_id";
			$n=my_iud($sql);
				
				if($n==false)
					echo "<br />Failed to modify, try again later";
				else
					echo "<br />Record successfully Modified";
				break;
			
			case "Remove":
			$sql="delete from q_level where ql_id=$ql_id";
			$n=my_iud($sql);
				
				if($n==false)
					echo "<br />Failed to remove, try again later";
				else
					echo "<br />Record successfully Removed";
				break;	
			case "Display":
			$sql="select * from q_level ";
			$rs=my_select($sql);
				
				if($rs==false)
					echo "<br />No Data found";
				else{
					$n=mysqli_num_rows($rs);
					echo "<br />$n records found";
					echo "<table border='1' align='center' cellspacing='0' cellpadding='4' width='400'>";
					echo "<tr>
					<th>Question Levels</th>
					</tr>";
					while($row=mysqli_fetch_array($rs))
					{
						echo "<tr>
					
						<td><a href='a_level.php?ql_id=$row[0]&show=yes'>$row[1]</a></td>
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
