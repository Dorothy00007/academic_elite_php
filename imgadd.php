<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form method="POST" action="" enctype="multipart/form-data">
        <input type="file" name="uploadfile" value="" />
        <button type="submit" name="upload">UPLOAD</button>
    </form>

    <?php
        include("dbconn.php");
        if(isset($_POST['upload'])){
            $filename = $_FILES["uploadfile"]["name"];
            $tempname = $_FILES["uploadfile"]["tmp_name"];
            $folder= "./photo/".$filename;

            $sql = "insert into imagetable (filename) values ('$filename')";
            mysqli_query($dbconn,$sql);

            if(move_uploaded_file($tempname,$folder)){
                echo "<h3>Image uploaded successfully!</h3>";
            }else{
                echo "<h3>Failed to upload image!</h3>";
            }
        }
    ?>

    <?php
        
        $query = "select* from imagetable";
        $result= mysqli_query($dbconn,$query);

        while($data = mysqli_fetch_assoc($result)){
    ?>
        <img src="./photo/<?php echo $data['filename']; ?>">

    <?php
        }
    ?>
</body>
</html>