"use strict";
angular.module('app.reporting', [ 'ui.router']);
angular.module('app.reporting').config(function ($stateProvider) {

    $stateProvider
        .state('app.reporting', {
            url: '/reporting',
            data: {
                title: 'Reporting'
            },
            views: {
                "content@app": {
                    controller: 'ReportingCtrl',
                    templateUrl: "app/reporting/reporting.html"
                }
            }
        })


});
