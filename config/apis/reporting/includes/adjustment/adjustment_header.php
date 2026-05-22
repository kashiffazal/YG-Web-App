<?php

	$header = '
		<div style="text-align: center;">
			<h2 style="margin:5px">'.$companyName.'</h2>
			<h3 style="margin:5px">Adjustment</h3>
			<p style="margin:5px;font-size:11px">
				<b>Type</b> : '.ucfirst($PD['adjustmentType']);

				if($PD['title_dateFrom'] AND $PD['title_dateTo']){
					$header .= ', <b>From : </b>'.$PD['title_dateFrom'].' <b>To : </b>'.$PD['title_dateTo'];
				}//End if condition

			$header .= '</p>

			<table border="0" width="100%" class="logTableHeader" style="margin-bottom:-38px;">
				<tr>
					<td width="'.$tableWidthArray[0].'%"><b>Date</b></td>
					<td width="'.$tableWidthArray[1].'%"><b>Time</b></td>
					<td width="'.$tableWidthArray[2].'%"><b>Lot Number</b></td>
					<td width="'.$tableWidthArray[3].'%"><b>Godown</b></td>
					<td width="'.$tableWidthArray[4].'%"><b>Variery</b></td>
					'.($PD['adjustmentType'] === 'all' ?
				 		'<td width="'.$tableWidthArray[5].'%"><b>Increment</b></td>
						 <td width="'.$tableWidthArray[6].'%"><b>Decrement</b></td>'
					 	:
					 	'<td width="'.$tableWidthArray[5].'%"><b>'.ucfirst($PD['adjustmentType']).'</b></td>'
					).'
				</tr>
			</table>


		</div>
		';

?>