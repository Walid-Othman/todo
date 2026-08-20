<?php
session_start();
$coon = mysqli_connect('localhost','root','','todoapp');
if(!$coon){
    die('error connection :' . mysqli_connect_error());
}
echo 'connection succussfly';
echo "<br>";

if($_SERVER["REQUEST_METHOD"]=="POST" && isset($_POST["title"])){
$title = trim(htmlspecialchars(htmlentities($_POST['title'])));
// echo $title;
$sql = "INSERT INTO `taskes`(`task`) VALUES ('$title')";
$result = mysqli_query($coon,$sql);
if(mysqli_affected_rows($coon)==1){
    $_SESSION['success']='data inserted successfully';
}
// redirction
header("location:../design/index.php");
};