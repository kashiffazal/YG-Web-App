<?php
  error_reporting(0);
  require "../../../connection.php";
  require "../../../functions.php";
  require "../../../config.php";

  $mbData = $_GET['mobileData'];

  $responseArray = array();

  if($mbData === 'true'){
    $SQL = "SELECT * FROM $sale_order_table WHERE status != 'received'";  
  }else{
    $SQL = "SELECT * FROM $sale_order_table";
  }//End if condition

  

  $result = mysqli_query($con,$SQL);
  $arr = array();
  while($row = mysqli_fetch_assoc($result)){
      
      $row['deliveryFrom'] = getBuyerNameById($row['deliveryFrom_ref_id'],$buyer_table);
      $row_po = array();
      if($row['lot_por_ref_id']){
        $por_id = $row['lot_por_ref_id'];  
        $SQL_lot = "SELECT po_ref_id,lot_number FROM $purchase_order_receive_table WHERE id = $por_id";
        $result_lot = mysqli_query($con,$SQL_lot);
        $row_lot = mysqli_fetch_assoc($result_lot);
        $po_ref_id = $row_lot['po_ref_id']; 
        $row['lot_number'] = $row_lot['lot_number'];
      }//end if condition

      if($row['po_ref_id']){$po_ref_id = $row['po_ref_id'];}//End if condition

      //Getting Other details ----------------------------//
      $SQL_po = "SELECT file_reference,po_number,item_ref_id,origin_ref_id,packing_ref_id,variety_ref_id FROM $purchase_order_table WHERE id = $po_ref_id";
      $result_po = mysqli_query($con,$SQL_po);
      $row_po[] = mysqli_fetch_assoc($result_po);
      if($row['variety_ref_id']){$row_po[0]['variety_ref_id'] = $row['variety_ref_id'];}
      $row_po = listConvert($con,$row_po,$items_table,$origins_table,$variery_table,$packing_table,'','','','','','');
      //--------------------------------------------------//

      //Getting buyer and broker name --------------------//
      $buyer_and_broker = array();
      $buyer_and_broker[] = array('buyer_ref_id' => $row['buyer_ref_id'], 'broker_ref_id' => $row['broker_ref_id']);
      $buyer_and_broker = listConvert($con,$buyer_and_broker,'','','','','',$buyer_table,$broker_table,'','','');
      $buyer_and_broker = $buyer_and_broker[0];
      //--------------------------------------------------//

      $row_po = $row_po[0];
      $row = array_merge($row,$row_po,$buyer_and_broker);


      $deliveryFrom_ids =  explode(",", $row['deliveryFrom_ref_id']);
      //$row['status'] = get_SO_PO_status($row['id'],$deliveryFrom_ids,$row['quantity'],'SO');
      


      $arr[] = $row;

  }//End while loop

  $arr = array_reverse($arr);
  $responseArray['data'] = $arr;
  echo json_encode($responseArray);
?>
