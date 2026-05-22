<?php
  error_reporting(0);
  require "../../../connection.php";
  require "../../../functions.php";

  $id = $_GET['id'];
  $keyword = $_GET['keyword'];


  if($keyword == 'PO'){
    
    $sql = "SELECT id,file_reference,item_ref_id,origin_ref_id,variety_ref_id,packing_ref_id,quantity FROM $purchase_order_table WHERE id = '$id'";
    $result = mysqli_query($con,$sql);
    $row = mysqli_fetch_assoc($result);
    
    //Getting Actual Quantity  -------------------------------------------------//
    #PO Received Weight -----#
    $result = mysqli_query($con,"SELECT weight FROM $purchase_order_receive_table WHERE po_ref_id = '$id'");
    $arr = array();
    while($row_w = mysqli_fetch_assoc($result)){$arr[] = $row_w['weight'];}//End while loop
    $row['quantity'] = $row['quantity'] - array_sum($arr);
    
    #SO Weight -----#
    $result = mysqli_query($con,"SELECT quantity FROM $sale_order_table WHERE po_ref_id = '$id'");
    $arr = array();
    while($row_w = mysqli_fetch_assoc($result)){$arr[] = $row_w['quantity'];}//End while loop
    $row['quantity'] = $row['quantity'] - array_sum($arr);
    //----------------------------------------------------------------------------//




    echo json_encode($row);

  }//End if condition for PO

  if($keyword == 'LOT'){

    $row = getDataById($id,$purchase_order_receive_table,'godown_ref_id,lot_number');//End if condition
    $gd_id = trim($row['godown_ref_id']);
    $lot_number = trim($row['lot_number']);

    $sql = "SELECT weight,po_ref_id,lot_number FROM $purchase_order_receive_table WHERE godown_ref_id = '$gd_id' AND lot_number = '$lot_number' AND lot_status != 'end'";
    $result = mysqli_query($con,$sql);
    $arr = array();
    while($row_w = mysqli_fetch_assoc($result)){
      $data = getDataById($row_w['po_ref_id'],$purchase_order_table,'item_ref_id,origin_ref_id,variety_ref_id,packing_ref_id');//End if condition
      $data['weight'] = $row_w['weight'];
      $data['lot_number'] = $row_w['lot_number'];
      $arr[] = $data;
    }//End While

    $temp_variety_ref_id = array();
    foreach($arr as $value){$temp_variety_ref_id[] = $value['variety_ref_id'];}
    $temp_variety_ref_id = array_unique($temp_variety_ref_id);
    $temp_variety_ref_id = array_values($temp_variety_ref_id);//Reset index

    $res = array();
    for($i=0;$i<sizeof($temp_variety_ref_id);$i++){
    
      foreach($arr as $value){
        if(trim($value['variety_ref_id']) == trim($temp_variety_ref_id[$i])){

          foreach($res as $arr_value){
            if(trim($arr_value['variety_ref_id']) == trim($temp_variety_ref_id[$i])){
              $d = true;
              break;
            }else{
              $d = false;
            }//End if condition
          }//End foreach

          //Getting SO Weight -----------------------//
          $lot_number_for_so = $arr[0]['lot_number'];
          $variety_ref_id = $value['variety_ref_id'];
          $sql = "SELECT quantity FROM $sale_order_table WHERE lot_number = '$lot_number_for_so' AND variety_ref_id = '$variety_ref_id'";
          $result = mysqli_query($con,$sql);
          $so_weight = 0;
          while($row_s = mysqli_fetch_assoc($result)){$so_weight = $so_weight + $row_s['quantity'];}//End While
          //-----------------------------------------//

          if($d){
            //$res[$i]['packing_ref_id'][] = $value['packing_ref_id'];
            $res[$i]['weight'][] = $value['weight'];
            $res[$i]['availQuantity'] = array_sum($res[$i]['weight']) - $so_weight + getAdjustmentWeight($lot_number,$gd_id,$value['variety_ref_id']);
            //$res[$i]['availQuantity'] = array_sum($res[$i]['weight']);
          }else{
            $res[] = array(
              'variety_ref_id' => $value['variety_ref_id'],
              'packing_ref_id' => $value['packing_ref_id'],
              'weight' => array($value['weight']),
              'availQuantity' => $value['weight'] - $so_weight + getAdjustmentWeight($lot_number,$gd_id,$value['variety_ref_id'])
              //'availQuantity' => $value['weight']
            );            
          }//End if condition

        }//End if condition
      }//End foreach

    }//End for loop


    $resData = array();
    $resData['file_reference'] = '-';
    $resData['item_ref_id'] = $arr[0]['item_ref_id'];
    $resData['origin_ref_id'] = $arr[0]['origin_ref_id'];
    $resData['lot_number'] = $arr[0]['lot_number'];
    $resData['data'] = $res;

    //echo "<pre>";print_r($arr);echo "</pre>";
    //echo "<pre>";print_r($resData);echo "</pre>";
  
    echo json_encode($resData);
  }//End if condition for PO

  



?>
