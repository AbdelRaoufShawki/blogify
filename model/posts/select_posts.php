<?php 


include('Admin/config/connect.php');




$cat_id = $_GET['id'] ?? 'all';

$sql = "SELECT posts.*, users.name as user_name, categories.name as category_name
        FROM posts
        INNER JOIN users ON posts.user_id = users.id
        INNER JOIN categories ON posts.category_id = categories.id";

if ($cat_id != 'all') {
    $cat_id = (int)$cat_id;
    $sql .= " WHERE category_id = $cat_id";
}

$select_posts = mysqli_query($connect, $sql);




