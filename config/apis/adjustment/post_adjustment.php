<?php
	
	error_reporting(0);
	require "../../connection.php";
  	require "../../functions.php";
  	require "../mutual/get_date_and_time.php";

	if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {$_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));}
	if(!isset($_POST['postData'])){exit();}
	
	$post_data = $_POST['postData'];
	//Spliting Values for Lot
	$post_data['lot_number'] = explode('=>', $post_data['lot_number']);

	$postArr = array();
	$postArr['lot_number'] = $post_data['lot_number'][3];
	$postArr['godown_ref_id'] = $post_data['lot_number'][2];

	$postArr['variety_ref_id'] = $post_data['variety_ref_id'];
	$postArr['increment'] = $post_data['increment'];
	$postArr['decrement'] = $post_data['decrement'];

	//Set date and time
	$postArr['insert_date'] = $server_date;
	$postArr['insert_time'] = $server_time;

	$query = create_SQL_query_by_array($postArr,$adjustment_table,'insert',array(),'');
	echo json_encode(runQuerywithResponse($con,$query,""));



?>