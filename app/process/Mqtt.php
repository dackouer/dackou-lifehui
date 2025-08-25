<?php
	namespace app\process;

	use Webman\Bootstrap;
	use Workerman\Mqtt\Client;

	class Mqtt implements Bootstrap{
		private static $host = '';
		private static $port = '';
		private static $user = '';
		private static $pass = '';
		private static $topic = [];
		private static $config = [];
		protected static $mqtt = null;
		protected static $connected = false;

		private static function setConfig(){
			if(!self::$config){
				$config = config('mqtt');
				if($config){
					self::$config = $config;
					if(isset($config['mqtt_host']) && $config['mqtt_host']){
						self::$host = $config['mqtt_host'];
					}
					if(isset($config['mqtt_port']) && $config['mqtt_port']){
						self::$port = $config['mqtt_port'];
					}
					if(isset($config['mqtt_user']) && $config['mqtt_user']){
						self::$user = $config['mqtt_user'];
					}
					if(isset($config['mqtt_pass']) && $config['mqtt_pass']){
						self::$pass = $config['mqtt_pass'];
					}
					if(isset($config['mqtt_topic']) && $config['mqtt_topic']){
						self::$topic = $config['mqtt_topic'];
					}
				}
			}
		}

		public static function start($worker)
	    {
	    	self::setConfig();
	    	$host = 'mqtt://'.self::$host.':'.self::$port;
	    	$option = [
	    		'username'	=> self::$user,
	    		'password'	=> self::$pass,
	    		'debug'		=> true,
	    		'ssl'		=> false
	    	];
	        $mqtt = new \Workerman\Mqtt\Client($host,$option);
	        $mqtt->connect();
	        $mqtt->onConnect = function ($mqtt) {
	            self::$connected = true;

	            if(self::$topic){
	            	foreach(self::$topic as $topic){
		            	$mqtt->subscribe($topic);
		            }
	            }

	            if (!empty($mqtt->waitQueue)) {
	                foreach ($mqtt->waitQueue as $item) {
	                    $mqtt->publish($item[0], $item[1]);
	                }
	                $mqtt->waitQueue = [];
	            }
	        };
	        $mqtt->onMessage = function($topic,$content){
	        	var_dump('topic: '.$topic);
	        	var_dump('content: ',$content);
	        	if(is_string($content) && json_decode($content)){
	        		$content = json_decode($content,true);
	        	}

	        	switch($topic){
	        		case 'zzgt/measure':
	        			var_dump('收到量测数据:');
	        			var_dump(json_encode($content));
	        			break;
	        		case 'zzgt/order/result':
	        			var_dump('收到事件回调结果:');
	        			var_dump(json_encode($content));
	        			return self::setResult($content);
	        			break;
	        		default:
	        			var_dump('收到无效的消息类型');
	        	}
	        };

	        static::$mqtt = $mqtt;
	    }

	    /**
	     * 推送消息
	     * @param  [type] $t [description]
	     * @param  [type] $m [description]
	     * @return [type]    [description]
	     */
	    public static function publish($t, $m)
	    {
	        if(is_array($m)){
	        	$m = json_encode($m);
	        }

	        if(static::$connected === false){
	            static::$mqtt->waitQueue[] = [$t, $m];
	            return;
	        }
	        static::$mqtt->publish($t, $m);
	    }

	    /**
	     * 处理回调
	     * @param [type] $content [description]
	     */
	    private static function setResult($content){
	    	try{
	    		$data = json_encode($content,true);
	    		if(!$data || !is_array($data) || !isset($data['code']) || !isset($data['event'])){
	    			return self::showResult(100001,'Invalid data format');
	    		}
	    		switch(strtolower($data['event'])){
	    			case 'charge':
	    				// charge
	    				return self::showResult();
	    				break;
	    			default:
	    				return self::showResult(100002,'Invalid Event Type');

	    		}
	    	}catch(\Exception $e){
	    		return self::showResult(100002,$e->getMessage());
	    	}
	    }

	    private static function showResult($code = 0,$msg = 'success'){
	    	$result = \json_encode(['code' => $code,'msg' => $msg]);

	    	return $result;
	    }
	}
?>