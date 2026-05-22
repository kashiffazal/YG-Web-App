<?php

    error_reporting(0);
    require "../../../connection.php";
    require "../../../functions.php";
    require "../../../config.php";

    $type = $_GET['type'];
    $poso_id = $_GET['id'];
    
    $data = json_decode(get_dataFromURL($domainPath."/config/apis/mutual/get_data_list.php"),true);

    foreach($data['item'] as $key => $value){
        $value['key'] = $value['id'];
        $value['label'] = $value['item_abbr']." - ".$value['item_name'];
        $value['key'] = $value['key']."=>".$value['label'];
        $data['item'][$key] = $value;
    }//End foreach

    foreach($data['variety'] as $key => $value){
        $value['key'] = $value['id'];
        $value['label'] = $value['title'];
        $value['key'] = $value['key']."=>".$value['label'];
        $data['variety'][$key] = $value;
    }//End foreach

    foreach($data['origin'] as $key => $value){
        $value['key'] = $value['id'];
        $value['label'] = $value['origin'];
        $value['key'] = $value['key']."=>".$value['label'];
        $data['origin'][$key] = $value;
    }//End foreach

    foreach($data['packing'] as $key => $value){
        $value['key'] = $value['id'];
        $value['label'] = $value['title'];
        $value['key'] = $value['key']."=>".$value['label'];
        $data['packing'][$key] = $value;
    }//End foreach

    foreach($data['transporter'] as $key => $value){
        $value['key'] = $value['id'];
        $value['label'] = $value['transporter_name'];
        $value['key'] = $value['key']."=>".$value['label'];
        $data['transporter'][$key] = $value;
    }//End foreach

    foreach($data['loader'] as $key => $value){
        $value['key'] = $value['id'];
        $value['label'] = $value['loader_name'];
        $value['key'] = $value['key']."=>".$value['label'];
        $data['loader'][$key] = $value;
    }//End foreach

    foreach($data['godown'] as $key => $value){
        $value['key'] = $value['id'];
        $value['label'] = $value['godown_abbr']." - ".$value['godown_name'];
        $value['key'] = $value['key']."=>".$value['label'];
        $data['godown'][$key] = $value;
    }//End foreach





    if(isset($type)){
        if($type == 'po'){
            $table = $purchase_order_table;
            $tableReceive = $purchase_order_receive_table;
            $refCol = 'po_ref_id';
        }else{
            $table = $sale_order_table;
            $tableReceive = $sale_order_receive_table;
            $refCol = 'so_ref_id';
        }//End if condition
        $poso_data = runQuery($con,"SELECT deliveryFrom_ref_id,delivety_qty FROM $table WHERE id = '$poso_id'");
        if($poso_data[0]['deliveryFrom_ref_id']){
            $por_data = runQuery($con,"SELECT deliveryFrom_ref_id FROM $tableReceive WHERE $refCol = '$poso_id'");
            $delArr = explode(",",$poso_data[0]['deliveryFrom_ref_id']);
            //print_r($delArr);
            $newDelArr = null;
            if(sizeof($por_data)>0){
                foreach($por_data as $mainValue){
                    if(($key = array_search($mainValue['deliveryFrom_ref_id'], $delArr)) !== false) {
                        unset($delArr[$key]);
                    }//End if condition
                }//End foreach
                $poso_data[0]['deliveryFrom_ref_id'] = implode(",",$delArr);
            }//End if condition

            $poso_data[0]['deliveryFrom'] = getBuyerNameById($poso_data[0]['deliveryFrom_ref_id'],$buyer_table);
            $deliveryFromName = explode(",",$poso_data[0]['deliveryFrom']);
            $deliveryFromWeight = explode(",",$poso_data[0]['delivety_qty']);
            $deliveryFromIds = explode(",",$poso_data[0]['deliveryFrom_ref_id']);
            //print_r($deliveryFromName);
            $dFrom = array();
            for($i=0;$i < sizeof($deliveryFromName);$i++){
                $dFrom[] = array('key' => $i."=>".$deliveryFromIds[$i],'label' => $deliveryFromName[$i], 'weight' => $deliveryFromWeight[$i]);
            }//End for loop
            $data['deliveryFrom'] = $dFrom;
        }//end if condition
    }//End if condition

    
    




    $res = array();
    $res['status'] = true;
    $res['data'] = $data;
    echo json_encode($res);
?>
