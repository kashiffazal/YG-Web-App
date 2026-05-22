<?php
    error_reporting(0);
    require "../../../connection.php";
    require "../../../functions.php";

    $arr = get_unique_lot_number(true);

    foreach($arr as $key => $value){
        $value['key'] = $value['id'];
        $value['label'] = $value['exactLot']."-".$value['item_details']['item_abbr']."-".$value['gd_abbr'];
        $arr[$key] = $value;
    }//End foreach

    $res = array();
    if(sizeof($arr) >= 1){
        $res['status'] = 'true';
        $res['data'] = $arr;
    }else{
        $res['status'] = 'false';
        $res['error'] = "No lot found for delivery";
    }//End if condition

    echo json_encode($res);

?>