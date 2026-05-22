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


  //print_r($_POST['postData']);exit();



  $query = create_SQL_query_by_array($_POST['postData'],$sale_order_receive_table,$keyword,array('total_deliveryFrom_ref_id','total_weight'),$whereCon);
  $res = runQuerywithResponse($con,$query,"");

  //Update Status in SO
  if($res['status'] == 'true'){
    $so_status = get_SO_PO_status($_POST['postData']['so_ref_id'],$_POST['postData']['total_deliveryFrom_ref_id'],$_POST['postData']['total_weight'],'SO');
    $so_id = $_POST['postData']['so_ref_id'];
    $query = create_SQL_query_by_array(array('status' => $so_status),$sale_order_table,'update',array(),"id = $so_id");
    runQuerywithResponse($con,$query,"");
  }//End if condition


  echo json_encode($res);

?>
