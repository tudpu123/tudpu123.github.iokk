<?php
/**
 * 测试专用页面
 */

// 商户配置信息
$pid = '131517535'; // 商户ID
$key = '6K1yVk6M16BK72Ms2ZB8wEyM020bZxK2'; // 密钥

// 生成订单号
function generate_order_no() {
    return date('YmdHis') . substr(implode('', array_map('ord', str_split(substr(uniqid(), 7, 13), 1))), 0, 8);
}

// 城市列表 - 扩展为全国主要城市
$cities = [
    '全国', '北京', '天津', '石家庄', '太原', '呼和浩特',
    '上海', '南京', '杭州', '合肥', '福州', '南昌', '济南', '青岛', '厦门', '苏州', '无锡', '宁波',
    '广州', '深圳', '南宁', '海口', '三亚', '佛山', '东莞',
    '成都', '重庆', '贵阳', '昆明', '拉萨',
    '西安', '兰州', '西宁', '银川', '乌鲁木齐',
    '沈阳', '大连', '长春', '哈尔滨',
    '武汉', '长沙', '郑州', '温州', '泉州', '南通', '常州', '徐州', '烟台'
];

// 套餐金额 - 更新为新的会员套餐
$plans = [
    ['name' => '城市会员', 'amount' => '88.00'],
    ['name' => '区域会员', 'amount' => '168.00'],
    ['name' => '全国会员', 'amount' => '268.00']
];

// 支付方式
$pay_types = [
    ['value' => 'alipay', 'name' => '支付宝'],
    ['value' => 'wechat', 'name' => '微信支付']
];

// 处理测试请求
if (isset($_POST['test'])) {
    $order_id = generate_order_no();
    $city = $_POST['city'];
    $amount = $_POST['amount'];
    $pay_type = $_POST['pay_type'];
    $test_scenario = $_POST['test_scenario'];
    $plan = isset($_POST['plan']) ? $_POST['plan'] : '城市会员'; // 获取套餐名称参数
    
    // 创建测试订单信息
    $order_info = array(
        'out_trade_no' => $order_id,
        'trade_no' => 'TEST' . date('YmdHis'),
        'type' => $pay_type,
        'money' => $amount,
        'status' => $test_scenario == 'success' ? 'success' : 'failed',
        'pay_time' => date('Y-m-d H:i:s'),
        'test_mode' => true,
        'city' => $city,
        'plan' => $plan,
        'subject' => $plan . '-' . $city . '微信群聊-测试订单',
        'body' => '开通' . $plan . '，' . $city . '微信群聊会员资格测试订单',
        'test_scenario' => $test_scenario
    );
    
    // 保存订单信息到文件
    file_put_contents('orders/' . $order_id . '.txt', json_encode($order_info));
    
    // 记录测试日志
    file_put_contents('logs/test_mode_' . date('Ymd') . '.log', "测试场景[{$test_scenario}]：订单 " . $order_id . " " . ($test_scenario == 'success' ? '支付成功' : '支付失败') . "，金额：" . $amount . "\n", FILE_APPEND);
    
    // 根据测试场景跳转
    $trade_status = $test_scenario == 'success' ? 'TRADE_SUCCESS' : 'TRADE_FAILED';
    header("Location: return_url.php?pid=131517535&type={$pay_type}&out_trade_no={$order_id}&trade_no=TEST" . date('YmdHis') . "&money={$amount}&trade_status={$trade_status}&sign=test_sign&city={$city}");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>测试模式 - 微信城市群聊会员</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .test-container {
            background: #f0f2f5;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 40px;
        }
        .test-options {
            background: white;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .scenario-box {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        .scenario-item {
            flex: 1;
            padding: 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }
        .scenario-item.success {
            background: #f6ffed;
            border: 2px solid #52c41a;
        }
        .scenario-item.failed {
            background: #fff1f0;
            border: 2px solid #ff4d4f;
        }
        .scenario-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .scenario-item.selected {
            transform: scale(1.05);
            font-weight: bold;
        }
        .test-title {
            color: #1677ff;
            margin-bottom: 20px;
            font-size: 28px;
            text-align: center;
        }
        .test-note {
            background: #fff7e6;
            border: 1px solid #ffd591;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            color: #d46b08;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>微信城市群聊会员</h1>
            <p>测试模式 - 无需真实支付即可测试完整流程</p>
        </div>
        
        <div class="content">
            <div class="test-container">
                <h2 class="test-title">测试工具</h2>
                
                <div class="test-note">
                    <strong>注意：</strong>此页面仅用于测试，不会产生真实交易。测试数据将保存在系统中，可用于调试和演示。
                </div>
                
                <form action="test.php" method="post">
                    <input type="hidden" name="test_scenario" id="test_scenario" value="success">
                    
                    <div class="test-options">
                        <h3>选择测试场景</h3>
                        <div class="scenario-box">
                            <div class="scenario-item success selected" onclick="selectScenario('success')">
                                <h4>支付成功</h4>
                                <p>模拟用户支付成功的场景</p>
                            </div>
                            <div class="scenario-item failed" onclick="selectScenario('failed')">
                                <h4>支付失败</h4>
                                <p>模拟用户支付失败的场景</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="test-options">
                        <div class="form-group">
                            <label for="city">选择城市</label>
                            <select name="city" id="city" required>
                                <?php foreach ($cities as $city) : ?>
                                <option value="<?php echo $city; ?>"><?php echo $city; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="amount">选择套餐</label>
                            <select name="amount" id="amount" required>
                                <?php foreach ($plans as $plan) : ?>
                                <option value="<?php echo $plan['amount']; ?>"><?php echo $plan['name']; ?> (¥<?php echo $plan['amount']; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="pay_type">支付方式</label>
                            <select name="pay_type" id="pay_type" required>
                                <?php foreach ($pay_types as $pay) : ?>
                                <option value="<?php echo $pay['value']; ?>"><?php echo $pay['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group" style="text-align: center;">
                        <input type="submit" name="test" value="执行测试" class="btn btn-primary" style="padding: 15px 60px; font-size: 18px;">
                    </div>
                </form>
            </div>
            
            <div style="text-align: center;">
                <a href="index.php" class="btn btn-secondary">返回首页</a>
            </div>
        </div>
        
        <div class="footer">
            <p>&copy; 2024 微信城市群聊会员系统. All rights reserved.</p>
        </div>
    </div>
    
    <script>
        // 选择测试场景
        function selectScenario(scenario) {
            // 更新隐藏字段
            document.getElementById('test_scenario').value = scenario;
            
            // 更新样式
            const scenarioItems = document.querySelectorAll('.scenario-item');
            scenarioItems.forEach(item => {
                item.classList.remove('selected');
            });
            
            if (scenario === 'success') {
                document.querySelector('.scenario-item.success').classList.add('selected');
            } else {
                document.querySelector('.scenario-item.failed').classList.add('selected');
            }
        }
        
        // 页面加载时初始化
        window.onload = function() {
            selectScenario('success');
        };
    </script>
</body>
</html>