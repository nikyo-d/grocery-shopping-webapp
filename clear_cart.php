<?php
session_start();
unset($_SESSION['cart']);            
unset($_SESSION['cart_created']);    

header("Location: cart.php");
exit();
