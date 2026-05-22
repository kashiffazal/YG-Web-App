<?php 
	//error_reporting(0);
	require "../../connection.php";
	require "../../functions.php";

    $arr_db = array();
    $SQL = "SELECT * FROM $adjustment_table";
    $result = mysqli_query($con,$SQL);
    $arr = array();
    $i = 1;
    while($row = mysqli_fetch_assoc($result)){
		
        //Getting godown abbr
        $godown_abbr = getDataById($row['godown_ref_id'],$godown_table,'godown_abbr','id');
		$row['lot_number'] = $row['lot_number'].'-'.$godown_abbr['godown_abbr'];

        //Getting variety title
        $variety_title = getDataById($row['variety_ref_id'],$variery_table,'title','id');
        $row['variety'] = $variety_title['title'];

    	$row['sr'] = $i;
        $row['inserted_by'] = 'Kashif Fazal';
        $arr[] = $row;
    	$i++;
    }//End while loop
    $arr = array_reverse($arr);
  	echo json_encode($arr);
?>