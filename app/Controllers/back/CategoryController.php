<?php

namespace App\Controllers\back;

class CategoryController extends BaseBackController
{
    public function index()
    {
        $data = [
			'title' => 'Категории',
		];

        return view('back/category/index', array_merge($data, $this->requestData));
    }
}
