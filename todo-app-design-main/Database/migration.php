<?php
$conn = mysqli_connect('localhost','root','');
if(!$conn){
   die('connect error :'. mysqli_connect_error());
}else{
    echo 'conction successfly';
};

$msq= "CREATE DATABASE if not exists `todoapp`";
$result=mysqli_query($conn,$msq);
if(!$result){
    die('error create database'. mysqli_error($conn));
}
mysqli_close($conn);

$conn = mysqli_connect('localhost','root','','todoapp');
if(!$conn){
    die('connect error :' . mysqli_connect_error());
}else{
    echo 'connection successfly';
};

$tabale = "CREATE TABLE if not exists `taskes` (
`id` INT PRIMARY KEY AUTO_INCREMENT,
`task` VARCHAR (250) NOT NULL 
)";
 mysqli_query($conn,$tabale);
 echo mysqli_error($conn);

