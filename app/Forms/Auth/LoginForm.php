<?php

namespace App\Forms\Auth;

use App\Forms\BaseForm;
use App\Models\UserModel;

class LoginForm extends BaseForm
{
    public $email;
	public $password;
	public $user_id;

	protected $validationRules = [
		'email' => 'valid_email|required',
		'password' => 'string|required|min_length[6]|max_length[24]',
	];

    protected $cleanValidationRules = false;

    private $_token;

    public function login()
    {
        $userModel = new UserModel();
        $user = $userModel
			->where(['email' => $this->email])
			->where(['veryfication_token' => null])
			->where('deleted_at', null)
			->where('status', UserModel::STATUS_ACTIVE)
			->first();

        if (empty($user)) {
            $this->setError('', 'Неверный email или пароль');
            return false;
        }

        if (!password_verify($this->password, $user->password_hash)) {
			$this->setError('', 'Неверный email или пароль');
			return false;
		}

        helper('text');
        $user->token = random_string('alnum', 64);

        if (!$userModel->save($user)) {
            $userModel->setError('', 'Произошла ошибка');
            return false;
        }

        $this->_token = $user->token;
        return true;
    }

    public function getResult()
    {
        return ['token' => $this->_token];
    }
}