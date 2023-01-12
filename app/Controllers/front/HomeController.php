<?php

namespace App\Controllers\front;

use App\Forms\Auth\LoginForm;
use App\Libraries\Auth\AuthComponent;

class HomeController extends BaseFrontController
{
    public function index()
    {
        return view('front/welcome_message');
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

		return view('front/auth/login', $data);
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
