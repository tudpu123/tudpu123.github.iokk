# 微信城市群聊会员支付接口

## 概述

本文档介绍了微信城市群聊会员支付系统的API接口使用方法，包括支付请求和订单查询功能。

## API接口列表

### 1. 支付请求接口

**端点**：`/api-pay.php`

**方法**：`POST`

**描述**：发起支付请求，生成支付链接或表单。

#### 请求参数

| 参数名 | 类型 | 必填 | 描述 |
|--------|------|------|------|
| city | string | 是 | 城市名称 |
| plan | string | 否 | 套餐类型: city/region/national，默认city |
| amount | number | 是 | 支付金额，必须大于0 |
| type | string | 是 | 支付方式: wechat/alipay |
| order_no | string | 否 | 自定义订单号，留空自动生成 |

#### 响应格式

```json
{
  "code": 200,
  "message": "支付请求成功",
  "data": {
    "order_no": "2023052012345678",
    "city": "北京",
    "plan": "city",
    "amount": 9.9,
    "type": "wechat",
    "pay_url": "http://...",
    "html": "base64编码的HTML内容"
  }
}
```

### 2. 订单查询接口

**端点**：`/api-query.php`

**方法**：`GET` 或 `POST`

**描述**：查询订单支付状态。

#### 请求参数

| 参数名 | 类型 | 必填 | 描述 |
|--------|------|------|------|
| order_no | string | 是 | 订单号 |

#### 响应格式

```json
{
  "code": 200,
  "message": "支付成功",
  "data": {
    "order_no": "2023052012345678",
    "status": "success",
    "trade_status": "TRADE_SUCCESS",
    "amount": 9.9,
    "order_info": {...},
    "payment_info": {...}
  }
}
```

## 状态码说明

| 状态码 | 描述 |
|--------|------|
| 200 | 请求成功 |
| 400 | 参数错误或订单查询失败 |
| 500 | 服务器内部错误 |

## 配置说明

### 1. 配置文件

主要配置文件：`epay.config.php`

关键配置项：

- **EPAY_PID**: 商户ID，默认为`131517535`
- **EPAY_KEY**: 商户密钥，默认为`6K1yVk6M16BK72Ms2ZB8wEyM020bZxK2`
- **EPAY_URL**: 支付接口地址，默认为`https://2a.mazhifupay.com/`
- **WECHAT_CHANNEL**: 微信支付通道ID，值为`1749`
- **ALIPAY_CHANNEL**: 支付宝通道ID，值为`1750`

### 2. 目录结构

```
pay-website/
├── api-pay.php          # 支付请求接口
├── api-query.php        # 订单查询接口
├── api-test.html        # API测试页面
├── epay.config.php      # 主配置文件
├── epayapi.php          # 支付API类
├── notify_url.php       # 异步通知处理
├── return_url.php       # 同步返回处理
├── logs/                # 日志目录
└── orders/              # 订单存储目录
```

## 使用示例

### 1. 发起支付请求（JavaScript）

```javascript
// 使用Axios发起请求
axios.post('/api-pay.php', {
    city: '北京',
    plan: 'city',
    amount: 9.9,
    type: 'wechat'
}).then(response => {
    if (response.data.code === 200) {
        // 可以直接跳转到支付URL
        window.location.href = response.data.data.pay_url;
        
        // 或者使用返回的HTML内容
        // document.body.innerHTML = atob(response.data.data.html);
    } else {
        console.error('支付请求失败:', response.data.message);
    }
}).catch(error => {
    console.error('请求错误:', error);
});
```

### 2. 查询订单状态（PHP）

```php
// 发起订单查询请求
$order_no = '2023052012345678';
$url = 'http://您的域名/pay-website/api-query.php?order_no=' . urlencode($order_no);

// 使用curl发起请求
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($curl);
curl_close($curl);

// 解析响应
$result = json_decode($response, true);

if ($result['code'] === 200) {
    // 订单状态
    $status = $result['data']['status'];
    echo "订单状态: $status\n";
} else {
    echo "查询失败: " . $result['message'] . "\n";
}
```

## 测试工具

系统提供了Web测试界面，您可以通过访问 `api-test.html` 页面来测试API接口功能。

## 注意事项

1. 确保服务器环境支持PHP 5.6+
2. 确保curl扩展已启用
3. logs和orders目录需要写入权限
4. 在生产环境中，建议关闭调试日志
5. 支付回调地址必须是外网可访问的地址
6. 请妥善保管商户密钥，不要泄露

## 故障排除

1. **请求失败**：检查网络连接和服务是否正常运行
2. **签名错误**：确认商户ID和密钥配置是否正确
3. **支付通道问题**：确认支付通道ID是否正确配置
4. **目录权限错误**：检查logs和orders目录权限设置

## 技术支持

如有任何问题，请联系技术支持。