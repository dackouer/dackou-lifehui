<?php
	namespace app\controller\Service;

	use support\Request;
	use dackou\Json;
	use dackou\Query as QueryService;
	
	class Query{
		public function index(Request $request){
			$service = new QueryService();
			$result = $service->setQuery($request);

			return Json::show($result);
		}
	}
?>