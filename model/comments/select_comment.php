<?php

include('Admin/config/connect.php');


// $sql = "SELECT * FROM `posts`";
$id = $_GET['id'] ?? 'all';


$sql = "SELECT comments.*, users.name as name, posts.title as post_name
    FROM comments
    INNER JOIN users ON comments.user_id = users.id 
    INNER JOIN posts ON comments.post_id = posts.id 
    WHERE posts.id = '$id'";

$select_comments = mysqli_query($connect,$sql);

// if(mysqli_num_rows($select_comments) > 0) {

// $comment = mysqli_fetch_assoc($select_comments);

// }