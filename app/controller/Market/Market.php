<?php
	namespace app\controller\Market;

	use support\Request;
	use dackou\Json;
	use dackou\model\Market\MarketModel;
	use app\controller\Controller;

	class Market extends Controller{
		protected $table = 'Market';

		/**
		 * 拼团
		 * @param  Request $request [description]
		 * @return [type]           [description]
		 */
		public function teamwork(Request $request){
			$service = new MarketModel();
			$result = $service->getList($request,'teamwork');

			return Json::show($result);
		}

		/**
		 * 秒杀
		 * @param  Request $request [description]
		 * @return [type]           [description]
		 */
		public function seckill(Request $request){
			$service = new MarketModel();
			$result = $service->getList($request,'seckill');

			return Json::show($result);
		}

		/**
		 * 砍价
		 * @param  Request $request [description]
		 * @return [type]           [description]
		 */
		public function counter(Request $request){
			$service = new MarketModel();
			$result = $service->getList($request,'counter');

			return Json::show($result);
		}

		public function section(Request $request){
			$service = new MarketModel();
			$result = $service->getList($request,'section');

			return Json::show($result);
		}

		/**
		 * 众筹
		 * @param  Request $request [description]
		 * @return [type]           [description]
		 */
		public function crowdfunding(Request $request){
			$service = new MarketModel();
			$result = $service->getList($request,'crowdfunding');

			return Json::show($result);
		}

		/**
		 * 拍卖
		 * @param  Request $request [description]
		 * @return [type]           [description]
		 */
		public function auction(Request $request){
			$service = new MarketModel();
			$result = $service->getList($request,'auction');

			return Json::show($result);
		}

		/**
		 * 盲盒
		 * @param  Request $request [description]
		 * @return [type]           [description]
		 */
		public function blind(Request $request){
			$service = new MarketModel();
			$result = $service->getList($request,'blind');

			return Json::show($result);
		}
	}
?>