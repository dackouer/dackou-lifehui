<?php
	namespace app\controller\Service;

	use support\Request;
	use dackou\Json;
	use dackou\service\Upload\UploadService;

	class Upload{
		public function index(Request $request){
			$service = new UploadService();
			$result = $service->upload($request);

			return Json::show($result);
		}

		public function local(Request $request){
			$service = new UploadService();
			$result = $service->upload($request,'local');

			return Json::show($result);
		}

		public function umo(Request $request){
			$service = new UploadService();
			$result = $service->upload($request,'umo');

			return Json::show($result);
		}
	}
?>