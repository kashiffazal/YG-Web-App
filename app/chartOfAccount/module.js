"use strict";

angular.module('app.chartOfAccount', [ 'ui.router']);

angular.module('app.chartOfAccount').config(function ($stateProvider) {

    $stateProvider
        .state('app.chartOfAccount', {
            url: '/chartOfAccount',
            data: {
                title: 'Chart of Account'
            },
            views: {
                "content@app": {
                    controller: 'ChartOfAccountCtrl',
                    templateUrl: "app/chartOfAccount/chartOfAccount.html"
                }
            }
        })


});
