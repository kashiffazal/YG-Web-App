"use strict";
angular.module('app.expenses', [ 'ui.router']);
angular.module('app.expenses').config(function ($stateProvider) {

    $stateProvider
        .state('app.expenses', {
            url: '/expenses',
            data: {
                title: 'Expenses'
            },
            views: {
                "content@app": {
                    controller: 'ExpensesCtrl',
                    templateUrl: "app/expenses/expenses.html"
                }
            }
        })


});
