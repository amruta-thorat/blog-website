<?php
$servername="localhost";
$username="root";
$db="trees_db";
$pass="";
$conn=new mysqli($servername,$username,$pass,$db);
$name=$_POST['name'];
$email=$_POST['email'];
$contact=$_POST['contact'];
$adress=$_POST['address'];
$password=$_POST['password'];
$sql="INSERT INTO register(name, adress, contact, email, password)VALUES ('$name', '$adress','$contact', '$email', '$password')";
$query=mysqli_query($conn, $sql);
if($query){
    echo "<script>alert('register successfully!')</script>";
}
else{
    echo "<script>alert('error !')</script>";
}
?>