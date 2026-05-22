<?php
	require "../../connection.php";
 	require "../../functions.php";	

 	$data = get_unique_lot_number();

 	$modified_data = array();
 	foreach($data as $value){
 		$lot_number = $value['exactLot'];
 		$gd_id = $value['gd_id'];

 		$SQL = "SELECT po_ref_id FROM $purchase_order_receive_table WHERE lot_number = '$lot_number' AND godown_ref_id = '$gd_id'";
 		$result = mysqli_query($con,$SQL);
 		$arr = array();
	  	while($row = mysqli_fetch_assoc($result)){
			$varData = getDataById($row['po_ref_id'],$purchase_order_table,'variety_ref_id','id');
			$variety_title = getDataById($varData['variety_ref_id'],$variery_table,'title','id');
			$value['variety'][] = array('id' => $varData['variety_ref_id'], 'title' => $variety_title['title']);
	  	}//End while loop
 		
	    $value['variety'] = array_unique($value['variety'],SORT_REGULAR);
	    $value['variety'] = array_values($value['variety']);//Reset index

 		$modified_data[] = $value;

 	}//End foreach

	//echo "<pre>";print_r($modified_data);echo "</pre>";
	echo json_encode($modified_data);
?>