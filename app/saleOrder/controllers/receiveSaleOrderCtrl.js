angular.module('app.saleOrder').controller('receiveSaleOrderCtrl', function($scope,$http,$state,$stateParams,$location){

	$scope.objModal = {};
    $scope.so_id = $stateParams.so_id;
    $scope.id = $stateParams.id;
	$scope.notificationData = false;

	let getNotificationData = function(){
		var notificationDataSO = localStorage.getItem('notificationDataSO');
		if(notificationDataSO){
			var data = JSON.parse(notificationDataSO);
			if(data.id === $scope.so_id){
				//console.log(data);
				$scope.notificationData = true;
				$scope.removeRefObjId = data.refObjId;
				$scope.objModal.so_delivery_date = data.so_delivery_date;
				$scope.objModal.truck_number = data.truck_number;
				$scope.objModal.number_of_bags = data.number_of_bags;
				$scope.deliveryIndex = data.deliveryFrom.split('=>')[0];
				$scope.deliveredWeight = data.weight;
				$scope.objModal.weight = data.weight;
				$scope.objModal.transporter_ref_id = data.transporter_ref_id.split('=>')[0];
				$scope.objModal.loader_ref_id = data.loader_ref_id.split('=>')[0];
				$scope.checkAmount($scope.objModal.weight,$scope.avail_weight);
				$scope.setDeliveryFrom($scope.deliveryIndex);
			}//End if condition
		}//End if condition
	}//End fucntion


    $scope.submitForm = function(obj){

		$scope.submitLoader = true;
		obj.so_ref_id = $scope.so_id;
		obj.total_weight = $scope.soDetailModal.quantity;
		obj.deliveryFrom_ref_id = $scope.objModal.deliveryFrom_ref_id;
		//console.log(obj);
		//return false;
        $http.post($scope.apiPath+'config/apis/saleOrder/so_receive/post_receiveSaleOrder_form_by_id.php',{postData:obj}).then(function(response){
			var response = response.data;
			//console.log(response);
			//return false;
			$scope.submitLoader = false;
			if(response.status == 'true'){
				$scope.objModal = {};//To empty fields
				//$scope.deliveryArray = [{}];//To empty fields
				var keyword = "";
				if(obj.id){
					$.smallBox({title: "Success",content: "Data has been updated successfully.",color: "#56880ede",iconSmall: "fa fa-check bounce animated",timeout: 10000});
				}else{
					$.smallBox({title: "Success",content: "Data has been submitted successfully.",color: "#56880ede",iconSmall: "fa fa-check bounce animated",timeout: 10000});
				}//End if condition
				if($scope.notificationData){
					$scope.removeNotification($scope.removeRefObjId,"notificationDataSO");
				}//End if condition
				$location.path('soList');
			 }else{
				$.smallBox({title: "Interval Server Error",content: response.error,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
			 }//End if condition
			 
        },function(err){
			console.log(err);
			$scope.submitLoader = false;
			$.smallBox({title: "Interval Server Error",content: "There are some error, "+err.data,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
        });//End $http POST
    }//End function


	$scope.showLoader = true;
	$scope.getData = function(){
		//console.log($scope.apiPath+'config/apis/saleOrder/so_receive/get_receiveSaleOrder_form_by_id.php?so_id='+$scope.so_id+'&id='+$scope.id);
		 $http.get($scope.apiPath+'config/apis/saleOrder/so_receive/get_receiveSaleOrder_form_by_id.php?so_id='+$scope.so_id+'&id='+$scope.id).then(function(response){
			 $scope.soDetailModal = response.data.db_data;
			 $scope.deliveryFrom = response.data.deliveryFrom;
			 $scope.listData = response.data.lists;
			 //$scope.objModal = response.data.db_data;
			 $scope.objModal = response.data.data;
			 $scope.deliveryIndex = response.data.db_data.deliveryIndex;
			 $scope.avail_weight = response.data.db_data.avail_weight;
			 //$scope.objModal.weight = $scope.soDetailModal.quantity;

			 // for (var i = 0; i < $scope.deliveryFrom.length; i++) {
			 // 	if($scope.deliveryFrom[i].id == $scope.objModal.deliveryFrom_ref_id){
				// 	$scope.deliveryIndex = $scope.deliveryFrom[i].index;
			 // 	}//End if condition
			 // }//End for loop

			 //console.log(response.data);
			 //if(response.data.deliveryArray){$scope.deliveryArray = response.data.deliveryArray;}
			 $scope.showLoader = false;
			 //console.log(response.data);
    		//If it in Edit mode remain weight will be avail weight + remain weight
			//if($scope.id){$scope.soDetailModal.remainWeight = parseInt($scope.objModal.weight) + parseInt($scope.soDetailModal.remainWeight);}
			getNotificationData();
		 },function(err){
			 console.log(err);
			 $scope.showLoader = false;
			 $.smallBox({title: "Interval Server Error",content: err.error,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
		 });//End $http POST
	}//End function
	$scope.getData();
		


	$scope.setDeliveryFrom = function(index){
		if(index){
			//console.log($scope.deliveryFrom);
			$scope.objModal.deliveryFrom_ref_id = $scope.deliveryFrom[index].id;
			$scope.objModal.weight = $scope.deliveryFrom[index].weight;
		}//End if condition
	}//End function



	$('.datepicker').each(function() {
		var $this = $(this),dataDateFormat = $this.attr('data-dateformat') || 'dd-mm-yy';
		$this.datepicker({dateFormat : dataDateFormat,prevText : '<i class="fa fa-chevron-left"></i>',nextText : '<i class="fa fa-chevron-right"></i>',});
		$this = null;
	});
    
});
