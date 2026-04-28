<?php

session_start();

include('../../Admin/config/connect.php');


if($_SERVER['REQUEST_METHOD'] == 'POST') {

  $email=$_POST['email'];
  $password=$_POST['password'];
  $pass_hash = password_hash($password,PASSWORD_DEFAULT);


  $sql = "SELECT id,email, password FROM `users` WHERE
   `email` = '$email'";
   $res = mysqli_query($connect,$sql);

   if( mysqli_num_rows($res) > 0)
    {
        $row = mysqli_fetch_assoc($res);

        if(password_verify($password, $row['password']))
            {
                $_SESSION['id'] = $row['id'];
                $_SESSION['user'] = $row['email'];
                header('location:../../index.php');
            }else {
        header('location:../../login.php');
    } 
    }


}


?>
