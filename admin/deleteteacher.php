<?php
    $dbconn = mysqli_connect("localhost","root","","academicelite");
    include("../dbconn.php");
    if(isset($_GET['deleteId'])){
        $ID=$_GET['deleteId'];
        $sql= "delete from teacher where tid=$ID";
        $result = mysqli_query($dbconn,$sql);
        if($sql){
            header('location:adminmain.php');
        }else{
            die(mysql_error($dbconn));
        }
    }
?>