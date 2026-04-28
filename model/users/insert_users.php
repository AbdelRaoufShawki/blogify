<?php


include('../../Admin/config/connect.php');

if($_SERVER['REQUEST_METHOD'] == "POST")
    {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $pass_hash = password_hash($password,PASSWORD_DEFAULT);

        if(!empty($name) && !empty($email) && !empty($password)){

                $sql = "INSERT INTO  users (`name`,`email`,`password`) 
                VALUES ('$name','$email','$pass_hash')";

                $query = mysqli_query($connect, $sql);

                if($query)
                    {
                        header("location:../../index.php");
                    }

            
            } else {
                
                header("location:../../login.php");
            }

    }
    


