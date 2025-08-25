<?php
	namespace app\controller\User;

	use support\Request;
	use dackou\Json;

	class User extends \app\controller\Controller{
		protected $table = 'User';

		public function clean(Request $request){
			$_class_name = \class_exists('\\app\\model\\User\\UserModel') ? '\\app\\model\\User\\UserModel' : '\\dackou\\model\\User\\UserModel';
			$service = new $_class_name();
			$result = $service->setClean($request);

			return Json::show($result ? $result : ['code'=>1,'msg'=>'操作失败']);
		}
	}
?>