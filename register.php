<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register Form</title>

    <!-- Font Icon -->
    <link rel="stylesheet" href="fonts/material-icon/css/material-design-iconic-font.min.css">

    <!-- Main css -->
    <link rel="stylesheet" href="css/style.css">
    
   <?php
    $dbconn = mysqli_connect("localhost","root","","academicelite");
    ?>
     <?php
    $dbconn = mysqli_connect("localhost","root","","academicelite");
    ?>
    <?php
        include("dbconn.php");
        if(isset($_POST["submit"]))
        {
            $name = $_POST["rname"];
            $email= $_POST["remail"];
            $password= $_POST["rpassword"];
            $cpw= $_POST["rcpw"];

            $sql = ("select * from register where remail='$email';");

            $result= mysqli_query($dbconn,$sql);
            $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);

            if($count == 1){
                echo "<script>alert('Email is already exit!');</script>";
            }else{
                $query = ("insert into register(rname,remail,rpassword,rcpw) values('$name','$email','$password','$cpw')");
                mysqli_query($dbconn,$query);

                header('location:home1.php');
                echo "<script>alert('Registered Successfully.');</script>";
            }
        }
    ?>

</head>
<body>

    <div class="main">

        <!-- Sign up form -->
        <section class="signup">
            <div class="container">
                <div class="signup-content">
                    <div class="signup-form">
                        <h2 class="form-title">Register</h2>
                        <form method="POST" class="register-form" id="register-form" action="">
                            <div class="form-group">
                                <label for="name"><i class="zmdi zmdi-account material-icons-name"></i></label>
                                <input type="text" name="rname" id="name" placeholder="Your Name"/>
                            </div>
                            <div class="form-group">
                                <label for="email"><i class="zmdi zmdi-email"></i></label>
                                <input type="email" name="remail" id="email" placeholder="Your Email"/>
                            </div>
                            <div class="form-group">
                                <label for="pass"><i class="zmdi zmdi-lock"></i></label>
                                <input type="password" name="rpassword" id="pass" placeholder="Password"/>
                            </div>
                            <div class="form-group">
                                <label for="re-pass"><i class="zmdi zmdi-lock-outline"></i></label>
                                <input type="password" name="rcpw" id="re_pass" placeholder="Repeat your password"/>
                            </div>
                            <div class="form-group">
                                <!-- <input type="checkbox" name="agree-term" id="agree-term" class="agree-term" /> -->
                                <label for="agree-term" class="label-agree-term"><span><span></span></span>Have an account?<a href="register.php" class="term-service" >Click to Login</a></label>
                            </div>
                            <div class="form-group form-button">
                                <input type="submit" name="submit" id="submit" class="form-submit" value="Register"/>
                            </div>
                        </form>
                    </div>
                    <div class="signup-image">
                        <figure><img src="photo/a.jpg" alt="sing up image"></figure>
                        <a href="home1.php" class="signup-image-link">home</a>
                    </div>
                </div>
            </div>
        </section>

    </div>

    <!-- JS -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>