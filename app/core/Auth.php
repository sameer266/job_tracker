<?php 

class Auth {

public static function check(){

if(!isset($_SESSION['user_id'])){
    header("Location: ".BASE_URL);
    exit;

}
}

public static function login($user){

$_SESSION['user_id']=$user['id'];
$_SESSION['user_name']=$user['name'];
$_SESSION['email']=$user['email'];
}

public static function logout(){
    session_destroy();
    header("Location: ".BASE_URL);
    exit;
}

}



