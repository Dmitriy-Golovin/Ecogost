<?php

namespace App\Libraries\Auth;


use App\Models\UserModel;

class AuthComponent
{
    public static function activate($token)
    {
        $config = config('App');
		
        return redirect()->to('/admin')->setCookie(
            'sta',
            $token,
            2 * MONTH,
            $config->cookieDomain,
            '/',
            $config->cookiePrefix,
            $config->cookieSecure,
            $config->cookieHTTPOnly,
            'lax'
        );
    }

    public static function getUser($request)
    {
        $token = $request->getCookie('sta');

		if (empty($token)) {
            return null;
		}

        $userModel = new UserModel();
        $user = $userModel
            ->where('token', $token)
            ->where('status', UserModel::STATUS_ACTIVE)
            ->first();

        return $user;
    }

    public static function destroyToken($token)
    {
        $userModel = new UserModel();
        $user = $userModel
            ->where('token', $token)
            ->first();

        $user->token = null;
        $userModel->save($user);

        return redirect('/')->deleteCookie('sta');
    }
}