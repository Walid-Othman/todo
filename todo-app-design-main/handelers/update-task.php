<?php
session_start();
$conn = mysqli_connect('localhost','root','','todoapp');
if(!$conn){
    die('wrong connection :' . mysqli_connect_error());
};


$msq="SELECT *FROM `taskes` ";

$result=mysqli_query($conn,$msq);
$row = mysqli_fetch_assoc($result);
if($row){
    $id = $row['id'];
   $new = 'mohamed';
   $updata = "UPDATE `taskes` SET `task` = '$new' WHERE `id` = $id";
   mysqli_query($conn,$updata);
}
header("Location: ../design/index.php");
exit;



echo "<pre>";
var_dump($conn); 
echo"</pre>";