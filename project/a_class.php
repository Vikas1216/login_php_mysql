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
				<h2 class="title"><a href="#">Manage Classes</a></h2>
				
				<div class="entry">
<?php 
$class_level=1;
$classname='';
if(isset($_REQUEST['show']))
{
	extract($_REQUEST);
	$sql="Select * from class where classid=$cid";
	$rs=my_select($sql);
	if($rs!=false)
	{
	$row=mysqli_fetch_array($rs);
	$class_level=$row[1];
	$classname=$row[2];
	}
	//echo "<br />Class level is $class_level";
}
?>
<form method='post'>
<table border='0' align='center' cellspacing='0' cellpadding='14' width='400'>
<tr>
<td>Class Level</td>
<td>
<select name='class_level' id='class_level'>
<option value='1' <?php echo ($class_level=='1'?'selected':'') ?> >I</option>
<option value='2' <?php  echo ($class_level=='2'?'selected':'') ?>>II</option>
<option value='3' <?php  echo ($class_level=='3'?'selected':'') ?>>III</option>
<option value='4'<?php  echo ($class_level=='4'?'selected':'') ?>>IV</option>
<option value='5' <?php  echo ($class_level=='5'?'selected':'') ?>>V</option>
<option value='6' <?php  echo ($class_level=='6'?'selected':'') ?>>VI</option>
<option value='7' <?php  echo ($class_level=='7'?'selected':'') ?>>VII</option>
<option value='8' <?php  echo ($class_level=='8'?'selected':'') ?>>VIII</option>
<option value='9' <?php  echo ($class_level=='9'?'selected':'') ?>>IX</option>
<option value='10' <?php  echo ($class_level=='10'?'selected':'') ?>>X</option>
<option value='11' <?php  echo ($class_level=='11'?'selected':'') ?>>XI</option>
<option value='12' <?php  echo ($class_level=='12'?'selected':'') ?>>XII</option>
</select>
</td>
</tr>
<tr>
<td>Stream</td>
<td><input type='text' name='classname' id='classname' value='<?php echo $classname?>' />
<input type='hidden' name='cid' id='cid' value='<?php echo $cid; ?>' />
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
				$sql="INSERT INTO class (class_level,classname) VALUES ($class_level,'$classname')";
				$n=my_iud($sql);
				
				if($n==false)
					echo "<br />Failed to save, try again later";
				else
					echo "<br />Record successfully saved";
				break;
			case "Modify":
			$sql="update class set class_level=$class_level,classname='$classname' where classid=$cid";
			$n=my_iud($sql);
				
				if($n==false)
					echo "<br />Failed to modify, try again later";
				else
					echo "<br />Record successfully Modified";
				break;
			
			case "Remove":
			$sql="delete from class where classid=$cid";
			$n=my_iud($sql);
				
				if($n==false)
					echo "<br />Failed to remove, try again later";
				else
					echo "<br />Record successfully Removed";
				break;	
			case "Display":
			$sql="select * from class ";
			$rs=my_select($sql);
				
				if($rs==false)
					echo "<br />No Data found";
				else{
					$n=mysqli_num_rows($rs);
					echo "<br />$n records found";
					echo "<table border='1' align='center' cellspacing='0' cellpadding='4' width='400'>";
					echo "<tr>
					<th>Class Level</th>
					<th>Stream</th>
					</tr>";
					while($row=mysqli_fetch_array($rs))
					{
						echo "<tr>
						<td><a href='a_class.php?cid=$row[0]&show=yes'>$row[1]</a></td>
						<td>$row[2]</td>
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
