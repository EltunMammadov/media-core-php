<?php

include_once './app/models/user_model.php';

# get
function login_page()
{
    view('admin/auth/index.php');
}

# login sorgusu, tesdiqleme, post
function authenticate()
{
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $auth = auth_user($username, $password, 'admin');

    if (!$auth) {
        echo "istifadeci adi veya sifre sehvdir";

        header('refresh: 2; url=/admin/login');
        exit;
    }

    $_SESSION['user'] = $auth;

    echo "admin olaraq tesdiqlendi. yonlendirilir!!!!";

    header('refresh: 2; url=/dashboard/main');
    exit;
}
