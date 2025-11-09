<?php
/**
 * 支付异步通知处理
 */

// 包含配置文件和支付类
require_once "epay.config.php";
require_once "epayapi.php";

// 创建日志目录
$log_dir = dirname(__FILE__) . '/logs/';
if (!is_dir($log_dir)) {
    mkdir($log_dir, 0777, true);
}

// 创建订单目录
$order_dir = dirname(__FILE__) . '/orders/';
if (!is_dir($order_dir)) {
    mkdir($order_dir, 0777, true);
}

/**
 * 记录日志
 */
function log_notify($content) {
    $log_file = dirname(__FILE__) . '/logs/notify_' . date('Ymd') . '.log';
    $log_content = date('Y-m-d H:i:s') . "\n" . $content . "\n\n";
    file_put_contents($log_file, $log_content, FILE_APPEND);
}

// 获取通知参数
$notify_data = $_POST;

// 记录原始通知数据
log_notify("接收到异步通知\n" . json_encode($notify_data, JSON_UNESCAPED_UNICODE));

try {
    // 初始化支付API
    $epay = new epayapi(EPAY_PID, EPAY_KEY, EPAY_URL);
    
    // 检查是否为测试模式的通知
    $is_test_mode = isset($notify_data['sign']) && $notify_data['sign'] == 'test_sign';
    
    // 验证签名或测试模式
    if ($is_test_mode || $epay->verifySign($notify_data)) {
        // 获取订单信息
        $out_trade_no = $notify_data['out_trade_no'] ?? '';
        $trade_no = $notify_data['trade_no'] ?? '';
        $money = $notify_data['money'] ?? '';
        $type = $notify_data['type'] ?? '';
        $status = $notify_data['trade_status'] ?? '';
        
        if (empty($out_trade_no) || empty($money)) {
            throw new Exception('订单信息不完整');
        }
        
        // 验证订单状态
        if ($status == 'TRADE_SUCCESS' || $status == 'TRADE_FINISHED' || $is_test_mode) {
            // 获取城市和套餐信息（从URL参数）
            $city = isset($_GET['city']) ? $_GET['city'] : '全国';
            $plan = isset($_GET['plan']) ? $_GET['plan'] : '城市会员';
            
            // 构建订单信息
            $order_info = array(
                'out_trade_no' => $out_trade_no,
                'trade_no' => $trade_no,
                'type' => $type,
                'money' => $money,
                'status' => 'success',
                'trade_status' => $status,
                'pay_time' => date('Y-m-d H:i:s'),
                'city' => $city,
                'plan' => $plan,
                'test_mode' => $is_test_mode,
                'notify_data' => $notify_data
            );
            
            // 保存订单信息到文件
            file_put_contents($order_dir . $out_trade_no . '.txt', json_encode($order_info, JSON_UNESCAPED_UNICODE));
            
            // 记录成功日志
            $log_message = "订单处理成功\n订单号: {$out_trade_no}\n金额: {$money}\n支付方式: {$type}\n城市: {$city}\n套餐: {$plan}";
            if ($is_test_mode) {
                $log_message .= "\n测试模式: 是";
                file_put_contents('logs/test_mode_' . date('Ymd') . '.log', "测试模式异步通知：订单 " . $out_trade_no . " 支付成功，金额：" . $money . "\n", FILE_APPEND);
            } else {
                file_put_contents('logs/order_' . date('Ymd') . '.log', "订单 " . $out_trade_no . " 支付成功，金额：" . $money . "\n", FILE_APPEND);
            }
            log_notify($log_message);
            
            // 响应成功，避免重复通知
            echo 'success';
        } else {
            // 支付失败
            throw new Exception('订单状态异常: ' . $status);
        }
    } else {
        // 签名验证失败
        throw new Exception('签名验证失败');
    }
} catch (Exception $e) {
    // 记录错误日志
    $error_message = "订单处理失败: " . $e->getMessage();
    log_notify($error_message);
    file_put_contents('logs/error_' . date('Ymd') . '.log', $error_message . "\n" . json_encode($notify_data, JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND);
    
    // 返回失败，等待重新通知
    echo 'fail';
}
?>