<?php
/**
 * 支付配置文件
 * 配置支付接口所需参数
 */

// 接口地址
define('EPAY_URL', 'https://2a.mazhifupay.com/');

// 商户ID
define('EPAY_PID', '131517535');

// 商户密钥
define('EPAY_KEY', '6K1yVk6M16BK72Ms2ZB8wEyM020bZxK2');

// 支付方式配置
// 微信支付通道ID
define('WECHAT_CHANNEL', 1749);
// 支付宝通道ID
define('ALIPAY_CHANNEL', 1750);

// 支付方式映射
$GLOBALS['pay_channels'] = [
    'wechat' => WECHAT_CHANNEL, // 微信支付通道
    'alipay' => ALIPAY_CHANNEL  // 支付宝通道
];

// 日志配置
// 是否开启日志记录
define('EPAY_LOG', true);
// 日志目录
if (!defined('EPAY_LOG_DIR')) {
    define('EPAY_LOG_DIR', dirname(__FILE__) . '/logs/');
}

// 支付方式名称映射
$pay_method_names = array(
    'wechat' => '微信支付',
    'alipay' => '支付宝',
    'qq' => 'QQ钱包'
);

// 自动创建必要的目录
function create_necessary_dirs() {
    // 创建日志目录
    if (!is_dir(EPAY_LOG_DIR)) {
        mkdir(EPAY_LOG_DIR, 0777, true);
    }
    
    // 创建订单目录
    $order_dir = dirname(__FILE__) . '/orders/';
    if (!is_dir($order_dir)) {
        mkdir($order_dir, 0777, true);
    }
}

// 自动创建目录
create_necessary_dirs();