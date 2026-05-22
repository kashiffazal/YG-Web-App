<?php
  //error_reporting(0);
  require '../../../plugins/sendPuchNotificationExpo/vendor/autoload.php';
  require "../../../connection.php";
  require "../../../functions.php";
  require "../../../config.php";
  if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {$_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));}
  if(!isset($_POST['postData'])){exit();}
  
    
  $deliveryFrom_ref_id = "";
  $delivety_qty = "";
  $bags = "";
  foreach($_POST['postData']['deliveryFromObj'] as $value) {
    $deliveryFrom_ref_id = $deliveryFrom_ref_id.($deliveryFrom_ref_id ? "," : "").$value['deliveryFrom_ref_id'];
    $delivety_qty = $delivety_qty.($delivety_qty ? "," : "").$value['delivety_qty'];
  }//End foreach loop

  $_POST['postData']['normalData']['deliveryFrom_ref_id'] = $deliveryFrom_ref_id;
  $_POST['postData']['normalData']['delivety_qty'] = $delivety_qty;
  $_POST['postData'] = $_POST['postData']['normalData'];
  //print_r($_POST['postData']);


  if(isset($_POST['postData']['id'])){
    $keyword = "update";
    $id = $_POST['postData']['id'];
    $whereCon = "id = '$id'";
  }else{
    $keyword = "insert";
    $whereCon = "";
    $_POST['postData']['status'] = 'remain';
  }//End condition


  $_POST['postData']['broker_ref_id'] = dash_to_empty($_POST['postData']['broker_ref_id']);
  $_POST['postData']['deliveryFrom_ref_id'] = dash_to_empty($_POST['postData']['deliveryFrom_ref_id']);
  $_POST['postData']['variety_ref_id'] = dash_to_empty($_POST['postData']['variety_ref_id']);



  $query = create_SQL_query_by_array($_POST['postData'],$purchase_order_table,$keyword,array(),$whereCon);
  $res = runQuerywithResponse($con,$query,"");
  if($res['status'] == 'true' && $keyword == 'insert'){
    $postNotificationArray = array(
      'title' => 'PO Receive',
      'msg' => 'PO # '.$_POST['postData']['po_number'].' has been submitted...',
      'data' => array('type' => 'po')
    );
    $res['notification'] = json_decode(post_dataToURL($domainPath."/config/apis/pushNotification/index.php",$postNotificationArray,false,true));
  }//End if condition
  

  echo json_encode($res);
?>
