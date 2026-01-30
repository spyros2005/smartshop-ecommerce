<?php
session_start();
include __DIR__ . "/config/db.php";
include "includes/header.php";

if(!isset($_SESSION['user_id'])){
    die("Login required.");
}

$user_id = $_SESSION['user_id'];
$orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
?>

<h2>My Orders</h2>

<?php while($order = $orders->fetch_assoc()): ?>
    <div class="card">
        <h3>Order #<?= $order['id'] ?></h3>
        <p>Date: <?= $order['created_at'] ?></p>
        <p>Total: €<?= $order['total_price'] ?></p>

        <?php
        $oid = $order['id'];
        $items = $conn->query("SELECT * FROM order_items WHERE order_id = $oid");
        while($item = $items->fetch_assoc()):
        ?>
            <p><?= $item['product_name'] ?> x <?= $item['quantity'] ?></p>
        <?php endwhile; ?>
    </div>
<?php endwhile; ?>

<?php include "includes/footer.php"; ?>
