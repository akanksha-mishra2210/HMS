<?php
namespace App\Controllers;
use App\Models\UserModel;


class Auth extends BaseController
{
    protected $db;
    public function __construct() {
        $this->db = \Config\Database::connect();
    }

    public function index(): string
    {
        echo view('includes/header');
        return view('Auth/userLogin');
    }
    
    public function registeruser()
    {
        $name     = $this->request->getPost('name');
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $cnfpassword = $this->request->getPost('cnfpassword');
        $model = new UserModel();

        $model->insert([
            'name'     => $name,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'entry_dt' => date('Y-m-d H:i:s'),
            'status' => 1
        ]);
        echo "Registration Successful. Please Login by clicking on Login Tab";       
    }    

    public function login()
    {
        $username    = $this->request->getPost('username');
        $password = $this->request->getPost('lpassword');

        $model = new UserModel();
        $user = $model->where('username', $username)->orderBy('id', 'DESC')->first();
        // echo $this->db->getLastQuery();die;
            if (!$user)
            {
                return "No user found";
            }
    
            if (!password_verify($password, $user['password']))
            {
                return "Invalid Password";
            }
    
            session()->set([
                'user_id'    => $user['id'],
                'user_name'  => $user['name'],
                'user_email' => $user['email'],
                'user_gender' => $user['gender'],
                'isLoggedIn' => true
            ]);

            // echo session()->get('user_id');die;
            // echo view('Users/dashboard');
            // return redirect()->to('Users/dashboard');

            return $this->response->setJSON([
            'status' => true,
            'redirect' => base_url('Users/dashboard')
            ]);
       
    }


    public function logout()
    {
        session()->destroy();

        return redirect()->to('/');
    }


public function sendmail()
{
    $email = $this->request->getPost('femail');
    $userModel = new UserModel();
    
    $users = $userModel->where('email', $email)->orderBy('id', 'DESC')->first();
    $token = bin2hex(random_bytes(32));
    // $userId = $users['id'];
    
    $db = \Config\Database::connect();
    // echo $userId;die;
    
    if(!$users)
    {
        return $this->response->setJSON(['status' => false,'message' => 'Email not found']);
    }else{
        $db->query("UPDATE users SET token=? , expire_dt = DATE_ADD(NOW(), INTERVAL 15 MINUTE) WHERE email=?", [$token, $email]);
    }
        
    $link = base_url('reset_password/'.$token);
    // Send Email Here

    $emailService = \Config\Services::email();

        $emailService->setTo($email); 
        $emailService->setSubject('Password Reset Request');

        $emailService->setMessage("Hi! You requested to reset your password. Please click the link below to reset your password. This link will expire in 15 minutes.
            <br><br>

            <a href='$link'>
                Reset Password
            </a>
        ");

        if ($emailService->send()) {

            return redirect()->back()
                ->with(
                    'success',
                    'Reset link sent successfully'
                );

        } else {

            echo $emailService->printDebugger();
        }
}


public function reset_password($token)
{
    $db = \Config\Database::connect();

    $reset = $db->table('users')
                ->where('token', $token)
                ->get()
                ->getRow();

    if (!$reset) {
        return "Invalid Token";
    }

    if (strtotime($reset->expire_dt) < time()) {
        return "Token Expired";
    }

    return view('Auth/reset_password', ['token' => $token]);
}

public function update_password()
{
    $token = $this->request->getPost('token');
    $password = $this->request->getPost('password');

    $db = \Config\Database::connect();

    $reset = $db->table('users')
                ->where('token', $token)
                ->get()
                ->getRow();
    if (!$reset) {
        return "Invalid Token";
    }

    $userModel = new UserModel();

    $userModel
        ->where('email', $reset->email)
        ->set([
            'password' => password_hash(
                $password,
                PASSWORD_DEFAULT
            )
        ])
        ->update();
        // $db->table('users')
        // ->where('token', $token)
        // ->delete();
        
        // echo $this->db->getLastQuery();die;
    return redirect()->to('/')
        ->with(
            'success',
            'Password Updated Successfully'
        );
}
    

}

