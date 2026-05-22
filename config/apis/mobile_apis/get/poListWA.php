<?php
    //error_reporting(0);
    require "../../../connection.php";
    require "../../../functions.php";
    require "../../../config.php";

    $responseArray = array();
    $SQL = "SELECT * FROM $purchase_order_table WHERE status != 'received'";

    $result = mysqli_query($con,$SQL);
    $arr = array();
    $i = 0;
    while($row = mysqli_fetch_assoc($result)){
        $row['key'] = $i;

        //$deliveryFrom_ids =  explode(",", $row['deliveryFrom_ref_id']);

        //Delivery From Arr ----//
        if($row['deliveryFrom_ref_id']){
            $row['deliveryFrom'] = getBuyerNameById($row['deliveryFrom_ref_id'],$buyer_table);
            $row['deliveryFromArr'] = array();
            $deliveryFromName = explode(",",$row['deliveryFrom']);
            $deliveryFromWeight = explode(",",$row['delivety_qty']);
            for($a=0;$a<sizeof($deliveryFromName);$a++){
                $row['deliveryFromArr'][$a] = array('name' => $deliveryFromName[$a], 'weight' => $deliveryFromWeight[$a]);
            }//End for loop
        }//End if condition
        //----------------------//



        //Getting PO Receive data
        $po_ref_id = $row['id'];
        $por_data = runQuery($con,"SELECT * FROM $purchase_order_receive_table WHERE po_ref_id = '$po_ref_id'");

        //Getting Remaining balance in PO
        $totalReceived = 0;
        foreach($por_data as $key => $value){
            $totalReceived = $totalReceived+ (int) $value['weight'];
            if($value['deliveryFrom_ref_id']){
                $value['deliveryFromName'] = getBuyerNameById($value['deliveryFrom_ref_id'],$buyer_table);
            }//End if condition
            if($value['so_ref_id']){
                $so_ref_id = $value['so_ref_id'];
                $soNumber = runQuery($con,"SELECT so_number FROM $sale_order_table WHERE id = '$so_ref_id'");
                $value['so_number'] = $soNumber[0]['so_number'];
            }//End if condition
            $value = listConvert($con,$value,'','','','','','','',$transporter_table,$loader_table,$godown_table);
            $por_data[$key] = $value[0];
        }
        $row['por_data'] = $por_data;
        $row['remainingBalance'] = ($row['quantity'] - $totalReceived);

        $arr[] = $row;
        $i++;
    }//End while loop

    $arr = array_reverse($arr);
    $arr = listConvert($con,$arr,$items_table,$origins_table,$variery_table,$packing_table,$seller_table,$buyer_table,$broker_table,'','','');
    $responseArray['status'] = true;
    $responseArray['data'] = $arr;
    echo json_encode($responseArray);
?>
