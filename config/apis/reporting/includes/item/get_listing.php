<?php
	//error_reporting(0);
	include "../../../../connection.php";
	include "../../../../functions.php";
	
	$resArray = array();
	
	#Getting item and variety list ------------------//
	$item_list = runQuery($con,"SELECT id,item_abbr FROM $items_table");
	$resArray['item_list'] = get_item_variety($item_list);

	#Getting Origin and Godown List -----//
	$resArray['godown_list'] = runQuery($con,"SELECT id,godown_name FROM $godown_table");
	$resArray['origin_list'] = runQuery($con,"SELECT id,origin FROM $origins_table");

	echo json_encode($resArray);
	
?>