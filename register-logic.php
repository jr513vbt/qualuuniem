<?php

require_once('files/functions.php');

$email = trim($_POST['email']);
$password = trim($_POST['password']);
$password_1 = trim($_POST['password_1']);
$SDT = trim($_POST['SDT']);
$first_name = trim($_POST['first_name']);
$last_name = trim($_POST['last_name']);


if ($password != $password_1){
    alert('danger', 'Bạn đã nhập sai mật khẩu!.');
    header('Location: login.php');
    die();
}

$sql = "SELECT * FROM users WHERE email = '{$email}'";
$res = $conn->query($sql);

if ($res->num_rows > 0){
    alert('danger', 'Tài khoản Email đã tồn tại!.');
    header('Location: login.php');
    die();
}


$password = password_hash($password, PASSWORD_DEFAULT);
$created = time();

$sql = "INSERT INTO users (
            first_name,
            last_name,
            SDT,
            email,
            password,
            user_type, 
            created
) VALUES (
    '{$first_name}',
    '{$last_name}',
    '{$SDT}',
    '{$email}',
    '{$password}',
    'customer',
    '{$created}'
)";

if ($conn->query($sql)) {
    login_user($email, $password);
    alert('success', 'Tạo tài khoản thành công!.');
    header('Location: account-orders.php' );
    die();
} else {
    alert('danger', 'Tạo tài khoản thất bại!.');
    header('Location: login.php');
    die();
}
