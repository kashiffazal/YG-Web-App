<?php
  
  error_reporting(0);
  require "../../../connection.php";
  require "../../../functions.php";
  require "../../../config.php";

  $id = $_GET['id'];
  $responseArray = array();
  $SQL = "SELECT * FROM $purchase_order_table WHERE id = '$id'";

  $result = mysqli_query($con,$SQL);
  $row = mysqli_fetch_assoc($result);
  
  $responseArray['deliveryArray'] = createDeliveryArray($row['deliveryFrom_ref_id'],$row['delivety_qty']);
  $responseArray['data'] = $row; 
  $responseArray['po_num'] = currentPOSONumber('po');
  $responseArray['lists'] = json_decode(get_dataFromURL($domainPath."/config/apis/mutual/get_data_list.php"));
  echo json_encode($responseArray);
  
?>
