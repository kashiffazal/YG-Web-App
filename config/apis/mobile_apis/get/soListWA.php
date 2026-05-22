<?php
    error_reporting(0);
    require "../../../connection.php";
    require "../../../functions.php";
    require "../../../config.php";


    $data = json_decode(get_dataFromURL($domainPath."/config/apis/saleOrder/so/getSO_list.php?mobileData=true"),true);
    $data = $data['data'];
    
    $arr = array();
    $responseArray = array();
    $i = 0;
    foreach($data as $rowData){
        $rowData['key'] = $i;

        //Delivery From Arr ----//
        if($rowData['deliveryFrom']){
            $rowData['deliveryFromArr'] = array();
            $deliveryFromName = explode(",",$rowData['deliveryFrom']);
            $deliveryFromWeight = explode(",",$rowData['delivety_qty']);
            for($a=0;$a<sizeof($deliveryFromName);$a++){
                $rowData['deliveryFromArr'][$a] = array('name' => $deliveryFromName[$a], 'weight' => $deliveryFromWeight[$a]);
            }//End for loop
        }//End if condition
        //----------------------//
        
        if($rowData['deliveryFrom_ref_id_po']){
            $rowData['deliveryFromNamePO'] = getBuyerNameById($rowData['deliveryFrom_ref_id_po'],$buyer_table);
        }//End if condition
        


        $so_ref_id = $rowData['id'];
        $SQL = "SELECT * FROM $sale_order_receive_table WHERE so_ref_id = '$so_ref_id'";
        
        $arrSor = array();
        $totalDeliver = 0;
        $result = mysqli_query($con,$SQL);
        while($row = mysqli_fetch_assoc($result)){
            $totalDeliver = $totalDeliver+ (int) $row['weight'];
            if($row['deliveryFrom_ref_id']){
                $row['deliveryFromName'] = getBuyerNameById($row['deliveryFrom_ref_id'],$buyer_table);
            }//End if condition
            $arrSor[] = $row;
        }//End while loop
        if(sizeof($arrSor) > 0){
            $arrSor = listConvert($con,$arrSor,'','','','','','','',$transporter_table,$loader_table,'');
        }//End if condition
        

        $rowData['sor_data'] = $arrSor;
        $rowData['remainingBalance'] = ($rowData['quantity'] - $totalDeliver);

        $arr[] = $rowData;
        $i++;
    }//End while loop

    $responseArray['status'] = true;
    $responseArray['data'] = $arr;
    echo json_encode($responseArray);
?>
