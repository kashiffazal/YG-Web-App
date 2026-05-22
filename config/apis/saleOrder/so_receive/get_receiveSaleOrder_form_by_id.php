<?php
	//error_reporting(0);
	require "../../../connection.php";
  	require "../../../functions.php";
  	require "../../../config.php";
	
	$so_id = $_GET['so_id'];
	$id = $_GET['id'];

  	$responseArray = array();
  	$deliveryArray = array();

  	//Getting SO Receive data
  	$row = getDataById($id,$sale_order_receive_table);//End if condition
	//Getting SO data
	$row_so = getDataById($so_id,$sale_order_table);//End if condition
	//Getting Lot number and PO number (When SO is not cross with PO)------------------//
	if($row_so['lot_por_ref_id']){
		
		//Getting data for view details to client ---------------------//
		$row_lot = getDataById($row_so['lot_por_ref_id'],$purchase_order_receive_table,'po_ref_id,lot_number');//End if condition
		$row_po = getDataById($row_lot['po_ref_id'],$purchase_order_table,'file_reference,po_number,item_ref_id,origin_ref_id,packing_ref_id,variety_ref_id');//End if condition
		$row_po = listConvert($con,$row_po,$items_table,$origins_table,$variery_table,$packing_table,'','','','','','');
		$row_so = listConvert($con,$row_so,'','','',$packing_table,'',$buyer_table,$broker_table,'','','');
		$row_so = array_merge($row_so[0],$row_po[0],$row_lot);
		//--------------------------------------------------------------//

		if($row_so['deliveryFrom_ref_id']){
			$row_so['deliveryFrom'] = getBuyerNameById($row_so['deliveryFrom_ref_id'],$buyer_table);
			$delivery_from = filter_delivery_form_array('',$so_id,$row_so['deliveryFrom_ref_id'],$row_so['deliveryFrom'],$row_so['delivety_qty'],false,false,false,true,null,($id ? $row['deliveryFrom_ref_id'] : null));
			//echo "<pre>";print_r($delivery_from);echo "<pre>";
		    for($i=0;$i<sizeof($delivery_from);$i++){ 
		    	//$deliveryArray[$i] = array('index' => $i, 'id'=>$delivery_from[$i]['id'], 'name'=>$delivery_from[$i]['name'], 'weight' => $delivery_from[$i]['weight']);
		    	$deliveryArray[$i] = $delivery_from[$i];
		    	if(trim($delivery_from[$i]['id']) == trim($row['deliveryFrom_ref_id'])){$row_so['deliveryIndex'] = (string) $i;}//End if condition
		    }//End for loop
		}else{
			//Getting available weight -------------------//
			$SQL = "SELECT weight FROM $sale_order_receive_table WHERE so_ref_id = '$so_id'";
		  	$result = mysqli_query($con,$SQL);
		  	$temp = array();
		  	while($row_r = mysqli_fetch_assoc($result)){$temp[] = $row_r['weight'];}//End while loop
		  	//--------------------------------------------//

			$row_so['avail_weight'] = $row_so['quantity'] - array_sum($temp) + $row['weight'];
		}//End if condition		

	}//End if condition
    //---------------------------------------------------------------------------------//



	$responseArray['data'] = ($row ? $row : new stdClass());
	$responseArray['db_data'] = $row_so;
	$responseArray['lists'] = json_decode(get_dataFromURL($domainPath."/config/apis/mutual/get_data_list.php"));
	$responseArray['deliveryFrom'] = $deliveryArray;
	echo json_encode($responseArray);


?>