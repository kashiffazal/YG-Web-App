(function(){
    "use strict";


  // Initialize Firebase
  var config = {
    apiKey: "AIzaSyA9zubu9dN30XTEs10rDe10FA1AfVxkxpk",
    authDomain: "rn-yg-application-ma.firebaseapp.com",
    databaseURL: "https://rn-yg-application-ma.firebaseio.com",
    projectId: "rn-yg-application-ma",
    storageBucket: "rn-yg-application-ma.appspot.com",
    messagingSenderId: "532382345387"
  };
  firebase.initializeApp(config);


    angular.module('SmartAdmin', [
        "SmartAdmin.Forms",
        "SmartAdmin.Layout",
        "SmartAdmin.UI",
        "firebase",
    ])
    .directive('wbSelect2Mod', function () {
        return {
            restrict: 'A',
            scope: {'selectWidth': '@','ngModel': '='},
            link: function (scope, element, attrs) {
                //Setting default values for attribute params
                scope.selectWidth = scope.selectWidth || '100%';
                element.select2({
                    width: scope.selectWidth,
                });
                scope.$watch('ngModel', function(newVal, oldVal){
                    window.setTimeout(function(){element.select2("val", newVal || oldVal);});
                });
            }
        };
    })



.directive("wbSelect2", function($timeout, $parse) {
  return {
    restrict: 'AC',
    require: 'ngModel',
    link: function(scope, element, attrs) {
      $timeout(function() {
        element.select2();
        element.select2Initialized = true;
      });


      var refreshSelect = function() {
        if (!element.select2Initialized) return;
        $timeout(function() {
          element.trigger('change');
        });
      };
      
      var recreateSelect = function () {
        if (!element.select2Initialized) return;
        $timeout(function() {
          element.select2('destroy');
          element.select2();
        });
      };

      scope.$watch(attrs.ngModel, refreshSelect);

      if (attrs.ngOptions) {
        var list = attrs.ngOptions.match(/ in ([^ ]*)/)[1];
        // watch for option list change
        scope.$watch(list, recreateSelect);
      }

      if (attrs.ngDisabled) {
        scope.$watch(attrs.ngDisabled, refreshSelect);
      }

      if (attrs.ngRequired) {
        scope.$watch(attrs.ngRequired, refreshSelect);
      }

    }
  };
})




    .controller('mainCtrl', function($scope,$http,$location,$sce,$firebaseObject,$rootScope){
      $scope.brandSite = "https://www.yushintechnologies.com";
      $scope.apiPath = "http://localhost/myProjects/angular_js/yg-application/";
      //$scope.apiPath = "https://www.advanceeducationsearch.com/yg-app/";

      //Get Firebase data
      $scope.firebaseData = [];
      const poRef = firebase.database().ref('po');
      const soRef = firebase.database().ref('so');
      const adRef = firebase.database().ref('ad');
      const exRef = firebase.database().ref('exp');

      $scope.firebaseData.push($firebaseObject(poRef));
      $scope.firebaseData.push($firebaseObject(soRef));
      $scope.firebaseData.push($firebaseObject(adRef));
      $scope.firebaseData.push($firebaseObject(exRef));
      //console.log($scope.firebaseData);

      $scope.firebaseCount = [];
      $scope.firebaseCounttotal = [];
      $scope.getFirebaseObjCount = function(index){
        if(!index){
          $scope.firebaseCount.push(index);
          var audio = new Audio('sound/voice_on.mp3');
          if(audio){audio.play();}
        }//End if condition
        $scope.firebaseCounttotal.push(index);
      }//End function
      
      //console.log($scope.firebaseData.length);

      //Update firebase object as 'seen'
      $scope.seenNotification = function(objId,id,data){
        var record = firebase.database().ref(objId);
        data.refObjId = objId;//Add object id for delete referance

        if(id === 'po'){
          localStorage.setItem('notificationDataPO',JSON.stringify(data));
          $location.path('dashboard');
          setTimeout(function(){
            
            if(data.po_ref_id){
              localStorage.setItem("pro",'false');
              localStorage.setItem("so",'true');
              localStorage.setItem("so_id",data.id);
              localStorage.setItem("delivery_id",data.deliveryFrom_ref_id_po);
              $location.path('receivePurchaseOrder/'+data.po_ref_id+'/');  
            }else{
              $location.path('receivePurchaseOrder/'+data.id+'/');
            }//End if condition
            
          },10);
        }//End if condition

        if(id === 'so'){
          localStorage.setItem('notificationDataSO',JSON.stringify(data));
          $location.path('dashboard');
          setTimeout(function(){$location.path('receiveSaleOrder/'+data.id+'/');},10);
        }//End if condition

        if(id === 'ad'){
          localStorage.setItem('notificationDataAD',JSON.stringify(data));
          localStorage.setItem('fbData',true);
          $location.path('dashboard');
          setTimeout(function(){$location.path('inventoryAdjustment');},10);
        }//End if condition

        if(id === 'exp'){
          localStorage.setItem('notificationDataEX',JSON.stringify(data));
          localStorage.setItem('fbData',true);
          $location.path('dashboard');
          setTimeout(function(){$location.path('expenses');},10);
        }//End if condition

        record.update({seen: true});
        $scope.firebaseCount.splice(0,1);
      }//End function

      $scope.removeNotification = function(objId,storageKey){
        var record = firebase.database().ref(objId);
        $scope.firebaseCounttotal.splice(0,1);
        localStorage.removeItem(storageKey);
        record.remove();
      }//End function



      /*Login Script*/
      $scope.sessionName = "asdf544a4sd";
      $scope.login_success = true;
      $scope.has_val = function(className,val){if(val){$(className).addClass('has-val');}else{$(className).removeClass('has-val');}}//End function
      $scope.passwordShowHide = true;
      $scope.showHidePassword = function(){$scope.passwordShowHide = !$scope.passwordShowHide;}
     
      $scope.showHideValidate = function(input,keyword) {
        var thisAlert = $(input).parent();
        if(keyword == 'add'){$(thisAlert).addClass('alert-validate');}
        if(keyword == 'remove'){$(thisAlert).removeClass('alert-validate');}
      }

      $scope.loginApp = function(username,password){
        //Validation ------------------------//
        var input = $('.validate-input .input100');
        for(var i=0; i<input.length; i++){if(!input[i].value){$scope.showHideValidate(input[i],'add');}else{$scope.showHideValidate(input[i],'remove');}}
        if(!username || !password){return false;}
        //End Validation --------------------//
        $scope.showLoginLoader = $sce.trustAsHtml('<span class="fs-12">Please wait <img src="styles/img/app/round-loader_2-w.gif" class="m-l-10" style="width:15px"></span>');
        $http.post($scope.apiPath+'config/apis/login/login.php', {userName : username, password : password}).then(function(response){
          $scope.showLoginLoader = false;
          if(response.data.status == true){
            sessionStorage.setItem($scope.sessionName,response.data.session);
            $rootScope.getDataDashboard();
            $scope.login_success = true;
            $location.path('dashboard');
          }else{$.smallBox({title: "Invalid username or password",content: "Please try again",color: "#a51e23",iconSmall: "fa fa-times bounce animated",timeout: 5000});}//End if condition
        },function(err){
          console.log(err);
          $scope.showLoginLoader = false;
          $.smallBox({title: "Interval Server Error",content: err.status+' '+err.statusText,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated",timeout: 10000});
        });//End $http GET    
      }//End function
      $scope.logout = function(){sessionStorage.setItem($scope.sessionName,'');$scope.login_success = false;$location.path('dashboard');}//End function
      var session = sessionStorage.getItem($scope.sessionName);
      if(!session){$scope.login_success = false;return false;}else{$scope.login_success = true;}//End if condition
      /*End login script*/



      $scope.openDownloadDialog = function(path,fileName){
        var downloadLink = angular.element('<a></a>');
        downloadLink.attr('href',path);
        downloadLink.attr('target','_self');
        downloadLink.attr('download', fileName);
        downloadLink[0].click();
      }//End function







      $scope.getSumOfBagsAndQuantity = function(quantityArray){
        var totalBags = 0;
        var totalWt = 0;      
        for(var i=0; i<=quantityArray.length;i++){
          if(quantityArray[i] != undefined && quantityArray[i].total_bags){
            totalBags = totalBags + parseInt(quantityArray[i].total_bags); 
          }else{
            totalBags = totalBags + parseInt(0);  
          }//End if condition
        if(quantityArray[i] != undefined && quantityArray[i].quantity){
          totalWt = totalWt + parseInt(quantityArray[i].quantity);
        }else{
          totalWt = totalWt + parseInt(0);
        }//End if condition
        }//End for loop
        return {'totalBags':totalBags, 'totalWt': totalWt};
      }//End function

      $scope.sumData = function(obj,indexKey){
        var sumVal = 0;
        for(var i=0;i<obj.length;i++){
          if(obj[i][indexKey]){sumVal = sumVal + parseInt(obj[i][indexKey]);}
        }//End for loop
        return sumVal;
      }//End function

      $scope.getSpecObjById = function(obj,comKeyword,keyword){
        var specObj = obj.filter(function (itr) { return itr[comKeyword] == keyword });
        return specObj[0];
      }//End function

      $scope.checkAmount = function(val1,val2){
        var res = null;
        if(parseInt(val1) > parseInt(val2)){res = true}else{res = false;}
        $scope.disableBtn = res;
      }//End function

      $scope.get_variety = function(item_ref_id){
        var res = null
        $scope.showVarietyLoader = true;
        return $http.get($scope.apiPath+'config/apis/mutual/get_variety_by_item.php?id='+item_ref_id).then(function(response){
          res = response.data;
          $scope.showVarietyLoader = false;
          //console.log(response.data);
          return res;
        },function(err){
          console.log(err);
          $scope.showVarietyLoader = false;
          return false;
        });//End $http POST
      }//End function

      $scope.get_sub_list = function(list,compare_name,compare_value,sub_list_name){
        var res = null;
        for(var i=0; i<list.length; i++){
          if(list[i][compare_name].trim() == compare_value.trim()){
            res = list[i][sub_list_name];
            break;
          }//End if condition
        }//end for loop
        return res;
      }//End function

      $scope.filterList = function(resData,listData,filterProperty,filterBy){
        var arr = [];
        for(var i=0;i<resData.length;i++){
          for(var a=0;a<listData.length;a++){
            if(resData[i][filterProperty] == listData[a][filterBy]){arr.push(listData[a]);}//End if condition
          }//End for loop
        }//End for loop
        return arr;
      }//End fucntion


    }//End controller
  );
})();



