<?php
	
	error_reporting(0);
	require "../../connection.php";
  	require "../../functions.php";
	if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {$_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));}
	if(!isset($_POST['postData'])){exit();}
	
	//Spliting Values for Lot
	$_POST['poIdOrLot'] = explode('=>', $_POST['poIdOrLot']);

	$arr = array();
	$i = 0;
	foreach($_POST['postData'] as $value){
		if(isset($value['amount'])){
			$arr[$i]['date'] = $value['date'];
			$arr[$i]['amount'] = $value['amount'];
			$arr[$i]['description'] = $value['description'];
			
			if($_POST['keyword'] == 'Lot'){
				$arr[$i]['lot_number'] = $_POST['poIdOrLot'][3];
				$arr[$i]['godown_ref_id'] = $_POST['poIdOrLot'][2];
			}//End if condition

			if($_POST['keyword'] == 'PO'){
				$arr[$i]['po_ref_id'] = $_POST['poIdOrLot'][0];
			}//End if condition
			

			$arr[$i]['exp_update_id'] = $value['exp_update_id'];
			if($value['id'] == 'other'){
				$arr[$i]['exp_ref_id'] = "";
				$arr[$i]['other_particular'] = $value['title'];
			}else{
				$arr[$i]['exp_ref_id'] = $value['id'];	
				$arr[$i]['other_particular'] = "";
			}//End if condition
			$i++;
		}//end if condition
	}//End foreach loop

	foreach($arr as $value){
		if(isset($value['exp_update_id'])){
			$keyword = "update";
			$whereCon = "id = "."'".$value['exp_update_id']."'";
		}else{
			$keyword = "insert";
			$whereCon = "";
		}//End condition
		$query = create_SQL_query_by_array($value,$expenses_table,$keyword,array('show','exp_update_id',),$whereCon);
		mysqli_query($con,$query);
		echo mysqli_error($con);
	}//End foreach

	echo "done";

?>