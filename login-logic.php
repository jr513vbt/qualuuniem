<?php

require_once('files/functions.php');

$email = trim($_POST['email']);
$password = trim($_POST['password']);

if (login_user($email, $password)){
    alert('success', 'Tài khoản đăng nhập thành công!.');
    header('Location: account-orders.php' );
    die();
} else {
    alert('danger', 'Bạn đã nhập sai mật khẩu hoặc Email!.');
    header('Location: login.php');
    die();
}
?>