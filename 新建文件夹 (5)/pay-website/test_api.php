<?php
/**
 * API测试脚本
 * 用于测试支付API和订单查询API的功能
 */

// 设置页面标题和样式
header('Content-Type: text/html; charset=utf-8');
echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="UTF-8"><title>支付API测试</title><style>body{font-family:Arial,sans-serif;margin:0;padding:20px;}h1,h2{color:#333;}.result{margin:20px 0;padding:15px;background:#f5f5f5;border-radius:5px;}.success{color:#28a745;}.error{color:#dc3545;}pre{background:#eee;padding:10px;border-radius:3px;overflow-x:auto;}button{padding:8px 15px;background:#007bff;color:white;border:none;border-radius:4px;cursor:pointer;}</style></head><body>';
echo '<h1>支付API测试工具</h1>';

// 测试函数
function test_api($url, $params = [], $method = 'GET') {
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    if ($method == 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json'
        ]);
    }
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    
    curl_close($ch);
    
    return [
        'status' => $http_code,
        'response' => $response,
        'error' => $error
    ];
}

// 如果没有提交表单，则显示测试表单
if (!isset($_POST['action'])) {
    echo '<div class="test-forms">';
    
    // 支付请求测试表单
    echo '<h2>1. 测试支付请求API</h2>';
    echo '<form method="post">';
    echo '<input type="hidden" name="action" value="pay">';
    echo '<table border="0" cellpadding="5" cellspacing="0">';
    echo '<tr><td>城市:</td><td><input type="text" name="city" value="北京" required></td></tr>';
    echo '<tr><td>套餐类型:</td><td><select name="plan"><option value="city">城市会员</option><option value="region">区域会员</option><option value="national">全国会员</option></select></td></tr>';
    echo '<tr><td>金额:</td><td><input type="number" name="amount" value="0.01" min="0.01" step="0.01" required></td></tr>';
    echo '<tr><td>支付方式:</td><td><select name="type"><option value="wechat">微信</option><option value="alipay">支付宝</option></select></td></tr>';
    echo '<tr><td colspan="2"><button type="submit">测试支付请求</button></td></tr>';
    echo '</table>';
    echo '</form>';
    
    // 订单查询测试表单
    echo '<h2>2. 测试订单查询API</h2>';
    echo '<form method="post">';
    echo '<input type="hidden" name="action" value="query">';
    echo '<table border="0" cellpadding="5" cellspacing="0">';
    echo '<tr><td>订单号:</td><td><input type="text" name="order_no" required></td></tr>';
    echo '<tr><td colspan="2"><button type="submit">查询订单状态</button></td></tr>';
    echo '</table>';
    echo '</form>';
    
    echo '</div>';
    
} else {
    // 处理表单提交
    if ($_POST['action'] == 'pay') {
        // 测试支付请求
        echo '<h2>支付请求测试结果</h2>';
        
        $params = [
            'city' => $_POST['city'],
            'plan' => $_POST['plan'],
            'amount' => $_POST['amount'],
            'type' => $_POST['type']
        ];
        
        $url = 'http://localhost/pay-website/api-pay.php';
        $result = test_api($url, $params, 'POST');
        
        echo '<div class="result">';
        echo '<h3>请求参数:</h3>';
        echo '<pre>' . json_encode($params, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . '</pre>';
        echo '<h3>HTTP状态码: ' . $result['status'] . '</h3>';
        
        if ($result['error']) {
            echo '<p class="error">请求错误: ' . $result['error'] . '</p>';
        } else {
            // 尝试解析JSON响应
            $response_data = json_decode($result['response'], true);
            if ($response_data) {
                echo '<h3>响应内容:</h3>';
                echo '<pre>' . json_encode($response_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . '</pre>';
                
                // 如果成功，显示订单号供查询测试
                if (isset($response_data['code']) && $response_data['code'] == 200) {
                    echo '<div class="success">';
                    echo '<p>支付请求成功! 订单号: <strong>' . $response_data['data']['order_no'] . '</strong></p>';
                    echo '<form method="post">';
                    echo '<input type="hidden" name="action" value="query">';
                    echo '<input type="hidden" name="order_no" value="' . $response_data['data']['order_no'] . '">';
                    echo '<button type="submit">查询此订单状态</button>';
                    echo '</form>';
                    echo '</div>';
                }
            } else {
                echo '<h3>原始响应:</h3>';
                echo '<pre>' . $result['response'] . '</pre>';
            }
        }
        
        echo '</div>';
        
    } else if ($_POST['action'] == 'query') {
        // 测试订单查询
        echo '<h2>订单查询测试结果</h2>';
        
        $order_no = $_POST['order_no'];
        $url = 'http://localhost/pay-website/api-query.php?order_no=' . urlencode($order_no);
        $result = test_api($url);
        
        echo '<div class="result">';
        echo '<h3>查询订单: ' . $order_no . '</h3>';
        echo '<h3>HTTP状态码: ' . $result['status'] . '</h3>';
        
        if ($result['error']) {
            echo '<p class="error">请求错误: ' . $result['error'] . '</p>';
        } else {
            // 尝试解析JSON响应
            $response_data = json_decode($result['response'], true);
            if ($response_data) {
                echo '<h3>响应内容:</h3>';
                echo '<pre>' . json_encode($response_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . '</pre>';
            } else {
                echo '<h3>原始响应:</h3>';
                echo '<pre>' . $result['response'] . '</pre>';
            }
        }
        
        echo '</div>';
    }
    
    // 返回测试页面按钮
    echo '<div style="margin-top:20px;">';
    echo '<button onclick="window.location.href=\'test_api.php\'">返回测试页面</button>';
    echo '</div>';
}

echo '</body></html>';