<?php include "includes/header.php"; ?>

<div class="card" style="max-width:600px; margin:60px auto; text-align:center;">
    <h1>✅ Order Completed!</h1>
    <p>Your order ID is <strong>#<?= $_GET['id'] ?></strong></p>
    <a href="order_history.php"><button>View My Orders</button></a>
</div>

<?php include "includes/footer.php"; ?>
