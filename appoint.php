<?php
$name=$_POST['name'];
$email=$_POST['email'];
$age=$_POST['age'];
$location=$_POST['location'];
$passwordx=$_POST['passwords'];
$gender=$_POST['gender'];

$host="localhost";
$dbname="managements";
$username="root";
$password="";
$con=mysqli_connect($host,$username,$password,$dbname);
if(mysqli_connect_errno())
{
	die("connection error".mysqli_connect_errno());
}
$sql="INSERT INTO interns(name,email,age,location,password,gender) VALUES ('$name','$email','$age','$location','$passwordx','$gender')";
$ser=mysqli_stmt_init($con);
if(! mysqli_stmt_prepare($ser,$sql)) {
	die(mysqli_error($con));
}
mysqli_stmt_execute($ser);
echo "ACCOUNT SUCCESSFULLY CREATED";


?>