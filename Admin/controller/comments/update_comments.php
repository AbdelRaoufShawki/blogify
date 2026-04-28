<?php

include('../../config/connect.php');

if($_SERVER['REQUEST_METHOD'] == 'POST') {

$id = $_POST['id'];
$username = $_POST['user_id'];
$post_name = $_POST['post_id'];
$content = $_POST['content'];

if(!empty($username) && !empty($post_name) && !empty($content)) {

$sql ="UPDATE comments SET `user_id` = '$username', `post_id` = '$post_name', `content` = '$content'
        WHERE `id` = '$id'";
$query = mysqli_query($connect,$sql);

if($query) {
    header('location:../../comments.php');
    exit;
}
}else {
    header('location:../../edit_comments.php');
}
}