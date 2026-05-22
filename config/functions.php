<?php

    function create_SQL_query_by_array($array,$tableName,$action,$skipArray,$whereCondition){
      //Modifying skipArray for create index as value ---------------------------//
      $skipArrayMod = array();
      if(isset($skipArray)){foreach($skipArray as $value){$skipArrayMod[$value] = $value;}}
      //--------------------------------------------------------------------------//
      $colsString = "";
      $valuesString = "";
      $updateString = "";
      $valuesStringMod = "";
      //Creating Columns ---------------------------------------------------------------------------------------//
      foreach($array as $key => $value){

        if($key == array_search($key,$skipArrayMod)){continue;}//if it's found any skiped value then skip this route
        if(gettype($value) == 'array'){

            //Merge All array into one array ----------------------------------//
            $newArray = array();$a = 0;
            foreach($value as $partialArray){
              foreach ($partialArray as $partialKey => $partialValue) {
                if($a == 0){ $newArray[$partialKey] = $partialValue;
                }else{ $newArray[$partialKey] = $newArray[$partialKey]."=>".$partialValue;}
              }//End inner foreach loop
              $a++;
            }//End outer foreach loop
            //print_r($newArray);
            //-------------------------------------------------------------------//
            foreach($newArray as $keyInner => $valueInner){
              if($keyInner == array_search($keyInner,$skipArrayMod)){continue;}//if it's found any skiped value then skip this route
              $colsString .= $keyInner .",";
              $valuesString .= "'".addslashes($valueInner) ."',";
              $updateString .= $keyInner." = '".addslashes($valueInner)."',";
            }//End 1st inner foreach



        }else{
          $colsString .= $key .",";
          $valuesString .= "'".addslashes($value) ."',";
          $updateString .= $key." = '".addslashes($value)."',";
        }//End dif condition
      }//End foreach
      $colsString = rtrim($colsString,",");
      $valuesString = rtrim($valuesString,",");
      $updateString = rtrim($updateString,",");

      if($action == "insert"){
        $query = "INSERT INTO $tableName(".$colsString.")VALUES(".$valuesString.")";
      }else if($action == "update"){
        $query = "UPDATE $tableName SET ".$updateString." WHERE ".$whereCondition;
      }else{
        $query = "Please provide action, e.g. 'insert' or 'update'";
      }//End if condition
      //--------------------------------------------------------------------------------------------------------//
      return  $query;
    }//End function


    function runQuerywithResponse($con,$query,$id){
    		$res = array();
    		if(!mysqli_query($con,$query)){
    			$res['status'] = 'false';
    			$res['response'] = 'Error';
    			$res['error'] = mysqli_error($con);
    		}else{
    			$res['status'] = 'true';
    			$res['response'] = 'Success';
    			if($id){$res['id'] = $id;
    			}else{$res['id'] = mysqli_insert_id($con);}
    		}//End if condition
    		return $res;
    	}//End function


    function runQuery($con,$SQL_query){
      global $con;
      $result = mysqli_query($con,$SQL_query);
      $arr = array();
      while($row = mysqli_fetch_assoc($result)){$arr[] = $row;}//End while loop
      return $arr;
    }//End function


    /* gets the data from a URL */
    function get_dataFromURL($url) {
      $ch = curl_init();
      $timeout = 5;
      curl_setopt($ch, CURLOPT_URL, $url);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
      curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
      curl_setopt($ch, CURLOPT_HTTPHEADER, array("cache-control: no-cache"));
      $data = curl_exec($ch);
      curl_close($ch);
      return $data;
    }
    
  /* post the data from a URL */
    function post_dataToURL($url,$postVariable,$response,$return) {
      //$postVariable = http_build_query($postVariable);
      $handle = curl_init($url);
      curl_setopt($handle, CURLOPT_POST, true);
      curl_setopt($handle, CURLOPT_POSTFIELDS, http_build_query($postVariable));
      //curl_setopt($handle, CURLOPT_HTTPHEADER, array("Content-type: multipart/form-data"));
      if(!$response){curl_setopt($handle,CURLOPT_RETURNTRANSFER,1);}
      $returnData = curl_exec($handle);
      curl_close($handle);
      if($return){return $returnData;}
    }

    function listConvert($con,$arr,$items_table,$origins_table,$variery_table,$packing_table,$seller_table,$buyer_table,$broker_table,$transporter_table,$loader_table,$godown_table){
      global $con;

      if(!isset($arr[0])){
        $arr2 = array();
        $arr2[0] = $arr;
        $arr = $arr2;
      }

      for($i=0;$i<sizeof($arr);$i++){ 
        
        //Getting Item name
        if($items_table && $arr[$i]['item_ref_id']){
          $id_p = $arr[$i]['item_ref_id'];
          $p_item = runQuery($con,"SELECT item_name,item_abbr FROM $items_table WHERE id = '$id_p'");
          $arr[$i]['item'] = $p_item[0]['item_name'];
          $arr[$i]['item_abbr'] = $p_item[0]['item_abbr'];
        }//End if condition

        //Getting Origin
        if($origins_table && $arr[$i]['origin_ref_id']){
          $id_p = $arr[$i]['origin_ref_id'];
          $p_data = runQuery($con,"SELECT origin FROM $origins_table WHERE id = '$id_p'");
          $arr[$i]['origin'] = $p_data[0]['origin'];
        }//End if condition

        //Getting Variety
        if($variery_table && $arr[$i]['variety_ref_id']){
          $id_p = $arr[$i]['variety_ref_id'];
          $p_data = runQuery($con,"SELECT title FROM $variery_table WHERE id = '$id_p'");
          $arr[$i]['variety'] = $p_data[0]['title'];
        }//End if condition

        //Get Packing
        if($packing_table && $arr[$i]['packing_ref_id']){
          $id_p = $arr[$i]['packing_ref_id'];
          $p_data = runQuery($con,"SELECT title FROM $packing_table WHERE id = '$id_p'");
          $arr[$i]['packing'] = $p_data[0]['title'];
        }//End if condition

        //Getting Seller Name
        if($seller_table && $arr[$i]['seller_ref_id']){
          $id_p = $arr[$i]['seller_ref_id'];
          $p_data = runQuery($con,"SELECT seller_name FROM $seller_table WHERE id = '$id_p'");
          $arr[$i]['seller'] = $p_data[0]['seller_name'];
        }//End if condition

        //Getting Buyer Name
        if($buyer_table && $arr[$i]['buyer_ref_id']){
          $id_p = $arr[$i]['buyer_ref_id'];
          $p_data = runQuery($con,"SELECT buyer_name FROM $buyer_table WHERE id = '$id_p'");
          $arr[$i]['buyer'] = $p_data[0]['buyer_name'];
        }//End if condition

        //Getting Broker Name
        if($broker_table && $arr[$i]['broker_ref_id']){
          $id_p = $arr[$i]['broker_ref_id'];
          $p_data = runQuery($con,"SELECT broker_name FROM $broker_table WHERE id = '$id_p'");
          $arr[$i]['broker'] = $p_data[0]['broker_name'];
        }//End if condition

        //Getting Transporter Name
        if($transporter_table && $arr[$i]['transporter_ref_id']){
          $id_p = $arr[$i]['transporter_ref_id'];
          $p_data = runQuery($con,"SELECT transporter_name FROM $transporter_table WHERE id = '$id_p'");
          $arr[$i]['transporter'] = $p_data[0]['transporter_name'];
        }//End if condition

        //Getting Loader Name
        if($loader_table && $arr[$i]['loader_ref_id']){
          $id_p = $arr[$i]['loader_ref_id'];
          $p_data = runQuery($con,"SELECT loader_name FROM $loader_table WHERE id = '$id_p'");
          $arr[$i]['loader'] = $p_data[0]['loader_name'];
        }//End if condition

        //Getting Godown Name
        if($godown_table && $arr[$i]['godown_ref_id']){
          $id_p = $arr[$i]['godown_ref_id'];
          $p_godown = runQuery($con,"SELECT godown_name,godown_abbr FROM $godown_table WHERE id = '$id_p'");
          $arr[$i]['godown_name'] = $p_godown[0]['godown_name'];
          $arr[$i]['godown_abbr'] = $p_godown[0]['godown_abbr'];
        }//End if condition

        //Modified Lot Number
        //$arr[$i]['lot_number'] = $arr[$i]['lot_number']."-".$p_item[0]['item_abbr']."-".$p_godown[0]['godown_abbr'];

        //Modified Quantity
        //$arr[$i]['quantity'] = array_sum(explode(",",$arr[$i]['quantity']));

      }//End for loop
      return $arr;
    }//End function



  function createDeliveryArray($buyerId,$weight){
    $idArr = explode(",",$buyerId);
    $weightArr = explode(",",$weight);
    $responseArray = array();
    $i = 0;
    foreach($idArr as $id){
      $responseArray[$i] = array('deliveryFrom_ref_id'=>$idArr[$i], 'delivety_qty'=>$weightArr[$i]);
      $i++;
    }//End foreach
    return $responseArray;
  }//End function


  function getBuyerNameById($buyersId,$buyer_tableName){
    if($buyersId){
     global $con;
     $buyer_name = array();
     $deliveryFrom_ref_id = explode(",",$buyersId);

     
     foreach($deliveryFrom_ref_id as $value){
      $p_data = runQuery($con,"SELECT buyer_name FROM $buyer_tableName WHERE id = '$value'");
      $buyer_name[] = $p_data[0]['buyer_name'];
     }//End foreach
     return implode(",", $buyer_name);
     //-----------------------------------------------------//
   }//End if condition
  }//End function

  function getDataById($id,$tableName,$columnNames = '*',$where_var = 'id',$multy_data = null,$notEqual = false){
    global $con;
    $arr_db = array();
    if($notEqual){$conditionSign = '!=';}else{$conditionSign = '=';}
    $SQL = "SELECT $columnNames FROM $tableName WHERE $where_var $conditionSign '$id'";
    $result = mysqli_query($con,$SQL);
    if($multy_data){
      $arr = array();
      while($row = mysqli_fetch_assoc($result)){$arr[] = $row;}//End while loop  
      return $arr;
    }else{
      $row = mysqli_fetch_assoc($result);
      return $row;      
    }//End if condition
  }//End function

  function get_sql_data($tableName,$columnNames = '*'){
    global $con;
    $arr_db = array();
    $SQL = "SELECT $columnNames FROM $tableName";
    $result = mysqli_query($con,$SQL);
    $arr = array();
    while($row = mysqli_fetch_assoc($result)){$arr[] = $row;}//End while loop
    return $arr;
  }//End function

  function dash_to_empty($var){if($var == '-'){$var = '';}return $var;}//End function

  function get_SO_PO_status($so_po_id,$comparingNumber,$totalWeight,$keyword){
    
    global $con;
    if($keyword == 'SO'){
      global $sale_order_receive_table;
      $SQL_in = "SELECT id,weight FROM $sale_order_receive_table WHERE so_ref_id = '$so_po_id'";
    }else if($keyword == 'PO'){
      global $purchase_order_receive_table;
      $SQL_in = "SELECT id,weight FROM $purchase_order_receive_table WHERE po_ref_id = '$so_po_id'";
    }//End if condition

    //Getting PO Status -----------------------------------------------------------------//
    $result_in = mysqli_query($con,$SQL_in);
    $arr_in = array();
    $temp = array();
    while($row_in = mysqli_fetch_assoc($result_in)){$arr_in[] = $row_in;$temp[] = $row_in['weight'];}//End while loop

    if(gettype($comparingNumber) != 'array'){$comparingNumber = explode(",",$comparingNumber);}

    if($comparingNumber[0]){
      if(sizeof($comparingNumber) == sizeof($arr_in)){$status = 'received';}
      if(sizeof($comparingNumber) > sizeof($arr_in)){$status = 'pending';}
    }else{
      if($totalWeight == array_sum($temp)){$status = 'received';}
      if($totalWeight > array_sum($temp)){$status = 'pending';}
    }//End if condition

    if(sizeof($arr_in) == 0){$status = 'remain';} 
    return $status;
    //-------------------------------------------------------------------------------------//
  }//End function

    

  function filter_delivery_from_skip_id($skip_id,$arr){
    $search = array_search(trim($skip_id),$arr);
    unset($arr[$search]);
    return $arr = array_values($arr);//Reset array index
  }


  function filter_delivery_form_array($po_ref_id,$so_ref_id,$df_id,$df_name,$df_qty,$extract_PO,$extract_POR,$extract_SO,$extract_SOR,$skip_id_from_SO = null,$skip_id_from_SOR = null,$skip_id_from_PO = null,$skip_id_from_POR = null){
      global $con;
      global $purchase_order_receive_table;
      global $sale_order_table;
      global $sale_order_receive_table;

      //echo "<h1>".$id."---".$df_id."-----".$skip_id_from_SO."</h1>";
      $df_id =  explode(",", $df_id);
      $df_name =  explode(",", $df_name);
      $df_qty =  explode(",", $df_qty);

      //Filtering from Purchase Order Receive
      $receivedDeliveryFrom = array();
      if($extract_POR){
        $SQL = "SELECT deliveryFrom_ref_id FROM $purchase_order_receive_table WHERE po_ref_id = '$po_ref_id'";
        $result = mysqli_query($con,$SQL);
        while($row = mysqli_fetch_assoc($result)){$receivedDeliveryFrom[] = trim($row['deliveryFrom_ref_id']);}//End while loop
        //$receivedDeliveryFrom = filter_delivery_from_skip_id(1,$receivedDeliveryFrom);
        if(isset($skip_id_from_POR)){$receivedDeliveryFrom = filter_delivery_from_skip_id($skip_id_from_POR,$receivedDeliveryFrom);}//End if condition
        //print_r($receivedDeliveryFrom);
      }//End if condition

      if($extract_SOR){
        $SQL = "SELECT deliveryFrom_ref_id FROM $sale_order_receive_table WHERE so_ref_id = '$so_ref_id'";
        $result = mysqli_query($con,$SQL);
        while($row = mysqli_fetch_assoc($result)){$receivedDeliveryFrom[] = $row['deliveryFrom_ref_id'];}//End while loop
        if(isset($skip_id_from_SOR)){$receivedDeliveryFrom = filter_delivery_from_skip_id($skip_id_from_SOR,$receivedDeliveryFrom);}//End if condition
      }//End if condition

      //Filtering from Sale Order
      if($extract_SO){
        $SQL = "SELECT deliveryFrom_ref_id_po FROM $sale_order_table WHERE po_ref_id = '$po_ref_id'";
        $result = mysqli_query($con,$SQL);
        while($row = mysqli_fetch_assoc($result)){$receivedDeliveryFrom[] = trim($row['deliveryFrom_ref_id_po']);}//End while loop
        if(isset($skip_id_from_SO)){$receivedDeliveryFrom = filter_delivery_from_skip_id($skip_id_from_SO,$receivedDeliveryFrom);}//End if condition
        // if(isset($skip_id_from_SO)){
        //  $search = array_search(trim($skip_id_from_SO),$receivedDeliveryFrom);
        //   unset($receivedDeliveryFrom[$search]);
        //   $receivedDeliveryFrom = array_values($receivedDeliveryFrom);//Reset array index
        // }//End if condition

      }//End if condition
      //print_r($receivedDeliveryFrom);
      //print_r($df_id);
      $res = array();
      if(sizeof($receivedDeliveryFrom) >= 1){
        foreach($receivedDeliveryFrom as $value){
          $search = array_search(trim($value),$df_id);
          unset($df_id[$search]);
          unset($df_name[$search]);
          unset($df_qty[$search]);
          $res['df_id'] = array_values($df_id);//Reset array index
          $res['df_name'] = array_values($df_name);//Reset array index
          $res['df_qty'] = array_values($df_qty);//Reset array index
        }//End foreach
      }else{
          $res['df_id'] = $df_id;//Reset array index
          $res['df_name'] = $df_name;//Reset array index
          $res['df_qty'] = $df_qty;//Reset array index
      }//End if condition
      //echo "<pre>";print_r($res);echo "</pre>";
      //Creating array
      $response = array();
      if(sizeof($res['df_id']) >= 1){
        for($i=0;$i<sizeof($res['df_id']);$i++){ 
          $response[$i]['index'] = $i;
          $response[$i]['id'] = $res['df_id'][$i];
          $response[$i]['name'] = $res['df_name'][$i];
          $response[$i]['weight'] = $res['df_qty'][$i];
        }//End for loop
      }//end if condition
      return $response;
  }//End function



  function get_godown_lot_by_godown_id($item_ref_id,$godown_list){
    global $purchase_order_table;
    global $purchase_order_receive_table;
    #Getting all PO(s) of same item -----------------------------------------------------------------//
    $row_item = getDataById($item_ref_id,$purchase_order_table,'id','item_ref_id',true);
    #print_r($row_item);
    foreach($row_item as $value){
      #Getting all POR's lot number with po_ref_id
      $row_item_lot = getDataById($value['id'],$purchase_order_receive_table,'godown_ref_id,lot_number','po_ref_id',true);
      $temp_lot = array();
      foreach($row_item_lot as $value_inner){
        #Separate godown wise
        for($i=0; $i<sizeof($godown_list); $i++){
          if($godown_list[$i]['id'] == $value_inner['godown_ref_id']){
            //$lists['godown'][$i]['lot_numbers'][] = $value_inner['lot_number'].$lists['godown'][$i]['godown_abbr'].$po_id;
            $godown_list[$i]['lot_numbers'][] = $value_inner['lot_number'];
            $godown_list[$i]['lot_numbers'] = array_unique($godown_list[$i]['lot_numbers']);
          }//end if condition           
        }//End for loop

      }//End foreach
    }//End foreach
    return $godown_list;
  }//End function



  function get_unique_lot_number($itemDetails = false){
    global $con;
    global $purchase_order_receive_table;
    global $godown_table;

    $result = mysqli_query($con,"SELECT id,lot_number,godown_ref_id,po_ref_id FROM $purchase_order_receive_table WHERE lot_number != ''");
    $lot_list_temp = array();
    while($row_po = mysqli_fetch_assoc($result)){
      $godown_abbr = getDataById($row_po['godown_ref_id'],$godown_table,'id,godown_abbr,godown_name','id');
      if($itemDetails){
        global $purchase_order_table;
        global $items_table;
        global $origins_table;
        global $variery_table;
        $item_details = getDataById($row_po['po_ref_id'],$purchase_order_table,'item_ref_id,variety_ref_id,origin_ref_id','id');
        $item_details = listConvert($con,$item_details,$items_table,$origins_table,$variery_table,'','','','','','','');
      }else{ $item_details = array(0=>'');}//End if condition
      $lot_list_temp[] = array(
        'id' => $row_po['id'],
        'lot_number' => $row_po['lot_number'].'-'.$godown_abbr['godown_abbr'],
        'value' => $row_po['lot_number'].'-'.$godown_abbr['godown_abbr'],
        'gd_id' => $godown_abbr['id'],
        'gd_abbr' => $godown_abbr['godown_abbr'],
        'exactLot' => $row_po['lot_number'],
        'godown_name' => $godown_abbr['godown_name'],
        'item_details' => $item_details[0]
      );
    }//End while loop
    $temp_arr = array();
    $res = null;
    foreach($lot_list_temp as $value){
      for($i=0;$i<sizeof($temp_arr);$i++){
        if(trim($value['lot_number']) == trim($temp_arr[$i]['lot_number'])){
          $res = false;
          break;
        }else{
          $res = true;
        }//End if condition
      }//End for loop
      if($res || sizeof($temp_arr) == 0){
        $temp_arr[] = $value;
      }//End if condition
    }//End foreach
    return $temp_arr;
  }//End fucntion


  function getAdjustmentWeight($lot_number,$gd_id,$variety_id){
    global $adjustment_table;
    global $con;
    $increment = 0;
    $decrement = 0;
    
    $sql = "SELECT increment,decrement FROM $adjustment_table WHERE lot_number = '$lot_number' AND godown_ref_id = '$gd_id' AND variety_ref_id = '$variety_id'";
    $result = mysqli_query($con,$sql);
    $arr = array();
    while($row = mysqli_fetch_assoc($result)){
      $increment = $increment + (int) $row['increment'];
      $decrement = $decrement + (int) $row['decrement'];
    }//End while loop
    
    return $increment - $decrement;
  }//end function


  function saveFile($filename,$filecontent,$folderPath){
      if(strlen($filename)>0){
        if(!file_exists($folderPath)) {mkdir($folderPath);}
          $file = @fopen($folderPath . DIRECTORY_SEPARATOR . $filename,"w");
          if($file != false){
            fwrite($file,$filecontent);
            fclose($file);
            return 1;
          }
          return -2;
      }
      return -1;
  }//End function


  function sortMltidymentialArray($arr,$sortBy,$reverceToggle){
    foreach ($arr as $key => $part) {$sort[$key] = strtotime($part[$sortBy]);}
    array_multisort($sort, SORT_ASC, $arr);
    if($reverceToggle){ $arr = array_reverse($arr);}
    return $arr;  
  }//End function


  function get_item_variety($item_array){
    global $con;
    global $variery_table;
    foreach($item_array as $key => $value){
      $item_ref_id = $value['id'];
      $variety_arr = runQuery($con,"SELECT id,title FROM $variery_table WHERE item_ref_id = '$item_ref_id'");
      $value['varietyArr'] = array();
      foreach($variety_arr as $value_inner){$value['varietyArr'][] = $value_inner;}//End foreach
      $item_array[$key] = $value;
    }//End foreach
    return $item_array;
  }//End fucntion


  function addKeyInArray($arr){
    $i = 1;
    foreach($arr as $key => $value){
      $value['key'] = $i++;
      $arr[$key] = $value;
    }
    return $arr;
  }//End function

  function array_unique_multidymential($arr){return array_map("unserialize", array_unique(array_map("serialize", $arr)));}//End function

  function currentPOSONumber($keyword){
    global $con;
    if($keyword === 'po'){
      global $purchase_order_table;
      $tableName = $purchase_order_table;
      $colName = 'po_number';
    }else{
      global $sale_order_table;
      $tableName = $sale_order_table;
      $colName = 'so_number';
    }//End if condition

      $data = runQuery($con,"SELECT COUNT(id) AS count FROM $tableName");
      $number = ($data[0]['count']+1);
      //$number = 159;

      $data = runQuery($con,"SELECT id FROM $tableName WHERE $colName = '$number'");
      if(isset($data[0])){
        $number = ($number+1);
      }//End if condition
      return $number;
  }//End function

  function fileReferanceList(){
    global $con;
    global $purchase_order_table;
    $data = runQuery($con,"SELECT file_reference FROM $purchase_order_table");
    $fileRef = array();
    foreach($data as $value){
      $fileRef[] = $value['file_reference'];
    }//End foreach
    return $fileRef;
  }//End fucntion

?>



