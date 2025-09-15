<?php

declare(strict_types=1);
/**
 * 模块C - 模块信息控制器
 * 程序员C负责
 */

namespace App\Modules\ModuleC\Controllers;

class ModuleController
{
    /**
     * 获取模块信息
     */
    public function info()
    {
        $config = require __DIR__ . '/../config/config.php';
        
        return [
            'success' => true,
            'message' => '模块信息获取成功',
            'data' => [
                'name' => $config['name'],
                'version' => $config['version'],
                'developer' => $config['developer'],
                'description' => $config['description'],
                'enabled' => $config['enabled'],
                'route_prefix' => $config['route_prefix'],
                'namespace' => $config['namespace'],
                'mock_enabled' => $config['mock']['enabled'],
                'dependencies' => $config['dependencies'],
                'services' => array_keys($config['services']),
                'endpoints' => [
                    'GET /api/module-c/orders' => '获取订单列表',
                    'POST /api/module-c/orders' => '创建订单',
                    'GET /api/module-c/orders/{id}' => '获取订单详情',
                    'PUT /api/module-c/orders/{id}' => '更新订单',
                    'DELETE /api/module-c/orders/{id}' => '删除订单',
                    'GET /api/module-c/orders/search' => '搜索订单',
                    'POST /api/module-c/orders/{id}/pay' => '支付订单',
                    'POST /api/module-c/orders/{id}/cancel' => '取消订单',
                ]
            ],
            'module' => 'module-c',
            'timestamp' => time()
        ];
    }
}
