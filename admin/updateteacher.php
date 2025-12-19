<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>updateteacher</title>
	<!-- css file -->
    <link rel="stylesheet" href="adminmain.css">

    <!-- js file -->
    <script src="../js/adminmain.js"></script>

   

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
        $sql = "select* from teacher where tid=$ID";

        $result = mysqli_query($dbconn,$sql);
        $row = mysqli_fetch_assoc($result);
        $ID = $row['tid'];
        $tImg = $row['timg'];
        $tName = $row['tname'];
        $tEmail= $row['temail'];
        $tNrc= $row['tnrc'];
        $tPhone = $row['tphone'];
        $tCourse = $row['tcourse'];
        $tAddress = $row['taddress'];
        $tSalary = $row['tsalary'];


        if(isset($_POST['submit']))
        {
            $TImg = $_POST['Timg'];
            $TName = $_POST['Tname'];
            $TEmail = $_POST['Temail'];
            $TNrc = $_POST['Tnrc'];
            $TPhone = $_POST['Tphone'];
            $TCourse = $_POST['Tcourse'];
            $TAddress = $_POST['Taddress'];
            $TSalary = $_POST['Tsalary'];

			$filename = $_FILES["Timg"]["name"];
			$tempname = $_FILES["Timg"]["tmp_name"];
			$folder= "../photo/".$filename;

          $query = "update teacher set tid=$ID , timg = '$filename', tname = '$TName' , temail = '$TEmail' , tnrc = '$TNrc', tphone = '$TPhone' , tcourse = '$TCourse', taddress = '$TAddress' , tsalary='$TSalary' where tid=$ID";

            mysqli_query($dbconn,$query);

            if($tempname != ""){
              move_uploaded_file($tempname , $folder);
              $query = "update teacher set tid=$ID , timg = '$TImg', tname = '$TName' , temail = '$TEmail' , tnrc = '$TNrc', tphone = '$TPhone' , tcourse = '$TCourse', taddress = '$TAddress' , tsalary='$TSalary' where tid=$ID";
 
            }

            if($query == true){

                header('location:showteachers.php');

            }else{
                header('location:updateteachers.php');
            }            
        }
    ?>
<!-- php code end -->
	
<form action="" method="POST" enctype="multipart/form-data">
	<center><table width="50%">
		<tr>
			<td>Image: </td>
			<td class="center"><input type="file" name="Timg" value="<?php echo $tImg; ?>"></td>
		</tr>
		<tr>
			<td>NAME: </td>
			<td class="center"><input type="text" name="Tname" value="<?php echo $tName ?>"></td>
		</tr>
		<tr>
			<td>EMAIL: </td>
			<td class="center"><input type="email" name="Temail" value="<?php echo $tEmail ?>"></td>
		</tr>
		<tr>
			<td>NRC: </td>
			<td class="center"><input type="text" name="Tnrc" value="<?php echo $tNrc ?>"></td>
		</tr>
		<tr>
			<td>PHONE NUMBER: </td>
			<td class="center"><input type="text" name="Tphone"  value="<?php echo $tPhone ?>"></td>
		</tr>
		<tr>
			<td>COURSE: </td>
			<td class="center"><input type="text" name="Tcourse" value="<?php echo $tCourse ?>"></td>
		</tr>
		<tr>
			<td>ADDRESS: </td>
			<td class="center"><input type="text" name="Taddress"  value="<?php echo $tAddress ?>"></td>
		</tr>
		<tr>
			<td>Salary: </td>
			<td class="center"><input type="text" name="Tsalary"  value="<?php echo $tSalary ?>"></td>
		</tr>
		<tr>
			<td colspan="2"><center><input type="submit" name="submit" class="submit" value="update"></input></center></td>
		</tr>
	</table>
</center></form>
</body>
</html>