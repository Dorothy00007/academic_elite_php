<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<style type="text/css">
	
	form{
		margin-top:40px;
		margin-left:200px ;
		margin-right: 200px;
		margin-bottom: 40px;
		background-color: white;
		text-align: center;
	}
	table {
  font-family: arial, sans-serif;
  width: 80%;
  font-size: 20px;
  padding: 40px;
}

td{
   border-bottom: 1px solid #DDD;
  padding: 25px;
  text-align: left;
}
td.center{
	text-align: center;
}
input{
	width:300px ;
	height: 35px;
}
input.submit{
	width:170px ;
	height:40px ;
}
</style>
<body>
<?php
$db = mysqli_connect('localhost','root','','academicelite');
?>
<?php
include("DB_Connect.php");
if(isset($_POST['submit']))
{
	$cname=$_POST['cname'];
	$cfee=$_POST['cfee'];
	$cstdate=date('Y-m-d',strtotime($_POST['cstdate']));
	$cday=$_POST['cday'];
	$ctime=$_POST['ctime'];
	$cduration=$_POST['cduration'];

	$query=("INSERT INTO course(cname,cfee,cstdate,cday,ctime,cduration) VALUES ('$cname','$cfee','$cstdate','$cday','$ctime','$cduration')");
		$data=mysqli_query($db,$query);
		if($data){
			echo "<script>alert('INSERTED SUCCESSFULLY');</script>";
		}
		else{
			echo "<script>alert('FAILED TO INSERT');</script>";
		}
}
?>
<form action="" method="POST">
	<center><table width="50%">
		<tr><td>NAME: </td>
			<td class="center"><input type="text" name="cname"></td>
		</tr>
		<tr><td>FEE: </td>
			<td class="center"><input type="text" name="cfee"></td>
		</tr>
		<tr><td>START DATE: </td>
			<td class="center"><input type="date" name="cstdate" ></td>
		</tr>
		<tr><td>DAY: </td>
			<td class="center"><input type="day" name="cday"></td>
		</tr>
		<tr><td>TIME: </td>
			<td class="center"><input type="text" name="ctime" ></td>
		</tr>
		<tr><td>DURATION: </td>
			<td class="center"><input type="text" name="cduration"></td>
		</tr>
		<tr>
			<td colspan="2"><center><input type="submit" name="submit" class="submit" value="sent to database"></input></center></td>
		</tr>
	</table>
</center></form>
</body>
</html>