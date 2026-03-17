<?php
session_start();
$servername="localhost";
$username="root";
$db="trees_db";
$pass="";
$conn=new mysqli($servername,$username,$pass,$db);
$uname=$_POST['username'];
$pass=$_POST['password'];
$sql="SELECT * from register where email='$uname' and password='$pass'";
$result=mysqli_query($conn, $sql);
if(mysqli_num_rows($result)==1){
    $row=mysqli_fetch_assoc($result);
    $_SESSION['username']=$row['email'];
    $_SESSION['id']=$row['id'];
    header('location:dashboard.php');
}
else{
    echo "<script>alert('invalid login')</script>";
}

?>