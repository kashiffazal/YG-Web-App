<?php
  error_reporting(0);
  require "../../../connection.php";
  require "../../../functions.php";
  if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {$_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));}
  if(!isset($_POST['postData'])){exit();}
  
  
 if(isset($_POST['postData']['id'])){
    $keyword = "update";
    $id = $_POST['postData']['id'];
    $whereCon = "id = '$id'";
  }else{
    $keyword = "insert";
    $whereCon = "";
  }//End condition


  #Modifying Lot Number of name ------------------------------//
  //$godown_abbr = getDataById($_POST['postData']['godown_ref_id'],$godown_table,'godown_abbr','id');
  //$_POST['postData']['lot_number'] = $_POST['postData']['lot_number']."@".$godown_abbr['godown_abbr'].$_POST['postData']['po_ref_id'];
  #-----------------------------------------------------------//
  
  //print_r($_POST['postData']);exit();
  if($_POST['postData']['so_ref_id']){

    $so_post = array();
    $so_post['weight'] = $_POST['postData']['weight'];
    $so_post['so_ref_id'] = $_POST['postData']['so_ref_id'];
    $so_post['so_delivery_date'] = $_POST['postData']['po_receive_date'];
    $so_post['truck_number'] = $_POST['postData']['truck_number'];
    $so_post['number_of_bags'] = $_POST['postData']['number_of_bags'];
    $so_post['transporter_ref_id'] = $_POST['postData']['transporter_ref_id'];
    $so_post['loader_ref_id'] = $_POST['postData']['loader_ref_id'];
    $so_post['remarks'] = $_POST['postData']['remarks'];
    $so_post['po_ref_id'] = $_POST['postData']['po_ref_id'];
    $so_post['deliveryFrom_ref_id'] = $_POST['postData']['deliveryFrom_ref_id'];

     if(isset($_POST['postData']['sor_ref_id'])){
      $sor_id = $_POST['postData']['sor_ref_id'];
      $so_keyword = "update";
      $so_id = $_POST['postData']['sor_ref_id'];
      $so_whereCon = "id = '$sor_id'";
    }else{
      $so_keyword = "insert";
      $so_whereCon = "";
    }//End condition

    $query = create_SQL_query_by_array($so_post,$sale_order_receive_table,$so_keyword,array(),$so_whereCon);
    $res = runQuerywithResponse($con,$query,"");

    //Update Status in SO
    if($res['status'] == 'true'){
      $so_status = get_SO_PO_status($_POST['postData']['so_ref_id'],"",$_POST['postData']['weight'],'SO');
      $so_id = $_POST['postData']['so_ref_id'];
      $query = create_SQL_query_by_array(array('status' => $so_status),$sale_order_table,'update',array(),"id = $so_id");
      runQuerywithResponse($con,$query,"");
    }//End if condition


    //echo $res['id'];
    //print_r($res );
  }//End if condition


  $_POST['postData']['sor_ref_id'] = ($res['id'] ? $res['id'] : $_POST['postData']['sor_ref_id']);


  $query = create_SQL_query_by_array($_POST['postData'],$purchase_order_receive_table,$keyword,array('delivery_to','so_weight','total_weight','total_deliveryFrom_ref_id'),$whereCon);
  $res = runQuerywithResponse($con,$query,"");

  
  //Update Status in PO
  if($res['status'] == 'true'){
    $po_status = get_SO_PO_status($_POST['postData']['po_ref_id'],$_POST['postData']['total_deliveryFrom_ref_id'],$_POST['postData']['total_weight'],'PO');
    $po_id = $_POST['postData']['po_ref_id'];
    $query = create_SQL_query_by_array(array('status' => $po_status),$purchase_order_table,'update',array(),"id = $po_id");
    runQuerywithResponse($con,$query,"");
  }//End if condition


echo json_encode($res);

?>
