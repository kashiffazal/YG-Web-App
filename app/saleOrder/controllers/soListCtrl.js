angular.module('app.saleOrder').controller('soListCtrl', function($scope,$http,$location,$uibModal){

  //==Pagination ==---//
  $scope.currentPage_so_rem = 1;
  $scope.pageSize_so_rem = 10;
  $scope.sortType_so_rem     = 'key'; // set the default sort type
  $scope.sortReverse_so_rem  = false;  // set the default sort order
  $scope.sort_so_rem = function(colName){$scope.sortType_so_rem = colName; $scope.sortReverse_so_rem = !$scope.sortReverse_so_rem;}
  //==End Pagination ==---//

  //==Pagination ==---//
  $scope.currentPage_so_rec = 1;
  $scope.pageSize_so_rec = 10;
  $scope.sortType_so_rec     = 'key'; // set the default sort type
  $scope.sortReverse_so_rec  = false;  // set the default sort order
  $scope.sort_so_rec = function(colName){$scope.sortType_so_rec = colName; $scope.sortReverse_so_rec = !$scope.sortReverse_so_rec;}
  //==End Pagination ==---//

  //==Pagination ==---//
  /*$scope.currentPage_unauth = 1;
  $scope.pageSize_unauth = 10;
  $scope.sortType_unauth     = 'key'; // set the default sort type
  $scope.sortReverse_unauth  = false;  // set the default sort order
  $scope.sort = function(colName){$scope.sortType_unauth = colName; $scope.sortReverse_unauth = !$scope.sortReverse_unauth;}
  *///==End Pagination ==---//


  //Getting Remaining SO List ===============================//
  $scope.logLoaderAuth = true;
  //console.log($scope.apiPath+'config/apis/saleOrder/so/getSO_list.php');
   $http.get($scope.apiPath+'config/apis/saleOrder/so/getSO_list.php').then(function(response){
     $scope.dataRemaining = response.data['data'];
     $scope.logLoaderAuth = false;
     //console.log($scope.dataRemaining);
   },function(err){
     $scope.logLoaderAuth = false;
     console.log(err);
     $.smallBox({title: "Interval Server Error",content: "There are some error, "+err.data,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
   });//End $http GET
   //=================================================================================//

  //Getting Received SO List ===============================//
  $scope.logLoaderAuth = true;
  //console.log($scope.apiPath+'config/apis/saleOrder/so_receive/getSO_receive_list.php');
   $http.get($scope.apiPath+'config/apis/saleOrder/so_receive/getSO_receive_list.php').then(function(response){
     $scope.dataReceived = response.data['data'];
     $scope.logLoaderAuth = false;
     //console.log($scope.dataReceived);
   },function(err){
     $scope.logLoaderAuth = false;
     console.log(err);
     $.smallBox({title: "Interval Server Error",content: "There are some error, "+err.data,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
   });//End $http GET
   //=================================================================================//


   //Modal Functions
   $scope.getViewData = function(data,modalId){
    //console.log(data);
     (data.deliveryFrom_ref_id ? $scope.buyer_array = data.deliveryFrom_ref_id.split(',') : $scope.buyer_array = '');
     $scope.singleData = data;
     $("#"+modalId).modal();
   }//End Function
   $scope.editData = function(modalName,redirectLocation){
    //console.log(modalName,redirectLocation);
     $('#'+modalName).modal('hide');
     //$('.modal-backdrop').remove() // removes the grey overlay.
     setTimeout(function(){$location.path(redirectLocation);}, 200);
   }//End function


   $scope.po_so_receive = function(data,id){
    localStorage.setItem("pro",'false');
    localStorage.setItem("so",'true');
    localStorage.setItem("so_id",data.id);
    localStorage.setItem("delivery_id",data.deliveryFrom_ref_id_po);
    $location.path('/receivePurchaseOrder/'+id+'/');
   }//end function



    

  $scope.edit_so = function(data){
    //console.log(data);
    //return false;
    if(data.po_number){
      localStorage.setItem("pro",'false');
      localStorage.setItem("so",'true');
      localStorage.setItem("so_id",data.so_ref_id);
      localStorage.setItem("delivery_id",data.deliveryFrom_ref_id_po);
      $location.path('/receivePurchaseOrder/'+data.po_ref_id+'/'+data.por_id);
    }else{
      $location.path("/receiveSaleOrder/"+data.so_ref_id+"/"+data.id);
    }

    
  }//End function




   //==================== Modal Function and Controller ======================//
   /*$scope.openModalRelation = function (size,modalName) {
     var modalInstance = $uibModal.open({
       templateUrl: modalName,
       controller: function ($scope,$uibModalInstance) {
         $scope.close = function(imgSrc,fileObj){$uibModalInstance.dismiss('cancel');};
       },size: size,
     });
   }*/
   //==================== Modal Function and Controller ======================//
});
