<?php
  //error_reporting(0);
  //include '../includes/other_includes/redirect.php';

	//Local Host
	$con = mysqli_connect("localhost","root","","gd_db") or die("Connection was not established");

	//Tables name
	$users_table = "users";
	$expenses_table = "expenses";
	$purchase_order_table = "purchase_order";
	$purchase_order_receive_table = "purchase_order_receive";
	$sale_order_table = "sale_order";
	$sale_order_receive_table = "sale_order_receive";
	$weightOut_table = "weight_out";
	$items_table = "items";
	$origins_table = "origins";
	$variery_table = "variety";
	$packing_table = "packing";
	$seller_table = "seller";
	$buyer_table = "buyer";
	$broker_table = "broker";
	$transporter_table = "transporter";
	$loader_table = "loader";
	$godown_table = "godown";
	$expenses_list_table = "expenses_list";
	$adjustment_table = "adjustment";
	//Mobile App Tables
	$ma_poform_table = "ma_poform";
	$ma_soform_table = "ma_soform";
	$ma_adjustment_table = "ma_adjustment";

?>

