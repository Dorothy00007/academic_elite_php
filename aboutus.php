<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>aboutus</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">
</head>
<style type="text/css">

  
#navbar{
        overflow: hidden;
        z-index: 10;
        margin-bottom: 10px;
    }
    #navbar a{
        color: black;
        text-align: center;
        font-size: 20px;
        text-decoration: none;
        transition: color.5s;
        margin: 0;
    }
    #navbar a:hover{
        color:red;
    }

    .sticky{
        position: fixed;
        top: 0;
        width: 100%;
    }
    /* nav end */

.ig{
width: 150px;
padding: 10px;
border-radius: 50%;
background-color: #854af4;
margin-top: 10px;
}
.aboutush1{
font-size: 60px;
padding-top: 3px;
font-family: 'Fredoka One', cursive;
margin-top: 3px;
}
.container p{
line-height: 30px;
font-size: 20px;
font-family: sans-serif;
color: #444;
padding-top: 20px;
}
.icon i{
font-size: 25px;
padding: 10px;
color: #854af4;
border-radius: 50%;
background-color: #dcd4d4ad;
margin: 20px 5px;
cursor: pointer;
margin-top: 2px;
}
.icon i:hover
{
background-color: #f44336;
color: #fff;
}
.btn
{
width: 250px;
height: 55px;
background-color: #854af4;
border: none;
font-size: 18px;
color: #fff;
border-radius: 50px;
cursor: pointer;
font-weight: bold;
}
.btn2
{
width: 250px;
height: 55px;
background-color: transparent;
border: 2px solid #854af4;
font-size: 18px;
color: #854af4;
border-radius: 50px;
cursor: pointer;
font-weight: bold;
}
.btn2:hover
{
background-color: #f44336;
color: #fff;
}
.container {
  position: relative;
  text-align: center;
  color: black;
}
.centered {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
}

</style>
<body>
    <!-- top menu bar start -->
    <nav id="top">

<div style="background-image: linear-gradient(to left top, #864af4, #8e42e7, #943bda, #9833cd, #9b2cc0);
    padding: 15px;"  id="navbar"><b style="color: rgb(255, 247, 2);font-size: 40px;text-shadow: 1px 3px 5px rgb(66, 57, 57);font-family: 'Changa', sans-serif; ">Academic Elite</b>
  <div style="float:right;padding: 15px;">
    <a href="home1.php" title="Go To Our Home Page" >Home |&nbsp;&nbsp;</a>
    <a href="#courseheader">Courses |&nbsp;&nbsp;</a>
    <a href="#trainnerheader">Teachers |&nbsp;&nbsp;</a>
    <a href="aboutus.php" >About Us |&nbsp;&nbsp;</a>
  </div>
</div>

</nav>
<!-- top	menu bar end -->
<div class="container">
  <img src="./photo/b.jpg" alt="Snow" style="width:100%;">
  <div class="centered">
    <img src="./photo/a.jpg" class="ig">
  <h1 class="aboutush1">About Us</h1>
      <p>We help education to turn their ideas into internatinal students. We try to be the best language class has always been good news. Which to this day has served me very well!</p>
<div class="icon">
<ion-icon name="logo-facebook"></ion-icon>
<ion-icon name="logo-instagram"></ion-icon>
<ion-icon name="logo-twitter"></ion-icon>
</div>

<button class="btn"><a href="mailto:academicelite@gmail.com" style="text-decoration: none; color: black;">academicelite@gmail.com</a></button>
<!-- <button class="btn"><a href="tele:+95 0995520518" style="text-decoration: none; color: black;">Contact us</a></button> -->

<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</div>
</div>


<script type="text/javascript">
    
    // sticky navigation var start

        	window.onscroll = function() {myFunction()};

            var navbar = document.getElementById("navbar");
            var sticky = navbar.offsetTop;

            function myFunction() {
            if (window.pageYOffset >= sticky) {
                navbar.classList.add("sticky")
            } else {
                navbar.classList.remove("sticky");
            }
            }

    // sticky navigation var end

    </script>
</body>
</html>
