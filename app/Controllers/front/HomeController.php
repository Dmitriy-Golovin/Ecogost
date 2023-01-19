<?php

namespace App\Controllers\front;

use App\Forms\Auth\LoginForm;
use App\Libraries\Auth\AuthComponent;
use App\Models\CategoryModel;
use App\Models\ImageSliderModel;

class HomeController extends BaseFrontController
{
    public function index()
    {
		$imageSliderModel = new ImageSliderModel();
		$sliderImageList = $imageSliderModel->getImageByType(ImageSliderModel::TYPE_MAIN_PAGE);
		$categoryListData = CategoryModel::getCategoryListData();

		$data = [
			'title' => 'ЭкоСбор - Натуральные продукты, подаренные самой Природой',
			'sliderImageList' => $sliderImageList,
			'categoryListData' => $categoryListData,
		];
		
        return view('front/home/index', array_merge($data, $this->requestData));
    }

    public function login()
	{
		if (!is_null(AuthComponent::getUser($this->request))) {
			return redirect()->to('/');
		}

        $model = new LoginForm();
		$data = [
			'title' => 'Авторизация',
			'model' => $model,
		];

		if ($this->request->getMethod() === 'post') {
			$model->fill($this->request->getPost());
			
			if ($model->validate() && $model->login()) {
                $modelResult = $model->getResult();

				return AuthComponent::activate($modelResult['token']);
			}
		}

		return view('front/auth/login', array_merge($data, $this->requestData));
    }

	public function cs()
	{
		if ($this->request->getHeader('X-DATA-CS') == NULL) return redirect()->to('/');
		
		echo json_encode(['token' => csrf_hash()]);
	}

	public function logout() {
		$token = $this->request->getCookie('sta');
		
		if (is_null($token)) {
			return redirect()->to('/');
		}

		return AuthComponent::destroyToken($token);
	}
}
