/**
 * Created by griga on 2/9/16.
 */


angular.module('app.dashboard').controller('DashboardCtrl', function($scope,$rootScope,$http){

    $scope.name = "asdf";
    $rootScope.getDataDashboard = function(){
        $scope.loader = true;
        var sessionToken = sessionStorage.getItem($scope.sessionName);
        $http.get($scope.apiPath+'config/apis/dashboard/index.php?sessionToken='+sessionToken).then(function(response){
            if(response.data.status){
                $scope.countData = response.data.data;
            }else{
                $.smallBox({title: "Interval Server Error",content: response,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
                console.log(response);
            }//End if condition
            $scope.loader = false;
        },function(err){
            console.log(err);
            $scope.loader = false;
            $.smallBox({title: "Interval Server Error",content: err.error,color: "#d40b0bde",iconSmall: "fa fa-times bounce animated"});
        });//End $http GET
    }//End function

    var sessionData = sessionStorage.getItem($scope.sessionName);
    if(sessionData){$rootScope.getDataDashboard();}//End if condition
    
});
