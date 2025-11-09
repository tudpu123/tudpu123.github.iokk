<?php
/**
 * 支付状态查询接口
 * 提供RESTful接口用于查询支付订单状态
 */

// 设置响应头为JSON格式
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// 包含配置文件和支付类
require_once "epay.config.php";
require_once "epayapi.php";

/**
 * 返回JSON响应
 */
function json_response($code, $message, $data = []) {
    return json_encode([
        'code' => $code,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
}

/**
 * 记录日志
 */
function log_query($order_no, $action, $status, $message = '') {
    $log_dir = dirname(__FILE__) . '/logs/';
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0777, true);
    }
    
    $log_file = $log_dir . 'query_log_' . date('Ymd') . '.log';
    $log_content = date('Y-m-d H:i:s') . " | ORDER: {$order_no} | ACTION: {$action} | STATUS: {$status} | MESSAGE: {$message}\n";
    file_put_contents($log_file, $log_content, FILE_APPEND);
}

// 处理API请求
try {
    // 获取订单号
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $post_data = json_decode(file_get_contents('php://input'), true);
        if (!isset($post_data)) {
            $post_data = $_POST;
        }
        $order_no = isset($post_data['order_no']) ? $post_data['order_no'] : '';
    } else {
        $order_no = isset($_GET['order_no']) ? $_GET['order_no'] : '';
    }
    
    // 验证订单号
    if (empty($order_no)) {
        echo json_response(400, '缺少订单号参数');
        log_query('unknown', 'query', 'failed', '缺少订单号参数');
        exit;
    }
    
    // 初始化支付API
    $epay = new epayapi(EPAY_PID, EPAY_KEY, EPAY_URL);
    
    // 查询订单状态
    $result = $epay->orderquery($order_no);
    
    // 检查本地订单文件
    $order_file = dirname(__FILE__) . '/orders/' . $order_no . '.txt';
    $order_info = [];
    
    if (file_exists($order_file)) {
        $order_content = file_get_contents($order_file);
        $order_info = json_decode($order_content, true);
        
        // 合并查询结果到订单信息
        $order_info['payment_result'] = $result;
    }
    
    // 处理查询结果
    if ($result['returncode'] == '00') {
        // 查询成功
        if ($result['trade_status'] == 'TRADE_SUCCESS') {
            // 支付成功
            $status = 'success';
            $message = '支付成功';
            
            // 更新本地订单状态
            if (!empty($order_info)) {
                $order_info['status'] = 'success';
                $order_info['pay_time'] = date('Y-m-d H:i:s');
                $order_info['transaction_id'] = $result['transaction_id'];
                file_put_contents($order_file, json_encode($order_info, JSON_UNESCAPED_UNICODE));
            }
            
        } else if ($result['trade_status'] == 'TRADE_CLOSED') {
            // 交易关闭
            $status = 'closed';
            $message = '交易已关闭';
        } else if ($result['trade_status'] == 'WAIT_BUYER_PAY') {
            // 等待支付
            $status = 'pending';
            $message = '等待支付';
        } else {
            $status = 'unknown';
            $message = '未知状态: ' . $result['trade_status'];
        }
        
        echo json_response(200, $message, [
            'order_no' => $order_no,
            'status' => $status,
            'trade_status' => $result['trade_status'],
            'amount' => $result['total_fee'] ?? $order_info['amount'] ?? 0,
            'order_info' => $order_info,
            'payment_info' => $result
        ]);
        
        log_query($order_no, 'query', 'success', $message);
        
    } else {
        // 查询失败
        echo json_response(400, '订单查询失败: ' . $result['message'], [
            'order_no' => $order_no,
            'status' => 'not_found'
        ]);
        
        log_query($order_no, 'query', 'failed', $result['message']);
    }
    
} catch (Exception $e) {
    // 错误处理
    $error_message = '服务器错误: ' . $e->getMessage();
    echo json_response(500, $error_message);
    
    // 记录错误日志
    $error_log = dirname(__FILE__) . '/logs/api_error_' . date('Ymd') . '.log';
    $error_content = date('Y-m-d H:i:s') . " - " . $error_message . "\n" . $e->getTraceAsString() . "\n\n";
    file_put_contents($error_log, $error_content, FILE_APPEND);
}