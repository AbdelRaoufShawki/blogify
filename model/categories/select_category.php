<?php 


include('Admin/config/connect.php');


$sql = "SELECT * FROM `categories`";

$select_cate = mysqli_query($connect,$sql);




function getlatest($select,$table,$limit=null) {

    global $connect;

    $sql="SELECT $select FROM $table ORDER BY id DESC LIMIT $limit";
    $res = mysqli_query($connect,$sql);

if(mysqli_num_rows($res) > 0) {

    $blog = mysqli_fetch_all($res,MYSQLI_ASSOC);

    return $blog;
}
}