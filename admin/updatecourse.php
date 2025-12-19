<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>updatecourse</title>
	<!-- css file -->
    <link rel="stylesheet" href="adminmain.css">

    <!-- js file -->
    <script src="../js/adminmain.js"></script>

    <!-- fontawesome -->
    <link rel="stylesheet" href="../libs/fontawesome-free-6.4.2-web/css/all.css">

</head>
<style type="text/css">
	
	form{
		margin-top:40px;
		margin-left:200px ;
		margin-right: 200px;
		margin-bottom: 40px;
		background-color: white;
		text-align: center;
	}
	table {
  font-family: arial, sans-serif;
  width: 80%;
  font-size: 20px;
  padding: 40px;
}

td{
   border-bottom: 1px solid #DDD;
  padding: 25px;
  text-align: left;
}
td.center{
	text-align: center;
}
input{
	width:300px ;
	height: 35px;
}
input.submit{
	width:170px ;
	height:40px ;
}
</style>
<body>
<!-- admin navigation start  -->

<div id="mySidepanel" class="sidepanel">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">×</a>
  <a href="showteachers.php">View Teachers</a>
  <hr>
  <a href="showstudents.php">View Students</a>
  <hr>
  <a href="showcourses.php">View Courses</a>
  <hr>
  <a href="showregisters.php">View Registers</a>
  <hr>
  <a href="showadmins.php">View Admins</a>
  <hr>
  <a href="addteachers.php">Add Teachers</a>
  <hr>
  <a href="addadmin.php">Add Admin</a>
  <hr>
  
  
  <a href="../home1.php">Log out</a>
  <hr>
</div>
<div id="openbtn">
  <button class="openbtn" onclick="openNav()">☰ Admin </button>
</div>  
      <?php
      $dbconn = mysqli_connect("localhost","root","","academicelite");
      ?>
<!-- admin navigation end -->
	<!-- php code start -->
<?php
        include("../dbconn.php");
        $ID= $_GET['updateId'];
        $sql = "select* from course where cid=$ID";
        $result = mysqli_query($dbconn,$sql);
        $row = mysqli_fetch_assoc($result);
        $ID = $row['cid'];
        $cName = $row['cname'];
        $cFee= $row['cfee'];
        $cStdate = $row['cstdate'];
        $cDay = $row['cday'];
        $cTime = $row['ctime'];
        $cDuration = $row['cduration'];

        if(isset($_POST['submit']))
        {
            $CName = $_POST['Cname'];
            $CFee= $_POST['Cfee'];
            $CStdate = $_POST['Cstdate'];
            $CDay = $_POST['Cday'];
            $CTime = $_POST['Ctime'];
            $CDuration = $_POST['Cduration'];

            $query = "update course set cid=$ID , cname = '$CName' , cfee = '$CFee' , cstdate = '$CStdate' , cday =  '$CDay' , ctime = '$CTime' , cduration = '$CDuration' where cid=$ID";

            mysqli_query($dbconn,$query);

            if($query == true){

              header('location:showcourses.php');

          }else{
              header('location:updatecourse.php');
          }                
        }
    ?>
<!-- php code end -->
	
<form action="" method="POST">
	<center><table width="50%">
		<tr>
			<td>NAME: </td>
			<td class="center"><input type="text" name="Cname" value="<?php echo $cName ?>"></td>
		</tr>
		<tr>
			<td>Fee: </td>
			<td class="center"><input type="text" name="Cfee" value="<?php echo $cFee ?>"></td>
		</tr>
		<tr>
			<td>Start date : </td>
			<td class="center"><input type="date" name="Cstdate" value="<?php echo $cStdate ?>"></td>
		</tr>
		<tr>
			<td>Day : </td>
			<td class="center"><input type="text" name="Cday" value="<?php echo $cDay ?>"></td>
		</tr>
		<tr>
			<td>Time : </td>
			<td class="center"><input type="text" name="Ctime" value="<?php echo $cTime ?>"></td>
		</tr>
		<tr>
			<td>Duration : </td>
			<td class="center"><input type="text" name="Cduration" value="<?php echo $cDuration ?>"></td>
		</tr>
		
		<tr>
			<td colspan="2"><center><input type="submit" name="submit" class="submit" value="update"></input></center></td>
		</tr>
	</table>
</center></form>
</body>
</html>