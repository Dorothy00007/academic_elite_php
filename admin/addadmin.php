<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>addadmin</title>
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
<!-- admin navigation end -->
<!-- insert php code start -->

    <?php
    $db = mysqli_connect('localhost','root','','academicelite');
    ?>
    <?php
    $dbconn = mysqli_connect("localhost","root","","academicelite");
    ?>
    <?php
        include("../dbconn.php");
        if(isset($_POST["submit"]))
        {
            $aname = $_POST["aname"];
            $aemail= $_POST["aemail"];
            $apassword= $_POST["apassword"];

            $query = ("insert into admin(aname,aemail,apassword) values('$aname','$aemail','$apassword')");

            mysqli_query($dbconn,$query);
            
            if($query == true){
                header('location:showadmins.php');
            }else{
                echo "<script>alert('failed to insert');</script>";
            }
        }
    ?>
<!-- insert php code end -->

<form action="" method="POST">
	<center><table width="50%">
		<tr><td>NAME: </td>
			<td class="center"><input type="text" name="aname"></td>
		</tr>
		<tr><td>Email: </td>
			<td class="center"><input type="email" name="aemail"></td>
		</tr>
		<tr><td>Password: </td>
			<td class="center"><input type="password" name="apassword" ></td>
		</tr>
		<tr>
			<td colspan="2"><center><input type="submit" name="submit" class="submit" value="SAVE"></input></center></td>
		</tr>
	</table>
</center></form>

<script>

// sticky navigation var start

    window.onscroll = function() {myFunction()};

    var navbar = document.getElementById("openbtn");
    var sticky = navbar.offsetTop;

    function myFunction() {
    if (window.pageYOffset >= sticky) {
        navbar.classList.add("sticky");
    } else {
        navbar.classList.remove("sticky");
    }
    }

// sticky navigation var end

</script>
</body>
</html>