<?php


include('../../config/connect.php');

$id = $_GET['id'];

$sql = "DELETE  FROM `users` WHERE id = '$id'";

$delete_user = mysqli_query($connect,$sql);

if($delete_user)
    {
        header('location:../../users.php');
    }