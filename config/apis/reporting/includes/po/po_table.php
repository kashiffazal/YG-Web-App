<?php

$po_table = "
		<!--Add Header in Excel Export not in PDF-->
		".($exportFormat == 'Excel' ? $header : "" )."
	
		<table border='1' width='100%' class='highlight_table'>";


	foreach($po_data as $value){
		$po_table .="
			<tr>
				<td width='".$tableWidthArray[0]."%'>PO-".$value['po_number']."</td>
				<td width='".$tableWidthArray[1]."%'>".$value['po_date']."</td>
				<td width='".$tableWidthArray[2]."%'>".$value['file_reference']."</td>
				<td width='".$tableWidthArray[3]."%'>".$value['item_abbr']."</td>
				<td width='".$tableWidthArray[4]."%'>".$value['variety']."</td>
				<td width='".$tableWidthArray[5]."%'>".$value['origin']."</td>
				<td width='".$tableWidthArray[6]."%'>".$value['packing']."</td>
				<td width='".$tableWidthArray[7]."%'>".$value['broker']."</td>
				<td width='".$tableWidthArray[8]."%'>".$value['buyer']."</td>
				<td width='".$tableWidthArray[9]."%'>".$value['seller']."</td>
				<td align='right' width='".$tableWidthArray[10]."%'>".number_format($value['quantity'])."</td>
			</tr>			
		";

		if(sizeof($value['po_receive'] >= 1)){
			$sum_weight = 0;
			foreach($value['po_receive'] as $po_received){
				$po_table .="
					<tr class='highlight_row'>
						<td colspan='4' align='right'><b>Received</b> &nbsp;&nbsp;</td>
						<td>Date: ".$po_received['po_receive_date']."</td>
						<td>Bags: ".$po_received['number_of_bags']."</td>
						<td>".($po_received['truck_number'] ? "TR # ".$po_received['truck_number'] : "-")."</td>
						<td>".($po_received['so_number'] ? "SO Ref: ".$po_received['so_number'] : "-")."</td>
						<td>".($po_received['godown_name'] ? "GD: ".$po_received['godown_name'] : "-")."</td>
						<td>".($po_received['lot_number'] ? "Lot # ".$po_received['lot_number'] : "-")."</td>
						<td align='right'>(".number_format($po_received['weight']).")</td>
					</tr>
				";
				$sum_weight = (int) $sum_weight + (int) $po_received['weight'];
			}//End foreach
			if($PD['status'] == 'pending'){
				$po_table .="
				<tr class='highlight_row'>
					<td colspan='10' align='right'><b>Remaining Weight</b> &nbsp;&nbsp;</td>
					<td align='right'><b>".number_format($value['quantity'] - $sum_weight)."</b></td>
				</tr>";
			}//End if condition
		}//End if condition
	}//End foreach
	
	$po_table .= "</table>";

?>