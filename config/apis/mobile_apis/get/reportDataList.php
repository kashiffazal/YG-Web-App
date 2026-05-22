<?php

require "../../../functions.php";
require "../../../config.php";

$res = array();

$data = json_decode(get_dataFromURL($domainPath."/config/apis/expenses/get_lot_or_po_list.php?keyword=Lot"),true);
foreach($data as $key => $value){
    $value['key'] = $value['id'];
    $value['label'] = $value['lot_number'];
    $data[$key] = $value;
}//End foreach
$res['lot'] = $data;

$data = json_decode(get_dataFromURL($domainPath."/config/apis/expenses/get_lot_or_po_list.php?keyword=PO"),true);
foreach($data as $key => $value){
    $value['key'] = $value['id'];
    $value['label'] = $value['value'];
    $data[$key] = $value;
}//End foreach
$res['PO'] = $data;

$data = json_decode(get_dataFromURL($domainPath."/config/apis/reporting/includes/item/get_listing.php"),true);
foreach($data['item_list'] as $key => $value){
    $value['key'] = $value['id'];
    $value['label'] = $value['item_abbr'];
    $data['item_list'][$key] = $value;
}//End foreach
foreach($data['godown_list'] as $key => $value){
    $value['key'] = $value['id'];
    $value['label'] = $value['godown_name'];
    $data['godown_list'][$key] = $value;
}//End foreach
foreach($data['origin_list'] as $key => $value){
    $value['key'] = $value['id'];
    $value['label'] = $value['origin'];
    $data['origin_list'][$key] = $value;
}//End foreach
$res['item'] = $data;


$response = array();
$response['status'] = true;
$response['data'] = $res;

echo json_encode($response);


?>