<?php
require_once 'models/UserModel.php';


class UserController
{
    private $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $user = $this->model->checkUser($username, $password);

            if ($user) {
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['admin'] = $user['isadmin'] == 1;
                header('Location: index.php?page=home'); // Átirányítás a főoldalra bejelentkezés után
                exit();
            } else {
                $error = "Hibás felhasználónév vagy jelszó!";
            }
        }

        $contentPage = 'views/login.php';
        require_once 'views/layout.php';
    }

    public function logout()
    {
        session_start();
        session_destroy();  // Minden session adat törlése
        header('Location: index.php?page=login'); // Átirányítás a bejelentkező oldalra kijelentkezés után
        exit();  // Fontos, hogy megállítsuk a további feldolgozást
    }


    public function register()
    {
        $message = ""; // Üzenet, amely megjelenik a regisztrációs oldalon

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // A POST adatokat kiszedjük
            $username = $_POST['username'];
            $password = $_POST['password'];
            $email = $_POST['email'];

            // Ellenőrizzük, hogy létezik-e már a felhasználó
            if ($this->model->userExists($username)) {
                $message = "A felhasználónév már foglalt!";
            } elseif ($this->model->emailExists($email)) {
                $message = "Az email cím már foglalt!";
            } else {
                // Felhasználó regisztrálása
                if ($this->model->createUser($username, $password, $email)) {
                    $message = "Sikeres regisztráció!";
                } else {
                    $message = "Hiba történt a regisztráció során!";
                }
            }
        }
        // A layoutba töltjük a regisztrációs oldalt
        $contentPage = 'views/register.php';
        require_once 'views/layout.php';  // Az adatokat a layout fogja kezelni
    }
}
