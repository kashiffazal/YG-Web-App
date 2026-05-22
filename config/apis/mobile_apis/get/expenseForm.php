<?php
    error_reporting(0);
    require "../../../connection.php";
    require "../../../functions.php";
    require "../../../config.php";

    $arrExpList = json_decode(get_dataFromURL($domainPath."/config/apis/expenses/get_expenses_list.php"),true);
    array_pop($arrExpList);//Remove last element of array (Other field)
    $fieldInitialValues = array();
    foreach($arrExpList as $key => $value){

        $modName = $value['id'];
        $fieldDate = $modName."=>date";
        $fieldDesc = $modName."=>description";
        $fieldAmount = $modName."=>amount";
        $value['fieldNameDate'] = $fieldDate;
        $value['fieldNameDesc'] = $fieldDesc;
        $value['fieldNameAmount'] = $fieldAmount;
        
        $fieldInitialValues[$fieldDate] = "";
        $fieldInitialValues[$fieldDesc] = "";
        $fieldInitialValues[$fieldAmount] = "";

        $arrExpList[$key] = $value;
    }//End foreach

    $arrLot = json_decode(get_dataFromURL($domainPath."/config/apis/expenses/get_lot_or_po_list.php?keyword=Lot"),true);
    //print_r($arr);
    foreach($arrLot as $key => $value){
        $value['key'] = $value['id']."=>".$value['value'].'=>'.$value['gd_id']."=>".$value['exactLot'];
        $value['label'] = $value['lot_number'];
        $arrLot[$key] = $value;
    }//End foreach

    $arrPO = json_decode(get_dataFromURL($domainPath."/config/apis/expenses/get_lot_or_po_list.php?keyword=PO"),true);
    //print_r($arr);
    foreach($arrPO as $key => $value){
        $value['key'] = $value['id']."=>".$value['value'].'=>'.$value['gd_id']."=>".$value['exactLot'];
        $value['label'] = $value['value'];
        $arrPO[$key] = $value;
    }//End foreach

    $res = array();
    if(sizeof($arrLot) >= 1){
        $res['status'] = 'true';
        $res['dataLot'] = $arrLot;
        $res['dataPO'] = $arrPO;
        $res['exList'] = $arrExpList;
        $res['fieldInitialValues'] = $fieldInitialValues;
    }else{
        $res['status'] = 'false';
        $res['error'] = "No lot found for delivery";
    }//End if condition

    echo json_encode($res);

?>