angular.module('app.reporting').controller('ReportingCtrl', function($scope,$http,$sce){

	$scope.reportObj = {};

	
	
    $scope.getReport = function(){
		
      $scope.shwoLoader = true;
      //console.log($scope.reportObj);
      $http.post($scope.apiPath+'config/apis/reporting/getReport.php',{'data' : $scope.reportObj}).then(function(response){
        response = response.data;
        //console.log(response);
        if(response['res'] == 'created'){
          var extensionType = response['fileName'].split(".");
          var extension     = extensionType[extensionType.length-1];
          if(extension == 'pdf'){
            $scope.viewPdf = $sce.trustAsResourceUrl($scope.apiPath+"config/reports_docs/pdf_docs/"+response['fileName']+"?k="+Math.random());
          }else{
            //if extension is xls then pop-up download dialog
            $scope.openDownloadDialog($scope.apiPath+"config/reports_docs/excel_docs/"+response['fileName'],response['fileName']);
          }
        }else{
          $scope.errorMsg = "Interval Server Error - File could not created";
        }//End if condition
      $scope.shwoLoader = false;
      },function(err){
        console.log(err.data);
        pinesNotifications.notify({title: 'Connection Error',text: err.data ,type: 'error'});
        $scope.shwoLoader = false;
        $scope.errorMsg = "Interval Server Error - Connection Error";
      });//End $http POST




    }//End function



    $scope.getLotPOList = function(keyword){
      if(!keyword){$scope.lot_po_list = "";return false};
      $scope.lotPolist_loader = true;
      $scope.lotPONumber = "";
      $scope.exp_List = null;
      $http.get($scope.apiPath+'config/apis/expenses/get_lot_or_po_list.php?keyword='+keyword).then(function(response){
        $scope.lot_po_list = response.data;
        //console.log($scope.lot_po_list);
        //$scope.getExpList($scope.lotPONumberId,$scope.dtaType);
        $scope.lotPolist_loader = false;
        //console.log(response.data);
      },function(err){
        console.log(err);
        $scope.lotPolist_loader = false;
        $.smallBox({title: "Interval Server Error",content: err.error,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
      });//End $http GET    
    }//End fucntion
    //$scope.getLotPOList($scope.dtaType);


    $scope.getItemTypeList = function(){
      if(!$scope.item_type_list){
        $scope.itemTypeLoader = true;
        $http.get($scope.apiPath+'config/apis/reporting/includes/item/get_listing.php').then(function(response){
          //console.log(response.data);
          $scope.item_type_list = response.data;
          $scope.itemTypeLoader = false;
        },function(err){
          console.log(err);
          $scope.itemTypeLoader = false;
          $.smallBox({title: "Interval Server Error",content: err.error,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
        });//End $http GET    
      }//end if condition
    }//end fucntion

    // $scope.getVariety = function(item_ref_id){
    //   for(var i=0;i<=$scope.item_type_list.item_list.length;i++){
    //     if($scope.item_type_list.item_list[i]['id'] === item_ref_id){
    //       $scope.variety_list = $scope.item_type_list.item_list[i]['varietyArr'];
    //       break;
    //     }//end if condition
    //   }//End for loop
    // }//End function



});
