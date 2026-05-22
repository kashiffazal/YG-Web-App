<?php

	$header = '
		<div style="text-align: center;">
			<h2 style="margin:5px">'.$companyName.'</h2>
			<h3 style="margin:5px">SO List</h3>
			<p style="margin:5px;font-size:11px">
				<b>Status</b> : '.ucfirst($PD['status']);

				if($PD['title_dateFrom'] AND $PD['title_dateTo']){
					$header .= ', <b>From : </b>'.$PD['title_dateFrom'].' <b>To : </b>'.$PD['title_dateTo'];
				}//End if condition

			$header .= '</p>

			<table border="0" width="100%" class="logTableHeader" style="margin-bottom:-38px;">
				<tr>
					<td width="'.$tableWidthArray[0].'%"><b>SO Number</b></td>
					<td width="'.$tableWidthArray[1].'%"><b>Date</b></td>
					<td width="'.$tableWidthArray[2].'%"><b>Item</b></td>
					<td width="'.$tableWidthArray[3].'%"><b>Variety</b></td>
					<td width="'.$tableWidthArray[4].'%"><b>Origin</b></td>
					<td width="'.$tableWidthArray[5].'%"><b>Packing</b></td>
					<td width="'.$tableWidthArray[6].'%"><b>Buyer</b></td>
					<td width="'.$tableWidthArray[7].'%"><b>Term Date</b></td>
					<td width="'.$tableWidthArray[8].'%"><b>Term Days</b></td>
					<td width="'.$tableWidthArray[9].'%"><b>Lot #</b></td>
					<td width="'.$tableWidthArray[10].'%"><b>Godown</b></td>
					<td width="'.$tableWidthArray[11].'%"><b>PO #</b></td>
					<td width="'.$tableWidthArray[12].'%"><b>Weight</b></td>
				</tr>
			</table>


		</div>
		';

?>