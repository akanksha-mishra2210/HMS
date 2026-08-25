<?php

namespace App\Controllers;

class Home extends BaseController
{
    // public function index(): string
    // {
    //     return view('welcome_message');
    // }

    // public function index(): string
    // {
    //     echo view('includes/header');
    //     return view('Users/userLogin');
    // }

    public function dashboard()
    {
        $userdata = session()->get('userdata');

        if(empty($userdata))
        {
            return redirect()->to('/login');
        }

        return view('Users/dashboard');
    }
}
