<?php
/**
 * 支付API接口
 * 提供RESTful接口用于发起支付请求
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
 * 生成订单号
 */
function generate_order_no() {
    return date('YmdHis') . substr(implode('', array_map('ord', str_split(substr(uniqid(), 7, 13), 1))), 0, 8);
}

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

// 处理API请求
try {
    // 获取请求方式
    $method = $_SERVER['REQUEST_METHOD'];
    
    if ($method == 'POST') {
        // 从POST获取数据
        $post_data = json_decode(file_get_contents('php://input'), true);
        
        // 如果没有JSON数据，尝试从form-data获取
        if (!isset($post_data)) {
            $post_data = $_POST;
        }
        
        // 验证必填参数
        $required_fields = ['city', 'amount', 'type'];
        foreach ($required_fields as $field) {
            if (!isset($post_data[$field]) || empty($post_data[$field])) {
                echo json_response(400, "缺少必要参数: $field");
                exit;
            }
        }
        
        // 获取参数
        $city = $post_data['city'];
        $plan = isset($post_data['plan']) ? $post_data['plan'] : 'city';
        $amount = floatval($post_data['amount']);
        $type = $post_data['type'];
        $order_no = isset($post_data['order_no']) ? $post_data['order_no'] : generate_order_no();
        
        // 验证支付方式
        if (!in_array($type, ['wechat', 'alipay'])) {
            echo json_response(400, '不支持的支付方式，请使用 wechat 或 alipay');
            exit;
        }
        
        // 验证金额
        if ($amount <= 0) {
            echo json_response(400, '支付金额必须大于0');
            exit;
        }
        
        // 根据支付方式选择通道ID
        $channel = $type === 'alipay' ? ALIPAY_CHANNEL : WECHAT_CHANNEL;
        
        // 订单标题和描述
        $plan_names = [
            'city' => '城市会员',
            'region' => '区域会员',
            'national' => '全国会员'
        ];
        $plan_display = isset($plan_names[$plan]) ? $plan_names[$plan] : '城市会员';
        
        $subject = "城市群聊会员 - {$city}";
        $body = "城市群聊会员 - {$city} - {$plan_display} (30天)";
        
        // 构建通知地址
        $scheme = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $notify_url = "{$scheme}://{$host}/pay-website/notify_url.php";
        $return_url = "{$scheme}://{$host}/pay-website/success.html?city=" . urlencode($city) . "&plan=" . urlencode($plan) . "&amount=" . urlencode($amount) . "&order_no=" . urlencode($order_no);
        
        // 初始化支付API
        $epay = new epayapi(EPAY_PID, EPAY_KEY, EPAY_URL);
        
        // 发起支付
        $html = $epay->submit(
            $amount,       // 支付金额
            $order_no,     // 商户订单号
            $subject,      // 订单名称
            $body,         // 商品描述
            $notify_url,   // 异步通知地址
            $return_url,   // 同步跳转地址
            $type          // 支付类型
        );
        
        // 保存订单信息
        $order_info = [
            'out_trade_no' => $order_no,
            'city' => $city,
            'plan' => $plan,
            'amount' => $amount,
            'type' => $type,
            'status' => 'pending',
            'create_time' => date('Y-m-d H:i:s')
        ];
        
        // 创建订单目录
        $order_dir = dirname(__FILE__) . '/orders/';
        if (!is_dir($order_dir)) {
            mkdir($order_dir, 0777, true);
        }
        
        // 保存订单
        file_put_contents($order_dir . $order_no . '.txt', json_encode($order_info, JSON_UNESCAPED_UNICODE));
        
        // 返回成功响应
        echo json_response(200, '支付请求成功', [
            'order_no' => $order_no,
            'city' => $city,
            'plan' => $plan,
            'amount' => $amount,
            'type' => $type,
            'pay_url' => $return_url,
            'html' => base64_encode($html) // 返回HTML内容的base64编码
        ]);
        
    } else {
        // GET请求 - 返回API说明
        echo json_response(200, '支付API接口', [
            'api_name' => '微信城市群聊会员支付接口',
            'version' => '1.0',
            'method' => 'POST',
            'endpoint' => '/api-pay.php',
            'params' => [
                'city' => 'string (必填) - 城市名称',
                'plan' => 'string (可选) - 套餐类型: city/region/national',
                'amount' => 'number (必填) - 支付金额',
                'type' => 'string (必填) - 支付方式: wechat/alipay',
                'order_no' => 'string (可选) - 自定义订单号'
            ],
            'response' => [
                'code' => '200成功，400参数错误，500服务器错误',
                'message' => '响应消息',
                'data' => '支付相关数据'
            ]
        ]);
    }
    
} catch (Exception $e) {
    // 错误处理
    echo json_response(500, '服务器错误: ' . $e->getMessage());
    
    // 记录错误日志
    $error_log = dirname(__FILE__) . '/logs/api_error_' . date('Ymd') . '.log';
    $error_content = date('Y-m-d H:i:s') . " - " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n\n";
    file_put_contents($error_log, $error_content, FILE_APPEND);
}