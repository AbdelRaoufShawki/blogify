<?php

include('../../Admin/config/connect.php');

session_start();

if($_SERVER['REQUEST_METHOD'] == 'POST') {

// $username = $_POST['user_id'];
$post_name = $_POST['id'];
$content = $_POST['content'];

if(!empty($post_name) && !empty($content)) {

$sql ="INSERT INTO `comments` (`user_id`,`post_id`,`content`) 
        VALUES ('$_SESSION[id]','$post_name','$content')";
$query = mysqli_query($connect,$sql);

if($query) {
header("Location: ../../post.php?id=$post_name");
exit;
// }
}
}else {
header("Location: ../../post.php?id=$post_name");
exit;}
}