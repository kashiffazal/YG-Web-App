<?php

	
    require "../../connection.php";
    require "../../functions.php";

	$userName = $_POST['userName'];
	$password = $_POST['password'];
	
	$res = runQuery($con,"SELECT * FROM $users_table WHERE username = '$userName' AND password = '$password' AND type = 'mobile' AND status = 'active'");


	$arr = array();
    if(isset($res[0]['id'])){
        $arr['status'] = true;
        $arr['userData'] = $res[0];
    }else{
        $arr['status'] = false;
        $arr['error'] = "Invalid username or password";
    }//End if condition

    echo json_encode($arr);

?>