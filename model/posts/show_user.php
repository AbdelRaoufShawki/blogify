<?php 



include('Admin/config/connect.php');


// select posts Where id

$id = $_GET['id'];

$sql = "SELECT posts.*, users.name as user_name, categories.name as category_name
        FROM posts
        INNER JOIN users ON posts.user_id = users.id
        INNER JOIN categories ON posts.category_id = categories.id
        WHERE posts.id = $id";

$posts = mysqli_query($connect,$sql);

if(mysqli_num_rows($posts) > 0) {

$post = mysqli_fetch_assoc($posts);
}

