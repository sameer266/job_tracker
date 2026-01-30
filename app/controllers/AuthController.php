<?php

use Google\Client as GoogleClient;

class AuthController extends Controller
{

    public function login()


    {

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->authenticate();
        } else {

            $this->view('auth/login', useLayout: false);
        }
    }


    public function authenticate()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = $this->model('User');
        $user = $userModel->checkLogin($email, $password);

        if ($user) {
            Auth::login($user);
            header("Location: " . BASE_URL . "/dashboard/index");
            exit;
        }

        $this->view('auth/login', [
            'messages' => [
                ['type' => 'error', 'text' => 'Invalid Username or Password']
            ]
        ], useLayout: false);
    }


    public function logout()
    {
        Auth::logout();
    }


    public function googleLogin()
    {
        $config = require __DIR__ . '/../config/google.php';

        $client = new GoogleClient();
        $client->setClientId($config['client_id']);
        $client->setClientSecret($config['client_secret']);
        $client->setRedirectUri($config['redirect_uri']);
        $client->addScope('email');
        $client->addScope('profile');
        header('Location:' . $client->createAuthUrl());
        exit();
    }

    public function googleCallback()
    {
        $config = require __DIR__ . '/../config/google.php';

        $client = new GoogleClient();
        $client->setClientId($config['client_id']);
        $client->setClientSecret($config['client_secret']);
        $client->setRedirectUri($config['redirect_uri']);

        // 1️Check code
        if (!isset($_GET['code'])) {
            die('Google login failed: No auth code');
        }

        // Get token
        $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

        if (isset($token['error'])) {
            die('Google token error: ' . $token['error']);
        }

        $client->setAccessToken($token);

        // 3️ Get user info
        $googleService = new Google\Service\Oauth2($client);
        $googleUser = $googleService->userinfo->get();

        $email     = $googleUser->email;
        $name      = $googleUser->name;
        $google_id = $googleUser->id;
        $userModel = $this->model('User');
        $user = $userModel->getUserByGoogleId($google_id);

        if (!$user) {
            // If same email exists, attach google_id
            $user = $userModel->getUserByEmail($email);

            if ($user) {
                $userModel->attachGoogleId($user['id'], $google_id);
            } else {
                $userModel->createGoogleUser($name, $email, $google_id);
                $user = $userModel->getUserByGoogleId($google_id);
            }
        }

        Auth::login($user);

        header('Location: ' . BASE_URL . '/dashboard/index');
        exit;
    }
}
