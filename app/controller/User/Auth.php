<?php
	namespace app\controller\User;

	use support\Request;
	use dackou\Json;

	class Auth{
		public function index(Request $request){
			$_class_name = '\\app\\model\\User\\AuthModel';
			if(!class_exists($_class_name)){
				$_class_name = '\\dackou\\model\\User\\AuthModel';
			}
			$service = new $_class_name();
			$result = $service->checkAuth($request);

			return Json::show($result);
		}
	}
?>