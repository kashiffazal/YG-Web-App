<?php

	include "./includes/footer.php";//$footer


	//Files Name
	$fileNamePdf 	= $PD['user_ref_id']."_report.pdf";
	$fileNameExcel 	= "report.xls";

	if($exportFormat == 'Excel'){
		//Export in Excel =================================================================//
		saveFile($fileNameExcel,$html,"../../reports_docs/excel_docs/");
		//=================================================================================//
		echo json_encode(array('res' => 'created','fileName' => $fileNameExcel));
	}else{
		//Creating PDF ====================================================================//
		require_once '../../plugins/mPDF/vendor/autoload.php';
		$mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => $pageOrientation,'setAutoTopMargin' => 'stretch','setAutoBottomMargin' => 'false']);
		$mpdf->SetHTMLHeader($header);
		$mpdf->SetHTMLFooter($footer);
		$mpdf->WriteHTML($html);
		$mpdf->Output('../../reports_docs/pdf_docs/'.$fileNamePdf);
		//=================================================================================//
		echo json_encode(array('res' => 'created','fileName' => $fileNamePdf));
	}//end if condition

?>