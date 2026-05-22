<?php

  require "../../connection.php";
  require "../../functions.php";
  $_POST = (array) json_decode(file_get_contents('php://input'));
  if(!isset($_POST['postData'])){exit();}
  //print_r($_POST['postData']);
  //exit();
  if(isset($_POST['postData']->id)){
    $keyword = "update";
    $id = $_POST['postData']->id;
    $whereCon = "id = '$id'";
  }else{
    $_POST['postData']->insert_date = date('d-m-Y');
    $_POST['postData']->insert_time = date("h:i:sa");
    $keyword = "insert";
    $whereCon = "";
  }

  if($_POST['postData']->db_keyword == 'variety'){
    $skipArr = $skipArrData = array('db_keyword','sr','item_abbr');
  }else{
    $skipArr = $skipArrData = array('db_keyword','sr');
  }//End if condition
  


  //echo $whereCon;
  $query = create_SQL_query_by_array($_POST['postData'],$_POST['postData']->db_keyword,$keyword,$skipArr,$whereCon);
  echo json_encode(runQuerywithResponse($con,$query,""));
?>