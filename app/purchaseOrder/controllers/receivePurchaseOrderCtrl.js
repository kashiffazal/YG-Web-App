angular.module('app.purchaseOrder').controller('receivePurchaseOrderCtrl', function ($scope, $http, $state, $stateParams, $location) {

	$scope.objModal = {};
	$scope.po_id = $stateParams.po_id;
	$scope.id = $stateParams.id;
	$scope.lot_toggle = false;
	$scope.notificationData = false;

	let getNotificationData = function(){
		var notificationDataPO = localStorage.getItem('notificationDataPO');
		if(notificationDataPO){
			var data = JSON.parse(notificationDataPO);
			if((data.id === $scope.po_id) || (data.po_ref_id === $scope.po_id)){
				//console.log(data);
				$scope.notificationData = true;
				$scope.removeRefObjId = data.refObjId;
				$scope.objModal.po_receive_date = data.po_receive_date;
				$scope.objModal.truck_number = data.truck_number;
				$scope.objModal.number_of_bags = data.number_of_bags;
				
				$scope.objModal.transporter_ref_id = data.transporter_ref_id.split('=>')[0];
				$scope.objModal.loader_ref_id = data.loader_ref_id.split('=>')[0];

				if(data.po_ref_id !== $scope.po_id){
					$scope.deliveryIndex = data.deliveryFrom.split('=>')[0];
					$scope.wearHouseWeight = data.weight;
					$scope.objModal.weight = data.weight;
					$scope.objModal.packing_ref_id = data.packing_ref_id.split('=>')[0];
					$scope.objModal.godown_ref_id = data.godown_ref_id.split('=>')[0];
					//Setting lot number
					$scope.get_lot_list($scope.listData.godown,'id',$scope.objModal.godown_ref_id,'lot_numbers',true);
					$scope.check_lot_number(data.lot_number);
					if($scope.show_lot_error_msg === false){$scope.lot_toggle = true;}//end if condition
					$scope.show_lot_error_msg = false;
					$scope.objModal.lot_number = data.lot_number;
				}else{
					$scope.deliveryIndex = data.deliveryFrom;
					//Getting delivery From by buyer id
					for(var i=0;i<$scope.deliveryFrom.length;i++){
						if($scope.deliveryFrom[i]['id'].trim() == data.deliveryFrom.trim()){
							$scope.deliveryIndex = $scope.deliveryFrom[i]['index'];
						}//End if condition
					}//End for loop

					if($scope.objModal.weight != data.weight){
						$scope.soReceiveWeightDiffError = "Delivered weight is "+data.weight;
					}//End if condition
				}//End if condition


				$scope.checkAmount($scope.objModal.weight,$scope.poDetailModal.remainWeight)
				$scope.setDeliveryFrom($scope.deliveryIndex);

			}//End if condition
		}//End if condition
	}//End fucntion





	$scope.submitForm = function (obj) {
		$scope.submitLoader = true;
		obj.po_ref_id = $scope.po_id;
		obj.total_weight = $scope.poDetailModal.quantity;
		obj.total_deliveryFrom_ref_id = $scope.poDetailModal.deliveryFrom_ref_id;
		//console.log(obj);
		$http.post($scope.apiPath + 'config/apis/purchaseOrder/po_receive/post_receivePurchaseOrder_form_by_id.php', { postData: obj }).then(function (response) {
			var response = response.data;
			//console.log(response);
			//return false;
			$scope.submitLoader = false;
			if (response.status == 'true') {
				$scope.objModal = {};//To empty fields
				//$scope.deliveryArray = [{}];//To empty fields
				var keyword = "";
				if (obj.id) {
					$.smallBox({ title: "Success", content: "Data has been updated successfully.", color: "#56880ede", iconSmall: "fa fa-check bounce animated", timeout: 10000 });
				} else {
					$.smallBox({ title: "Success", content: "Data has been submitted successfully.", color: "#56880ede", iconSmall: "fa fa-check bounce animated", timeout: 10000 });
				}//End if condition

				if($scope.notificationData){
					$scope.removeNotification($scope.removeRefObjId,"notificationDataPO");
				}//End if condition

				$location.path('poList');
			} else {
				$.smallBox({ title: "Interval Server Error", content: response.error, color: "#d40b0bde", iconSmall: "fa fa-times bounce animated" });
			}//End if condition

		}, function (err) {
			console.log(err);
			$scope.submitLoader = false;
			$.smallBox({ title: "Interval Server Error", content: "There are some error, " + err.data, color: "#d40b0bde", iconSmall: "fa fa-times bounce animated" });
		});//End $http POST
	}//End function

	$scope.showLoader = true;
	$scope.getData = function () {
		var so_id = localStorage.getItem("so_id");
		//console.log($scope.apiPath + 'config/apis/purchaseOrder/po_receive/get_receivePurchaseOrder_form_by_id.php?po_id=' + $scope.po_id + '&id=' + $scope.id + '&so_id=' + so_id);
		$http.get($scope.apiPath + 'config/apis/purchaseOrder/po_receive/get_receivePurchaseOrder_form_by_id.php?po_id=' + $scope.po_id + '&id=' + $scope.id + '&so_id=' + so_id).then(function (response) {
			$scope.poDetailModal = response.data.data;
			$scope.deliveryFrom = response.data.deliveryFrom;
			$scope.listData = response.data.lists;
			$scope.objModal = response.data.db_data;
			$scope.get_lot_list($scope.listData.godown, 'id', $scope.objModal.godown_ref_id, 'lot_numbers', false);
			//alert($scope.poDetailModal.id);
			var local_pro = localStorage.getItem("pro");

			if (local_pro != 'true') {
				$scope.so_list = response.data.so_list;
				$scope.objModal.weight = response.data.so_list.quantity;
				$scope.objModal.so_ref_id = response.data.so_list.so_id;
			}//End if condition

			var local_so = localStorage.getItem("so");
			if (local_so == 'true') {
				$scope.so_rec_disable = true;
				var d_id = localStorage.getItem("delivery_id");
				for (var i = 0; i < $scope.deliveryFrom.length; i++) {
					if ($scope.deliveryFrom[i].id == d_id.trim()) { $scope.deliveryIndex = $scope.deliveryFrom[i].index; }//End if condition
				}//end for loop
			}//End if condition

			for (var i = 0; i < $scope.deliveryFrom.length; i++) {
				if ($scope.deliveryFrom[i].id == $scope.objModal.deliveryFrom_ref_id) {
					$scope.deliveryIndex = $scope.deliveryFrom[i].index;
				}//End if condition
			}//End for loop

			$scope.showLoader = false;
			//If it in Edit mode remain weight will be avail weight + remain weight
			if ($scope.id) { $scope.poDetailModal.remainWeight = parseInt($scope.objModal.weight) + parseInt($scope.poDetailModal.remainWeight); }
			getNotificationData();
		}, function (err) {
			console.log(err);
			$scope.showLoader = false;
			$.smallBox({ title: "Interval Server Error", content: err.error, color: "#d40b0bde", iconSmall: "fa fa-times bounce animated" });
		});//End $http POST
	}//End function
	$scope.getData();

	$scope.setDeliveryFrom = function (index) {
		if (index) {
			$scope.objModal.deliveryFrom_ref_id = $scope.deliveryFrom[index].id;
			$scope.objModal.weight = $scope.deliveryFrom[index].weight;
			if ($scope.deliveryFrom.length >= 1) {
				$scope.so_list = $scope.deliveryFrom[index].so_detail;
			}//End if condition
		}//End if condition
	}//End function

	$scope.check_lot_number = function (lot_number) {
		if ($scope.lot_list) {
			for (var i = 0; i < $scope.lot_list.length; i++) {
				if ($scope.lot_list[i] == lot_number) {
					$scope.show_lot_error_msg = true;
					break;
				} else {
					$scope.show_lot_error_msg = false;
				}//End if condition
			}//End for loop
		}else{
			$scope.show_lot_error_msg = false;
		}//End if condition
	}//End function

	$scope.get_lot_list = function (list, compare_name, compare_value, sub_list_name, reset) {
		//console.log(list);
		if (compare_value) { $scope.lot_list = $scope.get_sub_list(list, compare_name, compare_value, sub_list_name); }//End if condition
		if (reset) { $scope.objModal.lot_number = ''; }
	}//End function

	$('.datepicker').each(function () {
		var $this = $(this), dataDateFormat = $this.attr('data-dateformat') || 'dd-mm-yy';
		$this.datepicker({ dateFormat: dataDateFormat, prevText: '<i class="fa fa-chevron-left"></i>', nextText: '<i class="fa fa-chevron-right"></i>', });
		$this = null;
	});

});
