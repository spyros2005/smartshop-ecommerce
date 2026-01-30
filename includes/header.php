<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . "/../config/db.php";

$cartCount = 0;
if(isset($_SESSION['user_id'])){
    $uid = $_SESSION['user_id'];
    $res = $conn->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = $uid");
    $row = $res->fetch_assoc();
    $cartCount = $row['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="/smartshop/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">🛒 SmartShop</div>
    <div class="links">
        <a href="/smartshop/index.php">Home</a>
        <a href="/smartshop/products.php">Products</a>
        <a href="/smartshop/cart.php">Cart (<?= $cartCount ?>)</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="/smartshop/order_history.php">My Orders</a>
            <a href="/smartshop/auth/logout.php" class="btn">Logout</a>
        <?php else: ?>
            <a href="/smartshop/auth/login.php">Login</a>
        <?php endif; ?>
    </div>
</nav>
<div class="container">
