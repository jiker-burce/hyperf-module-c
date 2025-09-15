<?php

declare(strict_types=1);
/**
 * 模块C - 简化订单控制器
 * 程序员C负责
 */

namespace App\Modules\ModuleC\Controllers;

class SimpleOrderController
{
    /**
     * 获取订单列表
     */
    public function index()
    {
        return [
            'success' => true,
            'message' => '获取订单列表成功',
            'data' => [
                'orders' => [
                    ['id' => 1, 'order_no' => 'ORD202401010001', 'user_id' => 1, 'product_id' => 1, 'amount' => 5999, 'status' => 'paid'],
                    ['id' => 2, 'order_no' => 'ORD202401020001', 'user_id' => 2, 'product_id' => 2, 'amount' => 12999, 'status' => 'pending'],
                    ['id' => 3, 'order_no' => 'ORD202401030001', 'user_id' => 1, 'product_id' => 3, 'amount' => 3998, 'status' => 'cancelled'],
                ],
                'pagination' => [
                    'page' => 1,
                    'limit' => 10,
                    'total' => 3,
                    'pages' => 1
                ]
            ],
            'module' => 'module-c',
            'timestamp' => time()
        ];
    }

    /**
     * 创建订单
     */
    public function create()
    {
        return [
            'success' => true,
            'message' => '创建订单成功',
            'data' => [
                'id' => rand(1000, 9999),
                'order_no' => 'ORD' . date('YmdHis') . rand(1000, 9999),
                'user_id' => 1,
                'product_id' => 1,
                'amount' => 999,
                'status' => 'pending',
                'created_at' => date('Y-m-d H:i:s')
            ],
            'module' => 'module-c',
            'timestamp' => time()
        ];
    }

    /**
     * 获取订单详情
     */
    public function show($id)
    {
        return [
            'success' => true,
            'message' => '获取订单详情成功',
            'data' => [
                'id' => $id,
                'order_no' => 'ORD20240101000' . $id,
                'user_id' => 1,
                'product_id' => 1,
                'amount' => 5999,
                'status' => 'paid',
                'payment_method' => 'alipay',
                'payment_time' => '2024-01-01 11:00:00',
                'created_at' => '2024-01-01 10:00:00'
            ],
            'module' => 'module-c',
            'timestamp' => time()
        ];
    }

    /**
     * 搜索订单
     */
    public function search()
    {
        return [
            'success' => true,
            'message' => '搜索订单成功',
            'data' => [
                'orders' => [
                    ['id' => 1, 'order_no' => 'ORD202401010001', 'user_id' => 1, 'amount' => 5999, 'status' => 'paid'],
                ],
                'keyword' => 'ORD202401010001',
                'pagination' => [
                    'page' => 1,
                    'limit' => 10,
                    'total' => 1,
                    'pages' => 1
                ]
            ],
            'module' => 'module-c',
            'timestamp' => time()
        ];
    }

    /**
     * 支付订单
     */
    public function pay($id)
    {
        return [
            'success' => true,
            'message' => '订单支付成功',
            'data' => [
                'id' => $id,
                'status' => 'paid',
                'payment_time' => date('Y-m-d H:i:s')
            ],
            'module' => 'module-c',
            'timestamp' => time()
        ];
    }

    /**
     * 取消订单
     */
    public function cancel($id)
    {
        return [
            'success' => true,
            'message' => '订单取消成功',
            'data' => [
                'id' => $id,
                'status' => 'cancelled',
                'cancelled_at' => date('Y-m-d H:i:s')
            ],
            'module' => 'module-c',
            'timestamp' => time()
        ];
    }
}
