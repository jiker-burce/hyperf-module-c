<?php

declare(strict_types=1);
/**
 * 模块C - 订单管理模块配置
 * 程序员C负责
 */

return [
    'name' => '订单管理模块',
    'version' => '1.0.0',
    'developer' => '程序员C',
    'description' => '订单管理相关功能',
    'enabled' => true,
    
    // 模块路由前缀
    'route_prefix' => '/api/module-c',
    
    // 模块命名空间
    'namespace' => 'App\\Modules\\ModuleC',
    
    // 模拟数据配置
    'mock' => [
        'enabled' => true,
        'data_file' => __DIR__ . '/../mock/data.json',
        'fallback_to_real' => false,
    ],
    
    // 模块依赖
    'dependencies' => [
        // 可以依赖其他模块的服务
        'module-a' => ['user_service'],
        'module-b' => ['product_service'],
    ],
    
    // 模块中间件
    'middlewares' => [
        // 可以添加模块特定的中间件
    ],
    
    // 模块服务
    'services' => [
        'order_service' => 'App\\Modules\\ModuleC\\Services\\OrderService',
    ],
    
    // 数据库配置（如果需要）
    'database' => [
        'connection' => 'default',
        'tables' => [
            'orders',
            'order_items',
            'payment_logs',
            'order_status_logs',
        ],
    ],
];
