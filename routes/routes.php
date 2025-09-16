<?php

declare(strict_types=1);
/**
 * 模块C - 订单管理模块路由
 * 程序员C负责
 */

use Hyperf\HttpServer\Router\Router;

// 订单管理路由
Router::addGroup('/api/module-c', function () {
    // 模块信息
    Router::get('/', 'App\\Modules\\ModuleC\\Controllers\\ModuleController@info');
    
    // 订单列表
    Router::get('/orders', 'App\\Modules\\ModuleC\\Controllers\\SimpleOrderController@index');
    
    // 创建订单
    Router::post('/orders', 'App\\Modules\\ModuleC\\Controllers\\SimpleOrderController@create');
    
    // 订单搜索 - 必须在 /orders/{id} 之前定义
    Router::get('/orders/search', 'App\\Modules\\ModuleC\\Controllers\\SimpleOrderController@search');
    
    // 数据集成相关路由 - 静态路由必须在变量路由之前
    Router::post('/orders/create-with-validation', 'App\\Modules\\ModuleC\\Controllers\\OrderWithDataController@createOrder');
    Router::get('/orders/search-advanced', 'App\\Modules\\ModuleC\\Controllers\\OrderWithDataController@searchOrders');
    Router::get('/orders/stats', 'App\\Modules\\ModuleC\\Controllers\\OrderWithDataController@getOrderStats');
    
    // 订单详情 - 变量路由放在静态路由之后
    Router::get('/orders/{id}', 'App\\Modules\\ModuleC\\Controllers\\SimpleOrderController@show');
    
    // 支付订单
    Router::post('/orders/{id}/pay', 'App\\Modules\\ModuleC\\Controllers\\SimpleOrderController@pay');
    
    // 取消订单
    Router::post('/orders/{id}/cancel', 'App\\Modules\\ModuleC\\Controllers\\SimpleOrderController@cancel');
    
    // 订单状态管理
    Router::patch('/orders/{id}/status', 'App\\Modules\\ModuleC\\Controllers\\OrderController@updateStatus');
    
    // 支付日志
    Router::get('/orders/{id}/payment-logs', 'App\\Modules\\ModuleC\\Controllers\\OrderController@getPaymentLogs');
    
    // 订单状态日志
    Router::get('/orders/{id}/status-logs', 'App\\Modules\\ModuleC\\Controllers\\OrderController@getStatusLogs');
    
    // 订单详情（数据集成）
    Router::get('/orders/{id}/details', 'App\\Modules\\ModuleC\\Controllers\\OrderWithDataController@getOrderWithDetails');
});
