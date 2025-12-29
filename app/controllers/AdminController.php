<?php

class AdminController extends Controller
{
    private function guard()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user']) || $_SESSION['user']['Role'] !== 'admin') {
            header("Location: index.php?url=login/index");
            exit;
        }
    }

    public function login()
    {
        header("Location: index.php?url=login/index");
        exit;
    }

    public function index()
    {
        $this->guard();
        $data["users"] = $this->model("User")->getAll();
        $this->view("admin/index", $data);
    }

    public function tambah()
    {
        $this->guard();
        $this->view("admin/tambah");
    }

    public function create()
    {
        $this->guard();

        $data = [
            "Username" => $_POST["Username"],
            "Password" => password_hash($_POST["Password"], PASSWORD_DEFAULT),
            "Role"     => $_POST["Role"]
        ];

        $this->model("User")->add($data);

        $_SESSION['success'] = "User berhasil ditambahkan";
        header("Location: index.php?url=admin/index");
        exit;
    }

    public function edit($id)
    {
        $this->guard();
        $data["user"] = $this->model("User")->getById($id);
        $this->view("admin/edit", $data);
    }

    public function update($id)
    {
        $this->guard();

        $old = $this->model("User")->getById($id);

        $password = !empty($_POST["Password"])
            ? password_hash($_POST["Password"], PASSWORD_DEFAULT)
            : $old["Password"];

        $data = [
            "IdUser"   => $id,
            "Username" => $_POST["Username"],
            "Password" => $password,
            "Role"     => $_POST["Role"]
        ];

        $this->model("User")->update($data);

        $_SESSION['success'] = "User berhasil diupdate";
        header("Location: index.php?url=admin/index");
        exit;
    }

    public function hapus($id)
    {
        $this->guard();
        $this->model("User")->delete($id);

        $_SESSION['success'] = "User berhasil dihapus";
        header("Location: index.php?url=admin/index");
        exit;
    }
}
