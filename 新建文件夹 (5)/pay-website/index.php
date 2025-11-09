<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="全国各市级微信群聊会员系统，加入任意城市专属群聊，拓展本地人脉，获取最新资讯">
    <meta name="keywords" content="微信群,城市群聊,会员系统,本地人脉,城市资讯">
    <title>全国各市级微信群聊会员系统</title>
    <link rel="stylesheet" href="new-style.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4F46E5',
                        secondary: '#7C3AED',
                        accent: '#F59E0B',
                        success: '#10B981',
                        warning: '#F59E0B',
                        danger: '#EF4444',
                        dark: '#1E293B',
                        light: '#F8FAFC'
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
            .content-auto {
                content-visibility: auto;
            }
            .text-shadow {
                text-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }
            .card-hover {
                transition: all 0.3s ease;
                box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            }
            .card-hover:hover {
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
                transform: translateY(-0.25rem);
            }
            .btn-primary {
                background-color: #4F46E5;
                color: #ffffff;
                font-weight: 500;
                padding-top: 0.75rem;
                padding-bottom: 0.75rem;
                padding-left: 1.5rem;
                padding-right: 1.5rem;
                border-radius: 0.5rem;
                transition: all 0.3s ease;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            }
            .btn-primary:hover {
                background-color: rgba(79, 70, 229, 0.9);
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            }
            .btn-primary:focus {
                outline: none;
                box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.5);
            }
            .btn-secondary {
                @apply bg-secondary hover:bg-secondary/90 text-white font-medium py-3 px-6 rounded-lg transition-all duration-300 shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-secondary/50;
            }
            .btn-accent {
                @apply bg-accent hover:bg-accent/90 text-white font-medium py-3 px-6 rounded-lg transition-all duration-300 shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-accent/50;
            }
            .input-primary {
                @apply border border-gray-300 rounded-lg py-2 px-4 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-transparent transition-all duration-300;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-purple-50 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-6xl">
        <header class="text-center mb-12">
            <h1 class="text-[clamp(2rem,5vw,3.5rem)] font-bold text-dark mb-4 text-shadow">
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-primary to-secondary">全国各市级微信群聊会员系统</span>
            </h1>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                加入任意城市的专属微信群聊，拓展本地人脉，获取最新资讯，参与城市活动
            </p>
        </header>
        
        <main class="bg-white rounded-2xl shadow-xl p-6 md:p-10 mb-8">
            <!-- 测试模式入口 -->
            <div class="bg-amber-50 border-2 border-amber-200 p-6 rounded-xl mb-10 text-center transition-all duration-300 hover:shadow-md">
                <strong class="text-amber-600 text-xl inline-flex items-center gap-2">
                    <i class="fa fa-wrench"></i> 测试模式
                </strong>
                <p class="text-amber-600 my-3">正在进行系统测试？点击下方按钮进入测试环境，无需真实支付即可体验完整流程！</p>
                <a href="test.php" class="btn-accent inline-flex items-center gap-2">
                    <i class="fa fa-play-circle"></i> 进入测试模式
                </a>
            </div>
            
            <section class="mb-12">
                <h2 class="text-2xl font-bold text-dark mb-3 flex items-center gap-2">
                    <i class="fa fa-map-marker text-primary"></i> 选择城市
                </h2>
                <p class="text-gray-600 mb-6">请选择您想要加入的城市群聊：</p>
                
                <!-- 城市搜索框 -->
                <div class="mb-6 relative">
                    <input type="text" id="citySearch" placeholder="搜索城市名称..." 
                           class="input-primary w-full pl-10 focus:ring-primary focus:border-primary" 
                           autocomplete="off">
                    <i class="fa fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
                
                <!-- 省份选择器 -->
                <div class="flex flex-wrap gap-3 mb-6">
                    <div class="province-item bg-primary text-white py-2 px-4 rounded-full cursor-pointer transition-all duration-300 active" data-province="all">全部</div>
                    <div class="province-item bg-gray-200 hover:bg-primary/10 py-2 px-4 rounded-full cursor-pointer transition-all duration-300" data-province="华东">华东</div>
                    <div class="province-item bg-gray-200 hover:bg-primary/10 py-2 px-4 rounded-full cursor-pointer transition-all duration-300" data-province="华北">华北</div>
                    <div class="province-item bg-gray-200 hover:bg-primary/10 py-2 px-4 rounded-full cursor-pointer transition-all duration-300" data-province="华南">华南</div>
                    <div class="province-item bg-gray-200 hover:bg-primary/10 py-2 px-4 rounded-full cursor-pointer transition-all duration-300" data-province="西南">西南</div>
                    <div class="province-item bg-gray-200 hover:bg-primary/10 py-2 px-4 rounded-full cursor-pointer transition-all duration-300" data-province="西北">西北</div>
                    <div class="province-item bg-gray-200 hover:bg-primary/10 py-2 px-4 rounded-full cursor-pointer transition-all duration-300" data-province="东北">东北</div>
                    <div class="province-item bg-gray-200 hover:bg-primary/10 py-2 px-4 rounded-full cursor-pointer transition-all duration-300" data-province="华中">华中</div>
                </div>
                
                <!-- 城市选择器 -->
                <div class="city-selector grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 max-h-96 overflow-y-auto p-3 bg-gray-50 rounded-xl" id="citySelector">
                <!-- 全国群 -->
                <div class="city-item bg-primary text-white py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:shadow-md selected" data-city="全国" data-province="all">全国群</div>
                
                <!-- 华北地区 -->
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="北京" data-province="华北">北京群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="天津" data-province="华北">天津群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="石家庄" data-province="华北">石家庄群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="太原" data-province="华北">太原群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="呼和浩特" data-province="华北">呼和浩特群</div>
                
                <!-- 华东地区 -->
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="上海" data-province="华东">上海群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="南京" data-province="华东">南京群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="杭州" data-province="华东">杭州群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="合肥" data-province="华东">合肥群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="福州" data-province="华东">福州群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="南昌" data-province="华东">南昌群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="济南" data-province="华东">济南群</div>
                
                <!-- 华南地区 -->
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="广州" data-province="华南">广州群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="深圳" data-province="华南">深圳群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="南宁" data-province="华南">南宁群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="海口" data-province="华南">海口群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="三亚" data-province="华南">三亚群</div>
                
                <!-- 西南地区 -->
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="成都" data-province="西南">成都群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="重庆" data-province="西南">重庆群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="贵阳" data-province="西南">贵阳群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="昆明" data-province="西南">昆明群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="拉萨" data-province="西南">拉萨群</div>
                
                <!-- 西北地区 -->
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="西安" data-province="西北">西安群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="兰州" data-province="西北">兰州群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="西宁" data-province="西北">西宁群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="银川" data-province="西北">银川群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="乌鲁木齐" data-province="西北">乌鲁木齐群</div>
                
                <!-- 东北地区 -->
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="沈阳" data-province="东北">沈阳群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="大连" data-province="东北">大连群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="长春" data-province="东北">长春群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="哈尔滨" data-province="东北">哈尔滨群</div>
                
                <!-- 华中地区 -->
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="武汉" data-province="华中">武汉群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="长沙" data-province="华中">长沙群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="郑州" data-province="华中">郑州群</div>
                
                <!-- 其他重要城市 -->
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="青岛" data-province="华东">青岛群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="厦门" data-province="华东">厦门群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="苏州" data-province="华东">苏州群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="无锡" data-province="华东">无锡群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="宁波" data-province="华东">宁波群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="佛山" data-province="华南">佛山群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="东莞" data-province="华南">东莞群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="温州" data-province="华东">温州群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="泉州" data-province="华东">泉州群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="南通" data-province="华东">南通群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="常州" data-province="华东">常州群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="徐州" data-province="华东">徐州群</div>
                <div class="city-item bg-white border border-gray-200 py-3 px-4 rounded-lg text-center cursor-pointer transition-all duration-300 hover:border-primary hover:shadow-md hover:bg-primary/5" data-city="烟台" data-province="华东">烟台群</div>
            </div>
        </section>
            
            <section class="mt-16">
                <h2 class="text-2xl font-bold text-dark mb-3 flex items-center gap-2">
                    <i class="fa fa-ticket text-primary"></i> 选择套餐
                </h2>
                <p class="text-gray-600 mb-8">请选择适合您的会员套餐：</p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- 城市会员 -->
                    <div class="product-card bg-white border border-gray-200 rounded-xl overflow-hidden shadow-md transition-all duration-300 hover:shadow-xl hover:-translate-y-2 card-hover">
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-dark mb-3">城市会员</h3>
                            <div class="price text-3xl font-bold text-primary mb-4">
                                ¥88 <span class="text-gray-500 text-base font-normal">/月</span>
                            </div>
                            <ul class="features space-y-3 mb-6">
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>加入1个指定城市群聊</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>获取该城市本地资讯推送</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>参与该城市群内活动</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>本地资源共享</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>基础客服支持</span>
                                </li>
                            </ul>
                            <a href="javascript:void(0);" class="btn-primary w-full text-center block" data-amount="88.00">立即开通</a>
                        </div>
                    </div>
                    
                    <!-- 区域会员 -->
                    <div class="product-card bg-white border-2 border-primary rounded-xl overflow-hidden shadow-lg transition-all duration-300 hover:shadow-xl hover:-translate-y-2 card-hover relative">
                        <div class="absolute top-0 right-0 bg-primary text-white px-4 py-1 text-sm font-medium rounded-bl-lg">
                            热门选择
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-dark mb-3">区域会员</h3>
                            <div class="price text-3xl font-bold text-primary mb-4">
                                ¥168 <span class="text-gray-500 text-base font-normal">/月</span>
                            </div>
                            <ul class="features space-y-3 mb-6">
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>加入1个区域内所有城市群聊</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>获取区域内所有城市资讯</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>参与区域内所有活动</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>区域资源优先获取</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>优先客服响应</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>线下活动优先参与</span>
                                </li>
                            </ul>
                            <a href="javascript:void(0);" class="btn-primary w-full text-center block" data-amount="168.00">立即开通</a>
                        </div>
                    </div>
                    
                    <!-- 全国会员 -->
                    <div class="product-card bg-gradient-to-br from-purple-50 to-indigo-50 border border-indigo-200 rounded-xl overflow-hidden shadow-md transition-all duration-300 hover:shadow-xl hover:-translate-y-2 card-hover">
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-dark mb-3">全国会员</h3>
                            <div class="price text-3xl font-bold text-secondary mb-4">
                                ¥268 <span class="text-gray-500 text-base font-normal">/月</span>
                            </div>
                            <ul class="features space-y-3 mb-6">
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>加入全国所有城市群聊</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>获取全国城市资讯汇总</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>参与全国范围活动</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>全国资源独家访问</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>24小时专属顾问</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>全国商务对接</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>定制化服务</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check text-success mt-1"></i>
                                    <span>会员专属活动邀请</span>
                                </li>
                            </ul>
                            <a href="javascript:void(0);" class="btn-secondary w-full text-center block" data-amount="268.00">立即开通</a>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        
        <div class="footer">
            <p>&copy; 2024 微信城市群聊会员系统. All rights reserved.</p>
        </div>
    </div>
    
    <script>
        // 城市选择功能
        const cityItems = document.querySelectorAll('.city-item');
        const provinceItems = document.querySelectorAll('.province-item');
        const citySearch = document.getElementById('citySearch');
        let selectedCity = '全国';
        
        // 创建隐藏的输入字段用于存储选中的城市
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.id = 'selected-city';
        hiddenInput.value = selectedCity;
        document.body.appendChild(hiddenInput);
        
        // 城市选择事件
        cityItems.forEach(item => {
            item.addEventListener('click', function() {
                // 移除所有选中状态
                cityItems.forEach(el => {
                    el.classList.remove('bg-primary', 'text-white');
                    if (el.getAttribute('data-city') !== '全国') {
                        el.classList.add('bg-white', 'border', 'border-gray-200', 'hover:border-primary', 'hover:shadow-md', 'hover:bg-primary/5');
                    }
                });
                
                // 添加当前选中状态
                this.classList.remove('bg-white', 'border', 'border-gray-200', 'hover:border-primary', 'hover:shadow-md', 'hover:bg-primary/5');
                this.classList.add('bg-primary', 'text-white');
                
                // 保存选中的城市
                selectedCity = this.getAttribute('data-city');
                document.getElementById('selected-city').value = selectedCity;
                console.log('选中城市:', selectedCity);
            });
        });
        
        // 默认选中全国
        const defaultCity = document.querySelector('.city-item[data-city="全国"]');
        if (defaultCity) {
            defaultCity.classList.add('bg-primary', 'text-white');
        }
        
        // 省份筛选功能
        provinceItems.forEach(province => {
            province.addEventListener('click', function() {
                const provinceName = this.getAttribute('data-province');
                
                // 更新省份选中状态
                provinceItems.forEach(p => p.classList.remove('active'));
                this.classList.add('active');
                
                // 筛选城市
                cityItems.forEach(city => {
                    if (provinceName === 'all' || city.getAttribute('data-province') === provinceName) {
                        city.style.display = 'block';
                    } else {
                        city.style.display = 'none';
                    }
                });
            });
        });
        
        // 城市搜索功能
        citySearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            // 重置省份筛选为全部
            provinceItems.forEach(p => p.classList.remove('active'));
            const allProvince = document.querySelector('.province-item[data-province="all"]');
            if (allProvince) {
                allProvince.classList.add('active');
            }
            
            cityItems.forEach(city => {
                const cityName = city.getAttribute('data-city').toLowerCase();
                if (cityName.includes(searchTerm)) {
                    city.style.display = 'block';
                } else {
                    city.style.display = 'none';
                }
            });
        });
        
        // 套餐选择功能
        document.querySelectorAll('.btn-primary, .btn-secondary').forEach(btn => {
            btn.addEventListener('click', function() {
                const city = document.getElementById('selected-city').value;
                const amount = this.getAttribute('data-amount');
                
                if (!city) {
                    alert('请先选择城市');
                    return;
                }
                
                // 确定套餐类型
                let plan = 'city'; // 默认城市会员
                if (amount === '168.00') {
                    plan = 'region';
                } else if (amount === '268.00') {
                    plan = 'national';
                }
                
                // 跳转到支付页面
                window.location.href = `pay.php?city=${encodeURIComponent(city)}&amount=${amount}&plan=${plan}`;
            });
        });
    </script>
</body>
</html>