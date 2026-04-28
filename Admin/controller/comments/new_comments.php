<?php

include('../../config/connect.php');

if($_SERVER['REQUEST_METHOD'] == 'POST') {

$username = $_POST['user_id'];
$post_name = $_POST['post_id'];
$content = $_POST['content'];

if(!empty($username) && !empty($post_name) && !empty($content)) {

$sql ="INSERT INTO `comments` (`user_id`,`post_id`,`content`) 
        VALUES ('$username','$post_name','$content')";
$query = mysqli_query($connect,$sql);

if($query) {
    header('location:../../comments.php');
    exit;
}
}else {
    header('location:../../add_comments.php');
}
}