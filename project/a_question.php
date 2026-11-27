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
				<h2 class="title"><a href="#">Manage Questions </a></h2>
				
				<div class="entry">
 

<?php 
	$csid=1;
			$chap_id="";
			$qtid="";
			$qlid="";
			$question_text="";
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
				echo "<li><a href='a_question.php?classid=$row[0]'>$row[1]</a></li>";
				}
				echo "</ul>";
			}
	}
else{
	$classid=$_REQUEST['classid'];
	$classname=my_one("select classname from class where classid=$classid");
	echo "<h3><a href='a_question.php'>Show All Classes</a></h3>";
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
		$csid=$_REQUEST['csid'];
		$n=mysqli_num_rows($rs);
		echo "<br />$n subjects defined for class $classname";
		echo "<ul>";
			while($row=mysqli_fetch_array($rs))
			{
				
				$subjectname=my_one("select subjectname from subject where sid=$row[1]");
			echo "<li><a href='a_question.php?classid=$classid&csid=$row[0]'>$subjectname</a></li>";
			}
		echo "</ul>";
		}
		else {
			if(isset($_REQUEST['chap_id'])==false)
			{
			$csid=$_REQUEST['csid'];
			$subjectid=my_one("select sid from class_subject where csid=$csid");
			$subjectname=my_one("select subjectname from subject where sid=$subjectid");
			
			echo "<h3><a href='a_question.php?classid=$classid'>Show All Subjects</a></h3>";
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
					echo "<li>$row[1] - <a href='a_question.php?chap_id=$row[0]&classid=$classid&csid=$csid'>$row[2]</a></li>";
				}
				echo "</ul>";
			}
			$chap_sno=my_one("select max(chap_sno) from chapter where csid=$csid");
			
			$chap_sno++;
			}
		
			if(isset($_REQUEST['qid']))
			{
			$qid=$_REQUEST['qid'];
			$sql="select * from questions where qid=$qid";
			$rs=my_select($sql);
			if($rs!=false)
				{
				$row=mysqli_fetch_array($rs);
				$qid=$row[0];
				$csid=$row[1];
				$chap_id=$row[2];
				$qtid=$row[3];
				$qlid=$row[4];
				$question_text=$row[5];
				}
			}
			
			?>
			<form method='post'>
			Question Type :
			<select name='qtid' id='qtid'>
			<option value='0'>Select One</option>
			<?php 
			$csid=$_REQUEST['csid'];
			$sql="select * from qtype where csid=$csid";
			//echo "<Br />$sql";
			$rs=my_select($sql);
			while($row=mysqli_fetch_array($rs))
			{
				$x=($row[0]==$qtid?"selected":"");
				echo "<option value='$row[0]' $x>$row[2]</option>";
			}
			?>
			</select>	
			<br /><br />
			Question level :
			<select name='qlid' id='qlid'>
			<option value='0'>Select One</option>
			<?php 
			$sql="select * from q_level";
			$rs=my_select($sql);
			while($row=mysqli_fetch_array($rs))
			{
				$x=($row[0]==$qlid?"selected":"");
				echo "<option value='$row[0]' $x>$row[1]</option>";
			}
			?>
			</select>	
			
				<br /><br />
			Question text:
				<textarea name='question_text' id='question_text' rows='6' cols='30' style='resize:none' ><?php echo $question_text; ?></textarea>	
				<br /><br />
			<input type='submit' name='submit' id='submit' value='Save' />
			<input type='submit' name='submit' id='submit' value='Modify' />
			<input type='submit' name='submit' id='submit' value='Remove' />
			<input type='submit' name='submit' id='submit' value='Display' />
<?php 
$chap_id=$_REQUEST['chap_id'];
?>
			<input type='text' name='chap_id' id='chap_id' value="<?php echo $chap_id; ?>" />
			</form>
			<br /><br /><br />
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
		//INSERT INTO `questions`(`qid`, `csid`, `chap_id`, `qtid`, `qlid`, `question_text`) VALUES
		$sql="INSERT INTO questions (csid,chap_id,qtid, qlid, question_text) VALUES ($csid,$chap_id,$qtid,$qlid,'$question_text')";
		echo"$sql";
		$n=my_iud($sql);
		if($n==false)
			echo "<br />Failed to saved question";
		else 
			echo "<br />question entry is saved";
		break;
	
	case 'Modify':
	//UPDATE `questions` SET `qid`=[value-1],`csid`=[value-2],`chap_id`=[value-3],`qtid`=[value-4],`qlid`=[value-5],`question_text`=[value-6] WHERE 1
		$sql="UPDATE questions SET qlid=$qlid, question_text='$question_text' WHERE qtid=$qtid ";
		echo "<br />$sql";
		$n=my_iud($sql);
		if($n==false)
			echo "<br />Failed to Modify question";
		else 
			echo "<br />question entry is Modified";
		break;

		case 'Remove':
		$sql="delete from questions  WHERE qtid=$qtid";
		$n=my_iud($sql);
		if($n==false)
			echo "<br />Failed to Remove question";
		else 
			echo "<br />question entry is removed";
		break;

	case 'Display':
		break;
		 
	}
}
	$sql="select * from questions where csid=$csid ";
		$rs=my_select($sql);
		if($rs==false)
		{
			
			echo "<br />No Questions defined for Chapter";
		}
		else{
			$n=mysqli_num_rows($rs);
			//echo "<br />$n subjects defined for class $classname";
			echo "<table border='1' align='center' cellspacing='0' cellpadding='4' width='400'>";
			echo "<tr><th>Question Id</th><th>chap-sub ID</th><th>chapter id</th><th>question Type Id </th><th>question level </th><th>question text </th> </tr>";
			while($row=mysqli_fetch_array($rs))
			{
				$qid=$row[0];
				$qtid=$row[3];
				$qt_name=my_one("select qt_name from qtype where qtid=$qtid");
				$ql_id=$row[4];
				$q_level=my_one("select q_level from q_level where ql_id=$ql_id");
			echo "<tr>
				<td><a href='a_question.php?qid=$qid&chap_id=$chap_id&classid=$classid&csid=$csid&show=yes'>$row[0]</a></td>
				<td>$row[1]</td>
				<td>$row[2]</td>
				<td>$qt_name</td>
				<td>$q_level</td>
				<td>$row[5]</td>
				
				
			</tr>";
				//$classname=my_one("select classname from class where classid=$row[2]");
				//$subjectname=my_one("select subjectname from subject where sid=$row[1]");
			//echo "<tr><td>$classname</td><td><a href='a_class_subject.php?csid=$row[0]&show=yes'>$subjectname</a></td></tr>";
			}
			echo "</table>";
		}	

 
?>
				</div>
<?php include "bottom.php"; ?>
</body>
</html>
