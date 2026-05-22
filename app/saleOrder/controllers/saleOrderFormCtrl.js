angular.module('app.saleOrder').controller('saleOrderFormCtrl', function ($scope, $http, $state, $stateParams, $location) {

	$scope.objModal = {};
	$scope.deliveryArray = [{}];
	$scope.id = $stateParams.id;
	$scope.disableVariety = true;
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
		obj.lot_number = $scope.lot_number;
		obj.variety_ref_id = $scope.variety_ref_id;
		obj.godown_ref_id = obj.lot_por_ref_id.split('=>')[1];
		obj.lot_por_ref_id = obj.lot_por_ref_id.split('=>')[0];
		//console.log(obj);
		//return false;
		var postData = { normalData: obj, deliveryFromObj: deliveryFromObj };
		$http.post($scope.apiPath + 'config/apis/saleOrder/so/post_saleOrder_form.php', { postData: postData }).then(function (response) {
			var response = response.data;
			//console.log(response);
			$scope.submitLoader = false;
			if (response.status == 'true') {
				$scope.objModal = {};//To empty fields
				$scope.deliveryArray = [{}];//To empty fields
				var keyword = "";
				if (obj.id) {
					$location.path('soList');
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
		$http.get($scope.apiPath + 'config/apis/saleOrder/so/get_saleOrder_form_by_id.php?id=' + $scope.id).then(function (response) {
			//console.log(response.data.data);
			(response.data.data ? $scope.objModal = response.data.data : '');
			$scope.po_list = response.data.po_list;
			$scope.lot_list = response.data.lot_list;
			$scope.listData = response.data.lists;
			$scope.fileList = response.data.file_list;
			$scope.listDataVarietyHold = response.data.lists.variety;
			$scope.listDataPackingHold = response.data.lists.packing;
			// if ($scope.objModal) {
			// 	if ($scope.objModal.po_ref_id) { $scope.get_po_or_lot_data($scope.objModal.po_ref_id, 'PO'); }
			// 	if ($scope.objModal.lot_por_ref_id) { $scope.get_po_or_lot_data($scope.objModal.lot_por_ref_id, 'LOT'); }
			// }
			//Setting automate po number
			if (!$scope.id) {
				$scope.allowManualNumber = true;
				$scope.objModal.so_number = response.data.so_num;
				$scope.auto_so_number = response.data.so_num;
			}//End if condition
			//$scope.get_po_or_lot_data($scope.objModal.lot_number_po_receive_ref_id,'LOT');
			if (response.data.deliveryArray) { $scope.deliveryArray = response.data.deliveryArray; }
			
			if($scope.objModal.po_ref_id){
				$scope.get_po_or_lot_data($scope.objModal.po_ref_id,'PO');
				$scope.objModal.deliveryFrom_ref_id_po = $scope.objModal.deliveryFrom_ref_id_po+"=>"+$scope.objModal.quantity;
			}//End fi condition
			$scope.showLoader = false;

		}, function (err) {
			console.log(err);
			$scope.showLoader = false;
			$.smallBox({ title: "Interval Server Error", content: err.error, color: "#d40b0bde", iconSmall: "fa fa-times bounce animated" });
		});//End $http GET
	}//End function
	$scope.getData();





	$scope.get_po_or_lot_data = function (id, keyword) {
		//console.log(id, keyword);

		$scope.deliveryFrom = "";
		if (id != undefined) {
			$scope.disableVariety = true;
			if (keyword == 'PO') {
				$scope.showLoader_po_list = true;
				$scope.objModal.lot_por_ref_id = '';
				//Getting Delivery from array --------------------------------//
				for (var i = 0; i < $scope.po_list.length; i++) {
					if ($scope.po_list[i]['id'] == id) {
						if ($scope.po_list[i]['deliveryFromArray']) {
							$scope.deliveryFrom = $scope.po_list[i]['deliveryFromArray'];
						}//End if condition
					}//End if condition
				}//End for loop
				//-----------------------------------------------------------//
			}//End if condition
			if (keyword == 'LOT') {
				id = id.split('=>')[0];
				$scope.showLoader_lot_list = true;
				$scope.objModal.po_ref_id = '';
			}//End if condition
			//console.log($scope.apiPath + 'config/apis/saleOrder/so/get_po_or_lot_detail_by_id.php?id=' + id + '&keyword=' + keyword);
			$http.get($scope.apiPath + 'config/apis/saleOrder/so/get_po_or_lot_detail_by_id.php?id=' + id + '&keyword=' + keyword).then(function (response) {
				//console.log(response.data);
				var res = response.data;
				if (typeof res != 'object') { return false; }
				$scope.listData.variety = $scope.listDataVarietyHold;

				/*Fintering variety by available variety in LOT-----*/
				if (keyword == 'LOT') {
					$scope.listData.variety = $scope.filterList(res.data, $scope.listDataVarietyHold, 'variety_ref_id', 'id');
					$scope.disableVariety = false;
					$scope.lot_data = res.data;
					$scope.lot_number = res.lot_number;
				}
				/*----------------------------------------------------*/

				$scope.objModal.file_reference = res.file_reference;
				$scope.objModal.item_ref_id = res.item_ref_id;
				$scope.objModal.origin_ref_id = res.origin_ref_id;
				$scope.objModal.packing_ref_id = res.packing_ref_id;
				//$scope.objModal.quantity = res.quantity;
				$scope.objModal.availQuantity = res.quantity;

				if (keyword == 'LOT' && $scope.objModal.variety_ref_id) {
					$scope.get_weight_via_lot($scope.objModal.variety_ref_id);
				} else {
					$scope.objModal.variety_ref_id = res.variety_ref_id;
				}
				$scope.showLoader_po_list = false;
				$scope.showLoader_lot_list = false;
			}, function (err) {
				console.log(err);
				$scope.showLoader_po_list = false;
				$scope.showLoader_lot_list = false;
				$.smallBox({ title: "Interval Server Error", content: err.error, color: "#d40b0bde", iconSmall: "fa fa-times bounce animated" });
			});//End $http GET
		}//End if condition
		if (!$scope.objModal.po_ref_id && !$scope.objModal.lot_por_ref_id) {

			$scope.objModal.file_reference = '';
			$scope.objModal.item_ref_id = '';
			$scope.objModal.origin_ref_id = '';
			$scope.objModal.variety_ref_id = '';
			$scope.objModal.packing_ref_id = '';
		}//End if condition
	}//End function



	$scope.get_weight_via_lot = function (variety_id) {
		//console.log($scope.lot_data);
		for (var i = 0; i < $scope.lot_data.length; i++) {
			if (variety_id == $scope.lot_data[i]['variety_ref_id']) {
				$scope.objModal.availQuantity = $scope.lot_data[i]['availQuantity'];
				$scope.variety_ref_id = $scope.lot_data[i]['variety_ref_id'];
			}//end if condition
		}//End for loop
	}//End function




	$('.datepicker').each(function () {
		var $this = $(this), dataDateFormat = $this.attr('data-dateformat') || 'dd-mm-yy';
		$this.datepicker({ dateFormat: dataDateFormat, prevText: '<i class="fa fa-chevron-left"></i>', nextText: '<i class="fa fa-chevron-right"></i>', });
		$this = null;
	});



});
