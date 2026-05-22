<?php
  error_reporting(0);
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

  if(isset($_POST['postData']['id'])){
    $keyword = "update";
    $id = $_POST['postData']['id'];
    $whereCon = "id = '$id'";
  }else{
    $keyword = "insert";
    $whereCon = "";
    //Set default Status
    $_POST['postData']['status'] = 'remain';
  }//End condition



  $_POST['postData']['broker_ref_id'] = dash_to_empty($_POST['postData']['broker_ref_id']);
  $_POST['postData']['deliveryFrom_ref_id'] = dash_to_empty($_POST['postData']['deliveryFrom_ref_id']);
  $_POST['postData']['po_ref_id'] = dash_to_empty($_POST['postData']['po_ref_id']);
  $_POST['postData']['lot_por_ref_id'] = dash_to_empty($_POST['postData']['lot_por_ref_id']);




  if($_POST['postData']['po_ref_id']){
    $_POST['postData']['deliveryFrom_ref_id'] = "";
    $_POST['postData']['delivety_qty'] = "";
  }//end if condition

  if($_POST['postData']['deliveryFrom_ref_id_po']){
    $deliveryFrom_ref_id_so = explode("=>", $_POST['postData']['deliveryFrom_ref_id_po']);
    $_POST['postData']['quantity'] = $deliveryFrom_ref_id_so[1];
    $_POST['postData']['deliveryFrom_ref_id_po'] = $deliveryFrom_ref_id_so[0];
  }//End if condition


  //print_r($_POST['postData']);exit();


  //echo json_encode($_POST['postData']);
  //exit();

  if(isset($_POST['postData']['lot_number'])){
    $skipArr = array('item_ref_id','origin_ref_id','availQuantity');
  }else{
    $skipArr = array('file_reference','item_ref_id','origin_ref_id','availQuantity');
  }//End if condition


  $query = create_SQL_query_by_array($_POST['postData'],$sale_order_table,$keyword,$skipArr,$whereCon);
  $res = runQuerywithResponse($con,$query,"");
  if($res['status'] == 'true' && $keyword == 'insert'){
    $postNotificationArray = array(
      'title' => 'SO Receive',
      'msg' => 'SO # '.$_POST['postData']['so_number'].' has been submitted...',
      'data' => array('type' => 'so')
    );
    $res['notification'] = json_decode(post_dataToURL($domainPath."/config/apis/pushNotification/index.php",$postNotificationArray,false,true));
  }//End if condition
  echo json_encode($res);
?>
