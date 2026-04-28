<?php

include('../../Admin/config/connect.php');

$id = $_GET['id'];
$sql = "DELETE FROM `posts` WHERE `id` = '$id' ";

$delete_cate = mysqli_query($connect,$sql);

if($delete_cate){

header('location:../../profile.php');
exit;
}