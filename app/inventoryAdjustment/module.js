"use strict";
angular.module('app.inventoryAdjustment', [ 'ui.router']);
angular.module('app.inventoryAdjustment').config(function ($stateProvider) {

    $stateProvider
        .state('app.inventoryAdjustment', {
            url: '/inventoryAdjustment',
            data: {
                title: 'Inventory Adjustment'
            },
            views: {
                "content@app": {
                    controller: 'InventoryAdjustmentCtrl',
                    templateUrl: "app/inventoryAdjustment/inventoryAdjustment.html"
                }
            }
        })


});
