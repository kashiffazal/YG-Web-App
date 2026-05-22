<?php
    error_reporting(0);
    require "../../../connection.php";
    require "../../../functions.php";

    $tableArr = array('po' => $purchase_order_table,'so' => $sale_order_table);

    $res = array();

    foreach($tableArr as $key => $value){
        $arr = array();
        $data = runQuery($con,"SELECT COUNT(*) AS pending FROM $value WHERE status != 'received'");
        $arr['pending'] = $data[0]['pending'];

        // if($arr['pending'] != 0 && strlen($arr['pending']) == 1){
        //     $arr['pending'] = '0'.$arr['pending'];
        // }//End if condition

        $res[$key] = $arr;
    }//End foreach
    $response = array();
    $response['status'] = true;
    $response['data'] = $res;
    echo json_encode($response);

?>
