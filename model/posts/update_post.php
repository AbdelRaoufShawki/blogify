<?php
include('../../Admin/config/connect.php');
session_start();


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // $username = $_POST['user_id'];
    $id = $_POST['id'];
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

        $sql = "UPDATE posts SET `user_id` = '$_SESSION[id]', `category_id` ='$category_name', 
                  `title` = '$title', `content` = '$content',  `image` = '$new_image_name'
                   WHERE `id` = '$id'";
        $query = mysqli_query($connect,$sql);

        if($query) {
            header("location:../../profile.php");
            exit;
            }

            } else {
                header('location:../../edit_post.php');
                exit;
            } 
}
