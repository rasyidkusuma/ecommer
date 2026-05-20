<?php
session_start();

$action = isset($_GET['action']) ? $_GET['action'] : 'add_cart';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';

if($id <= 0){
    header('Location: ' . $redirect);
    exit;
}

if(!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}
if(!isset($_SESSION['wishlist']) || !is_array($_SESSION['wishlist'])){
    $_SESSION['wishlist'] = [];
}

switch($action){
    case 'add_cart':
        $_SESSION['cart'][] = $id;
        break;
    case 'remove_cart':
        $_SESSION['cart'] = array_filter($_SESSION['cart'], function($value) use ($id) {
            return intval($value) !== $id;
        });
        break;
    case 'add_wishlist':
        if(!in_array($id, $_SESSION['wishlist'])){
            $_SESSION['wishlist'][] = $id;
        }
        break;
    case 'remove_wishlist':
        $_SESSION['wishlist'] = array_filter($_SESSION['wishlist'], function($value) use ($id) {
            return intval($value) !== $id;
        });
        break;
    default:
        break;
}

header('Location: ' . $redirect);
exit;
?>