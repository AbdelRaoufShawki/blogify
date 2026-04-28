<?php 

include('config/connect.php');


$sql = "SELECT * FROM users";

$select_user = mysqli_query($connect,$sql);


