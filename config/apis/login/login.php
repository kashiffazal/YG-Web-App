<?php

	if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {$_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));}
  	require "../../connection.php";
  	require "../../functions.php";

	$userName = $_POST['userName'];
	$password = $_POST['password'];
	
	$res = runQuery($con,"SELECT * FROM $users_table WHERE username = '$userName' AND password = '$password' AND status = 'active'");


	$arr = array();
  	if(isset($res[0]['id'])){
  		$arr['status'] = true;
  		$arr['session'] = base64_encode($res[0]['username'].'=>'.$res[0]['id'].'=>'.$res[0]['role'].'=>'.$res[0]['id']);
 	}else{
 		$arr['status'] = false;
 	}//End if condition

 	echo json_encode($arr);

?>