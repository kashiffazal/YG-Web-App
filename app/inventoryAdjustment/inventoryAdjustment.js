angular.module('app.inventoryAdjustment').controller('InventoryAdjustmentCtrl', function($scope,$http){

	//==Pagination ==---//
	$scope.currentPage = 1;
	$scope.pageSize = 10;
	$scope.sortType     = 'key'; // set the default sort type
	$scope.sortReverse  = false;  // set the default sort order
	$scope.sort = function(colName){$scope.sortType = colName; $scope.sortReverse = !$scope.sortReverse;}
	//==End Pagination ==---//

	//Set Default Values
	$scope.adjustObj = {};
	//$scope.adjustObj.dataType = "LOT";

	let getNotificationData = function(){
		var notificationDataAD = localStorage.getItem('notificationDataAD');
		var fbData = localStorage.getItem('fbData');
		if(notificationDataAD && fbData){
			localStorage.removeItem('fbData');
			var data = JSON.parse(notificationDataAD);
			//console.log(data);
			$scope.notificationData = true;
			$scope.removeRefObjId = data.refObjId;
			$scope.adjustObj.increment = data.increment;
			$scope.adjustObj.decrement = data.decrement;
			//console.log($scope.lot_list);
			let unAuto_lot_number = data.lot_number_ref_id+"=>"+data.lot_number+"-"+data.gd_abbr+"=>"+data.godown_ref_id+"=>"+data.lot_number;
			let lt = $scope.lot_list;
			//console.log($scope.lot_list);
			for(var i=0; i<lt.length;i++){
				if(unAuto_lot_number == lt[i]['id']+"=>"+lt[i]['value']+"=>"+lt[i]['gd_id']+"=>"+lt[i]['exactLot']){
					$scope.adjustObj.lot_number = lt[i]['id']+"=>"+lt[i]['value']+"=>"+lt[i]['gd_id']+"=>"+lt[i]['exactLot']+"=>"+i;
					$scope.getLot_variery($scope.adjustObj.lot_number);
				}//End if condition
			}//Emd for loop


		}//End if condition
	}//End fucntion
	



	$scope.getLotList = function(){
		$scope.lotlist_loader = true;
		$scope.lotPONumber = "";
		$scope.exp_List = null;
		$http.get($scope.apiPath+'config/apis/adjustment/get_lot_list.php').then(function(response){
			$scope.lot_list = response.data;
			//$scope.getExpList($scope.lotPONumberId,$scope.dtaType);
			$scope.lotlist_loader = false;
			//console.log(response.data);
			getNotificationData();
		},function(err){
			console.log(err);
			$scope.lotlist_loader = false;
			$.smallBox({title: "Interval Server Error",content: err.error,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
		});//End $http GET		
	}//End fucntion
	$scope.getLotList();

	$scope.getLot_variery = function(lot_number){
		var lot_index = lot_number.split('=>')[4];
		$scope.varietyList = $scope.lot_list[lot_index]['variety'];
	}//End function



    $scope.submitAdjustment = function(obj){
    	$scope.submitLoader = true;
        $http.post($scope.apiPath+'config/apis/adjustment/post_adjustment.php',{postData:obj}).then(function(response){
			var response = response.data;
			//console.log(response);
			$scope.submitLoader = false;
			if(response.status == 'true'){
				$.smallBox({title: "Success",content: "Data has been save successfully.",color: "#56880ede",iconSmall: "fa fa-check bounce animated",timeout: 10000});
				$scope.adjustObj = {};
				$scope.getData('innerLoader');
			 }else{
				$.smallBox({title: "Interval Server Error",content: response.error,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
			 }//End if condition
			 if($scope.notificationData){
				$scope.removeNotification($scope.removeRefObjId,"notificationDataAD");
			}//End if condition
        },function(err){
			console.log(err);
			$scope.submitLoader = false;
			$.smallBox({title: "Interval Server Error",content: "There are some error, "+err.data,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
        });//End $http POST
    }//End function


    $scope.getData = function(innerLoader){
    	//$scope.dataLoader = true;
    	if(innerLoader){$scope.innerLoader = true;}else{$scope.dataLoader = true;}
        $http.get($scope.apiPath+'config/apis/adjustment/get_adjustment_list.php').then(function(response){
			$scope.adjustmentData = response.data;
			if(innerLoader){$scope.innerLoader = false;}else{$scope.dataLoader = false;}
			//$scope.dataLoader = false;
        },function(err){
			console.log(err);
			//$scope.dataLoader = false;
			if(innerLoader){$scope.innerLoader = false;}else{$scope.dataLoader = false;}
			$.smallBox({title: "Interval Server Error",content: "There are some error, "+err.data,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
        });//End $http POST
    }//End function
    $scope.getData();












});
