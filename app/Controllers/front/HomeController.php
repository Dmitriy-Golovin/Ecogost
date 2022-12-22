<?php

namespace App\Controllers\front;
use App\Models\RoleModel;

class HomeController extends BaseFrontController
{
    public function index()
    {
        return view('front/welcome_message');
    }

    public function login()
    {
        echo 777;
    }
}
