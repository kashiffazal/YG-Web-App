<?php

	$header = '
		<div style="text-align: center;">
			<h2 style="margin:5px">'.$companyName.'</h2>
			<h3 style="margin:5px">Expenses</h3>
			<p style="margin:5px;font-size:11px">
				<b>Type</b> : '.ucfirst($PD['expenseType']);

				if($PD['title_dateFrom'] AND $PD['title_dateTo']){
					$header .= ', <b>From : </b>'.$PD['title_dateFrom'].' <b>To : </b>'.$PD['title_dateTo'];
				}//End if condition

			$header .= '</p>

			<table border="0" width="100%" class="logTableHeader" style="margin-bottom:-38px;">
				<tr>
					<td width="'.$tableWidthArray[0].'%"><b>Date</b></td>
					<td width="'.$tableWidthArray[1].'%"><b>'.$PD['expenseType'].' number</b></td>
					<td width="'.$tableWidthArray[2].'%"><b>Particular</b></td>
					<td width="'.$tableWidthArray[3].'%"><b>Description</b></td>
					<td width="'.$tableWidthArray[4].'%"><b>Amount</b></td>
				</tr>
			</table>


		</div>
		';

?>