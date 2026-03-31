<?php
class AuthController extends Controller {

    public function login() {
        if (isset($_SESSION['admin_logged_in'])) {
            $this->redirect('/admin/index');
        }

        $data = ['error' => ''];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->validateCsrfToken($_POST['csrf_token'] ?? '');
            
            $username = trim($_POST['username']);
            $password = $_POST['password'];

            $adminModel = $this->model('AdminModel');
            $admin = $adminModel->getAdminByUsername($username);

            if ($admin && password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $admin['username'];
                $this->redirect('/admin/index');
            } else {
                $data['error'] = 'Invalid username or password.';
            }
        }

        $data['csrf_token'] = $this->generateCsrfToken();
        $this->view('auth/login', $data);
    }

    public function logout() {
        session_unset();
        session_destroy();
        $this->redirect('/auth/login');
    }
}
