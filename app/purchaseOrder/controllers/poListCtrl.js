angular.module('app.purchaseOrder').controller('poListCtrl', function($scope,$http,$location,$uibModal){

  //==Pagination ==---//
  $scope.currentPage = 1;
  $scope.pageSize = 10;
  $scope.sortType     = 'key'; // set the default sort type
  $scope.sortReverse  = false;  // set the default sort order
  $scope.sort = function(colName){$scope.sortType = colName; $scope.sortReverse = !$scope.sortReverse;}
  //==End Pagination ==---//

  //==Pagination ==---//
  $scope.currentPage_received = 1;
  $scope.pageSize_received = 10;
  $scope.sortType_received     = 'key'; // set the default sort type
  $scope.sortReverse_received  = false;  // set the default sort order
  $scope.sort_received = function(colName){$scope.sortType_received = colName; $scope.sortReverse_received = !$scope.sortReverse_received;}
  //==End Pagination ==---//

  //==Pagination ==---//
  /*$scope.currentPage_unauth = 1;
  $scope.pageSize_unauth = 10;
  $scope.sortType_unauth     = 'key'; // set the default sort type
  $scope.sortReverse_unauth  = false;  // set the default sort order
  $scope.sort = function(colName){$scope.sortType_unauth = colName; $scope.sortReverse_unauth = !$scope.sortReverse_unauth;}
  *///==End Pagination ==---//


  //Getting Remaining PO List ===============================//
  $scope.logLoaderAuth = true;
  //console.log($scope.apiPath+'config/apis/purchaseOrder/po/getPO_list.php');
   $http.get($scope.apiPath+'config/apis/purchaseOrder/po/getPO_list.php').then(function(response){
     $scope.dataRemaining = (response.data['data'][0].length == 0 ? '' : response.data['data']);
     $scope.logLoaderAuth = false;
     //console.log($scope.dataRemaining);
   },function(err){
     $scope.logLoaderAuth = false;
     console.log(err);
     $.smallBox({title: "Interval Server Error",content: "There are some error, "+err.data,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
   });//End $http GET
   //=================================================================================//

  //Getting Received PO List ===============================//
  $scope.logLoaderAuth = true;
  //console.log($scope.apiPath+'config/apis/purchaseOrder/po_receive/getPO_receive_list.php');
   $http.get($scope.apiPath+'config/apis/purchaseOrder/po_receive/getPO_receive_list.php').then(function(response){
     $scope.dataReceived = (response.data['data'][0].length == 0 ? '' : response.data['data']);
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
     $('#'+modalName).modal('hide');
     //$('.modal-backdrop').remove() // removes the grey overlay.
     setTimeout(function(){$location.path(redirectLocation);}, 200);
   }//End function



    $scope.po_receive = function(id){$location.path('/receivePurchaseOrder/'+id+'/');}//end function

    //This all about for PO edit with SO --------------------------------------//
    localStorage.setItem("pro",'true');
    localStorage.setItem("so",'false');
    localStorage.setItem("delivery_id",'false');
    $scope.po_edit = function(data){
      //console.log(data);
      if(data.so_ref_id){
        localStorage.setItem("pro",'false');
        localStorage.setItem("so",'true');
        localStorage.setItem("so_id",data.so_ref_id);
        localStorage.setItem("delivery_id",data.deliveryFrom_ref_id);
      }//End if condition
      $location.path('/receivePurchaseOrder/'+data.po_ref_id+'/'+data.id);
    }//End function
    //--------------------------------------------------------------------------//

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
