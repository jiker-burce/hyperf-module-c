<?php

declare(strict_types=1);

namespace App\Modules\ModuleC\Controllers;

use App\Service\PTUserDataService;
use App\Service\PTProductDataService;
use Hyperf\HttpServer\Contract\RequestInterface;
use Hyperf\HttpServer\Contract\ResponseInterface;
use Psr\Http\Message\ResponseInterface as PsrResponseInterface;

/**
 * 订单控制器 - 使用数据服务
 * 演示如何在module-c中使用用户和商品数据
 */
class OrderWithDataController
{
    private PTUserDataService $userService;
    private PTProductDataService $productService;

    
    public function __construct(PTUserDataService $userService, PTProductDataService $productService)
    {
        $this->userService = $userService;
        $this->productService = $productService;
    }
    
    /**
     * 创建订单 - 需要验证用户和商品
     */
    public function createOrder(RequestInterface $request, ResponseInterface $response): PsrResponseInterface
    {
        $data = $request->all();
        $userId = $data['user_id'] ?? 1;
        $productId = $data['product_id'] ?? 1;
        $quantity = $data['quantity'] ?? 1;
        
        // 验证用户是否存在
        $user = $this->userService->getUser($userId);
        if (!$user) {
            return $response->json([
                'success' => false,
                'message' => '用户不存在',
                'module' => 'module-c',
                'timestamp' => time()
            ]);
        }
        
        // 验证商品是否存在
        $product = $this->productService->getProduct($productId);
        if (!$product) {
            return $response->json([
                'success' => false,
                'message' => '商品不存在',
                'module' => 'module-c',
                'timestamp' => time()
            ]);
        }
        
        // 检查库存
        if (!$this->productService->checkStock($productId, $quantity)) {
            return $response->json([
                'success' => false,
                'message' => '库存不足',
                'module' => 'module-c',
                'timestamp' => time()
            ]);
        }
        
        // 创建订单
        $order = [
            'id' => rand(1000, 9999),
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'total_amount' => $product['price'] * $quantity,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $response->json([
            'success' => true,
            'message' => '订单创建成功',
            'data' => [
                'order' => $order,
                'user' => $user,
                'product' => $product
            ],
            'module' => 'module-c',
            'timestamp' => time()
        ]);
    }
    
    /**
     * 获取订单详情（包含用户和商品信息）
     */
    public function getOrderWithDetails(int $id, ResponseInterface $response): PsrResponseInterface
    {
        // 模拟订单数据
        $order = [
            'id' => $id,
            'user_id' => 1,
            'product_id' => 1,
            'quantity' => 2,
            'total_amount' => 11998.0,
            'status' => 'pending',
            'created_at' => '2024-01-01 10:00:00'
        ];
        
        // 获取用户信息
        $user = $this->userService->getUser($order['user_id']);
        
        // 获取商品信息
        $product = $this->productService->getProduct($order['product_id']);
        
        return $response->json([
            'success' => true,
            'data' => [
                'order' => $order,
                'user' => $user,
                'product' => $product
            ],
            'module' => 'module-c',
            'timestamp' => time()
        ]);
    }
    
    /**
     * 搜索订单（支持用户和商品搜索）
     */
    public function searchOrders(RequestInterface $request, ResponseInterface $response): PsrResponseInterface
    {
        $keyword = $request->input('keyword', '');
        
        // 搜索用户
        $users = $this->userService->searchUsers($keyword);
        
        // 搜索商品
        $products = $this->productService->searchProducts($keyword);
        
        // 模拟基于搜索结果创建订单列表
        $orders = [];
        foreach ($users as $user) {
            foreach ($products as $product) {
                $orders[] = [
                    'id' => rand(1000, 9999),
                    'user_id' => $user['id'],
                    'product_id' => $product['id'],
                    'user_name' => $user['name'],
                    'product_name' => $product['name'],
                    'total_amount' => $product['price'] * 2,
                    'status' => 'pending'
                ];
            }
        }
        
        return $response->json([
            'success' => true,
            'data' => [
                'orders' => $orders,
                'search_keyword' => $keyword,
                'user_count' => count($users),
                'product_count' => count($products)
            ],
            'module' => 'module-c',
            'timestamp' => time()
        ]);
    }
    
    /**
     * 获取订单统计信息
     */
    public function getOrderStats(ResponseInterface $response): PsrResponseInterface
    {
        // 获取所有用户和商品
        $users = $this->userService->searchUsers('');
        $products = $this->productService->searchProducts('');
        
        return $response->json([
            'success' => true,
            'data' => [
                'total_users' => count($users),
                'total_products' => count($products),
                'available_products' => array_filter($products, fn($p) => $p['stock'] > 0),
                'stats' => [
                    'user_count' => count($users),
                    'product_count' => count($products),
                    'total_inventory_value' => array_sum(array_map(fn($p) => $p['price'] * $p['stock'], $products))
                ]
            ],
            'module' => 'module-c',
            'timestamp' => time()
        ]);
    }
}