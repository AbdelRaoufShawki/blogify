<?php
include('../../Admin/config/connect.php');
session_start();


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // $username = $_POST['user_id'];
    $category_name = $_POST['category_id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image_name = $_FILES['image']['name'];
    $tmp_name   = $_FILES['image']['tmp_name'];






    if(!empty($category_name) && !empty($title) && !empty($content)) {
        
        if (!empty($image_name)) {
            $new_image_name = time() . "_" . $image_name;
            $upload_path = "../../Admin/uploads/" . $new_image_name;

            move_uploaded_file($tmp_name, $upload_path);
        } else {
            $new_image_name = "";
        }

        $sql = "INSERT INTO posts (`user_id`,`category_id`,`title`,`content`,`image`)
                VALUES ('$_SESSION[id]','$category_name','$title','$content','$new_image_name')";
        $query = mysqli_query($connect,$sql);

        if($query) {
            header("location:../../posts.php");
            exit;
            }

            } else {
                header('location:../../add_post.php');
                exit;
            } 
}
