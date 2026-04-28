<?php

include('../../config/connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $image_name = $_FILES['image']['name'];
    $tmp_name   = $_FILES['image']['tmp_name'];

    if (!empty($name) && !empty($description)) {

        if (!empty($image_name)) {
            $new_image_name = time() . "_" . $image_name;
            $upload_path = "../../uploads/" . $new_image_name;

            move_uploaded_file($tmp_name, $upload_path);
        } else {
            $new_image_name = "";
        }

        $sql = "INSERT INTO categories (`name`,`description`,`image`) 
        VALUES ('$name','$description','$new_image_name')";

        $query = mysqli_query($connect, $sql);

        if ($query) {

            header("location:../../categories.php");
            exit;
        } 

            }
            header('location:../../add_categories.php');
            exit;
}
