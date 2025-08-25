<?php

use Yansongda\Pay\Pay;

return [
    'alipay' => [
        'default' => [
            // 必填-支付宝分配的 app_id
            'app_id' => getenv('ALIPAY_APP_ID'), // 正式
            // 必填-应用私钥 字符串或路径
            'app_secret_cert' => getenv('ALIPAY_APP_SECRET_CERT'),
            // 必填-应用公钥证书 路径
            'app_public_cert_path' => getenv('ALIPAY_APP_PUBLIC_CERT_PATH'),
            // 必填-支付宝公钥证书 路径
            'alipay_public_cert_path' => getenv('ALIPAY_PUBLIC_CERT_PATH'),
            // 必填-支付宝根证书 路径
            'alipay_root_cert_path' => getenv('ALIPAY_ROOT_CERT_PATH'),
            // 选填-服务商模式下的服务商 id，当 mode 为 Pay::MODE_SERVICE 时使用该参数
            'service_provider_id' => getenv('ALIPAY_SERVICE_PROVIDER_ID'),
            // 选填-默认为正常模式。可选为： MODE_NORMAL, MODE_SANDBOX, MODE_SERVICE
            'mode' => class_exists(Pay::class) ? Pay::MODE_NORMAL : 0, // 正式
        ],
    ],
    'wechat' => [
        'default' => [
            'mch_id' => getenv('WECHAT_MCHID'),
            // 选填-v2商户私钥
            'mch_secret_key_v2' => getenv('WECHAT_MCH_SECRET_KEY_V2'),
            // 必填-v3 商户秘钥
            // 即 API v3 密钥(32字节，形如md5值)，可在 账户中心->API安全 中设置
            'mch_secret_key' => getenv('WECHAT_MCH_SECRET_KEY_V3'),
            // 必填-商户私钥 字符串或路径
            // 即 API证书 PRIVATE KEY，可在 账户中心->API安全->申请API证书 里获得
            // 文件名形如：apiclient_key.pem
            'mch_secret_cert' => config_path(getenv('WECHAT_MCH_SECRET_CERT')),
            // 必填-商户公钥证书路径
            // 即 API证书 CERTIFICATE，可在 账户中心->API安全->申请API证书 里获得
            // 文件名形如：apiclient_cert.pem
            'mch_public_cert_path' => config_path(getenv('WECHAT_MCH_PUBLIC_CERT_PATH')),
            // 必填-微信回调url
            // 不能有参数，如?号，空格等，否则会无法正确回调
            'notify_url' => getenv('WECHAT_NOTIFY_URL'),
            // 选填-公众号 的 app_id
            // 可在 mp.weixin.qq.com 设置与开发->基本配置->开发者ID(AppID) 查看
            'mp_app_id' => getenv('WECHAT_MP_APP_ID'),
            // 选填-公众号 的 app_secret
            'mp_app_secret' => getenv('WECHAT_MP_APP_SECRET'),
            // 选填-公众号 的 token
            'mp_token' => getenv('WECHAT_MP_TOKEN'),
            // 选填-小程序 的 app_id
            'mini_app_id' => getenv('WECHAT_MINI_APP_ID'),
            // 选填-小程序 的 app_secret
            'mini_app_secret' => getenv('WECHAT_MINI_APP_SECRET'),
            // 选填-app 的 app_id
            'app_id' => getenv('WECHAT_APP_ID'),
            // 选填-服务商模式下，子公众号 的 app_id
            'sub_mp_app_id' => '',
            // 选填-服务商模式下，子 app 的 app_id
            'sub_app_id' => '',
            // 选填-服务商模式下，子小程序 的 app_id
            'sub_mini_app_id' => '',
            // 选填-服务商模式下，子商户id
            'sub_mch_id' => '',
            // 选填-微信平台公钥证书路径, optional，强烈建议 php-fpm 模式下配置此参数
            'wechat_public_cert_path' => [
                
            ],
            // 选填-默认为正常模式。可选为： MODE_NORMAL, MODE_SERVICE
            'mode' => \Yansongda\Pay\Pay::MODE_NORMAL,
        ]
    ],
    'logger' => [
        'enable' => false,
        'file' => runtime_path() . '/logs/payment.log',
        'level' => 'debug', // 建议生产环境等级调整为 info，开发环境为 debug
        'type' => 'single', // optional, 可选 daily.
        'max_file' => 30, // optional, 当 type 为 daily 时有效，默认 30 天
    ],
    'http' => [ // optional
        'timeout' => 5.0,
        'connect_timeout' => 5.0,
        // 更多配置项请参考 [Guzzle](https://guzzle-cn.readthedocs.io/zh_CN/latest/request-options.html)
    ],
    '_force' => true, // 必须
];