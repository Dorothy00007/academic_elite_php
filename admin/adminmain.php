<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin</title>

    <!-- css file -->
    <link rel="stylesheet" href="adminmain.css">

    <!-- js file -->
    <script src="../js/adminmain.js"></script>

    <!-- fontawesome -->
    <link rel="stylesheet" href="../libs/fontawesome-free-6.4.2-web/css/all.css">

</head>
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

  <!-- register table start  -->
    <div>
      <table width="90%" align="center" class="table1">
          <tr>
            <th colspan="5">Register Table</th>
          </tr>
          <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Password</th>
              <th>Comfirm Password</th>

          </tr>

          <?php
          include("../dbconn.php");
          $query = "select * from register";

          $result =  mysqli_query($dbconn,$query);
          if($result){
              while($row = mysqli_fetch_assoc($result)){
                  $ID= $row['rid'];
                  $Name= $row['rname'];
                  $Email= $row['remail'];
                  $Password= $row['rpassword'];
                  $CPassword= $row['rcpw'];

                  
                  echo '<tr align=center>
                  <td>'.$ID.'</td>
                  <td>'.$Name.'</td>
                  <td>'.$Email.'</td>
                  <td>'.$Password.'</td>
                  <td>'.$CPassword.'</td>

                  </tr>';
                  // <td>
                  //     <button class="update">
                  //         <a href="updateForm.php? updateId='.$ID.'"><i class="fa-solid fa-pen-to-square"></i></a>
                  //     </button>
                  //     <button class="delete">
                  //         <a href="deleteForm.php? deleteId='.$ID.'"><i class="fa-solid fa-trash-can"></i></a>
                  //     </button>
                  // </td>
              }
          }
        ?>
      </table>
    </div>
      <!-- register table end  -->

      <!-- enrollment table start  -->
      <div>
        <table width="90%" align="center" class="table2">
            <tr>
              <th colspan="7">Enrollment</th>
            </tr>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Address</th>
                <th></th>

            </tr>

            <?php
            include("../dbconn.php");
            $query = "select * from enrollment";

            $result =  mysqli_query($dbconn,$query);
            if($result){
                while($row = mysqli_fetch_assoc($result)){
                    $ID= $row['eid'];
                    $Name= $row['ename'];
                    $Email= $row['eemail'];
                    $Phone= $row['ephone'];
                    $Course= $row['ecourse'];
                    $Address= $row['eaddress'];
                    
                    echo '<tr align=center>
                    <td>'.$ID.'</td>
                    <td>'.$Name.'</td>
                    <td>'.$Email.'</td>
                    <td>'.$Phone.'</td>
                    <td>'.$Course.'</td>
                    <td>'.$Address.'</td>

                    <td>
                        <button class="update">
                            <a href="updateenrollment.php? updateId='.$ID.'"><i class="fa-solid fa-pen-to-square"></i></a>
                        </button>
                        <button class="delete">
                            <a href="deleteenrollment.php? deleteId='.$ID.'"><i class="fa-solid fa-trash-can"></i></a>
                        </button>
                    </td>
                    </tr>';
                }
            }
          ?>
        </table>
      </div>
      <!-- enrollment table end  -->
      <!-- techer table start  -->
      <div>
        <table width="90%" align="center" class="table3">
            <tr>
              <th colspan="9">Teachers</th>
            </tr>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>NRC</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Address</th>
                <th>Salary</th>
                <th></th>

            </tr>

            <?php
            include("../dbconn.php");
            $query = "select * from teacher";

            $result =  mysqli_query($dbconn,$query);
            if($result){
                while($row = mysqli_fetch_assoc($result)){
                    $ID= $row['tid'];
                    $Name= $row['tname'];
                    $Email= $row['temail'];
                    $Nrc= $row['tnrc'];
                    $Phone= $row['tphone'];
                    $Course= $row['tcourse'];
                    $Address= $row['taddress'];
                    $Salary= $row['tsalary'];

                    
                    echo '<tr align=center>
                    <td>'.$ID.'</td>
                    <td>'.$Name.'</td>
                    <td>'.$Email.'</td>
                    <td>'.$Nrc.'</td>
                    <td>'.$Phone.'</td>
                    <td>'.$Course.'</td>
                    <td>'.$Address.'</td>
                    <td>'.$Salary.'</td>


                    <td>
                        <button class="update">
                            <a href="updateteacher.php? updateId='.$ID.'"><i class="fa-solid fa-pen-to-square"></i></a>
                        </button>
                        <button class="delete">
                            <a href="deleteteacher.php? deleteId='.$ID.'"><i class="fa-solid fa-trash-can"></i></a>
                        </button>
                    </td>
                    </tr>';
                }
            }
          ?>
        </table>
      </div>
      <!-- techer table end  -->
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
                <th></th>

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
                            <a href="deletecourse.php? deleteId='.$ID.'"><i class="fa-solid fa-trash-can"></i></a>
                        </button>
                    </td>
                    </tr>';
                }
            }
          ?>
        </table>
      </div>
      <!-- course table end -->
  <!-- admin table start  -->
    <div>
      <table width="90%" align="center" class="table1">
          <tr>
            <th colspan="5">Admin</th>
          </tr>
          <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Password</th>
              <th></th>

          </tr>

          <?php
          include("../dbconn.php");
          $query = "select * from admin";

          $result =  mysqli_query($dbconn,$query);
          if($result){
              while($row = mysqli_fetch_assoc($result)){
                  $ID= $row['aid'];
                  $Name= $row['aname'];
                  $Email= $row['aemail'];
                  $Password= $row['apassword'];

                  
                  echo '<tr align=center>
                  <td>'.$ID.'</td>
                  <td>'.$Name.'</td>
                  <td>'.$Email.'</td>
                  <td>'.$Password.'</td>

                  <td>
                      <button class="update">
                          <a href="updateadmin.php? updateId='.$ID.'"><i class="fa-solid fa-pen-to-square"></i></a>
                      </button>
                      <button class="delete">
                          <a href="deleteadmin.php? deleteId='.$ID.'"><i class="fa-solid fa-trash-can"></i></a>
                      </button>
                  </td>
                  </tr>';
              }
          }
        ?>
      </table>
    </div>
      <!-- admin table end  -->







      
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
