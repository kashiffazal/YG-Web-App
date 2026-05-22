<?php

	require "../../../connection.php";
  	require "../../../functions.php";
  	require "../../../config.php";
	
	$po_id = $_GET['po_id'];
	$id = $_GET['id'];
	$so_id = $_GET['so_id'];

  	$responseArray = array();
  	$deliveryTempArray = array();
  	$arr_db = array();
  	$arr_lot_list = array();

  	//Getting PO details
  	$row = getDataById($po_id,$purchase_order_table);
  	//Getting POR data
	if($id){$arr_db = getDataById($id,$purchase_order_receive_table);}//End if condition
  	//Getting SO List for this PO -----------------//
  	$so_list = getDataById($so_id,$sale_order_table,'id AS so_id,so_number,buyer_ref_id,deliveryFrom_ref_id_po,quantity');
  	//Getting all lists
  	$lists = json_decode(get_dataFromURL($domainPath."/config/apis/mutual/get_data_list.php"),true);
	//Getting Lot(s) in Godown list ----------------------------------//
	$lists['godown'] = get_godown_lot_by_godown_id($row['item_ref_id'],$lists['godown']);
	#------------------------------------------------------------------------------------------------//

	//Getting SO Receive Data -----------------//
	//$arr_db = runQuery($con,"SELECT * FROM $sale_order_receive_table WHERE so_ref_id");//End if condition


  	
  	if($row['deliveryFrom_ref_id']){$row['deliveryFrom'] = getBuyerNameById($row['deliveryFrom_ref_id'],$buyer_table);}
  	
	$row = listConvert($con,$row,$items_table,$origins_table,$variery_table,$packing_table,$seller_table,$buyer_table,$broker_table,'','','');
	$row = $row[0];


	if($row['deliveryFrom_ref_id']){

		$deliveryTempArray = filter_delivery_form_array($po_id,'',$row['deliveryFrom_ref_id'],$row['deliveryFrom'],$row['delivety_qty'],false,true,false,false,null,null,null,($id ? $arr_db['deliveryFrom_ref_id'] : null));
	    if(isset($so_list)){
			for($a=0;$a<sizeof($deliveryTempArray);$a++){
				if(trim($deliveryTempArray[$a]['id']) == trim($so_list['deliveryFrom_ref_id_po'])){
					$deliveryTempArray[$a]['so_detail'] = $so_list;
				}//End if condition				
			}//End for loop
		}//End if condition

	}else{

		//Getting Remaining Weight -------------------//
		$SQL = "SELECT weight FROM $purchase_order_receive_table WHERE po_ref_id = '$po_id'";
	  	$result = mysqli_query($con,$SQL);
	  	$temp = array();
	  	while($row_wg = mysqli_fetch_assoc($result)){$temp[] = $row_wg['weight'];}//End while loop
	  	//--------------------------------------------//

		$row['remainWeight'] = $row['quantity'] - array_sum($temp);

	}//End if condition for delivery from list



	$responseArray['data'] = $row;
	$responseArray['db_data'] = ($arr_db ? $arr_db : new stdClass());
	$responseArray['lists'] = $lists;
	$responseArray['so_list'] = $so_list;
	$responseArray['deliveryFrom'] = $deliveryTempArray;
	echo json_encode($responseArray);


?>