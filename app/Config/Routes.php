<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// login/register/logout

// $routes->get('/', 'Home::index');
// $routes->get('/', 'Auth::loginPage');
$routes->get('/', 'Auth::index');

$routes->match(['GET', 'POST'], 'register', 'Auth::registerPage');
//            view name controller  function name view
//inside views
$routes->match(['get','post'],'login','Auth::login');
$routes->match(['get','post'],'Users/dashboard', 'Users::dashboard');
$routes->get('Auth/logout', 'Auth::logout');
$routes->match(['get','post'], 'Auth/sendmail', 'Auth::sendmail');
$routes->get('reset_password/(:any)', 'Auth::reset_password/$1');
$routes->post('/send-reset-link', 'Auth::sendResetLink');
$routes->post('/update_password', 'Auth::update_password');


// $routes->match(['GET', 'POST'], 'registerUser', 'Auth::registerUser');


// $routes->get('dashboard','HomeController::dashboard');


// $routes->get('/loginUser', 'Auth::login');
// $routes->get('/login', 'Login::login');
$routes->get('/forget', 'Login::forgetpassword');
        // $routes->get('/closurefunction', function(){
            // echo "this is closure routes";
            // return view('closure');
            
            //  closure routes are used when we want to define a route that does not require a controller or when we want to quickly test something without creating a controller.
            // called by anonymous function
        // });

$routes->get('/insertusers', 'Login::insertuser');        
$routes->get('/updateusers', 'Login::updateuser'); 
$routes->get('/deleteusers', 'Login::deleteuser'); 
$routes->get('/getusers', 'Login::getuser'); 
$routes->get('/get-data', 'Login::getdata');      
$routes->get('/getdata-2', 'Login::getdata2');

$routes->match(['GET', 'POST'], '/save-form', 'Login::myForm');      

$routes->get('/pagination', 'Login::login');

$routes->get('/user-session', 'Login::userSession');


$routes->get('/login2', 'Login::header');


// HMS STARTS HERE
$routes->get('/userlogin', 'Auth::login');
$routes->match(['GET', 'POST'],'/registeruser', 'Auth::registeruser');

$routes->get('/session', 'Users::userSession');

// $routes->get('/home', 'Users::home');
$routes->match(['GET', 'POST'], 'Users/home', 'Users::home'); 
// $routes->match(['GET', 'POST'], '/userlogin', 'Auth::login'); 



//AHC ENDS HERE