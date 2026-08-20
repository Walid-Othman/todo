<?php
session_start();

echo 'walid';

if(isset($_GET['id'])){

$conn = mysqli_connect('localhost','root','','todoapp');
if(!$conn){
    die('wrong connection :'.mysqli_connect_error());
}
$id = $_GET['id'];
$msql="DELETE FROM `taskes` WHERE `id` = '$id'";
mysqli_query($conn,$msql);
if(mysqli_affected_rows($conn)==1){
    $_SESSION['success']='data deleted successfully';
}

}

header("location:../design/index.php");






