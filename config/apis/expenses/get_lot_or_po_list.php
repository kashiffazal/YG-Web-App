<?php
	require "../../connection.php";
  	require "../../functions.php";	

  	$keyword = $_GET['keyword'];

  	if($keyword == 'Lot'){
  		echo json_encode(get_unique_lot_number());
  	}//End if conditon
	
  	if($keyword == "PO"){
  		$po_numbers = getDataById('remain',$purchase_order_table,'id,po_number AS value','status',true);
		$por_refs = getDataById('',$purchase_order_receive_table,'po_ref_id','lot_number',true);
		foreach($por_refs as $value){
			$po_data = getDataById($value['po_ref_id'],$purchase_order_table,'id,po_number AS value','id',true);
			$po_numbers[] = $po_data[0];
		}//End foreach
		echo json_encode($po_numbers);	
  	}//End if condition


  	

  	

?>