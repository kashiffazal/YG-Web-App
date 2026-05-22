angular.module('app.purchaseOrder').controller('purchaseOrderFormCtrl', function ($scope, $http, $state, $stateParams, $location) {

	$scope.objModal = {};
	$scope.deliveryArray = [{}];
	$scope.id = $stateParams.id;
	$scope.allowManualNumber = false;

	$scope.add_or_less_deliveryArray = function (keyword, index) {
		if (keyword == 'add') {
			$scope.deliveryArray.push({});
		} else if (keyword == 'less') {
			$scope.deliveryArray.splice(index, 1);
		}//End if condition
	}//End function

    /*$scope.cal_quantity = function(packing,bags,index){
    	var specPacking = $scope.listData.packing.filter(function (pack) { return pack.id == packing });
    	if(specPacking.length >= 1){
    		$scope.deliveryArray[index].quantity = parseInt(specPacking[0].title) * parseInt(bags);
    	}else{
    		$scope.deliveryArray[index].quantity = 0;
    	}//End if condition
    }//End function*/

    /*$scope.gettingSumOfBagsAndQuantity = function(deliveryArray){
    	$scope.totalBagsAndQty = $scope.getSumOfBagsAndQuantity(deliveryArray);
    }//End function*/


	$scope.submitForm = function (obj, deliveryFromObj) {
		$scope.submitLoader = true;
		var postData = { normalData: obj, deliveryFromObj: deliveryFromObj };
		$http.post($scope.apiPath + 'config/apis/purchaseOrder/po/post_purchaseOrder_form.php', { postData: postData }).then(function (response) {
			var response = response.data;
			//console.log(response);
			$scope.submitLoader = false;
			if (response.status == 'true') {
				$scope.objModal = {};//To empty fields
				$scope.deliveryArray = [{}];//To empty fields
				var keyword = "";
				if (obj.id) {
					$location.path('poList');
					$.smallBox({ title: "Success", content: "Data has been updated successfully.", color: "#56880ede", iconSmall: "fa fa-check bounce animated", timeout: 10000 });
				} else {
					$.smallBox({ title: "Success", content: "Data has been submitted successfully.", color: "#56880ede", iconSmall: "fa fa-check bounce animated", timeout: 10000 });
					$state.reload();//Reload state
				}//End if condition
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
		$http.get($scope.apiPath + 'config/apis/purchaseOrder/po/get_purchaseOrder_form_by_id.php?id=' + $scope.id).then(function (response) {
			(response.data.data ? $scope.objModal = response.data.data : '');
			$scope.listData = response.data.lists;
			
			//Setting automate po number
			if(!$scope.id){
				$scope.allowManualNumber = true;
				$scope.objModal.po_number = response.data.po_num;
				$scope.auto_po_number = response.data.po_num;
			}//End if condition


			if ($scope.objModal) { $scope.get_variety_data($scope.objModal.item_ref_id, $scope.objModal.variety_ref_id); }
			if (response.data.deliveryArray) { $scope.deliveryArray = response.data.deliveryArray; }
			$scope.showLoader = false;
			//console.log(response.data);
		}, function (err) {
			console.log(err);
			$scope.showLoader = false;
			$.smallBox({ title: "Interval Server Error", content: response.error, color: "#d40b0bde", iconSmall: "fa fa-times bounce animated" });
		});//End $http POST
	}//End function
	$scope.getData();




	$('.datepicker').each(function () {
		var $this = $(this), dataDateFormat = $this.attr('data-dateformat') || 'dd-mm-yy';
		$this.datepicker({ dateFormat: dataDateFormat, prevText: '<i class="fa fa-chevron-left"></i>', nextText: '<i class="fa fa-chevron-right"></i>', });
		$this = null;
	});

	$scope.get_variety_data = function (item_ref_id, variety_id) {
		$scope.objModal.variety_ref_id = '';
		$scope.get_variety(item_ref_id).then(function (data) {
			$scope.listData.item_variety = data;
			(variety_id ? $scope.objModal.variety_ref_id = variety_id : '');
		})
	}//End function



});
