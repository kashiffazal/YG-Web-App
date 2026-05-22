<?php

	$ad_table = "
		<!--Add Header in Excel Export not in PDF-->
		".($exportFormat == 'Excel' ? $header : "" )."
	
		<table border='1' width='100%' class='highlight_table'>";


	foreach($ad_data as $value){
		$ad_table .="
			<tr>
				<td width='".$tableWidthArray[0]."%'>".date('d-m-Y',strtotime($value['insert_date']))."</td>
				<td width='".$tableWidthArray[1]."%'>".$value['insert_time']."</td>
				<td width='".$tableWidthArray[2]."%'>".$value['lot_number']."-".$value['godown_abbr']."</td>
				<td width='".$tableWidthArray[3]."%'>".$value['godown_name']."</td>
				<td width='".$tableWidthArray[4]."%'>".$value['variety']."</td>
				".($PD['adjustmentType'] === 'all' ?
			 		"
					<td align='right' width='".$tableWidthArray[5]."%'>".number_format($value['increment'])."</td>
					<td align='right' width='".$tableWidthArray[6]."%'>".number_format($value['decrement'])."</td>
					"
				 	:
				 	"<td align='right' width='".$tableWidthArray[5]."%'>".number_format($value[$PD['adjustmentType']])."</td>"
				)."
			</tr>";
	}//End foreach
	
	$ad_table .= "</table>";


?>