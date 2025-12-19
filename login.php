<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login Form</title>

    <!-- Font Icon -->
    <link rel="stylesheet" href="fonts/material-icon/css/material-design-iconic-font.min.css">

    <!-- Main css -->
    <link rel="stylesheet" href="css/style.css">


</head>
<body>

   <?php
    $dbconn = mysqli_connect("localhost","root","","academicelite");
    ?>
    <?php
        include("dbconn.php");
        if(isset($_POST["submit"]))
         {
            $email= $_POST["remail"];
            $password= $_POST["rpassword"];

           
               $query = ("select * from register where remail='$email' and rpassword='$password';");
               $Adminquery = ("select * from admin where aemail='$email' and apassword='$password';");

               $result = mysqli_query($dbconn,$query);
               $Adminresult = mysqli_query($dbconn,$Adminquery);
               
               $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
               $Adminrow = mysqli_fetch_array($Adminresult,MYSQLI_ASSOC);

               $count = mysqli_num_rows($result);
               $Admincount = mysqli_num_rows($Adminresult);

                  if($count == 1 ){
                     // echo "<script>alert('Login successful!');</script>";
                     header('location:home1.php');
                  }elseif($Admincount == 1){
                    header('location:./admin/showadmins.php');
                  }
                  else{
                     echo "<script>alert(`You don't have an account. Create an account first! `);</script>";
                  }          
            }
           
    ?>
<!-- form start -->
<!-- Sing in  Form -->
<section class="sign-in" style="margin-top:50px;">
            <div class="container">
                <div class="signin-content">
                    <div class="signin-image">
                        <figure><img src="photo/b1.jpg" alt="sing up image"></figure>
                       <a href="register.php" class="signup-image-link"  style="text-decoration:none;">Don't have an account?<span style="text-decoration:underline;">Create an account</span></a>&nbsp;<a href="home1.php">Home</a>
                    </div>

                    <div class="signin-form">
                        <h2 class="form-title">Log in</h2>
                        <form method="POST" class="register-form" id="login-form">
                            <div class="form-group">
                                <label for="your_name"><i class="zmdi zmdi-email"></i></label>
                                <input type="text" name="remail" id="your_email" placeholder="Your Email" required/>
                            </div>
                            <div class="form-group">
                                <label for="your_pass"><i class="zmdi zmdi-lock"></i></label>
                                <input type="password" name="rpassword" id="your_pass" placeholder="Password" required/>
                            </div>
                            <!-- <div class="form-group">
                                <input type="checkbox" name="remember-me" id="remember-me" class="agree-term" />
                                <label for="remember-me" class="label-agree-term"><span><span></span></span>Remember me</label>
                            </div> -->
                            <div class="form-group form-button">
                                <input type="submit" name="submit" id="submit" class="form-submit" value="Log in"/>
                            </div>
                        </form>
                        <!-- <div class="social-login">
                            <span class="social-label">Or login with</span>
                            <ul class="socials">
                                <li><a href="#"><i class="display-flex-center zmdi zmdi-facebook"></i></a></li>
                                <li><a href="#"><i class="display-flex-center zmdi zmdi-twitter"></i></a></li>
                                <li><a href="#"><i class="display-flex-center zmdi zmdi-google"></i></a></li>
                            </ul>
                        </div> -->
                    </div>
                </div>
            </div>
        </section>
