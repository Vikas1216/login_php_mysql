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
				<h2 class="title"><a href="#">Manage Chapters</a></h2>
				
				<div class="entry">
 

<?php 
$chap_id=1;
$chap_name="";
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
		echo "<li><a href='a_chapter.php?classid=$row[0]'>$row[1]</a></li>";
		}
		echo "</ul>";
	}
}
else{
	$classid=$_REQUEST['classid'];
	$classname=my_one("select classname from class where classid=$classid");
	echo "<h3><a href='a_chapter.php'>Show All Classes</a></h3>";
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
			echo "<li><a href='a_chapter.php?classid=$classid&csid=$row[0]'>$subjectname</a></li>";
			}
		echo "</ul>";
		}
		else {
			$csid=$_REQUEST['csid'];
			$subjectid=my_one("select sid from class_subject where csid=$csid");
			$subjectname=my_one("select subjectname from subject where sid=$subjectid");
			
			echo "<h3><a href='a_chapter.php?classid=$classid'>Show All Subjects</a></h3>";
			echo "<h3>Subject $subjectname</h3>";
			
			$sql="select * from chapter where csid=$csid order by chap_sno";
			$rs=my_select($sql);
			if($rs==false)
			{
				echo "<br />No Chapters Defined";
			}
			else{
				echo "<ul>";
				while($row=mysqli_Fetch_array($rs))
				{
					echo "<li>$row[1] - <a href='a_chapter.php?chap_id=$row[0]&classid=$classid&csid=$csid'>$row[2]</a></li>";
				}
				echo "</ul>";
			}
			$chap_sno=my_one("select max(chap_sno) from chapter where csid=$csid");
			$chap_sno++;
			
			if(isset($_REQUEST['chap_id']))
			{
			$chap_id=$_REQUEST['chap_id'];
			$sql="select * from chapter where chap_id=$chap_id";
			$rs=my_select($sql);
			if($rs!=false)
				{
				$row=mysqli_fetch_array($rs);
				$chap_id=$row[0];
				$chap_sno=$row[1];
				$chap_name=$row[2];
				$csid=$row[3];
				}
			}
			?>
			<form method='post'>
			<br />Enter Chapter S.No
			<input type='text' name='chap_sno' id='chap_sno' value="<?php echo $chap_sno; ?>" />
			<br /><br />
			Enter Chapter Name 
			<input type='text' name='chap_name' id='chap_name' value="<?php echo $chap_name; ?>" />
			<br />
			<input type='text' name='chap_id'  id='chap_id' value='<?php echo $chap_id;?>' />
			<input type='text' name='csid'  id='csid' value='<?php echo $csid;?>' />
			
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
		$sql="insert into chapter (chap_sno,chap_name, csid) values ($chap_sno,'$chap_name', $csid)";
		$n=my_iud($sql);
		if($n==false)
			echo "<br />Failed to saved chapter";
		else 
			echo "<br />Chapter entry is saved";
		break;
		case 'Modify':
		$sql="update chapter set chap_sno=$chap_sno,chap_name='$chap_name', csid=$csid where chap_id=$chap_id";
		echo "<br />$sql";
		$n=my_iud($sql);
		if($n==false)
			echo "<br />Failed to Modify chapter";
		else 
			echo "<br />Chapter entry is Modified";
		break;
		case 'Remove':
		$sql="delete from chapter where chap_id=$chap_id";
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
