<?php

include('config/connect.php');


// $sql = "SELECT * FROM `posts`";


$sql = "SELECT comments.*, users.name as name, posts.title as post_name
    FROM comments
    INNER JOIN users ON comments.user_id = users.id 
    INNER JOIN posts ON comments.post_id = posts.id ";

$select_comments = mysqli_query($connect,$sql);