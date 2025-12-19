<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>showcourses</title>

    <!-- css file -->
    <link rel="stylesheet" href="adminmain.css">

    <!-- js file -->
    <script src="../js/adminmain.js"></script>

    <!-- fontawesome -->
    <link rel="stylesheet" href="../libs/fontawesome-free-6.4.2-web/css/all.css">


</head>
<body>
    <!-- admin navigation start  -->
    <div id="openbtn">
  <button class="openbtn" onclick="openNav()">☰ Admin </button>
</div> 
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

 
<!-- admin navigation end -->
<!-- course table start -->
<div>
      <table width="90%" align="center" class="table4">
            <tr>
              <th colspan="8">Course</th>
            </tr>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Fee</th>
                <th>Start Date</th>
                <th>Day</th>
                <th>Time</th>
                <th>Duration</th>
                <th>Update/Delete</th>


            </tr>

            <?php
            include("../dbconn.php");
            $query = "select * from course";

            $result =  mysqli_query($dbconn,$query);
            if($result){
                while($row = mysqli_fetch_assoc($result)){
                    $ID= $row['cid'];
                    $Name= $row['cname'];
                    $Fee= $row['cfee'];
                    $Date= $row['cstdate'];
                    $Day= $row['cday'];
                    $Time= $row['ctime'];
                    $Duration= $row['cduration'];
                    
                    echo '<tr align=center>
                    <td>'.$ID.'</td>
                    <td>'.$Name.'</td>
                    <td>'.$Fee.'</td>
                    <td>'.$Date.'</td>
                    <td>'.$Day.'</td>
                    <td>'.$Time.'</td>
                    <td>'.$Duration.'</td>


                    <td>
                        <button class="update">
                            <a href="updatecourse.php? updateId='.$ID.'"><i class="fa-solid fa-pen-to-square"></i></a>
                        </button>
                        <button class="delete">
                            <a href="deletecourse.php? deleteId='.$ID.'" onclick="return confirm(`Do you really want to delete this course?`)"><i class="fa-solid fa-trash-can"></i></a>
                        </button>
                    </td>
                    </tr>';
                }
            }
          ?>
        </table>
      </div>
<!-- course table end -->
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