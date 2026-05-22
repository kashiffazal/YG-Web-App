angular.module('app.expenses').controller('ExpensesCtrl', function($scope,$http){

	//Set Default Values
	$scope.dtaType = "Lot";

	let getNotificationData = function(){
		var notificationDataEX = localStorage.getItem('notificationDataEX');
		var fbData = localStorage.getItem('fbData');
		if(notificationDataEX && fbData){
			localStorage.removeItem('fbData');
			var data = JSON.parse(notificationDataEX);
			//console.log(data);
			$scope.notificationData = true;
			$scope.removeRefObjId = data.refObjId;
			$scope.dtaType = data.dataType;
			$scope.fbExpData = data.exp;
			$scope.getLotPOList(data.dataType);
			$scope.lotPONumberId = (data.dataType == 'Lot' ? data.lot_number : data.po_number);
			$scope.getExpList($scope.lotPONumberId,data.dataType);
		}//End if condition
	}//End fucntion
	let setNotificationData = function(){
		//console.log($scope.exp_List);
		//console.log($scope.fbExpData);
		//$scope.exp_List = $scope.fbExpData;
		for(var i=0; i< $scope.exp_List.length;i++){
			for(var k=0;k<$scope.fbExpData.length;k++){
				if($scope.exp_List[i]['id'] == $scope.fbExpData[k]['id']){
					$scope.exp_List[i]['date'] = $scope.fbExpData[k]['date'];
					$scope.exp_List[i]['description'] = $scope.fbExpData[k]['description'];
					$scope.exp_List[i]['amount'] = $scope.fbExpData[k]['amount'];
				}//End if condition
			}//End for loop
		}//End for loop
		$scope.sumAmount($scope.exp_List,'amount');


	}//End function



	$scope.getLotPOList = function(keyword){
		$scope.lotPolist_loader = true;
		$scope.lotPONumber = "";
		$scope.exp_List = null;
		$http.get($scope.apiPath+'config/apis/expenses/get_lot_or_po_list.php?keyword='+keyword).then(function(response){
			$scope.lot_po_list = response.data;
			//$scope.getExpList($scope.lotPONumberId,$scope.dtaType);
			$scope.lotPolist_loader = false;
			//console.log(response.data);
			getNotificationData();
		},function(err){
			console.log(err);
			$scope.lotPolist_loader = false;
			$.smallBox({title: "Interval Server Error",content: err.error,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
		});//End $http GET		
	}//End fucntion
	$scope.getLotPOList($scope.dtaType);

	$scope.getExpList = function(lotOrPONumber,keyword){
		if(!lotOrPONumber){return false;}
		$scope.explist_loader = true;
		//console.log($scope.apiPath+'config/apis/expenses/get_expenses_list.php?lotOrPONumber='+lotOrPONumber+'&keyword='+keyword);
		$http.get($scope.apiPath+'config/apis/expenses/get_expenses_list.php?lotOrPONumber='+lotOrPONumber+'&keyword='+keyword).then(function(response){
			//console.log(response.data);
			$scope.exp_List = response.data;
			$scope.sumAmount($scope.exp_List,'amount');
			//$scope.exp_List.push({id:'other',title:''});
			$scope.explist_loader = false;
			//console.log(response.data);
			if($scope.notificationData){
				setNotificationData();
			}//End if condition
		},function(err){
			console.log(err);
			$scope.explist_loader = false;
			$.smallBox({title: "Interval Server Error",content: err.error,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
		});//End $http GET
	}//End function
	//$scope.getExpList('');

	$scope.sumAmount = function(obj,indexKey){
		$scope.amountTotal = $scope.sumData(obj,indexKey);
	}//End function

    $scope.submitExpenses = function(obj){
    	$scope.submitLoader = true;
    	/*Checking Empty Fields ----------------------*/
    	var holdData = [];
    	for(var i=0;i<obj.length;i++){if(obj[i].amount){holdData.push('filed');}}//End for loop
    	if(holdData.length == 0){
    		$.smallBox({title: "Invalid fields",content: 'Please add expenses',color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
			$scope.submitLoader = false;
			return false;    		
    	}//End if condition
    	/*------------------------------------------------*/
        $http.post($scope.apiPath+'config/apis/expenses/post_expenses.php',{postData:obj,keyword:$scope.dtaType,poIdOrLot:$scope.lotPONumberId}).then(function(response){
			var response = response.data;
			//console.log(response);
			$scope.submitLoader = false;
			if(response.trim() == 'done'){
				$scope.getExpList($scope.lotPONumberId,$scope.dtaType);
				$.smallBox({title: "Success",content: "Data has been save successfully.",color: "#56880ede",iconSmall: "fa fa-check bounce animated",timeout: 10000});
			 }else{
				$.smallBox({title: "Interval Server Error | " + "Lot # " + obj.lot_number,content: response.error,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
			 }//End if condition
			 if($scope.notificationData){
				$scope.removeNotification($scope.removeRefObjId,"notificationDataEX");
			}//End if condition
        },function(err){
			console.log(err);
			$scope.submitLoader = false;
			$.smallBox({title: "Interval Server Error | " + "Lot # " + obj.lot_number,content: "There are some error, "+err.data,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
        });//End $http POST
    }//End function












});
