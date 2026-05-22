<?php
  error_reporting(0);
  require "../../connection.php";
  require "../../functions.php";
  $id = $_GET['id'];
  $tableName = $_GET['tableName'];

  if(isset($id)){
    $SQL = "SELECT * FROM $tableName WHERE id = '$id'";
  }else{
    $SQL = "SELECT * FROM $tableName";
  }//End if condition


  $result = mysqli_query($con,$SQL);
  $arr = array();
  $i = 1;
  while($row = mysqli_fetch_assoc($result)){
  	$row['sr'] = $i;
    if($row['item_ref_id']){
      $temp_row = getDataById($row['item_ref_id'],$items_table,'item_abbr');
      $row['item_abbr'] = $temp_row['item_abbr'];
    }//End if condition
  	$arr['data'][] = $row;
  	$i++;
  }//End while loop

  if($tableName == $variery_table){
    $arr['item_data'] = get_sql_data($items_table,'id,item_abbr,item_name');
  }
  

  echo json_encode($arr);
?>
