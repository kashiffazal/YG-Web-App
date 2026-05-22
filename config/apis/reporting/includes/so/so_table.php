<?php

$po_table = "
		<!--Add Header in Excel Export not in PDF-->
		".($exportFormat == 'Excel' ? $header : "" )."
	
		<table border='1' width='100%' class='highlight_table'>";


	foreach($so_data as $value){
		$po_table .="
			<tr>
				<td width='".$tableWidthArray[0]."%'>SO-".$value['so_number']."</td>
				<td width='".$tableWidthArray[1]."%'>".$value['so_date']."</td>
				<td width='".$tableWidthArray[2]."%'>".$value['item_abbr']."</td>
				<td width='".$tableWidthArray[3]."%'>".$value['variety']."</td>
				<td width='".$tableWidthArray[4]."%'>".$value['origin']."</td>
				<td width='".$tableWidthArray[5]."%'>".$value['packing']."</td>
				<td width='".$tableWidthArray[6]."%'>".$value['buyer']."</td>
				<td width='".$tableWidthArray[7]."%'>".$value['termDate']."</td>
				<td width='".$tableWidthArray[8]."%'>".$value['termDays']."</td>
				<td width='".$tableWidthArray[9]."%'>".$value['lot_number']."</td>
				<td width='".$tableWidthArray[10]."%'>".$value['godown_name']."</td>
				<td width='".$tableWidthArray[11]."%'>".$value['po_number']."</td>
				<td align='right' width='".$tableWidthArray[12]."%'>".number_format($value['quantity'])."</td>
			</tr>			
		";

		if(sizeof($value['so_receive'] >= 1)){
			$sum_weight = 0;
			foreach($value['so_receive'] as $so_received){
				$po_table .="
					<tr class='highlight_row'>
						<td colspan='9' align='right'><b>Delivered</b> &nbsp;&nbsp;</td>
						<td>Date: ".$so_received['so_delivery_date']."</td>
						<td>Bags: ".$so_received['number_of_bags']."</td>
						<td>".($so_received['truck_number'] ? "TR # ".$so_received['truck_number'] : "-" )."</td>
						<td align='right'>(".number_format($so_received['weight']).")</td>
					</tr>
				";
				$sum_weight = (int) $sum_weight + (int) $po_received['weight'];
			}//End foreach
			if($PD['status'] == 'pending'){
				$po_table .="
				<tr class='highlight_row'>
					<td colspan='12' align='right'><b>Remaining Weight</b> &nbsp;&nbsp;</td>
					<td align='right'><b>".number_format($value['quantity'] - $sum_weight)."</b></td>
				</tr>";
			}//End if condition
		}//End if condition
	}//End foreach
	
	$po_table .= "</table>";

?>