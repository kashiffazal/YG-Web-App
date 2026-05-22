<?php

  error_reporting(0);
  require "../../../connection.php";
  require "../../../functions.php";
  require "../../../config.php";

  $id = $_GET['id'];
  $responseArray = array();
  $SQL = "SELECT * FROM $sale_order_table WHERE id = '$id'";

  $result = mysqli_query($con,$SQL);
  $row = mysqli_fetch_assoc($result);


  //If it's in edit mode
  $skip_id_from_SO = null;
  if($id){
    $skip_id_from_SO = $row['deliveryFrom_ref_id_po'];
    $row['lot_por_ref_id'] = ($row['lot_por_ref_id']  ? $row['lot_por_ref_id'].'=>'.$row['godown_ref_id'] : '');
  }//End if condition

  //Getting all PO List expect Received PO ------------------------------------//
  $result = mysqli_query($con,"SELECT id,po_number,deliveryFrom_ref_id,delivety_qty,quantity,status FROM $purchase_order_table");
  $po_list = array();
  while($row_po = mysqli_fetch_assoc($result)){
      if($row_po['deliveryFrom_ref_id']){
        $tempDeliveryFromArray = array();
        $buyersName = getBuyerNameById($row_po['deliveryFrom_ref_id'],$buyer_table);
        $delivery_qty =  explode(",", $row_po['delivety_qty']);
        $row_po['deliveryFromArray'] = filter_delivery_form_array($row_po['id'],'',$row_po['deliveryFrom_ref_id'],$buyersName,$row_po['delivety_qty'],false,false,true,false,$skip_id_from_SO);
      }//End if condition

      if($row_po['status'] != 'received'){$po_list[] = array('id' => $row_po['id'], 'po_number' => $row_po['po_number'], 'deliveryFromArray' => $row_po['deliveryFromArray']);}
  }//End while loop
  //print_r($row);

  $responseArray['deliveryArray'] = createDeliveryArray($row['deliveryFrom_ref_id'],$row['delivety_qty']);
  $responseArray['data'] = $row;
  $responseArray['po_list'] = $po_list;
  $responseArray['so_num'] = currentPOSONumber('so');
  $responseArray['file_list'] = fileReferanceList();
  $responseArray['lot_list'] = get_unique_lot_number();
  $responseArray['lists'] = json_decode(get_dataFromURL($domainPath."/config/apis/mutual/get_data_list.php"));
  echo json_encode($responseArray);
 
?>
