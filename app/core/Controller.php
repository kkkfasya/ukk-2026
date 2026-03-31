<?php
class Controller {
    public function view($view, $data = []) {
        if (file_exists('../app/views/' . $view . '.php')) {
            require_once '../app/views/' . $view . '.php';
        } else {
            die("View does not exist.");
        }
    }

    public function model($model) {
        if (file_exists('../app/models/' . $model . '.php')) {
            require_once '../app/models/' . $model . '.php';
            return new $model();
        }
        return false;
    }

    public function redirect($url) {
        header("Location: " . BASE_URL . $url);
        exit;
    }

    public function ensureAdmin() {
        if (!isset($_SESSION['admin_logged_in'])) {
            $this->redirect('/auth/login');
        }
    }

    public function generateCsrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public function validateCsrfToken($token) {
        if (empty($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
            die("CSRF Token validation failed.");
        }
    }
}
