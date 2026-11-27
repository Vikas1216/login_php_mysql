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
				<h2 class="title"><a href="#">Manage Question Type</a></h2>
				
				<div class="entry">
 

<?php 
$qtid=1;
$qt_name="";
$qt_sno=1;
$qt_mark=0;
$qt_questions=0;
if(isset($_REQUEST['classid'])==false)
{
	echo "<h3>Class </h3>";
$sql="Select classid,classname from class order by classid";
$rs=my_select($sql);
if($rs==false)
	echo "<Br />Define Class First";
else
	{
		echo "<ul>";
		while($row=mysqli_fetch_array($rs))
		{
		echo "<li><a href='a_qtype.php?classid=$row[0]'>$row[1]</a></li>";
		}
		echo "</ul>";
	}
}
else{
	$classid=$_REQUEST['classid'];
	$classname=my_one("select classname from class where classid=$classid");
	echo "<h3><a href='a_qtype.php'>Show All Classes</a></h3>";
	echo "<h3>Class $classname</h3>";
	
	
	$sql="select * from class_subject where classid=$classid";
	$rs=my_select($sql);
	if($rs==false)
	{
			
		echo "<br />No Subjects defined for class $classname";
	}
	else{
		if(isset($_REQUEST['csid'])==false)
		{
		
		$n=mysqli_num_rows($rs);
		echo "<br />$n subjects defined for class $classname";
		echo "<ul>";
			while($row=mysqli_fetch_array($rs))
			{
				
				$subjectname=my_one("select subjectname from subject where sid=$row[1]");
			echo "<li><a href='a_qtype.php?classid=$classid&csid=$row[0]'>$subjectname</a></li>";
			}
		echo "</ul>";
		}
		else {
			$csid=$_REQUEST['csid'];
			$subjectid=my_one("select sid from class_subject where csid=$csid");
			$subjectname=my_one("select subjectname from subject where sid=$subjectid");
			
			echo "<h3><a href='a_qtype.php?classid=$classid'>Show All Subjects</a></h3>";
			echo "<h3>Subject $subjectname</h3>";
			
			$sql="select * from qtype where csid=$csid order by qt_sno";
			$rs=my_select($sql);
			if($rs==false)
			{
				echo "<br />No Question Type Defined";
			}
			else{
				echo "<table border='1' align='center' cellspacing='0' cellpadding='4' width='500'>";
				echo "<tr>
				<th>Type Name</th>
				<th>Mark per Question</th>
				<th>Sno</th>
				<th>Number of Questions</th>
				</tr>";
				while($row=mysqli_Fetch_array($rs))
				{
				//	echo "<li>$row[1] - <a href='a_qtype.php?chap_id=$row[0]&classid=$classid&csid=$csid'>$row[2]</a></li>";
				echo "<tr>
				<td><a href='a_qtype.php?qtid=$row[0]&classid=$classid&csid=$csid'>$row[2]</a></td>
				<td>$row[3]</td>
				<td>$row[4]</td>
				<td>$row[5]</td>
				</tr>";
				}
				echo "</table>";
			}
			$qt_sno=my_one("select max(qt_sno) from qtype where csid=$csid");
			$qt_sno++;
			
			if(isset($_REQUEST['qtid']))
			{
			$qtid=$_REQUEST['qtid'];
			$sql="select * from qtype where qtid=$qtid";
			$rs=my_select($sql);
			if($rs!=false)
				{
				$row=mysqli_fetch_array($rs);
				$qtid=$row[0];
				$csid=$row[1];
				$qt_name=$row[2];
				$qt_mark=$row[3];
				$qt_sno=$row[4];
				$qt_questions=$row[5];
				
				}
			}
			?>
			<form method='post'>
			<br />Enter Question Type S.No
			<input type='text' name='qt_sno' id='qt_sno' value="<?php echo $qt_sno; ?>" />
			<br /><br />
			Enter Question Type Name 
			<input type='text' name='qt_name' id='qt_name' value="<?php echo $qt_name; ?>" />
			<br /><br />
			Enter Question Type Mark per Question
			<input type='text' name='qt_mark' id='qt_mark' value="<?php echo $qt_mark; ?>" />
			<br /><br />
			Enter Number of Questions
			<input type='text' name='qt_questions' id='qt_questions' value="<?php echo $qt_questions; ?>" />
			<br />
			<input type='hidden' name='qtid'  id='qtid' value='<?php echo $qtid;?>' />
			<input type='hidden' name='csid'  id='csid' value='<?php echo $csid;?>' />
			
			<br /><input type='submit' name='submit' id='submit' value='Save' />
			<input type='submit' name='submit' id='submit' value='Modify' />
			<input type='submit' name='submit' id='submit' value='Remove' />
			<input type='submit' name='submit' id='submit' value='Display' />
			</form>
			
			<?php 
		}
			
}

}
 
if(isset($_REQUEST['submit']))
{
	extract($_REQUEST);
	switch($_REQUEST['submit'])
	{
	
	
		case 'Save':
		$sql="insert into qtype (csid,qt_name,qt_mark,qt_sno,qt_questions) values ($csid,'$qt_name',$qt_mark,$qt_sno,$qt_questions)";
		$n=my_iud($sql);
		echo"$sql";
		if($n==false)
			echo "<br />Failed to saved Question Type";
		else 
			echo "<br />Question Type entry is saved";
		break;
		case 'Modify':
		$sql="update qtype set qt_sno=$qt_sno,qt_name='$qt_name',qt_mark=$qt_mark,qt_questions=$qt_questions, csid=$csid where qtid=$qtid";
		echo "<br />$sql";
		$n=my_iud($sql);
		if($n==false)
			echo "<br />Failed to Modify chapter";
		else 
			echo "<br />Chapter entry is Modified";
		break;
		case 'Remove':
		$sql="delete from qtype where qtid=$qtid";
		$n=my_iud($sql);
		if($n==false)
			echo "<br />Failed to Remove chapter";
		else 
			echo "<br />Chapter entry is Removed";
		 
	}
}
 
?>
				</div>
<?php include "bottom.php"; ?>
</body>
</html>
