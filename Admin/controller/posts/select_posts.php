<?php

include('config/connect.php');


// $sql = "SELECT * FROM `posts`";


$sql = "SELECT posts.*, users.name as name, categories.name as category_name
    FROM posts
    INNER JOIN users ON posts.user_id = users.id 
    INNER JOIN categories ON posts.category_id = categories.id ";
$select_posts = mysqli_query($connect,$sql);