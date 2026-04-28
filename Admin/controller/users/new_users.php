<?php

include('../../config/connect.php');

if($_SERVER['REQUEST_METHOD'] == "POST")
    {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $role = $_POST['role'];
        $password = $_POST['password'];
        $pass_hash = password_hash($password,PASSWORD_DEFAULT);

        if(!empty($name) && !empty($email) && !empty($role) && !empty($password)){

                $sql = "INSERT INTO  `users` (`name`,`email`,`role`,`password`) 
                VALUES ('$name','$email','$role','$pass_hash')";

                $query = mysqli_query($connect, $sql);

                if($query)
                    {
                        header("location:../../users.php");
                    }

            
            } else {
                
                header("location:../../add_users.php");
            }

    }
    

