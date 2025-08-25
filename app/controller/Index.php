<?php

namespace app\controller;

use support\Request;

class Index
{
    public function index(Request $request)
    {
        $service = new \dackou\Model();
        $pass = $service->makePassword('Admin.2025');
        var_dump('pass: '.$pass);
        
        $readme = $request->host();
        return $readme;
    }

    public function view(Request $request)
    {
        try{
            $hostname = "jxjnong.com";
            var_dump('hostname: '.$hostname);
            $records = \dns_get_record($hostname, DNS_A + DNS_AAAA + DNS_MX + DNS_NS + DNS_SOA + DNS_TXT + DNS_CNAME);
            var_dump($records);
            if ($records) {
                foreach ($records as $record) {
                    echo $record['type'] . ": ";
                    print_r($record);
                }
            } else {
                echo "No records found.";
            }
        }catch(\Exception $e){
            var_dump('error: '.$e->getMessage());
        }

        return view('index/view', ['name' => 'webman']);
    }

    public function json(Request $request)
    {
        return json(['code' => 0, 'msg' => 'ok']);
    }

    public function mqtt(Request $request){
        $topic = 'zzgt/order/data';
        $content = [[
            'event'         => 'charge',
            'client_id'     => 'TestUser001',
            'device_id'     => 'W100100001',
            'device_type'   => 1,
            'order_code'    => '202504011000000001',
            'amount'        => 20000,
            'create_time'   => time()
        ]];
        \app\process\Mqtt::publish($topic, $content);
    }

}
