<?php

session_start();

require_once "app/models/User.php";

class AuthController {

    public function register() {

        if(isset($_POST['register'])) {

            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = new User();

            if($user->register($username, $email, $password)) {

                $_SESSION['success'] = "Registration successful";

                header("Location: index.php?page=login");
                exit();
            }
        }

        include "app/views/register.php";
    }

    public function login() {

        if(isset($_POST['login'])) {

            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = new User();

            $loggedUser = $user->login($email, $password);

            if($loggedUser) {

                $_SESSION['user'] = $loggedUser['username'];

                header("Location: index.php?page=dashboard");
                exit();

            } else {
                $error = "Invalid Email or Password";
            }
        }

        include "app/views/login.php";
    }

    public function dashboard() {

        if(!isset($_SESSION['user'])) {
            header("Location: index.php?page=login");
            exit();
        }

        header("Cache-Control: no-cache, no-store, must-revalidate");
        header("Pragma: no-cache");
        header("Expires: 0");

        include "app/views/dashboard.php";
    }

    public function logout() {

        session_unset();
        session_destroy();

        header("Location: index.php?page=login");
        exit();
    }
}
?>
