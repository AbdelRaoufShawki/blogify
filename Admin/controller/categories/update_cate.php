<?php

include('../../config/connect.php');


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $image_name = $_FILES['image']['name'];
    $tmp_name   = $_FILES['image']['tmp_name'];
    $id = $_POST['id'];

    if (!empty($name) && !empty($description)) {

        if (!empty($image_name)) {
            $new_image_name = time() . "_" . $image_name;
            $upload_path = "../../uploads/" . $new_image_name;

            move_uploaded_file($tmp_name, $upload_path);
        } else {
            $new_image_name = "";
        }

        $sql = "UPDATE `categories` SET `name` = '$name', `description` = '$description',
        `image` = '$new_image_name' WHERE `id` = '$id' ";

        $query = mysqli_query($connect, $sql);

        if ($query) {

            header("location:../../categories.php");
            exit;

        } else {
            }
            }
            header('location:../../edit_categories.php');
            exit;
}
