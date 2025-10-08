<?php 
require_once('files/functions.php');

$id = (int)($_GET['id']);

if (isset($_SESSION['cart'])){
    foreach ($_SESSION['cart'] as $key => $v) {
        if ($v['pro']['id'] == $id) {
            unset($_SESSION['cart'][$key]);
        }
    }
}

alert('success', 'Thêm vào giỏ hàng thành công!.,');
header('Location: shop.php');

//$_SESSION['cart'][] = ;