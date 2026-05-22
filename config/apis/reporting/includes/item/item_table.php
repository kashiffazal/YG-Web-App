<?php

	$it_table = "
		<!--Add Header in Excel Export not in PDF-->
		".($exportFormat == 'Excel' ? $header : "" )."
	
		<table border='1' width='100%' class='highlight_table'>";


	foreach($it_data as $value){
		$it_table .="
			<tr>
				<td width='".$tableWidthArray[0]."%'>".$value['date']."</td>
				<td width='".$tableWidthArray[1]."%'>".$value['lot_or_po_number']."</td>
				<td width='".$tableWidthArray[2]."%'>".$value['perticular']."</td>
				<td width='".$tableWidthArray[3]."%'>".$value['description']."</td>
				<td align='right' width='".$tableWidthArray[4]."%'>".number_format($value['amount'])."</td>
			</tr>";
	}//End foreach
	
	$it_table .= "</table>";

?>