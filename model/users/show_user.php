<?php 

include('Admin/config/connect.php');

// session_start();


$sql = "SELECT * FROM users WHERE id = '$_SESSION[id]'";

$select_user = mysqli_query($connect,$sql);

if(mysqli_num_rows($select_user) > 0) {

    $user =mysqli_fetch_assoc($select_user);
}


// show posts where user 



$sql = "SELECT posts.*, users.name as user_name, categories.name as category_name
        FROM posts
        INNER JOIN users ON posts.user_id = users.id
        INNER JOIN categories ON posts.category_id = categories.id
        WHERE users.id = '$_SESSION[id]' ";

$posts_user = mysqli_query($connect,$sql);
