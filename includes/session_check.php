<?php
session_start();

if (!isset($_SESSION['cart_created'])) {
    $_SESSION['cart_created'] = time();
}

if (isset($_SESSION['cart']) && time() - $_SESSION['cart_created'] > 1200) {
    unset($_SESSION['cart']);
    unset($_SESSION['cart_created']);
    $_SESSION['cart_timeout_notice'] = true;
}
?>
