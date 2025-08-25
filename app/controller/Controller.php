<?php
	namespace app\controller;

	use support\Request;
	use dackou\Json;

	class Controller{
		protected $table = '';
    	private $_class_name;

    	// 构造函数
    	public function __construct(){
    		$map = [
    			['model'=>'App','controller'=>['About','Service','Cases','Contact']],
    			['model'=>'City','controller'=>['Citys']],
    			['model'=>'Association','controller'=>['Association','ArtCate','Cert']],
    		];

    		if($this->table){
    			foreach($map as $item){
    				if(in_array($this->table,$item['controller'])){
    					$this->_class_name = "\\app\\model\\{$item['model']}\\{$this->table}Model";
    					break;
    				}
    			}
    			if(!$this->_class_name){
		    		$table = preg_replace('/((?<=[a-z])(?=[A-Z]))/', '_', $this->table);
		    		if(strpos($table,'_')){
		    			$this->_class_name = '\\app\\model\\'.ucfirst(explode('_',$table)[0]).'\\'.ucfirst($this->table).'Model';
		    		}else{
		    			$this->_class_name = '\\app\\model\\'.ucfirst($this->table).'\\'.ucfirst($this->table).'Model';
		    		}

		    		if($this->_class_name && !class_exists($this->_class_name)){
		    			if(strpos($table,'_')){
		    				$this->_class_name = '\\dackou\\model\\'.ucfirst(explode('_',$table)[0]).'\\'.ucfirst($this->table).'Model';
		    			}else{
		    				$this->_class_name = '\\dackou\\model\\'.ucfirst($this->table).'\\'.ucfirst($this->table).'Model';
		    			}
		    		}
		    	}
	    	}
	    	// var_dump('table: '.$this->table.' _class_name: '.$this->_class_name);
    	}

    	/**
    	 * [index description]
    	 * @param  Request $request [description]
    	 * @param  integer $id      [description]
    	 * @return [type]           [description]
    	 */
		public function index(Request $request,$id = 0){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $id ? $service->getList($request,$id) : $service->getList($request);

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		/**
		 * [show description]
		 * @param  Request $request [description]
		 * @return [type]           [description]
		 */
		public function show(Request $request){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->getList($request,'show');

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function all(Request $request){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->getList($request,'all');

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function page(Request $request){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->getList($request,'page');

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function user(Request $request,$user_id = 0){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->getList($request,'user',$user_id);

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function cate(Request $request,$cate_id = 0){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->getList($request,'cate',$cate_id);

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function tree(Request $request){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->getList($request,'tree');

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function child(Request $request){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->getList($request,'child');

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function top(Request $request,$num = 1){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->getList($request,'top',$num);

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function level(Request $request,$level = 1){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->getList($request,'level',$level);

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function parent(Request $request,$pid = 0){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->getList($request,'parent',$pid);

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function action(Request $request,$id = 0){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->getList($request,'action',$id);

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function key(Request $request,$key = ''){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->getList($request,'key',$key);

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function code(Request $request){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->getCodeData($request);

    			return Json::show(['code'=>0,'data'=>$result]);
    		}

			return Json::show(100000);
		}

		public function add(Request $request){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->add($request);

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function mod(Request $request,$id = 0){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->mod($request,$id);

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function save(Request $request,$id = 0){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $id ? $service->mod($request,$id) : $service->add($request);

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function initial(Request $request){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->setInitialize($request);

    			if(is_array($result) && isset($result['code'])){
    				return Json::show($result);
    			}
    			return $result ? Json::show(['code'=>0,'msg'=>'success','data'=>$result]) : Json::show(['code'=>1,'msg'=>'初始化失败']);
    		}

			return Json::show(100000);
		}

		public function check(Request $request,$id = 0){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->setChecked($request,$id);

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function del(Request $request,$id = 0){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->del($request,$id);

    			return Json::show($result);
    		}

			return Json::show(100000);
		}

		public function clear(Request $request){
			if(class_exists($this->_class_name)){
    			$service = new $this->_class_name();
    			$result = $service->clear($request);
    			// var_dump('result: '.$result);
    			if(is_string($result)){
    				return Json::show(['code'=>1,'msg'=>$result]);
    			}elseif($result === true){
    				return Json::show(['code'=>0,'msg'=>'数据清空成功']);
    			}elseif($result === false){
    				return Json::show(['code'=>1,'msg'=>'数据清空失败']);
    			}else{
	    			return Json::show($result);
	    		}
    		}

			return Json::show(100000);
		}
	}
?>