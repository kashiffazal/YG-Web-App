<?php
  error_reporting(0);
  require "../../../connection.php";
  require "../../../functions.php";
  require "../../../config.php";

  $responseArray = array();
  $SQL = "SELECT * FROM $purchase_order_receive_table";

  $result = mysqli_query($con,$SQL);
  $arr = array();
  while($row = mysqli_fetch_assoc($result)){
     

    $row_po = getDataById($row['po_ref_id'],$purchase_order_table,'po_number');
    $row_so = getDataById($row['so_ref_id'],$sale_order_table,'so_number');
     



     $row['po_number'] = $row_po['po_number'];
     $row['so_number'] = $row_so['so_number'];

      if($row['deliveryFrom_ref_id']){
        $row['deliveryFrom'] = getBuyerNameById($row['deliveryFrom_ref_id'],$buyer_table);
      }else{
        $row['deliveryFrom'] = '-';
      }//End if condition

     //$row['deliveryTo'] = getBuyerNameById($row['deliveryTo_ref_id'],$buyer_table);
     $arr[] = $row;
  }
  $arr = array_reverse($arr);
  $arr = listConvert($con,$arr,'','','',$packing_table,'','','',$transporter_table,$loader_table,$godown_table);
  
  $responseArray['data'] = $arr;
  echo json_encode($responseArray);
?>
