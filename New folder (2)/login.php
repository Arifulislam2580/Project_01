<?php
session_start();
include 'config.php';
if($_SERVER["REQUEST_METHOD"] == "POST")
{

    $email = $_POST['email'];

    $pass = $_POST['password'];

    $sql = "SELECT * FROM userinformation WHERE Email='$email' AND Password='$pass'";


    $result= $conn->query($sql);
  

    if($result->num_rows > 0)
    {
        $row = $result -> fetch_assoc();
        $_SESSION['userid']=$row['UserID'];
        $_SESSION['name']=$row['Name'];
        header('Location: dashboard.php');
    }
    
    else
    {
        echo "Wrong information";
    }
}
?>