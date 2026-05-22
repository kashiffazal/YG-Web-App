<?php 
	error_reporting(0);
	require "../../connection.php";
	$SQL = "SELECT id,title FROM $expenses_list_table";
	$result = mysqli_query($con,$SQL);
  	while($row = mysqli_fetch_assoc($result)){$arr[] = $row;}

  	
	$lot_po_data = explode('=>', $_GET['lotOrPONumber']);
	$keyword = $_GET['keyword'];

	if($keyword == 'Lot'){
		$lot_number = $lot_po_data[3];
		$godown_ref_id = $lot_po_data[2];
		$where_con = "lot_number = '$lot_number' AND godown_ref_id = '$godown_ref_id'";
	}//end if conditionv
	if($keyword == 'PO'){
		$po_ref_id = $lot_po_data[0];
		$where_con = "po_ref_id = '$po_ref_id'";
	}//End if condition

	$SQL = "SELECT amount,date,other_particular,description,id FROM $expenses_table WHERE ".$where_con;

	//print_r($arr);
  	//if(isset($lot_id)){
		for($i=0;$i<sizeof($arr);$i++){
			$exp_ref_id = $arr[$i]['id'];
	  		$result = mysqli_query($con,$SQL." AND exp_ref_id = '$exp_ref_id'");
	  		$row = mysqli_fetch_assoc($result);
	  		//print_r($row);
	  		$arr[$i]['amount'] = $row['amount'];
	  		$arr[$i]['description'] = $row['description'];
	  		$arr[$i]['date'] = $row['date'];
	  		$arr[$i]['exp_update_id'] = $row['id'];
	  	}//End foreach
//exit();
	  	//Add other field in array
		$result = mysqli_query($con,$SQL." AND exp_ref_id = ''");
		$row = mysqli_fetch_assoc($result);
		$otherData = array();
		$otherData['id'] = 'other';
		$otherData['exp_update_id'] = $row['id'];
		$otherData['title'] = $row['other_particular'];
		$otherData['amount'] = $row['amount'];
		$otherData['description'] = $row['description'];
		$otherData['date'] = $row['date'];
		$otherData['otherField'] = 'true';
		$arr[] = $otherData;
	//}//End if condition

  	//$arr = array_reverse($arr);
  	echo json_encode($arr);
?>