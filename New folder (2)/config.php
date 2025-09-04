<?php
$host="localhost";
$username="root";
$pass="";
$db="sadia";

$conn= new mysqli($host,$username,$pass,$db);

if($conn->connect_error)
{
   die("Error ".$conn->connect_error) ;
}
?>