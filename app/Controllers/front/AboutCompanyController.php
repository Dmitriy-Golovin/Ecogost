<?php

namespace App\Controllers\front;

class AboutCompanyController extends BaseFrontController
{
    public function index()
    {
		$data = [
			'title' => 'О компании',
		];
		
        return view('front/about_company/index', array_merge($data, $this->requestData));
    }
}