<?php
/**
 * 支付页面
 */

// 生成订单号
function generate_order_no() {
    return date('YmdHis') . substr(implode('', array_map('chr', str_split(substr(uniqid(), 7, 13), 1))), 0, 8);
}

// 检查是否有订单ID传入，如果没有则生成新的
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : generate_order_no();

// 获取城市信息
$city = isset($_POST['city']) ? $_POST['city'] : (isset($_GET['city']) ? $_GET['city'] : '全国');

// 获取金额信息
$amount = isset($_POST['amount']) ? $_POST['amount'] : (isset($_GET['amount']) ? $_GET['amount'] : '88.00');

// 获取套餐名称
$plan = isset($_POST['plan']) ? $_POST['plan'] : (isset($_GET['plan']) ? $_GET['plan'] : '城市会员');

// 处理支付请求
if (isset($_POST['submit'])) {
    $pay_type = $_POST['pay_type'];
    $test_mode = isset($_POST['test_mode']) && $_POST['test_mode'] == '1';
    $subject = "{$plan}-{$city}微信群聊 - " . date('Y-m-d');
    $body = "开通{$plan}，加入{$city}微信群聊，获取本地最新资讯和资源";
    
    if ($test_mode) {
        // 测试模式：模拟支付成功
        // 创建测试订单文件
        $order_info = array(
            'out_trade_no' => $order_id,
            'trade_no' => 'TEST' . date('YmdHis'),
            'type' => $pay_type,
            'money' => $amount,
            'status' => 'success',
            'pay_time' => date('Y-m-d H:i:s'),
            'test_mode' => true
        );
        
        // 保存订单信息到文件
        file_put_contents('orders/' . $order_id . '.txt', json_encode($order_info));
        
        // 记录测试日志
        file_put_contents('logs/test_mode_' . date('Ymd') . '.log', "测试模式订单 " . $order_id . " 模拟支付成功，金额：" . $amount . "\n", FILE_APPEND);
        
        // 跳转到success.html页面，模拟支付成功
        header("Location: success.html?city=" . urlencode($city) . "&plan=" . urlencode($plan) . "&amount=" . urlencode($amount) . "&order_no=" . urlencode($order_id) . "&status=success");
        exit;
    } else {
        // 正式模式：调用真实支付API
        // 加载支付API配置和类
        require_once 'epay.config.php';
        require_once 'lib/epayapi.php';
        
        try {
            // 支付异步通知地址
            $notify_url = "{$_SERVER['REQUEST_SCHEME']}://{$_SERVER['HTTP_HOST']}/notify_url.php";
            
            // 支付成功跳转地址
            $return_url = "{$_SERVER['REQUEST_SCHEME']}://{$_SERVER['HTTP_HOST']}/success.html?city=" . urlencode($city) . "&plan=" . urlencode($plan) . "&amount=" . urlencode($amount) . "&order_no=" . urlencode($order_id);
            
            // 初始化支付API
            $epay = new epayapi(EPAY_PID, EPAY_KEY, EPAY_URL);
            
            // 获取对应的支付通道ID
            $channel_id = $GLOBALS['pay_channels'][$pay_type] ?? ($pay_type === 'wechat' ? WECHAT_CHANNEL : ALIPAY_CHANNEL);
            
            // 发起支付 - 使用通道ID替代支付类型字符串
            $html = $epay->submit(
                $amount,       // 支付金额
                $order_id,     // 商户订单号
                $subject,      // 订单名称
                $body,         // 商品描述
                $notify_url,   // 异步通知地址
                $return_url,   // 同步跳转地址
                $channel_id    // 支付通道ID
            );
            
            // 输出支付页面
            echo $html;
            exit;
        } catch (Exception $e) {
            // 错误处理
            echo '<!DOCTYPE html>
            <html lang="zh-CN">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>支付错误 - 微信群聊会员</title>
                <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
                <style>
                    .error-container {
                        max-width: 500px;
                        margin: 50px auto;
                        text-align: center;
                    }
                </style>
            </head>
            <body class="bg-gray-100">
                <div class="error-container bg-white p-8 rounded-lg shadow-lg">
                    <div class="text-red-500 text-6xl mb-4">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">支付处理中遇到问题</h2>
                    <p class="text-gray-600 mb-6">错误信息: ' . $e->getMessage() . '</p>
                    <a href="index.php" class="inline-block bg-blue-500 text-white py-2 px-6 rounded-md hover:bg-blue-600 transition-colors">
                        返回首页
                    </a>
                </div>
            </body>
            </html>';
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="微信城市群聊会员支付页面，选择支付方式完成订单">
    <meta name="keywords" content="微信,群聊,会员,支付,城市群">
    <title>确认支付 - 微信城市群聊会员</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="new-style.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#165DFF',
                        secondary: '#6B7280',
                        success: '#10B981',
                        warning: '#F59E0B',
                        danger: '#EF4444',
                        info: '#3B82F6',
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer utilities {
            .content-auto { content-visibility: auto; }
            .text-shadow { text-shadow: 0 2px 4px rgba(0,0,0,0.1); }
            .card-hover { transition: all 0.3s ease; }
            .card-hover:hover { transform: translateY(-4px); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); }
            .btn-primary { @apply bg-primary text-white font-medium py-3 px-6 rounded-lg shadow-md hover:bg-primary/90 transition-all transform hover:-translate-y-0.5 active:translate-y-0 focus:outline-none focus:ring-2 focus:ring-primary/50; }
            .btn-secondary {
                background-color: white;
                color: #374151;
                border: 1px solid #d1d5db;
                font-weight: 500;
                padding: 0.625rem 1.25rem;
                border-radius: 0.5rem;
                box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
                transition: all 0.15s ease-in-out;
                transform: translateY(0);
                outline: none;
            }
            .btn-secondary:hover {
                background-color: #f9fafb;
                transform: translateY(-0.125rem);
            }
            .btn-secondary:active {
                transform: translateY(0);
            }
            .btn-secondary:focus {
                outline: none;
                box-shadow: 0 0 0 2px rgba(229, 231, 235, 0.5);
            }
            .form-input { @apply w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/50 focus:border-primary transition-colors duration-200; }
            .form-label { @apply block text-sm font-medium text-gray-700 mb-1.5; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen font-sans">
    <div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
        <!-- 页面头部 -->
        <header class="text-center mb-10">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center">
                    <i class="fas fa-comments text-2xl text-primary"></i>
                </div>
            </div>
            <h1 class="text-[clamp(1.5rem,3vw,2.5rem)] font-bold text-gray-800 mb-2">微信城市群聊会员</h1>
            <p class="text-gray-600 max-w-xl mx-auto">加入我们的会员，获取本地最新资讯、人脉资源和商业合作机会</p>
        </header>
        
        <!-- 主要内容 -->
        <main class="bg-white rounded-2xl shadow-lg overflow-hidden max-w-2xl mx-auto">
            <!-- 订单信息卡片 -->
            <section class="border-b border-gray-100 bg-primary/5">
                <div class="p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-file-invoice-dollar text-primary mr-2"></i>
                        订单信息确认
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <div class="text-sm text-gray-500 mb-1">订单编号</div>
                            <div class="font-medium text-gray-800 truncate" id="order-number"><?php echo $order_id; ?></div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <div class="text-sm text-gray-500 mb-1">选择城市</div>
                            <div class="font-medium text-gray-800" id="selected-city"><?php echo $city; ?></div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <div class="text-sm text-gray-500 mb-1">会员套餐</div>
                            <div class="font-medium text-gray-800" id="selected-plan"><?php echo $plan; ?></div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <div class="text-sm text-gray-500 mb-1">支付金额</div>
                            <div class="font-semibold text-primary text-lg" id="payment-amount">¥<?php echo $amount; ?></div>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- 支付表单 -->
            <section class="p-6">
                <form action="pay.php" method="post" id="payment-form" class="space-y-5">
                    <input type="hidden" name="city" value="<?php echo $city; ?>">
                    <input type="hidden" name="amount" value="<?php echo $amount; ?>">
                    <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                    <input type="hidden" name="plan" value="<?php echo $plan; ?>">
                    
                    <!-- 支付方式选择 -->
                    <div>
                        <label class="form-label">选择支付方式</label>
                        <div class="grid grid-cols-2 gap-4 mt-2">
                            <label class="relative bg-white border-2 border-gray-200 rounded-lg p-4 cursor-pointer transition-all hover:border-primary/30 card-hover flex items-center justify-center">
                                <input type="radio" name="pay_type" value="wechat" class="sr-only" checked>
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 radio-checked"></div>
                                <div class="flex flex-col items-center z-10">
                                    <div class="w-12 h-12 bg-green-50 rounded-full flex items-center justify-center mb-2">
                                        <i class="fab fa-weixin text-green-500 text-2xl"></i>
                                    </div>
                                    <span class="font-medium text-gray-700">微信支付</span>
                                </div>
                            </label>
                            <label class="relative bg-white border-2 border-gray-200 rounded-lg p-4 cursor-pointer transition-all hover:border-primary/30 card-hover flex items-center justify-center">
                                <input type="radio" name="pay_type" value="alipay" class="sr-only">
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 radio-checked"></div>
                                <div class="flex flex-col items-center z-10">
                                    <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center mb-2">
                                        <i class="fab fa-alipay text-blue-500 text-2xl"></i>
                                    </div>
                                    <span class="font-medium text-gray-700">支付宝</span>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <!-- 测试模式选项 -->
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="test_mode" value="1" class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary/50">
                            <span class="ml-2 font-medium text-danger">测试模式</span>
                            <span class="ml-2 text-sm text-gray-500">- 勾选后将模拟支付成功，不产生真实交易</span>
                        </label>
                    </div>
                    
                    <!-- 安全提示 -->
                    <div class="text-sm text-gray-500 bg-blue-50 p-3 rounded-lg border border-blue-100">
                        <i class="fas fa-shield-alt text-blue-500 mr-2"></i>
                        支付信息加密传输，请放心使用。支付完成后将自动为您开通会员服务。
                    </div>
                    
                    <!-- 提交按钮 -->
                    <div>
                        <button type="submit" name="submit" class="btn-primary w-full" id="submit-button">
                            <span class="flex items-center justify-center">
                                <i class="fas fa-lock mr-2"></i>
                                确认支付 ¥<?php echo $amount; ?>
                            </span>
                        </button>
                    </div>
                </form>
            </section>
        </main>
        
        <!-- 返回按钮 -->
        <div class="text-center mt-6">
            <a href="index.php" class="btn-secondary inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>
                返回首页
            </a>
        </div>
        
        <!-- 页脚 -->
        <footer class="text-center mt-10 text-sm text-gray-500">
            <p>&copy; 2024 微信城市群聊会员系统. 保留所有权利.</p>
        </footer>
    </div>
    
    <!-- JavaScript -->
    <script>
        // 支付方式选择交互
        document.querySelectorAll('input[name="pay_type"]').forEach(radio => {
            radio.addEventListener('change', function() {
                // 移除所有选中样式
                document.querySelectorAll('label:has(input[name="pay_type"])').forEach(label => {
                    label.classList.remove('border-primary');
                    label.classList.add('border-gray-200');
                });
                
                // 为当前选中的添加样式
                if (this.checked) {
                    this.closest('label').classList.remove('border-gray-200');
                    this.closest('label').classList.add('border-primary');
                }
            });
        });
        
        // 默认选中第一个
        document.querySelector('input[name="pay_type"]:checked').closest('label').classList.add('border-primary');
        
        // 表单提交处理
        document.getElementById('payment-form').addEventListener('submit', function(e) {
            const submitButton = document.getElementById('submit-button');
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>处理中...';
        });
    </script>
</body>
</html>