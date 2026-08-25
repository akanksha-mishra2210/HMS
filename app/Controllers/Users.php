<?php

namespace App\Controllers;
use App\Models\UserModel;

class Users extends BaseController
{
    public function __construct() {
        $session = session();
        $this->db = \Config\Database::connect();
    }

    public function index(){
        
        echo view('Users/dashboard');
    }

    
public function dashboard(){
    echo view('includes/header');
    echo view('includes/left_sidebar');
    if(!session()->get('isLoggedIn'))
    {
        return redirect()->to('/');
    }

    return view('Users/dashboard');
    echo view('includes/footer');
}






}