<?php
	namespace app\controller\Service;

	use support\Request;
	use dackou\Json;
	use dackou\service\Captcha\CaptchaService;

	class Captcha{
		public function index(Request $request){
			$service = new CaptchaService();
			$img = $service->createCaptcha($request);

			$type = trim($request->input('type','base64'));
			if($type === 'base64'){
				$base64Img = "data:image/png;base64,".base64_encode($img);
				return Json::show(['code' => 0,'msg' => 'success','data' => $base64Img]);
			}
			return response($img,200,['Content-Type' => 'image/jpeg']);
		}
	}
?>