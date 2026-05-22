<?php
    error_reporting(0);
    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {$_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));}
    require "../../connection.php";
    require "../../functions.php";

    
    $currentPassword = $_POST['currentPassword'];
    $newPassword = $_POST['newPassword'];
    $userRefId = $_POST['user_ref_id'];

    //$currentPassword = '11122';
    //$newPassword = '11122';
    //$userRefId = '2';
    
    $data = runQuery($con,"SELECT id FROM $users_table WHERE password = '$currentPassword' AND id = '$userRefId'");
    $data = $data[0];
    
    $res = array();
    if(isset($data['id'])){
        $data = mysqli_query($con,"UPDATE `$users_table` SET `password` = '$newPassword' WHERE `id` = $userRefId");
        if($data){
            $res['status'] = true;
        }else{
            $res['status'] = true;
            $res['error'] = mysqli_error($con);
        }//End if condition
    }else{
        $res['status'] = false;
        $res['error'] = "Incorrect password";
    }//End if condition

    echo json_encode($res);

?>