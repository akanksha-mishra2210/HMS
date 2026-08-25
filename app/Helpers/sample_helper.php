<?php

use App\Models\UserModel;

if(!function_exists('printMessage')) {
    function printMessage($message) {
        echo "<h1><p style='color:blue'>$message</p></h1>";
    }
}


if(!function_exists('findLength')) {
    function findLength($str) {
        return strlen($str);
    }
}


if(!function_exists('findAllUsers')) {
    function findAllUsers() {
        $userModel = new UserModel();
        return $userModel->findAll();
    }
}

?>