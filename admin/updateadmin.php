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
        $sql = "select* from admin where aid=$ID";
        $result = mysqli_query($dbconn,$sql);
        $row = mysqli_fetch_assoc($result);
        $ID = $row['aid'];
        $aName = $row['aname'];
        $aEmail= $row['aemail'];
        $aPassword = $row['apassword'];

        if(isset($_POST['submit']))
        {
            $AName = $_POST['Aname'];
            $AEmail = $_POST['Aemail'];
            $APassword = $_POST['Apassword'];

            $query = "update admin set aid=$ID , aname = '$AName' , aemail = '$AEmail' , apassword = '$APassword' where aid=$ID";

            mysqli_query($dbconn,$query);

            if($query == true){

                header('location:showadmins.php');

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
			<td class="center"><input type="text" name="Aname" value="<?php echo $aName ?>"></td>
		</tr>
		<tr>
			<td>EMAIL: </td>
			<td class="center"><input type="email" name="Aemail" value="<?php echo $aEmail ?>"></td>
		</tr>
		<tr>
			<td>Password: </td>
			<td class="center"><input type="text" name="Apassword"  value="<?php echo $aPassword ?>"></td>
		</tr>
		
		<tr>
			<td colspan="2"><center><input type="submit" name="submit" class="submit" value="update"></input></center></td>
		</tr>
	</table>
</center></form>
</body>
</html>