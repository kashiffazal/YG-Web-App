angular.module('app.chartOfAccount').controller('ChartOfAccountCtrl', function($scope,$http){



	$scope.tabArray = ['items','origin','variety','packing','seller','buyer','broker','transporter','loader','godown','expenses_list'];
	$scope.currentPage = [];
  	$scope.pageSize = [];
  	$scope.sortType = []; // set the default sort type
  	$scope.sortReverse = [];  // set the default sort order
	for(var i=0;i<$scope.tabArray.length;i++){
		$scope.currentPage[$scope.tabArray[i]] = 1;
		$scope.pageSize[$scope.tabArray[i]] = 10;
		$scope.sortType[$scope.tabArray[i]] = 'sr'; // set the default sort type
		$scope.sortReverse[$scope.tabArray[i]] = true;  // set the default sort order		
	}//End for loop
 	$scope.sort = function(colName,keyword){$scope.sortType[keyword] = colName; $scope.sortReverse[keyword] = !$scope.sortReverse[keyword];}
  	//==End Pagination ==---//



	$scope.objModal = {};
	$scope.submitLoader = [];
    $scope.addData = function(obj){
		$scope.submitLoader[obj.db_keyword] = true;
			//console.log(obj);
      $http.post($scope.apiPath+'config/apis/chartOfAccount/post_chart_of_account_data.php',{postData:obj}).then(function(response){
			var response = response.data;
			//console.log(response);
			$scope.submitLoader[obj.db_keyword] = false;
			if(response.status == 'true'){
				$scope.objModal = {};//To empty fields
				$scope.objModal.item_ref_id = '-';
				var keyword = "";
				if(obj.id){
					keyword = "updated";
				}else{
					keyword = "added";
				}//End if condition
				$.smallBox({title: "Success",content: "Data has been "+keyword+" successfully.",color: "#56880ede",iconSmall: "fa fa-check bounce animated",timeout: 10000});
				$scope.getData(obj.db_keyword);
			 }else{
				$.smallBox({title: "Interval Server Error", content: response.error,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
			 }//End if condition
        },function(err){
			console.log(err);
			$scope.submitLoader[obj.db_keyword] = false;
			$.smallBox({title: "Interval Server Error", content: "There are some error, "+err.data,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
        });//End $http POST
    }//End function



	  //Getting All Campus, Class and Sections for filter ===============================//
	  $scope.data = [];
	  $scope.logLoader = [];
	  $scope.getData = function(keyword){
		  $scope.logLoader[keyword] = true;
		  //console.log($scope.apiPath+'config/apis/chartOfAccount/get_chart_of_account_data.php?tableName='+keyword);
		   $http.get($scope.apiPath+'config/apis/chartOfAccount/get_chart_of_account_data.php?tableName='+keyword).then(function(response){
		     $scope.data[keyword] = response.data.data;
		     (response.data.item_data ? $scope.variiety_item = response.data.item_data : '');
		     //console.log($scope.variiety_item);
		     $scope.logLoader[keyword] = false;
		     //console.log(response.data.item_data);
		   },function(err){
		     $scope.logLoader[keyword] = false;
		     console.log(err);
		     $.smallBox({title: "Interval Server Error",content: "There are some error, "+err.data,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
		   });//End $http GET
		}//End function
		$scope.getData('items');
		$scope.getData('origins');
		$scope.getData('variety');
		$scope.getData('packing');
		$scope.getData('seller');
		$scope.getData('buyer');
		$scope.getData('broker');
		$scope.getData('loader');
		$scope.getData('godown');
		$scope.getData('expenses_list');
	   //=================================================================================//


	   	$scope.editData = function(obj,$index){
			localStorage.setItem("holdEditListData",JSON.stringify(obj));
			$scope.objModal = JSON.parse(localStorage.getItem("holdEditListData"));
			//console.log($scope.objModal);
	   	}//End function



});
