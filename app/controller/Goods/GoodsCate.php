<?php
	namespace app\controller\Goods;

	use support\Request;
	use dackou\Json;
	use dackou\model\Goods\GoodsCateModel;
	use app\controller\Controller;

	class GoodsCate extends Controller{
		protected $table = 'GoodsCate';

		public function every(Request $request){
			$service = new GoodsCateModel();
			$result = $service->getList($request,'every');

			return Json::show($result);
		}
	}
?>