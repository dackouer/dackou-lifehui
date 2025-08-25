<?php
	namespace app\controller\Record;

	use support\Request;
	use dackou\Json;

	class Record extends \app\controller\Controller{
		protected $table = 'Record';

		private function getClassName(){
			$_class_name = '\\app\\model\\Record\\RecordModel';
			if(!\class_exists($_class_name)){
				return '\\dackou\\model\\Record\\RecordModel';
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

		/**
		 * 获取分类记录
		 * @param  Request $request [description]
		 * @param  integer $cate_id [description]
		 * @return [type]           [description]
		 */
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

		/**
		 * 获取用户记录
		 * @param  Request $request [description]
		 * @param  integer $user_id [description]
		 * @return [type]           [description]
		 */
		public function user(Request $request,$user_id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$user_id = $user_id ? $user_id : $request->input('user_id',0);
				$service = new $_class_name();
				$result =  $service->getList($request,'user',$user_id);

				return Json::show($result);
			}

			return Json::show(100000);
		}

		/**
		 * 获取积分记录
		 * @param  Request $request [description]
		 * @param  integer $user_id [description]
		 * @return [type]           [description]
		 */
		public function score(Request $request,$user_id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$user_id = $user_id ? $user_id : $request->input('user_id',0);
				$service = new $_class_name();
				$result =  $service->getList($request,'score',$user_id);

				return Json::show($result);
			}

			return Json::show(100000);
		}

		/**
		 * 获取金币记录
		 * @param  Request $request [description]
		 * @param  integer $user_id [description]
		 * @return [type]           [description]
		 */
		public function coin(Request $request,$user_id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$user_id = $user_id ? $user_id : $request->input('user_id',0);
				$service = new $_class_name();
				$result =  $service->getList($request,'coin',$user_id);

				return Json::show($result);
			}

			return Json::show(100000);
		}

		/**
		 * 获取签到记录
		 * @param  Request $request [description]
		 * @param  integer $user_id [description]
		 * @return [type]           [description]
		 */
		public function sign(Request $request,$user_id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$user_id = $user_id ? $user_id : $request->input('user_id',0);
				$service = new $_class_name();
				$result =  $service->getList($request,'sign',$user_id);

				return Json::show($result);
			}

			return Json::show(100000);
		}

		/**
		 * 获取余额记录
		 * @param  Request $request [description]
		 * @param  integer $user_id [description]
		 * @return [type]           [description]
		 */
		public function balance(Request $request,$user_id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$user_id = $user_id ? $user_id : $request->input('user_id',0);
				$service = new $_class_name();
				$result =  $service->getList($request,'balance',$user_id);

				return Json::show($result);
			}

			return Json::show(100000);
		}

		/**
		 * 获取订单记录
		 * @param  Request $request [description]
		 * @param  integer $user_id [description]
		 * @return [type]           [description]
		 */
		public function order(Request $request,$user_id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$user_id = $user_id ? $user_id : $request->input('user_id',0);
				$service = new $_class_name();
				$result =  $service->getList($request,'order',$user_id);

				return Json::show($result);
			}

			return Json::show(100000);
		}

		/**
		 * 获取短信记录
		 * @param  Request $request [description]
		 * @param  integer $user_id [description]
		 * @return [type]           [description]
		 */
		public function sms(Request $request,$user_id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$user_id = $user_id ? $user_id : $request->input('user_id',0);
				$service = new $_class_name();
				$result =  $service->getList($request,'sms',$user_id);

				return Json::show($result);
			}

			return Json::show(100000);
		}

		/**
		 * 获取邮件记录
		 * @param  Request $request [description]
		 * @param  integer $user_id [description]
		 * @return [type]           [description]
		 */
		public function email(Request $request,$user_id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$user_id = $user_id ? $user_id : $request->input('user_id',0);
				$service = new $_class_name();
				$result =  $service->getList($request,'email',$user_id);

				return Json::show($result);
			}

			return Json::show(100000);
		}

		/**
		 * 获取分享记录
		 * @param  Request $request [description]
		 * @param  integer $user_id [description]
		 * @return [type]           [description]
		 */
		public function share(Request $request,$user_id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$user_id = $user_id ? $user_id : $request->input('user_id',0);
				$service = new $_class_name();
				$result =  $service->getList($request,'share',$user_id);

				return Json::show($result);
			}

			return Json::show(100000);
		}

		/**
		 * 获取充值记录
		 * @param  Request $request [description]
		 * @param  integer $user_id [description]
		 * @return [type]           [description]
		 */
		public function charge(Request $request,$user_id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$user_id = $user_id ? $user_id : $request->input('user_id',0);
				$service = new $_class_name();
				$result =  $service->getList($request,'charge',$user_id);

				return Json::show($result);
			}

			return Json::show(100000);
		}

		/**
		 * 获取分佣记录
		 * @param  Request $request [description]
		 * @param  integer $user_id [description]
		 * @return [type]           [description]
		 */
		public function comment(Request $request,$user_id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$user_id = $user_id ? $user_id : $request->input('user_id',0);
				$service = new $_class_name();
				$result =  $service->getList($request,'comment',$user_id);

				return Json::show($result);
			}

			return Json::show(100000);
		}

		/**
		 * 获取提现记录
		 * @param  Request $request [description]
		 * @param  integer $user_id [description]
		 * @return [type]           [description]
		 */
		public function cash(Request $request,$user_id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$user_id = $user_id ? $user_id : $request->input('user_id',0);
				$service = new $_class_name();
				$result =  $service->getList($request,'cash',$user_id);

				return Json::show($result);
			}

			return Json::show(100000);
		}

		/**
		 * 获取足迹记录
		 * @param  Request $request [description]
		 * @param  integer $user_id [description]
		 * @return [type]           [description]
		 */
		public function track(Request $request,$user_id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$user_id = $user_id ? $user_id : $request->input('user_id',0);
				$service = new $_class_name();
				$result =  $service->getList($request,'track',$user_id);

				return Json::show($result);
			}

			return Json::show(100000);
		}

		/**
		 * 获取收藏记录
		 * @param  Request $request [description]
		 * @param  integer $user_id [description]
		 * @return [type]           [description]
		 */
		public function collect(Request $request,$user_id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$user_id = $user_id ? $user_id : $request->input('user_id',0);
				$service = new $_class_name();
				$result =  $service->getList($request,'collect',$user_id);

				return Json::show($result);
			}

			return Json::show(100000);
		}

		/**
		 * 获取优惠券记录
		 * @param  Request $request [description]
		 * @param  integer $user_id [description]
		 * @return [type]           [description]
		 */
		public function coupon(Request $request,$user_id = 0){
			$_class_name = $this->getClassName();
			if(\class_exists($_class_name)){
				$user_id = $user_id ? $user_id : $request->input('user_id',0);
				$service = new $_class_name();
				$result =  $service->getList($request,'coupon',$user_id);

				return Json::show($result);
			}

			return Json::show(100000);
		}
	}
?>