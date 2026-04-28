<?php

include('../../config/connect.php');

if($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $role = $_POST['role'];
        $password = $_POST['password'];
        $pass_hash = password_hash($password,PASSWORD_DEFAULT);
        $id = $_POST['id'];


        if(!empty($name) && !empty($email) && !empty($role) && !empty($password))
            {
                $sql = "UPDATE `users` SET `name` = '$name', `email` = '$email', 
                        `role` = '$role', `password` = '$pass_hash' WHERE `id` = '$id'";
                $query = mysqli_query($connect,$sql);

                if($query)
                    {
                        header("location:../../users.php");
                    }
            } else {

                    header("location:../../edit_users.php");
                    }
    }