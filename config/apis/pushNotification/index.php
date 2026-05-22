<?php

    //error_reporting(0);
    require '../../plugins/sendPuchNotificationExpo/vendor/autoload.php';
    require "../../connection.php";
    require "../../functions.php";
    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {$_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));}
        
    $title = $_POST['title'];
    $msg = $_POST['msg'];
    $array = $_POST['data'];


    $data = runQuery($con,"SELECT id,deviceToken FROM $users_table WHERE type = 'mobile' AND role = 'warehouse'");
    // You can quickly bootup an expo instance
    $res = array();
    if($expo = \ExponentPhpSDK\Expo::normalSetup()){
      foreach($data as $value){
          $key = $value['deviceToken'];
          $userId = 'ygv01'.$value['id'];
          if($array){
              $notification = ['title' => $title,'body' => $msg, 'data'=> json_encode($array)];
          }else{
              $notification = ['title' => $title,'body' => $msg];
          }//End if condition
          try{
              $expo->notify($userId,$notification);//$userId from database
              $res[] = array($userId,'subscribe');
          }catch(Exception $e){
              $expo->subscribe($userId, $key); //$userId from database
              $expo->notify($userId,$notification);
              $res[] = array($userId,'new subscribtion');
          }//End try
      }//End foreach
    }//End if condition


    echo json_encode($res);


?>