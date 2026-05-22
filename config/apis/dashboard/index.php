<?php
    //error_reporting(0);
    require "../../connection.php";
    require "../../functions.php";

    $sessionToken = $_GET['sessionToken'];
    
    $tableArr = array('po' => $purchase_order_table,'so' => $sale_order_table);

    $res = array();

    foreach($tableArr as $key => $value){
        $arr = array();
        $data = runQuery($con,"SELECT COUNT(*) AS pending FROM $value WHERE status = 'pending'");
        $arr['pending'] = $data[0]['pending'];
        $data = runQuery($con,"SELECT COUNT(*) AS remain FROM $value WHERE status = 'remain'");
        $arr['remain'] = $data[0]['remain'];
        $data = runQuery($con,"SELECT COUNT(*) AS received FROM $value WHERE status = 'received'");
        $arr['received'] = $data[0]['received'];
        $res[$key] = $arr;
    }//End foreach

    $arr = array();
    $data = runQuery($con,"SELECT COUNT(*) AS lot FROM $expenses_table WHERE lot_number != ''");
    $arr['lot'] = $data[0]['lot'];
    $data = runQuery($con,"SELECT COUNT(*) AS po FROM $expenses_table WHERE po_ref_id != ''");
    $arr['po'] = $data[0]['po'];
    $arr['total'] = $arr['po'] + $arr['lot'];

    // array_merge($res,$arr)
    $res['expenses'] = $arr;

    //Getting user details by session token
    $sessionData = base64_decode($sessionToken);
    $sessionData = explode("=>",$sessionData);
    $user_id = $sessionData[1];
    $data = runQuery($con,"SELECT name,role_title,createDate,createTime FROM $users_table WHERE id = '$user_id'");
    $res['userData'] = $data[0];

    $response = array();
    $response['status'] = true;
    $response['data'] = $res;
    echo json_encode($response);

?>
