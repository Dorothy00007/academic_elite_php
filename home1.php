<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>
    <link rel="stylesheet" href="./css/home.css"/>
    <!-- bootstrap file -->
    <!-- <link href="./libs/download/css/bootstrap.min.css" rel="stylesheet" > -->

    <!-- fontawesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
        
</head>
<body>

<div id="bodydiv">
    <!-- top menu bar start -->
	<nav id="top">

		<div style="background-image: linear-gradient(to left top, #864af4, #8e42e7, #943bda, #9833cd, #9b2cc0);
        padding: 15px;"  id="navbar"><b style="color: rgb(255, 247, 2);font-size: 40px;text-shadow: 1px 3px 5px rgb(66, 57, 57);font-family: 'Changa', sans-serif; ">Academic Elite</b>
			<div style="float:right;padding: 15px;">
				<a href="home1.php" title="Go To Our Home Page" >Home |&nbsp;&nbsp;</a>
				<a href="#courseheader">Courses |&nbsp;&nbsp;</a>
				<a href="#trainnerheader">Teachers |&nbsp;&nbsp;</a>
				<a href="#contact" >Contact Us |&nbsp;&nbsp;</a>
			</div>
		</div>
	
	</nav>
	<!-- top	menu bar end -->
    
    <!-- image division start -->

    <div>
        <p id="imgletter">"Knowledge of <span style="font-size: 50px;font-weight: bold;">Language</span> is<br/> the <span style="font-size: 50px;font-weight: bold;">doorway</span> to <br/><span style="font-size: 50px;font-weight: bold;">Wisdom</span>." <br/>
            <span class="btn"><a href="login.php">Login</a></span>
        </p>
        
        <div id="imgdiv">
            <img src="./photo/3.jpg" />
        </div>
    </div>
    <!-- image division end -->
    <!-- second herosection start  -->
    <nav id="secondhero">
        <div>
            <div class="secondheroimg">
                <span><i style="color: rgb(234, 255, 3);font-size: 25px;">Learn English with</i> <br/>Certified English Teachers</span>
               
            </div>
            <div class="secondheroletter">
                <p><span>Academic Elite English</span><br>gives you guaranteed results
                    <section class="secondheroul">
                        <ul>
                            <li><i>&star;</i>  A proven method with guaranteed results</li>
                            <li><i>&star;</i>  Small Class Sizes with Certified Foreign Teachers</li>
                            <li><i>&star;</i>  Weekly social classes to improve English skills</li>
                            <li><i>&star;</i>  Study at your own pace. (In-center)</li>
                        </ul>
                        <p>At Academic Elite English, we’ve helped more than one thousand students achieve their goals. Whether you are a beginner or a more advanced English speaker, our unique and proven method will help you learn, progress and improve.</p>
                    </section>
                </p>
                
                
            </div>

        </div>
    </nav>
    <!-- second herosection end  -->
    <!-- course nav start -->
   
    <nav id="coursenav">
        <!-- course header start -->
            <div id="courseheader">
                <p style="text-align: left;">Planning to Study English with your lifstyle and schedule?</p>
                <br>
                <h1>Choose Your Course Plan !</h1>
            </div>
        <!-- course header end -->
        <center>
        <div class="course" id="course">
                <!-- course table php start -->
                <?php
                $i=1;

                include("dbconn.php");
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
            
        
            echo '<div class="courseprice">
                <div class="levelheader levelheader-color'.$i.' id="levelheader'.$i.'">'.$Name.'</div>
                <hr/>
                <div class="price">
                    <form>
                    <table>
                        <tr>
                            <td>Fee</td>
                            <td>&#8594; '.$Fee.' MMK</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Start Date</td>
                            <td>&#8594; '.$Date.'</td>
                        </tr>
                        <tr>
                            <td>Day</td>
                            <td>&#8594; '.$Day.'</td>
                        </tr>
                        <tr>
                            <td>Time</td>
                            <td>&#8594; '.$Time.'</td>
                        </tr>
                        <tr>
                            <td>Duration</td>
                            <td>&#8594; '.$Duration.' months</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <input type="submit" id="formsubmit1" class="formsubmit" name="submit" formaction="form'.$i.'.php" value="Enroll now" />
                            </td>
                            <td></td>
                            
                        </tr>
                        
                        
                    </table>
                    </form>
                </div>
            </div>';
                 
                $i++;
                    }
                }  
            ?>  
                <!-- course table php end -->
       
        </div>
        </center>
    </nav>
    <!-- course nav end -->

    <!-- adv start -->
    <div id="advdiv">
        
        <div class="advimg">
            <img src="./photo/11.jpg"/>
        </div>
        <div class="advletter">
            <p>How you learn with<br><i>Academic Elite English?</i></p>
            <ol>
                <li class="lisytle">Watch and learn
                    <ul>
                        <li>Immerse yourself in English with our TV services</li>
                        <li>Learn to listen and speak in flexible lessons
                        </li>
                    </ul>
                </li>
                <li class="lisytle">Practice, pronounce and speak
                    <ul>
                        <li>Improve with interactive exercises</li>
                        <li>Speak real-world English in small classes</li>
                    </ul>
                </li>
                <li class="lisytle">Personalized feedback
                    <ul>
                        <li>Get the focused, expert feedback you need</li>
                        <li>Enjoy a high-performance education platform</li>
                    </ul>
                </li>
            </ol>
        </div>
    </div>
    <hr/>
    <!-- adv end -->    
    <!-- teachers table start -->
    <div class="trainnerdiv">
        <h1 id="trainnerheader">Teachers</h1>
        <!-- teacher php code start -->
        <div class="trainnergp">
        <?php

                include("dbconn.php");
                $query = "select * from teacher";
                
                $result =  mysqli_query($dbconn,$query);
                if($result){
                    while($row = mysqli_fetch_assoc($result)){
                        $ID= $row['tid'];
                        $Img= $row['timg'];
                        $Name= $row['tname'];
                        $Email= $row['temail'];
                        $Nrc= $row['tnrc'];
                        $Phone= $row['tphone'];
                        $Course= $row['tcourse'];
                        $Address= $row['taddress'];
                        $Salary= $row['tsalary'];
                                            
        echo '
            <div class="trainner">
                <div class="trainnerphoto">
                    <img src="./photo/'.$Img.'"/>
                </div>
                <div class="trainnerdetail">
                    <h3 class="" style="color:black;">'.$Name.'</h3><br><br>
                    <i>Email:</i>
                    <span class="" style="color: rgb(20, 1, 1);">'.$Email.'</span><br>
                    <i>Course:</i>
                    <span class="" style="color: rgb(20, 1, 1);">'.$Course.'</span><br>
                    <i>Address:</i>
                    <span class="" style="color: rgb(20, 1, 1);">'.$Address.'</span>

                </div>
            </div>';
        }
    }
