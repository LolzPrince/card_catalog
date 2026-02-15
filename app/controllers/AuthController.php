<?php
require_once '../app/core/Controller.php';
require_once '../app/core/Database.php';
require_once '../app/core/Security.php';

class AuthController extends Controller {

    public function login() {
        // Если уже авторизован, редирект на dashboard
        if (Security::isAuthenticated()) {
            $this->redirect('/admin/dashboard');
        }

        $this->view('auth/login');
    }

    public function authenticate() {
        Security::validateHttpMethod(['POST']);

        if (!Security::validateRequest()) {
            Security::setMessage('Ошибка безопасности. Попробуйте снова.', 'danger');
            $this->redirect('/auth/login');
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            Security::setMessage('Все поля обязательны для заполнения', 'danger');
            $this->redirect('/auth/login');
        }

        $adminModel = $this->model('Admin');
        $admin = $adminModel->authenticate($username, $password);

        if ($admin) {
            session_regenerate_id(true);
            
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin'] = $admin['username'];
            $_SESSION['login_time'] = time();
            $_SESSION['last_activity'] = time();

            Security::setMessage('Вы успешно вошли в систему', 'success');
            $this->redirect('/admin/dashboard');
        } else {
            Security::setMessage('Неверное имя пользователя или пароль', 'danger');
            $this->redirect('/auth/login');
        }
    }

    public function logout() {
        Security::logout();
        $this->redirect('/?message=logged_out');
    }
}
