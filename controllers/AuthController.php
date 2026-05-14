<?php

class AuthController extends Controller {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $user = new Usuario($db);

            $username = $_POST['username'];
            $password = $_POST['password'];

            if ($user->login($username, $password)) {
                $_SESSION['user_id'] = $user->id;
                $_SESSION['username'] = $user->username;
                $this->redirect('admin/index');
            } else {
                $error = "Usuario o contraseña incorrectos.";
                $this->view('login', ['error' => $error]);
            }
        } else {
            $this->view('login');
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $user = new Usuario($db);

            $username = $_POST['username'];
            $password = $_POST['password'];

            if ($user->register($username, $password)) {
                $this->redirect('auth/login');
            } else {
                $error = "Error al registrar el usuario. El nombre de usuario podría estar en uso.";
                $this->view('register', ['error' => $error]);
            }
        } else {
            $this->view('register');
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect('home/index');
    }
}
?>
