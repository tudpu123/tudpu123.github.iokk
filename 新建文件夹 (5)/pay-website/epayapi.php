<?php
/**
 * 支付API交互类
 */

class epayapi {
    // API配置参数
    private $pid;
    private $key;
    private $url;
    
    /**
     * 构造函数
     * @param string $pid 商户ID
     * @param string $key 商户密钥
     * @param string $url API接口地址
     */
    public function __construct($pid, $key, $url) {
        $this->pid = $pid;
        $this->key = $key;
        $this->url = $url;
    }
    
    /**
     * 发起支付请求
     * @param float $amount 支付金额
     * @param string $out_trade_no 商户订单号
     * @param string $subject 订单标题
     * @param string $body 商品描述
     * @param string $notify_url 异步通知地址
     * @param string $return_url 同步跳转地址
     * @param string $type 支付类型
     * @return string 支付HTML页面
     */
    public function submit($amount, $out_trade_no, $subject, $body, $notify_url, $return_url, $type = 'wechat') {
        try {
            // 准备请求参数
            $params = array(
                'pid' => $this->pid,
                'type' => $type,
                'out_trade_no' => $out_trade_no,
                'notify_url' => $notify_url,
                'return_url' => $return_url,
                'name' => $subject,
                'money' => $amount,
                'sitename' => $subject
            );
            
            // 生成签名
            $params['sign'] = $this->createSign($params);
            $params['sign_type'] = 'MD5';
            
            // 记录日志
            $this->log('发起支付请求', $params);
            
            // 生成支付表单
            return $this->buildForm($params, $this->url);
        } catch (Exception $e) {
            $this->log('支付请求失败', ['error' => $e->getMessage()]);
            throw $e;
        }
    }
    
    /**
     * 创建签名
     * @param array $params 请求参数
     * @return string 签名结果
     */
    private function createSign($params) {
        ksort($params);
        $string = '';
        foreach ($params as $key => $value) {
            if ($key != 'sign' && $value != '') {
                $string .= $key . '=' . $value . '&';
            }
        }
        $string .= 'key=' . $this->key;
        return md5($string);
    }
    
    /**
     * 验证签名
     * @param array $params 响应参数
     * @return bool 验证结果
     */
    public function verifySign($params) {
        $sign = $params['sign'] ?? '';
        unset($params['sign']);
        unset($params['sign_type']);
        
        $params['key'] = $this->key;
        ksort($params);
        
        $string = '';
        foreach ($params as $key => $value) {
            $string .= $key . '=' . $value . '&';
        }
        $string = substr($string, 0, -1);
        
        $verify_sign = md5($string);
        return $sign == $verify_sign;
    }
    
    /**
     * 构建表单
     * @param array $params 请求参数
     * @param string $action 表单提交地址
     * @return string HTML表单
     */
    private function buildForm($params, $action) {
        $html = '<!DOCTYPE html>
        <html lang="zh-CN">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>正在跳转到支付页面...</title>
            <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
            <style>
                body {
                    background-color: #f9fafb;
                }
                .loader {
                    border: 3px solid #f3f3f3;
                    border-top: 3px solid #165DFF;
                    border-radius: 50%;
                    width: 30px;
                    height: 30px;
                    animation: spin 1s linear infinite;
                    margin: 0 auto 20px;
                }
                @keyframes spin {
                    0% { transform: rotate(0deg); }
                    100% { transform: rotate(360deg); }
                }
                .payment-container {
                    max-width: 400px;
                    margin: 100px auto;
                    background: white;
                    border-radius: 12px;
                    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
                    padding: 40px;
                    text-align: center;
                }
            </style>
        </head>
        <body>
            <div class="payment-container">
                <div class="loader"></div>
                <h2 class="text-xl font-semibold text-gray-800 mb-4">正在跳转到支付页面</h2>
                <p class="text-gray-600 mb-6">请稍候，系统正在为您跳转至安全支付环境...</p>
                <div class="text-sm text-gray-500">
                    <i class="fas fa-shield-alt text-green-500 mr-2"></i>
                    支付过程受到加密保护
                </div>
            </div>
            
            <form id="pay_form" action="' . $action . '" method="post">';
        
        foreach ($params as $key => $value) {
            $html .= '            <input type="hidden" name="' . $key . '" value="' . $value . '">' . "\n";
        }
        
        $html .= '            </form>
            
            <script>
                // 自动提交表单
                document.getElementById("pay_form").submit();
                
                // 添加跳转倒计时提示
                let countdown = 5;
                const timer = setInterval(() => {
                    countdown--;
                    if (countdown <= 0) {
                        clearInterval(timer);
                    }
                }, 1000);
            </script>
        </body>
        </html>';
        
        return $html;
    }
    
    /**
     * 发送HTTP请求
     * @param string $url 请求地址
     * @param array $params 请求参数
     * @return string 响应结果
     */
    private function httpRequest($url, $params = []) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        
        if (!empty($params)) {
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
        }
        
        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            throw new Exception('HTTP请求失败: ' . curl_error($ch));
        }
        curl_close($ch);
        
        return $result;
    }
    
    /**
     * 订单查询
     * @param $out_trade_no 商户订单号
     * @return 查询结果数组
     */
    function orderquery($out_trade_no) {
        // 构建查询参数
        $parameter = [
            'pid' => $this->pid,
            'out_trade_no' => $out_trade_no,
            'sign_type' => 'MD5'
        ];
        
        // 生成签名
        $parameter['sign'] = $this->createSign($parameter);
        
        // 记录日志
        $this->log('订单查询请求', ['out_trade_no' => $out_trade_no, 'params' => $parameter]);
        
        // 构建查询URL
        $query_url = rtrim($this->url, '/') . '/api.php?act=orderquery';
        
        // 发送查询请求
        $result = $this->httpRequest($query_url, $parameter);
        
        // 解析查询结果
        $data = [];
        parse_str($result, $data);
        
        // 验证签名
        if (isset($data['sign'])) {
            $is_valid = $this->verifySign($data);
            if (!$is_valid) {
                $data['returncode'] = '99';
                $data['message'] = '签名验证失败';
            }
        }
        
        // 记录查询结果
        $this->log('订单查询结果', ['out_trade_no' => $out_trade_no, 'data' => $data]);
        
        return $data;
    }
    
    /**
     * 记录日志
     * @param string $title 日志标题
     * @param array $data 日志数据
     */
    private function log($title, $data = []) {
        if (defined('EPAY_LOG') && EPAY_LOG) {
            $log_file = EPAY_LOG_DIR . date('Ymd') . '.log';
            $log_content = date('Y-m-d H:i:s') . ' - ' . $title . "\n";
            $log_content .= json_encode($data, JSON_UNESCAPED_UNICODE) . "\n\n";
            
            file_put_contents($log_file, $log_content, FILE_APPEND);
        }
    }
}