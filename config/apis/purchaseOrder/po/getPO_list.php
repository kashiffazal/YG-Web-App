<?php
  error_reporting(0);
  require "../../../connection.php";
  require "../../../functions.php";
  require "../../../config.php";

  $responseArray = array();
  $SQL = "SELECT * FROM $purchase_order_table";

  $result = mysqli_query($con,$SQL);
  $arr = array();
  while($row = mysqli_fetch_assoc($result)){
      
      $row['deliveryFrom'] = getBuyerNameById($row['deliveryFrom_ref_id'],$buyer_table);
      $deliveryFrom_ids =  explode(",", $row['deliveryFrom_ref_id']);
      //$row['status'] = get_SO_PO_status($row['id'],$deliveryFrom_ids,$row['quantity'],'PO');
      $arr[] = $row;

  }//End while loop

  $arr = array_reverse($arr);
  $arr = listConvert($con,$arr,$items_table,$origins_table,$variery_table,$packing_table,$seller_table,$buyer_table,$broker_table,'','','');

  $responseArray['data'] = $arr;
  echo json_encode($responseArray);
?>
