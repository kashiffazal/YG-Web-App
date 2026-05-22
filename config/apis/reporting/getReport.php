<?php
	error_reporting(0);
	if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {$_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));}
	include "../../connection.php";
	include "../../config.php";
	include "../../functions.php";
	include "../mutual/get_date_and_time.php";
	include "./includes/html_head.php";//Meta Header for Excel ($html_head)
	include "./includes/report_functions.php";

	$PD = $_POST['data'];
	$PD['title_dateFrom'] = date('d-m-Y', strtotime($PD['dateFrom']));
	$PD['title_dateTo'] = date('d-m-Y', strtotime($PD['dateTo']));
	$PD['dateFrom'] = ($PD['dateFrom'] ? date('Y-m-d',strtotime($PD['dateFrom'])) : "");
	$PD['dateTo'] = ($PD['dateTo'] ? date('Y-m-d',strtotime($PD['dateTo'])) : "");


	//print_r($PD);//exit();

	$exportFormat = $PD['exportFormat'];
	$exportType = $PD['exportType'];
	$pageOrientation = "A4-L";

	/*Temp Var*/
	//$PD['type'] = 'PO';
	// $PD['type'] = 'SO';
	// //$PD['dateFrom'] = date('Y-m-d',strtotime('06-11-2015'));
	// //$PD['dateTo'] = date('Y-m-d',strtotime('30-11-2018'));
	// $PD['dateFrom'] = "";
	// $PD['dateTo'] = "";
	// $PD['status'] = 'All';
	/*End Temp Var*/


	$table = "";
	if($PD['type'] == 'PO'){
		$po_data = rp_get_po_so_data($PD['type'],$PD['status'],$PD['dateFrom'],$PD['dateTo']);
	    //print_r($po_data);
	    $tableWidthArray = array(7,7,12,6,9,7,8,12,12,12,7);
		include "./includes/po/po_header.php";//$header
		include "./includes/po/po_table.php";//$po_table
		$table = $po_table;
	}//End if condition

	if($PD['type'] == 'SO'){
		$so_data = rp_get_po_so_data($PD['type'],$PD['status'],$PD['dateFrom'],$PD['dateTo']);
	    //print_r($so_data);
	    $tableWidthArray = array(7,7,4,6,7,6,13,7,7,10,12,7,7);
		include "./includes/so/so_header.php";//$header
		include "./includes/so/so_table.php";//$po_table
		$table = $po_table;
	}//End if condition

	if($PD['type'] == 'Expenses'){
		$ex_data = rp_get_expenses_array($PD['expenseType'],$PD['lotPONumberId'],$PD['dateFrom'],$PD['dateTo'],$PD['sort_by_po_lot'],$PD['reverce']);
	    //print_r($ex_data);
	    $tableWidthArray = array(8,11,36,36,9);
		include "./includes/expenses/expense_header.php";//$header
		include "./includes/expenses/expense_table.php";//$ex_table
		$table = $ex_table;
		$pageOrientation = "A4";
	}//End if condition

	if($PD['type'] == 'Adjustment'){
		$ad_data = rp_get_adjustment_array($PD['adjustmentType'],$PD['adjustmentLotNumber'],$PD['dateFrom'],$PD['dateTo']);
	    //print_r($ad_data);
	    if($PD['adjustmentType'] === 'all'){
	    	$tableWidthArray = array(12,12,12,28,12,12,12);	
	    }else{
	    	$tableWidthArray = array(12,12,12,40,12,12);
	    }
		include "./includes/adjustment/adjustment_header.php";//$header
		include "./includes/adjustment/adjustment_table.php";//$ad_table
		$table = $ad_table;
		$pageOrientation = "A4";
	}//End if condition


	if($PD['type'] == 'Item'){
		$it_data = rp_get_item_array($PD['item_ref_id'],$PD['origin_ref_id'],$PD['godown_ref_id']);
	    //print_r($it_data);
	    $tableWidthArray = array(8,11,36,36,9);
		include "./includes/item/item_header.php";//$header
		include "./includes/item/item_table.php";//$ex_table
		$table = $it_table;
	}//End if condition



	//exit();

	$html = "
	<html xmlns:x='urn:schemas-microsoft-com:office:excel'>
	<html>
		".$html_head."
		<body>".$table."</body>
	</html>";


	//echo $header.$html;
	//exit();

	include "./includes/create_report.php";//Create PDF or Excel

?>