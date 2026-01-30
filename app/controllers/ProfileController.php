<?php

class ProfileController extends Controller
{
    // Show profile page
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }

        $userModel = $this->model('User');
        $user = $userModel->getUserById($_SESSION['user_id']);

        $data['user'] = $user;
        $data['messages'] = $_SESSION['messages'] ?? [];

        // Clear messages after displaying
        unset($_SESSION['messages']);

        $this->view('profile/index', $data);
    }

    // Update profile information
    public function update()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $user_id = $_SESSION['user_id'];

            if (empty($name) || empty($email)) {
                $_SESSION['messages'] = [
                    ['type' => 'error', 'text' => 'Name and Email are required']
                ];
                header('Location: ' . BASE_URL . '/profile/index');
                exit();
            }

            $userModel = $this->model('User');

            // Check if email already exists for another user
            $existingUser = $userModel->getUserByEmail($email);
            if ($existingUser && $existingUser['id'] != $user_id) {
                $_SESSION['messages'] = [
                    ['type' => 'error', 'text' => 'Email already in use by another account']
                ];
                header('Location: ' . BASE_URL . '/profile/index');
                exit();
            }

            $result = $userModel->updateProfile($user_id, $name, $email);

            if ($result) {
                $_SESSION['messages'] = [
                    ['type' => 'success', 'text' => 'Profile updated successfully']
                ];
            } else {
                $_SESSION['messages'] = [
                    ['type' => 'error', 'text' => 'Failed to update profile']
                ];
            }

            header('Location: ' . BASE_URL . '/profile/index');
            exit();
        }
    }




    // Show password reset form
    public function resetPassword()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }

        $data['messages'] = $_SESSION['messages'] ?? [];
        unset($_SESSION['messages']);

        $this->view('profile/reset-password', $data);
    }

    // Handle password reset
    public function updatePassword()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            $user_id = $_SESSION['user_id'];

            // Validation
            if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
                $_SESSION['messages'] = [
                    ['type' => 'error', 'text' => 'All fields are required']
                ];
                header('Location: ' . BASE_URL . '/profile/resetPassword');
                exit();
            }

            if ($newPassword !== $confirmPassword) {
                $_SESSION['messages'] = [
                    ['type' => 'error', 'text' => 'New passwords do not match']
                ];
                header('Location: ' . BASE_URL . '/profile/resetPassword');
                exit();
            }



            $userModel = $this->model('User');
            $user = $userModel->getUserById($user_id);

            // Verify current password
            if (!password_verify($currentPassword, $user['password'])) {
                $_SESSION['messages'] = [
                    ['type' => 'error', 'text' => 'Current password is incorrect']
                ];
                header('Location: ' . BASE_URL . '/profile/resetPassword');
                exit();
            }

            // Update password
            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
            $result = $userModel->updatePassword($user_id, $hashedPassword);

            if ($result) {
                $_SESSION['messages'] = [
                    ['type' => 'success', 'text' => 'Password changed successfully']
                ];
            } else {
                $_SESSION['messages'] = [
                    ['type' => 'error', 'text' => 'Failed to update password']
                ];
            }

            header('Location: ' . BASE_URL . '/profile/resetPassword');
            exit();
        }
    }
}
