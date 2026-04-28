<?php

include('config/connect.php');

// دي داله عشان اجمع عدد العناصر الي داخل كل جدول منهم
function getcount($item,$table) {

    global $connect;
    $sql = "SELECT COUNT($item) FROM $table";
    $res = mysqli_query($connect,$sql);

if($res) {
         $blog = mysqli_fetch_row($res);

         return $blog[0];
}
}



function getlatest($select,$table,$limit=6) {

    global $connect;

    $sql="SELECT $select FROM $table ORDER BY id DESC LIMIT $limit";
    $res = mysqli_query($connect,$sql);

if(mysqli_num_rows($res) > 0) {

    $blog = mysqli_fetch_all($res,MYSQLI_ASSOC);

    return $blog;
}

}


function getcategory($select,$table,$limit=3) {

    global $connect;

    $sql="SELECT $select FROM $table ORDER BY id DESC LIMIT $limit";
    $res = mysqli_query($connect,$sql);

if(mysqli_num_rows($res) > 0) {

    $blog = mysqli_fetch_all($res,MYSQLI_ASSOC);

    return $blog;
}

}
