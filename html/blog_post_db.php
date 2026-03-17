<?php
session_start();
$servername="localhost";
$username="root";
$db="trees_db";
$pass="";
$conn=new mysqli($servername,$username,$pass,$db);
$uid=$_SESSION['id'];
$name=$_POST['name'];
$info=$_POST['info'];
$file=$_FILES['img']['name'];
$tmp=$_FILES['img']['tmp_name'];
$uploadFolder="../images/".$file;
move_uploaded_file($tmp, $uploadFolder);
$sql="INSERT INTO blog_table(user_id, blog_name,blog_img, blog_info)VALUES( '$uid','$name', '$file','$info')";
$query=mysqli_query($conn,$sql);
if($query){
    echo "<script>alert('posted blog successfully')</script>";
}
else{
    echo "<script>alert('error')</script>";
}
?>