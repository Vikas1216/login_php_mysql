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
				<h2 class="title"><a href="#">Manage Question Paper</a></h2>
				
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
		echo "<li><a href='a_questionpaper.php?classid=$row[0]'>$row[1]</a></li>";
		}
		echo "</ul>";
	}
}
else{
	$classid=$_REQUEST['classid'];
	$classname=my_one("select classname from class where classid=$classid");
	echo "<h3><a href='a_questionpaper.php'>Show All Classes</a></h3>";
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
			echo "<li><a href='a_questionpaper.php?classid=$classid&csid=$row[0]'>$subjectname</a></li>";
			}
		echo "</ul>";
		}
		else {
			$csid=$_REQUEST['csid'];
			$subjectid=my_one("select sid from class_subject where csid=$csid");
			$subjectname=my_one("select subjectname from subject where sid=$subjectid");
			
			echo "<h3><a href='a_questionpaper.php?classid=$classid'>Show All Subjects</a></h3>";
			echo "<h3>Subject $subjectname</h3>";
			
			echo "<br />Clssid is $classid";
			echo "<br />csid is $csid";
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
				$qtypeid=array();
				$qtypeno=array();
				
				while($row=mysqli_Fetch_array($rs))
				{
				//	echo "<li>$row[1] - <a href='a_qtype.php?chap_id=$row[0]&classid=$classid&csid=$csid'>$row[2]</a></li>";
				$qtid=$row[0];
				$qtno=$row[5];
				array_push($qtypeid,$qtid);
				array_push($qtypeno,$qtno);
				echo "<tr>
				<td>$row[2]</td>
				<td>$row[3]</td>
				<td>$row[4]</td>
				<td>$row[5]</td>
				</tr>";
				}
				echo "</table>";
				
				print_r($qtypeid);
				echo "<hr />";
				print_r($qtypeno);
				$i=0;
				foreach($qtypeid as $qtid)
				{
				$sql="select * from questions where csid=$csid and qtid=$qtid";
				
				$rs=my_select($sql);
				$qno=$qtypeno[$i];
				${'questions'.$qtid}=array();
				if($rs!=false)
				{
				while($row=mysqli_fetch_array($rs))
				{
					array_push(${'questions'.$qtid},$row[0]);
				}
				shuffle(${'questions'.$qtid});
				$myquestions=array_slice(${'questions'.$qtid},0,$qno);
				$j=1;
				foreach($myquestions as $myq)
				{
					$question=my_one("select question_text from questions where qid=$myq");
					$k=$i+1;
					echo "<br />$k . $j : $question";
					$j++;
				}
				
				$i++;
				}
				}
			}
			 
			
			 
			?>
			 
			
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
