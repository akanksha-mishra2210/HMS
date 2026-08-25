<?php

namespace App\Controllers;

use App\Models\UserModel;

class Login extends BaseController
{
    public function __construct() {
        $this->db = \Config\Database::connect();
    }


    public function userSession(){
        $session = session();
        // $session->set('username', 'Akanksha');
        // $session->set('logged_in_user_id', '101');
        // save a session value with key 'username' and value 'Akanksha'


        
        // get session value with key 'username'
        // echo $session ->get('username');
        // echo $session ->get('logged_in_user_id');
        
        // remove session value with key 'username'
        // $session->remove('username');


        // store array values in session
        $userdata = [
            'username' => 'Akanksha',
            'email' => 'akanksha2gmail.com',
            'userID' => 101
        ];
        
        $session->set('userdata', $userdata);

        // adding one more key inside session array
        $session->push('userdata', [
            'phone' => '998899789'
        ]);
        
        
        // destroy all session data
        // $session->destroy();
        
        print_r($session->get('userdata'));
    }

    public function login()
    {
        $session = session();
        //  print_r($session->get('userdata'));
        //  die;
        echo printMessage("Welcome to Login Page");

        echo findLength("Hello World");


        print_r(findAllUsers());

        // $data = $userModel->findAll();
        
        // echo view('layouts/master');
        //echo view('includes/header');
        
        /* PAGINATION */
        $userModel = new UserModel();
        // echo view('login', ['users' => $data]);
        echo view('login', ['users' =>   $userModel->paginate(2),
        "pager" => $userModel->pager
        ]);
        /* PAGINATION */

        //echo view('includes/footer');
    }
    public function forgetpassword()
    {
        // echo view('layouts/master');
        //echo view('includes/header');
        echo view('forget');
        //echo view('includes/footer');
    }

    public function insertuser()
    {
        $query = "insert into users (name,phone,email) values ('Akanksha','998899789','akanksha@gmail.com')";
        if($this->db->query($query)) {
            echo "Data inserted successfully";
        } else {
            echo "Error inserting data";
        }
    }

    public function updateuser()
    {
        $query = "update users set name='Akanksha Mishra' where id=1";
        if($this->db->query($query)) {
            echo "Data updated successfully";
        } else {
            echo "Error updating data";
        }
    }

    public function deleteuser()
    {
        $query = "delete from users where id=6";
        if($this->db->query($query)) {
            echo "Data deleted successfully";
        } else {
            echo "Error deleting data";
        }
    }

    public function getuser()
    {
        // $data = $this->db->query("select * from users")->getResult('array');
        // $data = $this->db->query("select * from users")->getResultArray();
        // $data = $this->db->query("select * from users")->getResult();
        // $data = $this->db->query("select * from users")->getRow();
        //getRowArray() returns the first row of the result set as an associative array.
        //getRow() returns the first row of the result set as an object.

        $builder = $this->db->table('users');
        // $data = $builder->get()->getResult();
        // $data = $builder->where('id', 1);
        // $data = $builder->where('email', 'akanksha@gmail.com');

        
        
        
        $builder = $builder->where(array(
            'id' => 1, 
            'email' => 'akanksha@gmail.com'
            ));
            
        $data = $builder->get()->getResult();
            
            echo $this->db->getLastQuery();
            // die;

        // $result = $this->db->query($data);
        // $data['users'] = $result->getResult();
        // return view('users', $data);

        echo "<pre>";
        // $result = $this->db->query($data);
        print_r($data);
    }

public function getdata()
    {
        $query = "select * from users";
        $data = $this->db->query($query)->getResultArray();
        echo "<pre>";
        print_r($data);
    }

public function getdata2(){
    $userModel = new UserModel();
    $data = $userModel->findAll();
    echo "<pre>";
    print_r($data);
}    


public function myForm(){

//     echo $this->request->getMethod();
// die();
    if($this->request->getMethod() == "post" || $this->request->getMethod() == "POST"){

        $userModel = new UserModel();
        // $data = $this->request->getPost();
        $data = $this->request->getVar();
        // echo "HELLO";
        // die;
        // print_r($data);
        $formdata = [
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email']
        ];

        $sessions = session();

        if($userModel->insert($formdata)) {
            $sessions->setFlashdata('success', 'Data inserted successfully');
                    //  key, value 
            // echo "Data inserted successfully";
        } else {
            $sessions->setFlashdata('error', 'Error inserting data');
            // echo "Error inserting data";
        }
        // return redirect()->to(site_url('save-form'));
        return redirect()->to('/login');
    }else{
        // echo "<h3>i am here in else part</h3>";
    }
    return view('login');
}

public function header()
    {
        // echo view('layouts/master');
        echo view('includes/header');
        //echo view('includes/footer');
    }

}
