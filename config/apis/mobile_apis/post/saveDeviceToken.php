<?php
    error_reporting(0);
    require "../../../connection.php";
    require "../../../functions.php";

    $token = $_POST['token'];
    $user_id = $_POST['user_id'];

    $res = mysqli_query($con,"UPDATE `$users_table` SET `deviceToken` = '$token' WHERE id = '$user_id'");
    $res['status'] = true;
    echo json_encode($res);


?>