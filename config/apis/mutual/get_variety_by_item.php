<?php
	require "../../connection.php";
	require "../../functions.php";
	$id = $_GET['id'];
	$data = getDataById($id,$variery_table,'id,title','item_ref_id',true);
	echo json_encode($data);
?>