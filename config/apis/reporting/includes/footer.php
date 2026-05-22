<?php
	$footer = '
	<hr/>
	<table width="100%" style="font-size:12px">
	    <tr>
	        <td width="50%" >'.$product.' | '.$brand.'</td>
	        <td width="50%" style="text-align: right;"><i>'.date("d-M-Y", strtotime($server_date)).', '.$server_time.'</i> | Page {PAGENO} of {nbpg}</td>
	    </tr>
	</table>
	';
?>