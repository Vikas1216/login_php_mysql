 
        </div>
        
        
        
      </div>
      <!-- end div#content -->
      <div id="sidebar">
        <ul>
          <li id="search">
            <h2>
            <?php echo $login_msg; ?>
			</h2>
          </li>
		  <li>
          <ul>
		  <!--anyone-->
		  <li><a href='aboutus.php'>aboutus</a></li>
		  <li><a href='contactus.php'>contactus</a></li>
		  <li><a href='objective.php'>objective</a></li>
		  <?php 
		  if(verifyuser()==false)
		  {
			  //anonymous only 
		  ?>
		  <li><a href='signup.php'>signup</a></li>
		  <li><a href='signin.php'>signin</a></li>
		  <li><a href='forgotpwd.php'>forgotpwd.php</a></li>
		  <?php 
		  }
		  else 
		  {
		  //authenticated
		  ?>
		  <li><a href='changepwd.php'>changepwd.php</a></li>
		  <li><a href='x.php'>x</a></li>
		  </ul>
		  </li>
          <li>
            <h2><?php echo fetchrole(); ?></h2>
            <ul>
			<?php if (fetchrole()=='admin')
			{
			?>
             <li><a href='admin_db.php'>Admin Dash Board</a></li>
			 <li><a href='a_class.php'>Manage Class</a></li>
			 <li><a href='a_subject.php'>Manage Subject</a></li>
			 <li><a href='a_class_subject.php'>Class Wise Subjects</a></li>
			 <li><a href='a_chapter.php'>Manage Chapters</a></li>
			 <li><a href='a_topic.php'>Manage Topics</a></li>
			 <li><a href='x.php'>x</a></li>
			 <?php 
			}
			 ?>
			 
			 
            </ul>
          </li>
		  <?php 
		  } //after login 
		  ?>
        </ul>
      </div>
      <!-- end div#sidebar -->
      <div style="clear: both; height: 1px"></div>
    </div>
  </div>
  <!-- end div#page -->
  <div id="footer">
    <p>Copyright &copy; Catteleya. All Rights Reserved. Designed by <a href="http://templated.co" rel="nofollow">TEMPLATED</a>.&nbsp;&nbsp;<a href="#">Privacy Policy</a> | <a href="#">Terms of Use</a></p>
  </div>
  <!-- end div#footer -->
</div>
<!-- end div#wrapper -->