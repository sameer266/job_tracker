<?php

class NotificationController extends Controller
{
   
    //  Save FCM Token 
    public function saveToken()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
            exit;
        }

        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'User not logged in'
            ]);
            exit;
        }

        $token  = $_POST['token'] ?? '';
        $userId = (int) $_SESSION['user_id'];

        if (empty($token)) {
            echo json_encode([
                'success' => false,
                'message' => 'Token missing'
            ]);
            exit;
        }

        $deviceToken = $this->model('DeviceToken');

        $saved = $deviceToken->saveOrUpdate($userId, $token);

        echo json_encode([
            'success' => (bool) $saved,
            'message' => $saved ? 'Token saved successfully' : 'Failed to save token'
        ]);
        exit;
    }


}
