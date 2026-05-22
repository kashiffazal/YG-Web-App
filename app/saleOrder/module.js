"use strict";

angular.module('app.saleOrder', [ 'ui.router']).config(function ($stateProvider) {

    $stateProvider
        .state('app.saleOrder', {
            url: '/saleOrder/:id',
            data: {
                title: 'Sale Order'
            },
            views: {
                "content@app": {
                    controller: 'saleOrderFormCtrl',
                    templateUrl: "app/saleOrder/views/saleOrderForm.html"
                }
            }
        })
        .state('app.receivesaleOrder', {
            url: '/receiveSaleOrder/:so_id/:id',
            data: {
                title: 'Receive Sale Order'
            },
            views: {
                "content@app": {
                    controller: 'receiveSaleOrderCtrl',
                    templateUrl: "app/saleOrder/views/receiveSaleOrder.html"
                }
            }
        })
        .state('app.soList', {
            url: '/soList',
            data: {
                title: 'SO List'
            },
            views: {
                "content@app": {
                    controller: 'soListCtrl',
                    templateUrl: "app/saleOrder/views/soList.html"
                }
            }
        })


});
