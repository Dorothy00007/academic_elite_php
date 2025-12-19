<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>updateenrollment</title>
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
        $sql = "select* from enrollment where eid=$ID";
        $result = mysqli_query($dbconn,$sql);
        $row = mysqli_fetch_assoc($result);
        $ID = $row['eid'];
        $eName = $row['ename'];
        $eEmail= $row['eemail'];
        $ePhone = $row['ephone'];
        $eCourse = $row['ecourse'];
        $eAddress = $row['eaddress'];

        if(isset($_POST['submit']))
        {
            $EName = $_POST['Ename'];
            $EEmail = $_POST['Eemail'];
            $EPhone = $_POST['Ephone'];
            $ECourse = $_POST['Ecourse'];
            $EAddress = $_POST['Eaddress'];

            $query = "update enrollment set eid=$ID , ename = '$EName' , eemail = '$EEmail' , ephone = '$EPhone' , ecourse = '$ECourse', eaddress = '$EAddress' where eid=$ID";

            mysqli_query($dbconn,$query);

            if($query == true){
                header('location:showstudents.php');

            }else{
                header('location:updateenrollment.php');
            }            
        }
    ?>
<!-- php code end -->
	
<form action="" method="POST">
	<center><table width="50%">
		<tr>
			<td>NAME: </td>
			<td class="center"><input type="text" name="Ename" value="<?php echo $eName ?>"></td>
		</tr>
		<tr>
			<td>EMAIL: </td>
			<td class="center"><input type="email" name="Eemail" value="<?php echo $eEmail ?>"></td>
		</tr>
		<tr>
			<td>PHONE NUMBER: </td>
			<td class="center"><input type="text" name="Ephone"  value="<?php echo $ePhone ?>"></td>
		</tr>
		<tr>
			<td>COURSE: </td>
			<td class="center"><input type="text" name="Ecourse" value="<?php echo $eCourse ?>"></td>
		</tr>
		<tr>
			<td>ADDRESS: </td>
			<td class="center"><input type="text" name="Eaddress"  value="<?php echo $eAddress ?>"></td>
		</tr>
		<tr>
			<td colspan="2"><center><input type="submit" name="submit" class="submit" value="update"></input></center></td>
		</tr>
	</table>
</center></form>
</body>
</html>