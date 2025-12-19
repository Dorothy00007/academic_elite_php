<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>showpreintermediate</title>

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

      <!-- enrollment table start  -->
      <div>
        <table width="90%" align="center" class="table1">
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
                <th>Update/Delete</th>


            </tr>

            <?php
            include("../dbconn.php");
            $query = "select * from enrollment where ecourse='Pre-intermediate'";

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
                            <a href="deleteenrollment.php? deleteId='.$ID.'" onclick="return confirm(`Do you really want to delete this Enrollment?`)"><i class="fa-solid fa-trash-can"></i></a>
                        </button>
                    </td>
                    </tr>';
                }
            }
          ?>
        </table>
      </div>
      <!-- enrollment table end  -->      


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