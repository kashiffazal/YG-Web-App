<?php

	function rp_get_po_so_data($type,$status,$dateFrom = false,$dateTo = false){
		global $con;
		global $purchase_order_table;
		global $purchase_order_receive_table;
		global $sale_order_table;
		global $sale_order_receive_table;
		global $sale_order_table;
		global $items_table;
		global $origins_table;
		global $variery_table;
		global $packing_table;
		global $seller_table;
		global $buyer_table;
		global $broker_table;
		global $godown_table;

		if($status == 'All'){$statusCondition = "status != ''";}else{$statusCondition = "status = '$status'";}//End if condition

		if($type == 'PO'){
			if($dateFrom AND $dateTo){$dateRangeCondition = "STR_TO_DATE(po_date,'%d-%m-%Y') BETWEEN '$dateFrom' AND '$dateTo' AND ";}else{$dateRangeCondition = "";}
			$data = runQuery($con,"SELECT * FROM $purchase_order_table WHERE $dateRangeCondition $statusCondition");
			$arr = array();
			$i = 0;
			foreach($data as $value){
				$value = listConvert($con,$value,$items_table,$origins_table,$variery_table,$packing_table,$seller_table,$buyer_table,$broker_table,'','','');
				$po_ref_id = $value[0]['id'];
				$arr[$i] = $value[0];
				$arr[$i]['po_receive'] = runQuery($con,"SELECT * FROM $purchase_order_receive_table WHERE po_ref_id = '$po_ref_id'");
				$temp = array();
				foreach($arr[$i]['po_receive'] as $innerVal){
					if($innerVal['so_ref_id']){
						$so_ref_id = $innerVal['so_ref_id'];
						$so_number = runQuery($con,"SELECT so_number FROM $sale_order_table WHERE id = '$so_ref_id'");
						$innerVal['so_number'] = $so_number[0]['so_number'];
					}else{$innerVal['so_number'] = "";}//End if condition
					if($innerVal['godown_ref_id']){
						$gd_ref_id = $innerVal['godown_ref_id'];
						$gd_number = runQuery($con,"SELECT godown_name FROM $godown_table WHERE id = '$gd_ref_id'");
						$innerVal['godown_name'] = $gd_number[0]['godown_name'];
					}else{$innerVal['godown_name'] = "";}//End if condition
					$temp[] = $innerVal;
				}//End foreach
				$arr[$i]['po_receive'] = $temp;
				$i++;
			}//End foreach
		}//End if condition for PO

		if($type == 'SO'){
			if($dateFrom AND $dateTo){$dateRangeCondition = "STR_TO_DATE(so_date,'%d-%m-%Y') BETWEEN '$dateFrom' AND '$dateTo' AND ";}else{$dateRangeCondition = "";}
			$data = runQuery($con,"SELECT * FROM $sale_order_table WHERE $dateRangeCondition $statusCondition");
			$arr = array();
			$i = 0;
			foreach($data as $value){

				$value = listConvert($con,$value,'','',$variery_table,$packing_table,'',$buyer_table,$broker_table,'','','');
				$tempData = rp_get_item_and_origin_for_so($value[0]['po_ref_id'],$value[0]['lot_por_ref_id']);
				$value[0]['item_abbr'] = $tempData['item_abbr'];
				$value[0]['origin'] = $tempData['origin'];
				$value[0]['godown_name'] = $tempData['godown_name'];
				
				$so_ref_id = $value[0]['id'];
				$arr[$i] = $value[0];

				if($arr[$i]['po_ref_id']){
					$po_ref_id = $arr[$i]['po_ref_id'];
					$po_number = runQuery($con,"SELECT po_number FROM $purchase_order_table WHERE id = '$po_ref_id'");
					$arr[$i]['po_number'] = $po_number[0]['po_number'];
				}else{$arr[$i]['po_number'] = "";}//End if condition

				$arr[$i]['so_receive'] = runQuery($con,"SELECT * FROM $sale_order_receive_table WHERE so_ref_id = '$so_ref_id'");
				$i++;
			}//End foreach
		}//End if condition for PO
		return $arr;
	}//End function


	function rp_get_item_and_origin_for_so($po_ref_id,$lot_por_ref_id){
		//echo $po_ref_id."  --  ".$lot_por_ref_id."<br/>";
		global $con;
		global $purchase_order_table;
		global $purchase_order_receive_table;
		global $items_table;
		global $origins_table;
		global $godown_table;

		if(!$po_ref_id){
			$data = runQuery($con,"SELECT po_ref_id,godown_ref_id FROM $purchase_order_receive_table WHERE id = '$lot_por_ref_id'");
			$po_ref_id = $data[0]['po_ref_id'];
			$godown_ref_id = $data[0]['godown_ref_id'];
			$godown_name = runQuery($con,"SELECT godown_name FROM $godown_table WHERE id = '$godown_ref_id'");
		}//End if condition

		$data = runQuery($con,"SELECT item_ref_id,origin_ref_id FROM $purchase_order_table WHERE id = '$po_ref_id'");
		//print_r($data);
		$item_ref_id = $data[0]['item_ref_id'];
		$origin_ref_id = $data[0]['origin_ref_id'];
		
		$item_name = runQuery($con,"SELECT item_abbr FROM $items_table WHERE id = '$item_ref_id'");
		$origin_name = runQuery($con,"SELECT origin FROM $origins_table WHERE id = '$origin_ref_id'");
		

		return array('item_abbr' => $item_name[0]['item_abbr'], 'origin' => $origin_name[0]['origin'], 'godown_name' => ($godown_name[0]['godown_name'] ? $godown_name[0]['godown_name'] : '-'));
	}//End function


	function rp_get_expenses_array($expenseType,$lotPONumberId,$dateFrom = false,$dateTo = false,$sortBy,$reverce){
		global $con;
		global $expenses_table;
		global $purchase_order_table;
		global $godown_table;
		global $expenses_list_table;


		if($dateFrom AND $dateTo){$dateRangeCondition = "STR_TO_DATE(date,'%d-%m-%Y') BETWEEN '$dateFrom' AND '$dateTo' AND ";}else{$dateRangeCondition = "";}
		
		if($lotPONumberId == 'All'){
			if($expenseType == 'Lot'){$otherCondition = "lot_number != '' AND godown_ref_id != ''";}//End if condition
			if($expenseType == 'PO'){$otherCondition = "po_ref_id != ''";}//End if condition
		}else{
			$details = explode("=>",$lotPONumberId);	
			if($expenseType == 'Lot'){$otherCondition = "lot_number = '".$details[3]."' AND godown_ref_id = '".$details[2]."'";}//End if condition
			if($expenseType == 'PO'){$otherCondition = "po_ref_id = '".$details[0]."'";}//End if condition
		}//End if condition
		
		$data = runQuery($con,"SELECT * FROM $expenses_table WHERE $dateRangeCondition $otherCondition");

		$temp = array();
		foreach($data as $value){
			if($lotPONumberId == 'All' AND $expenseType == 'PO'){
				$po_ref_id = $value['po_ref_id'];
				$po_data = runQuery($con,"SELECT po_number FROM $purchase_order_table WHERE id = '$po_ref_id'");
				$value['lot_or_po_number'] = $po_data[0]['po_number'];
			}else if($lotPONumberId == 'All' AND $expenseType == 'Lot'){
				$gd_ref_id = $value['godown_ref_id'];
				$gd_number = runQuery($con,"SELECT godown_abbr FROM $godown_table WHERE id = '$gd_ref_id'");
				$value['lot_or_po_number'] = $value['lot_number'].'-'.$gd_number[0]['godown_abbr'];
			}else{
				$value['lot_or_po_number'] = $details[1];
			}//End if condition

			if($value['exp_ref_id']){
				$ex_ref_id = $value['exp_ref_id'];
				$ex_title = runQuery($con,"SELECT title FROM $expenses_list_table WHERE id = '$ex_ref_id'");
				$value['perticular'] = $ex_title[0]['title'];
			}else{
				$value['perticular'] = $value['other_particular'];
			}//End if condition

			$temp[] = $value;
		}//end foreah
		$data = $temp;

	  	//Sorting Array Date wise ===============================================//
		$data = sortMltidymentialArray($data,$sortBy,$reverce);

		return $data;
	}//End function


	function rp_get_adjustment_array($type,$lotNumber,$dateFrom = false,$dateTo = false){
		global $con;
		global $adjustment_table;
		global $godown_table;
		global $variery_table;
		if($type == 'all'){ $whereCondition = ""; }//End if condition
		if($type == 'increment'){ $whereCondition = "WHERE increment != ''"; }//End if condition
		if($type == 'decrement'){ $whereCondition = "WHERE decrement != ''"; }//End if condition
		if($lotNumber != 'all'){ $whereCondition .= ($whereCondition ? "AND " : 'WHERE ')."lot_number = '$lotNumber'"; }//End if condition
		if($dateFrom AND $dateTo){ $whereCondition .= ($whereCondition ? "AND " : 'WHERE ')."STR_TO_DATE(insert_date,'%Y-%m-%d') BETWEEN '$dateFrom' AND '$dateTo'"; }//End if condition
		$res = runQuery($con,"SELECT * FROM $adjustment_table $whereCondition");

		foreach($res as $key => $value){
			
			$godown_ref_id = $value['godown_ref_id'];
			$godown_ref_id = runQuery($con,"SELECT godown_name,godown_abbr FROM $godown_table WHERE id = '$godown_ref_id'");
			$value['godown_name'] = $godown_ref_id[0]['godown_name'];
			$value['godown_abbr'] = $godown_ref_id[0]['godown_abbr'];

			$variety_ref_id = $value['variety_ref_id'];
			$variety_ref_id = runQuery($con,"SELECT title FROM $variery_table WHERE id = '$variety_ref_id'");
			$value['variety'] = $variety_ref_id[0]['title'];

			$res[$key] = $value;
		}//End foreach

		return $res;
	}//End function

	function rp_get_item_array($item_ref_id,$origin_ref_id,$godown_ref_id){
		//echo $origin_ref_id;
		$responseArray = array();
		$lot_number_arr = rp_getLotNumberByItem($item_ref_id,$origin_ref_id,$godown_ref_id);
		$responseArray['lotWise'] = rp_getLOtBalance($lot_number_arr);
		$responseArray['godownWise'] = rp_godown_wise_arr($responseArray['lotWise']);
		$responseArray['partyWise'] = rp_getBuyer_balances($item_ref_id,$origin_ref_id,$godown_ref_id);
		//print_r($responseArray);
	}//End function

	function rp_getLotNumberByItem($item_ref_id,$origin_ref_id,$godown_ref_id){
		global $con;
		global $purchase_order_table;
		global $purchase_order_receive_table;
		if($item_ref_id === 'all'){
			$whereCondition = "";
		}else{
			$whereCondition = "WHERE item_ref_id = '$item_ref_id'";
		}//End if condition
		if($origin_ref_id != 'all') {$whereCondition .= ($whereCondition ? "AND " : 'WHERE ')."origin_ref_id = '$origin_ref_id'"; }//End if condition
		if($godown_ref_id === 'all') {
			$porWhereCondition = "";
		}else{
			$porWhereCondition = " AND godown_ref_id = '$godown_ref_id'";
		}//End if condition


		$response = array();
		$res_po = runQuery($con,"SELECT id FROM $purchase_order_table $whereCondition");
		foreach($res_po as $key => $value){
			$po_ref_id = $value['id'];
			$res_por = runQuery($con,"SELECT lot_number,godown_ref_id FROM $purchase_order_receive_table WHERE po_ref_id = '$po_ref_id' AND lot_number != '' $porWhereCondition");
			foreach($res_por as $keyInner => $valueInner){$response[] = $valueInner;}//End foreach
		}//End foreach
		return array_unique_multidymential($response);
	}//End fucntion

	function rp_getLOtBalance($lotNumberAndGodownRefId){
		global $con;
		global $purchase_order_receive_table;
		global $purchase_order_table;
		global $sale_order_table;
		global $sale_order_receive_table;
		global $godown_table;

		foreach($lotNumberAndGodownRefId as $key => $value){
			$lot_number = $value['lot_number'];
			$godown_ref_id = $value['godown_ref_id'];
			$res_por = runQuery($con,"SELECT po_ref_id,weight FROM $purchase_order_receive_table WHERE lot_number = '$lot_number' AND godown_ref_id = '$godown_ref_id'");

			#Getting PO Weight for this item-------//
			// $po_ref_ids = array();
			// foreach($res_por as $valueInner){$po_ref_ids[] = $valueInner['po_ref_id'];}//End foreach
			// $po_ref_ids = array_unique($po_ref_ids);
			// $po_opeinig_weight = array();
			// foreach($po_ref_ids as $valueInner){
			// 	$res_po = runQuery($con,"SELECT quantity FROM $purchase_order_table WHERE id = '$valueInner'");
			// 	$po_opeinig_weight[] = $res_po[0]['quantity'];
			// }//End foreach
			//print_r($po_opeinig_weight);
			#------------------------------------//

			#Getting Received Weight for this item --------//
			$receivedWeight = array();
			foreach($res_por as $valueInner){$receivedWeight[] = $valueInner['weight'];}//End foreach
			$value['receivedWeight'] = array_sum($receivedWeight);
			//print_r($receivedWeight);
			#----------------------------------------------//

			#Getting SO Delivered Weigh-----------//
			$so_deliver_weight = array();
			$res_so = runQuery($con,"SELECT id FROM $sale_order_table WHERE lot_number = '$lot_number' AND godown_ref_id = '$godown_ref_id'");
			foreach($res_so as $keyInner => $valueInner){
				$so_ref_id = $valueInner['id'];
				$res_sor = runQuery($con,"SELECT weight FROM $sale_order_receive_table WHERE so_ref_id = '$so_ref_id'");
				$so_deliver_weight[] = $res_sor[0]['weight'];
			}//End foreach
			$value['soldWeight'] = array_sum($so_deliver_weight);
			//print_r($so_deliver_weight);
			#-------------------------------------//

			#getting Godown Name ------------------------//
			$godown_ref_id = $value['godown_ref_id'];
			$godown_ref_id = runQuery($con,"SELECT godown_name FROM $godown_table WHERE id = '$godown_ref_id'");
			$value['godown_name'] = $godown_ref_id[0]['godown_name'];
			//-------------------------------------------//

			$value['totalAvailableWeight'] = $value['receivedWeight'] - $value['soldWeight'];
			$lotNumberAndGodownRefId[$key] = $value;
		}//End foreach
		return $lotNumberAndGodownRefId;
	}//End fucntion

	function rp_godown_wise_arr($arr){
		$temp = array();
		foreach($arr as $item){$temp[$item['godown_ref_id']] += (int) $item['totalAvailableWeight'];}
		foreach($temp as $key => $value){
			foreach($arr as $keyInner => $valueInner){
				if($key == $valueInner['godown_ref_id']){
					$value = array('godownName' => '', 'qty' => $value);
					$value['godownName'] = $valueInner['godown_name'];
					break;
				}//End if condition
			}//End foreach
			$temp[$key] = $value;
		}//End foreach
		return $temp;
	}//End function


	function rp_getBuyer_balances($item_ref_id,$origin_ref_id,$godown_ref_id){
		global $con;
		global $purchase_order_table;
		global $purchase_order_receive_table;
		global $sale_order_table;
		global $sale_order_receive_table;
		global $buyer_table;

		if($item_ref_id === 'all'){
			$whereCondition = "";
		}else{
			$whereCondition = "WHERE item_ref_id = '$item_ref_id'";
		}//End if condition
		if($origin_ref_id != 'all') {$whereCondition .= ($whereCondition ? "AND " : 'WHERE ')."origin_ref_id = '$origin_ref_id'"; }//End if condition

		if($godown_ref_id === 'all') {
			$porWhereCondition = "";
		}else{
			$porWhereCondition = " AND godown_ref_id = '$godown_ref_id'";
		}//End if condition


		$response = array();
		$temp = null;
		$res_po = runQuery($con,"SELECT id,buyer_ref_id,origin_ref_id,item_ref_id FROM $purchase_order_table $whereCondition");
		foreach($res_po as $key => $value){
			$po_ref_id = $value['id'];
			$res_por = runQuery($con,"SELECT lot_number,godown_ref_id,weight FROM $purchase_order_receive_table WHERE po_ref_id = '$po_ref_id' AND lot_number != '' $porWhereCondition");
			foreach($res_por as $keyInner => $valueInner){
				$valueInner['buyer_ref_id'] = $value['buyer_ref_id'];
				$buyer_ref_id = $value['buyer_ref_id'];
				$valueInner['origin_ref_id'] = $value['origin_ref_id'];
				$valueInner['item_ref_id'] = $value['item_ref_id'];

				#Getting SO Delivered Weigh-----------//
				$so_deliver_weight = array();
				$lot_number_so = $valueInner['lot_number'];
				$godown_ref_id_so = $valueInner['godown_ref_id'];
				$res_so = runQuery($con,"SELECT id FROM $sale_order_table WHERE lot_number = '$lot_number_so' AND godown_ref_id = '$godown_ref_id_so'");
				foreach($res_so as $valueInner2){
					$so_ref_id = $valueInner2['id'];
					$res_sor = runQuery($con,"SELECT weight FROM $sale_order_receive_table WHERE so_ref_id = '$so_ref_id'");
					$so_deliver_weight[] = $res_sor[0]['weight'];
				}//End foreach
				$valueInner['soldWeight'] = array_sum($so_deliver_weight);
				$valueInner['totalAvailableWeight'] = $valueInner['weight'] - $valueInner['soldWeight'];
				//print_r($so_deliver_weight);
				#-------------------------------------//
				$valueInner['buyerName'] = getBuyerNameById($value['buyer_ref_id'],$buyer_table);
				$response[] = $valueInner;
			}//End foreach
		}//End foreach
		//return array_unique_multidymential($response);

		$temp = array();
		foreach($response as $key => $value){
			if($i == 0){
				$temp[] = $value;
				$i++;
			}else{
				foreach($temp as $key => $valueInner){
					if($value['buyer_ref_id'] == $valueInner['buyer_ref_id'] && $value['origin_ref_id'] == $valueInner['origin_ref_id']){
						$valueInner['totalAvailableWeight'] += $value['totalAvailableWeight'];
						$valueInner['weight'] += $value['weight'];
						$valueInner['soldWeight'] += $value['soldWeight'];
						$temp[$key] = $valueInner;
						$mearge = true;
						break;
					}else{
						$mearge = false;
					}//End if condition
				}//End foreach
				if(!$mearge){$temp[] = $value;}
			}//End if condition
		}//End foreach
		$response = $temp;

		foreach($response as $key => $value){
			$value['po_pending'] = rp_getItemWisePOpending($value['item_ref_id'],$value['origin_ref_id'],$value['buyer_ref_id']);
			$value['so_pending'] = rp_getItemWiseSOpending($value['lot_number'],$value['buyer_ref_id']);
			$response[$key] = $value;
		}//End foreach

	

		return $response;
	}//End fucntion

	function rp_getItemWisePOpending($item_ref_id,$origin_ref_id,$buyer_ref_id){
		global $con;
		global $purchase_order_table;
		global $purchase_order_receive_table;
		$res_po_pending = runQuery($con,"SELECT id,quantity FROM $purchase_order_table WHERE item_ref_id = '$item_ref_id' AND origin_ref_id = '$origin_ref_id' AND buyer_ref_id = '$buyer_ref_id' AND status != 'received'");
		
		
		foreach($res_po_pending as $key => $value){
			$po_ref_id = $value['id'];
			$res_por = runQuery($con,"SELECT weight FROM $purchase_order_receive_table WHERE po_ref_id = '$po_ref_id'");
			$por_weight = array();
			foreach($res_por as $valueInner){$por_weight[] = $valueInner['weight'];}
			//$por_weight[] = $res_por;
			$res_po_pending[$key]['remainingPO'] = $value['quantity'] - array_sum($por_weight);
		}//End foreach
		
		$pending = array();
		foreach($res_po_pending as $key => $value){$pending[] = $value['remainingPO'];}//End foreach

		return array_sum($pending);
		//return "SELECT quantity FROM $purchase_order_table WHERE item_ref_id = '$item_ref_id' AND origin_ref_id = '$origin_ref_id' AND godown_ref_id = '$godown_ref_id' AND buyer_ref_id = '$buyer_ref_id'";
	}//End fucntion
	function rp_getItemWiseSOpending($lot_number,$buyer_ref_id){
		global $con;
		global $sale_order_table;
		global $sale_order_receive_table;
		//echo "SELECT id,quantity FROM $sale_order_table WHERE lot_number = '$lot_number' AND buyer_ref_id = '$buyer_ref_id' AND status != 'received'";
		$res_so_pending = runQuery($con,"SELECT id,quantity FROM $sale_order_table WHERE lot_number = '$lot_number' AND buyer_ref_id = '$buyer_ref_id' AND status != 'received'");
		
		
		// foreach($res_so_pending as $key => $value){
		// 	$so_ref_id = $value['id'];
		// 	$res_sor = runQuery($con,"SELECT weight FROM $sale_order_receive_table WHERE so_ref_id = '$so_ref_id'");
		// 	$sor_weight = array();
		// 	foreach($res_sor as $valueInner){$sor_weight[] = $valueInner['weight'];}
		// 	//$por_weight[] = $res_por;
		// 	$res_so_pending[$key]['remainingSO'] = $value['quantity'] - array_sum($sor_weight);
		// }//End foreach
		
		// $pending = array();
		// foreach($res_so_pending as $key => $value){$pending[] = $value['remainingSO'];}//End foreach

		return $res_so_pending;
		//return "SELECT quantity FROM $purchase_order_table WHERE item_ref_id = '$item_ref_id' AND origin_ref_id = '$origin_ref_id' AND godown_ref_id = '$godown_ref_id' AND buyer_ref_id = '$buyer_ref_id'";
	}//End fucntion


	// function getLotBalance($){

	// }//end function


?>