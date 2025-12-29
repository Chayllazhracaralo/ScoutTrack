<?php

class LoginController extends Controller
{
    public function index()
    {
        $this->view("login/index");
    }

    public function auth()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $username = $_POST["Username"] ?? '';
        $password = $_POST["Password"] ?? '';

        $user = $this->model("User")->login($username);

        if ($user && password_verify($password, $user["Password"])) {

            $_SESSION['user'] = [
                'IdUser'   => $user['IdUser'],
                'Username' => $user['Username'],
                'Role'     => $user['Role']
            ];

            header("Location: index.php?url=home/index");
            exit;
        }

        $data['error'] = "Username atau password salah";
        $this->view("login/index", $data);
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_destroy();
        header("Location: index.php?url=login/index");
        exit;
    }
}