?>
    </div>
</div>
<!-- teacher table php end -->
    <!-- teachers profiles end -->

    <!-- location start -->
    <div class="contact">
        <h1 id="contact">Contact Us</h1>
        <div class="location-get">
                        
            <div class="leftlocationdiv">
                
                <div class="location-card">
                    <div class="card-header">
                        <h5>Location</h5>
                    </div>
                    <div class="card-body">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d120845.49877393921!2d95.17732337985137!3d18.82390235297213!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c783517b0d8175%3A0xbbf05c6480b8648e!2sPyay!5e0!3m2!1sen!2smm!4v1707150539061!5m2!1sen!2smm" width="100%" height="350px" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <div class="card-footer">
                        <p>Phone: 0993994604</p>
                        <p>Email: academicelite@english.com</p>
                        <p>Address: No.123, Aung San St, Pyay Myanmar.</p>
                    </div>
                </div>

            </div>
        <!-- about us start -->
            <div class="rightdiv">
                <h1 style="font-size:3em;margin-top:50px;color:black;"> The right course.<br>The right price.</h1>
                
                <blockquote>We'll create an English course plan for you based on your ambition, your availability, and your budget.Contact us today for your personalized course quote. All our course plans are based on our proven guaranteed learning method. Watch our educational TV series, study interactive lessons and join our small group classes with a maximum of 3 other students at the same level or 1-1 classes with highly-qualified teachers. Get the complete flexibility to study both online and in-person with full support from our highly-qualified teachers and coaches. Access our schools total English environment to improve your fluency.</blockquote>
            </div>

            
        </div>
    </div>
    <div>
        
    </div>
    <!-- location end -->
    
    <!-- information for students nav start -->
	<nav id="footergrid">

        <div>
            <img src="./photo/reading-book.png">
            <h3>Create your plan</h3>
            <br>
            <p>Our proven method guarantees you'll make progress. All you need to decide is what level you want to reach and where you want to study.</p>
        </div>

        <div>
            <img src="./photo/mastery.png">
            <h3>Set your goals</h3>
            <br>
            <p>Our staff will help you define your English goals and objectives, so we can develop a personalized course plan that will make sure that you reach the level you need.</p>
        </div>

        <div>
            <img src="./photo/book.png">
            <h3>Choose the right course</h3>
            <br>
            <p>Both your time and money are valuable. So, you need a course that delivers results. We talk to you before you join us to create a learning plan that is the best fit for you</p>
        </div>

        <div>
            <img src="./photo/idea.png">
            <h3>Assess your level</h3>
            <br>
            <br>
            <p>Book an appointment with one of our educational experts. We'll give you a free English assessment to find out your exact level.</p>
        </div>
    </nav>

