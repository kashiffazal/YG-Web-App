<?php
    error_reporting(0);
    require "../../../connection.php";
    require "../../../functions.php";
    
    $id = $_GET['id'];
    $tableName = $_GET['tableName'];

    if(isset($id)){
        $SQL = "SELECT * FROM $tableName WHERE id = '$id'";
    }else{
        $SQL = "SELECT * FROM $tableName";
    }//End if condition

    $arr = runQuery($con,$SQL);

    $res = array();
    if(sizeof($arr) >= 1){

        
        for($i = 0;$i < sizeof($arr); $i++){
            
            if(
                trim($tableName) === trim($ma_soform_table)
                OR
                trim($tableName) === trim($ma_adjustment_table)
            ){
                $id = $arr[$i]['lot_number_ref_id'];
                $SQL = "SELECT lot_number,item_ref_id,variety_ref_id,origin_ref_id,godown_ref_id,packing_ref_id,transporter_ref_id,loader_ref_id FROM $ma_poform_table WHERE id = '$id'";
                $qr = runQuery($con,$SQL);
                $arr[$i]['so_delivery_date_mod'] = date('d-M-Y',strtotime($arr[$i]['so_delivery_date']));
                $arr[$i]['lot_number'] = $qr[0]['lot_number'];
                $arr[$i]['item_ref_id'] = $qr[0]['item_ref_id'];
                $arr[$i]['variety_ref_id'] = $qr[0]['variety_ref_id'];
                $arr[$i]['origin_ref_id'] = $qr[0]['origin_ref_id'];
                $arr[$i]['godown_ref_id'] = $qr[0]['godown_ref_id'];
                $arr[$i]['packing_ref_id'] = $qr[0]['packing_ref_id'];
                $arr[$i]['transporter_ref_id'] = $qr[0]['transporter_ref_id'];
                $arr[$i]['loader_ref_id'] = $qr[0]['loader_ref_id'];
            }//End if condition

            if(trim($tableName) === trim($ma_poform_table)){
                $arr[$i]['po_receive_date_mod'] = date('d-M-Y',strtotime($arr[$i]['po_receive_date']));
            }//End if condition


            $arr[$i]['entry_date'] = date('d-M-Y', strtotime($arr[$i]['insert_date'])).", ".$arr[$i]['insert_time'];
            $arr[$i]['key'] = $i;


        }//End for loop





        $arr = array_reverse($arr);
        $arr = listConvert($con,$arr,$items_table,$origins_table,$variery_table,$packing_table,'','','',$transporter_table,$loader_table,$godown_table);



        $res['status'] = 'true';
        $res['data'] = $arr;
    }else{
        $res['status'] = 'false';
        $res['error'] = "No record found";
    }//End if condition


    echo json_encode($res);

?>
