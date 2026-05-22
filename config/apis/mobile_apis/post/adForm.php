<?php

    require "../../../connection.php";
    require "../../../functions.php";
    require "../../../config.php";
    require "../../mutual/get_date_and_time.php";

    $_POST['insert_date'] = $server_date;
    $_POST['insert_time'] = $server_time;
    $_POST['status'] = "pending";
    

    $query = create_SQL_query_by_array($_POST,$ma_adjustment_table,'insert',array(),'');
    $res = runQuerywithResponse($con,$query,"");
    if($res['status'] == 'true'){
        $res['countData'] = json_decode(get_dataFromURL($domainPathMB."/get/dashboard.php"));
    }//End if condition
    echo json_encode($res);


?>