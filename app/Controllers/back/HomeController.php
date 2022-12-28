<?php

namespace App\Controllers\back;

use App\Models\CategoryModel;
use App\Models\UserModel;

class HomeController extends BaseBackController
{
    public function index()
    {
        $userModel = new UserModel();
        $categoryModel = new CategoryModel();

        $data = [
			'title' => 'Административная панель',
            'userCount' => $userModel->withDeleted()->countAllResults(),
            'categoryCount' => $categoryModel->countAllResults(),
		];

        return view('back/home/index', array_merge($data, $this->requestData));
    }
}
