<?php
  //error_reporting(0);
  require "../../../connection.php";
  require "../../../functions.php";
  require "../../../config.php";







  $responseArray = array();
  $SQL = "SELECT * FROM $sale_order_receive_table";

  $result = mysqli_query($con,$SQL);
  $arr = array();
  while($row = mysqli_fetch_assoc($result)){

    $row_so = getDataById($row['so_ref_id'],$sale_order_table,"po_ref_id,lot_por_ref_id,so_number,buyer_ref_id,packing_ref_id");
    $row_por = getDataById($row_so['lot_por_ref_id'],$purchase_order_receive_table,"id,lot_number,godown_ref_id");
    $row_po = getDataById($row_so['po_ref_id'],$purchase_order_table,"po_number");
    $por_id = getDataById($row['id'],$purchase_order_receive_table,"id",'sor_ref_id');

    //print_r($por_id);


     $row['so_number'] = $row_so['so_number'];
     $row['buyer_ref_id'] = $row_so['buyer_ref_id'];
     $row['packing_ref_id'] = $row_so['packing_ref_id'];
     $row['lot_number'] = $row_por['lot_number'];
     $row['godown_ref_id'] = $row_por['godown_ref_id'];
     $row['po_number'] = $row_po['po_number'];
     $row['por_id'] = $por_id['id'];
     

      if($row['deliveryFrom_ref_id']){
        $row['deliveryFrom'] = getBuyerNameById($row['deliveryFrom_ref_id'],$buyer_table);
      }else{
        $row['deliveryFrom'] = '-';
      }//End if condition

     //$row['deliveryTo'] = getBuyerNameById($row['deliveryTo_ref_id'],$buyer_table);
     $arr[] = $row;
  }
  $arr = array_reverse($arr);
  if($arr){$arr = listConvert($con,$arr,'','','',$packing_table,'',$buyer_table,'',$transporter_table,$loader_table,$godown_table);}
  
  
  $responseArray['data'] = $arr;
  echo json_encode($responseArray);
?>
