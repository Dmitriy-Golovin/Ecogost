<?php

namespace App\Controllers\front;


class ContactController extends BaseFrontController
{
    public function index()
    {
		$data = [
			'title' => 'Контакты',
		];
		
        return view('front/contact/index', array_merge($data, $this->requestData));
    }
}