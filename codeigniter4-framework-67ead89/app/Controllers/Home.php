<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('landing_yajasi');
    }

    public function login(): string
    {
        return view('login_yajasi');
    }
}