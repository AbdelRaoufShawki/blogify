<?php

include('config/connect.php');


$sql = "SELECT * FROM `categories`";

$select_cate = mysqli_query($connect,$sql);