<!-- information for students nav end -->
<!-- footer nav start -->

    
  <nav id="footer">
    <div>
      <center><table class="tb" width="90%" align="center">
      <tr>
        <th>Courses</th>
        <th></th>
        <th>Skill</th>
        <th></th>
        <th>Contact us</th>
        
      </tr>
      <tr>
        <td>
        <a href="#course">Elementary</a><br><br>
        <a href="#course">Pre-Intermediate</a><br><br>
        <a href="#course">Intermediate</a><br><br>
        <a href="#course">Upper-Intermediate</a><br><br>
        <a href="#course">Advanced</a><br><br>
        <a href="#course">Mastery</a><br><br>
            
        </td>
        <td>
          
        </td>
        <td>
          Reading<br><br>
          Writing<br><br>
          Listening<br><br>
          Speaking<br><br>
        </td>
        <td>
          
        </td>
        
        <td>
          <a href="mailto:brighteducation7@gmail.com"><i class="fa-sharp fa-solid fa-envelope" style="color: #edf3fd;"></i>&nbsp;&nbsp;www.academicelite.com</a>
          <br><br>
          <a href="http://www.facebook.com"><i class="fab fa-facebook-square" style="color: #edf3fd;"></i>&nbsp;&nbsp;Academic Elite Facebook Page</a>
          <br><br>
          <a href="http://www.twitter.com"><i class="fa-brands fa-twitter" style="color: #edf3fd;"></i>&nbsp;&nbsp;Academic Elite</a>
          <br><br>
          <a href=""><i class="fa-sharp fa-solid fa-paper-plane" style="color: #e4ebf7;"></i>&nbsp;&nbsp;09-424 605 805</a><br><br>
          <a href="tel:09961454036"><i class="fa-solid fa-mobile" style="color: #ebf2ff;"></i>&nbsp;&nbsp;&nbsp;09-953 994 604</a>
          <br><br>
          <a href="tel:05311958"><i class="fa-sharp fa-solid fa-phone" style="color: #eaf0fb;"></i>&nbsp;&nbsp;053-11958</a>
        
        </td>
        
      </tr>
      </table></center>
      <div id="cpyfoot">
        <strong>academicelite</strong>&nbsp;&copy;copyright 2024<br>

      </div>
    </div>
  </nav>
<!-- footer nav end -->


</div>
<!-- body div end -->


    <!-- bootstrap js file -->
    <!-- <script src="./libs/download/js/bootstrap.bundle.min.js" ></script> -->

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