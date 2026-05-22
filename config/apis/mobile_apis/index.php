<?php
    error_reporting(0);

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {$_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));}
    require "../../config.php";
    require "../../connection.php";
    require "../../functions.php";

    $action = $_GET['a'];
    $id = $_GET['id'];
    $type = $_GET['type'];
        switch ($action) {
            case 'login':
                $res = json_decode(post_dataToURL($domainPathMB."/login.php",$_POST,false,true));
                break;
            case 'deviceToken':
                $res = json_decode(post_dataToURL($domainPathMB."/post/saveDeviceToken.php",$_POST,false,true));
                break;
            case 'dashboard':
                $res = json_decode(get_dataFromURL($domainPathMB."/get/dashboard.php"));
                break;
            case 'lotList':
                $res = json_decode(get_dataFromURL($domainPathMB."/get/lot_remaining.php"));
                break;
            case 'formList':
                $res = json_decode(get_dataFromURL($domainPathMB."/get/formListData.php?id=".$id."&type=".$type));
                break;
            // case 'poForm':
            //     $res = json_decode(post_dataToURL($domainPathMB."/post/poForm.php",$_POST,false,true));
            //     break;
            // case 'poLogMA':
            //     $res = json_decode(get_dataFromURL($domainPathMB."/get/logs.php?tableName=".$ma_poform_table));
            //     break;
            case 'poLogWA':
                $res = json_decode(get_dataFromURL($domainPathMB."/get/poListWA.php"));
                break;
            case 'soLogWA':
                $res = json_decode(get_dataFromURL($domainPathMB."/get/soListWA.php"));
                break;
            case 'soForm':
                $res = json_decode(post_dataToURL($domainPathMB."/post/soForm.php",$_POST,false,true));
                break;
            case 'soLog':
                $res = json_decode(post_dataToURL($domainPathMB."/get/logs.php?tableName=".$ma_soform_table,$_POST,false,true));
                break;
            case 'adForm':
                $res = json_decode(post_dataToURL($domainPathMB."/post/adForm.php",$_POST,false,true));
                break;
            // case 'adLog':
            //     $res = json_decode(post_dataToURL($domainPathMB."/get/logs.php?tableName=".$ma_adjustment_table,$_POST,false,true));
            //     break;
            case 'exForm':
                $res = json_decode(get_dataFromURL($domainPathMB."/get/expenseForm.php"));
                break;
            case 'reportDetails':
                $res = json_decode(get_dataFromURL($domainPathMB."/get/reportDataList.php"));
                break;
            case 'reportGenerate':
                $res = json_decode(post_dataToURL($domainPath."/config/apis/reporting/getReport.php",$_POST,false,true));
                break;
            case 'resetPassword':
                $res = json_decode(post_dataToURL($domainPath."/config/apis/userManagement/updatePassword.php",$_POST,false,true));
                break;
            default:
                $res = array('status' => false, 'error' => 'Please provide action');
        }//End switch case

    echo json_encode($res);
    


?>