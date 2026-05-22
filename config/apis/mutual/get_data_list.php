<?php
  	error_reporting(0);
  	require "../../connection.php";
  	require "../../functions.php";
	$response_array = array();
	$response_array['item'] 	= runQuery($con,"SELECT item_name,item_abbr,id FROM $items_table");
	$response_array['origin'] 	= runQuery($con,"SELECT origin,id FROM $origins_table");
	$response_array['variety'] 	= runQuery($con,"SELECT title,id FROM $variery_table");
	$response_array['packing'] 	= runQuery($con,"SELECT title,id FROM $packing_table");
	$response_array['seller'] 	= runQuery($con,"SELECT seller_name,id FROM $seller_table");
	$response_array['buyer'] 	= runQuery($con,"SELECT buyer_name,id FROM $buyer_table");
	$response_array['broker'] 	= runQuery($con,"SELECT broker_name,id FROM $broker_table");
	$response_array['transporter'] 	= runQuery($con,"SELECT transporter_name,id FROM $transporter_table");
	$response_array['loader'] 	= runQuery($con,"SELECT loader_name,id FROM $loader_table");
	$response_array['godown'] 	= runQuery($con,"SELECT godown_name,godown_abbr,id FROM $godown_table");
	echo json_encode($response_array);
?>