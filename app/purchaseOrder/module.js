"use strict";

angular.module('app.purchaseOrder', [ 'ui.router']).config(function ($stateProvider) {

    $stateProvider
        .state('app.purchaseOrder', {
            url: '/purchaseOrder/:id',
            data: {
                title: 'Purchase Order'
            },
            views: {
                "content@app": {
                    controller: 'purchaseOrderFormCtrl',
                    templateUrl: "app/purchaseOrder/views/purchaseOrderForm.html"
                }
            }
        })
        .state('app.receivePurchaseOrder', {
            url: '/receivePurchaseOrder/:po_id/:id',
            data: {
                title: 'Receive Purchase Order'
            },
            views: {
                "content@app": {
                    controller: 'receivePurchaseOrderCtrl',
                    templateUrl: "app/purchaseOrder/views/receivePurchaseOrder.html"
                }
            }
        })
        .state('app.poList', {
            url: '/poList',
            data: {
                title: 'PO List'
            },
            views: {
                "content@app": {
                    controller: 'poListCtrl',
                    templateUrl: "app/purchaseOrder/views/poList.html"
                }
            }
        })


});
