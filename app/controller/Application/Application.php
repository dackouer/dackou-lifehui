<?php
	namespace app\controller\Application;

	use support\Request;
	use dackou\Json;
	use dackou\model\Application\ApplicationModel;

	class Application{
		public function index(Request $request){
			$service = new ApplicationModel();
			$result = $service->getList($request);

			return Json::show($result);
		}

		public function home(Request $request){
			$service = new ApplicationModel();
			$result = $service->getList($request,'home');

			return Json::show($result);
		}

		public function board(Request $request){
			$service = new ApplicationModel();
			$result = $service->getList($request,'board');

			return Json::show($result);
		}

		public function mini(Request $request){
			$service = new ApplicationModel();
			$result = $service->getList($request,'mini');

			return Json::show($result);
		}

		public function app(Request $request){
			$service = new ApplicationModel();
			$result = $service->getList($request,'app');

			return Json::show($result);
		}
	}
?>