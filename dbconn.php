<?php
    $dbconn=mysqli_connect("localhost","root","","academicelite");
    if($dbconn==true){
        // echo "database is connected";
    }else{
        die("Error:".mysqli_connect_error($dbconn));
    }
?>