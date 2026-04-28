<?php

include('../../config/connect.php');

$id = $_GET['id'];
$sql = "DELETE FROM `comments` WHERE `id` = '$id' ";

$delete_cate = mysqli_query($connect,$sql);

if($delete_cate){

header('location:../../comments.php');
exit;
}