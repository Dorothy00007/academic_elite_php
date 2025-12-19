<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>enrollement form</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css">
<link rel="stylesheet" href="./css/form.css">


</head>
<body>

<!-- php code start -->

   <?php
    $dbconn = mysqli_connect("localhost","root","","academicelite");
    ?>
    <?php
        include("dbconn.php");
        if(isset($_POST["submit"]))
        {
            $ename = $_POST["ename"];
            $eemail= $_POST["eemail"];
            $ephone= $_POST["ephone"];
            $ecourse= $_POST["ecourse"];
            $eaddress = $_POST["eaddress"];
            $edate = date('Y/m/d');
            $sql = ("select cstdate from course where cname='Pre-intermediate'");
            $deadline = mysqli_query($dbconn,$sql);

            $re=mysqli_query($dbconn,"select count(eid) as total from enrollment where ecourse='Pre-intermediate';");
            $count=mysqli_fetch_assoc($re);
            $stcount= $count['total'];

            if($stcount < 50 ){
               if($edate < $deadline ){
                  $query = ("insert into enrollment(ename,eemail,ephone,ecourse,eaddress,edate) values('$ename','$eemail','$ephone','$ecourse','$eaddress','$edate')");
                  mysqli_query($dbconn,$query);
                  if($query == true ){
                     // echo "<script>alert('You enrolled successfully');</script>";
                     echo "<script>alert(`You can't enroll the course because due date is over.`);</script>";

                  }
               }else{
                  echo "<script>alert(`You can't enroll the course because due date is over.`);</script>";
               }
            }else{
               echo "<script>alert(`The course you enrolled is full. You can try in the next time. Thank You!`);</script>";
            }
         }
    ?>
<!-- php code end -->

<!-- form start -->
<div class="container">
<!-- top menu bar start -->
	<nav id="top">

<div style="padding: 15px;"  id="navbar"><b style="color: black;font-size: 40px;text-shadow: 1px 3px 5px rgb(66, 57, 57);font-family: 'Changa', sans-serif; ">Academic Elite</b>
   <div style="float:right;padding: 15px;">
      <a style="color:black;" href="home1.php" title="Go To Our Home Page">Home</a>
   </div>
</div>

</nav>
<!-- top	menu bar end -->
      <div class="text">
         Enrollment Form
      </div>
      <form action="" method="POST">
         <div class="form-row">
            <div class="input-data">
               <input type="text" name="ename" required autocomplete="off">
               <div class="underline"></div>
               <label for="">Name</label>
            </div>
         </div>
         <div class="form-row">
            <div class="input-data">
               <input type="email" name="eemail" required autocomplete="off">
               <div class="underline"></div>
               <label for="">Email Address</label>
            </div>
         </div>
         <div class="form-row">
            <div class="input-data">
               <input type="text" name="ephone" maxlength="11" minlength="11" required>
               <div class="underline"></div>
               <label for="">Phone number</label>
            </div>
         </div>
         <div class="form-row">
            <div class="input-data">
               <input type="text" name="ecourse" value="Pre-intermediate">
               <div class="underline"></div>
               <label for="">Course</label>
            </div>
         </div>
         <div class="form-row">
            <div class="input-data textarea">
               <textarea rows="8" cols="80" name="eaddress" required autocomplete="off"></textarea>
               <br />
               <div class="underline"></div>
               <label for="">Address</label>
               <br />
            </div>
         </div>
        
         <div class="form-row submit-btn">
            <div class="input-data">
               <div class="inner"></div>
               <input type="submit" name="submit" value="submit">
            </div>
            <div class="input-data">
                <div class="inner"></div>
                <input type="reset" value="cancel">
             </div>
         </div>
      </form>
      </div>
<!-- form end -->
  
</body>
</html>
