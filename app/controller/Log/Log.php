<?php
	namespace app\controller\Log;

	use support\Request;
	use dackou\Json;

	class Log extends \app\controller\Controller{
		protected $table = 'Log';

		private function getClassName(){
			$_class_name = '\\app\\model\\Log\\LogModel';
			if(!\class_exists($_class_name)){
				return '\\dackou\\model\\Log\\LogModel';
			}
			return $_class_name;
		}

		public function index(Request $request,$id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$id = $id ? $id : $request->input('id',0);
				$service = new $_class_name();
				$result = $id ? $service->getList($request,$id) : $service->getList($request);

				return Json::show($result);
			}

			return Json::show(100000);
		}

		public function cate(Request $request,$cate_id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$cate_id = $cate_id ? $cate_id : $request->input('cate_id',0);
				$service = new $_class_name();
				$result =  $service->getList($request,'cate',$cate_id);

				return Json::show($result);
			}

			return Json::show(100000);
		}

		public function reg(Request $request){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$service = new $_class_name();
				$result =  $service->getList($request,'reg');

				return Json::show($result);
			}

			return Json::show(100000);
		}

		public function login(Request $request){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$service = new $_class_name();
				$result =  $service->getList($request,'login');

				return Json::show($result);
			}

			return Json::show(100000);
		}
	}
?>