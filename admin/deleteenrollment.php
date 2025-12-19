<?php
    $dbconn = mysqli_connect("localhost","root","","academicelite");
    include("../dbconn.php");
    if(isset($_GET['deleteId'])){
        $ID=$_GET['deleteId'];
        $sql= "delete from enrollment where eid=$ID";
        $result = mysqli_query($dbconn,$sql);
        if($sql){
            header('location:showstudents.php');
        }else{
            die(mysql_error($dbconn));
        }
    }
?>