"use strict";

angular.module('app.dashboard', [ 'ui.router']);

angular.module('app.dashboard').config(function ($stateProvider) {

    $stateProvider
        .state('app.dashboard', {
            url: '/dashboard',
            data: {
                title: 'Dashboard'
            },
            views: {
                "content@app": {
                    controller: 'DashboardCtrl',
                    templateUrl: "app/dashboard/dashboard.html"
                }
            }
        })


});
