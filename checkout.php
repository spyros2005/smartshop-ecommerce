<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . "/config/db.php";

if(!isset($_SESSION['user_id'])){
    die("Login required.");
}

$user_id = $_SESSION['user_id'];

/* ================= COMPLETE ORDER ================= */
if(isset($_POST['complete_order'])){

    $order_total = 0;
    $items = [];

    $cartQuery = "SELECT products.name, products.price, cart.quantity
                  FROM cart
                  JOIN products ON cart.product_id = products.id
                  WHERE cart.user_id = $user_id";

    $cartResult = $conn->query($cartQuery);

    while($row = $cartResult->fetch_assoc()){
        $subtotal = $row['price'] * $row['quantity'];
        $order_total += $subtotal;
        $items[] = $row;
    }

    if($order_total > 0){

        // Create order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price) VALUES (?, ?)");
        $stmt->bind_param("id", $user_id, $order_total);
        $stmt->execute();
        $order_id = $stmt->insert_id;

        // Insert order items
        foreach($items as $item){
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_name, price, quantity) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isdi", $order_id, $item['name'], $item['price'], $item['quantity']);
            $stmt->execute();
        }

        // Clear cart
        $conn->query("DELETE FROM cart WHERE user_id = $user_id");

        header("Location: order_success.php?id=" . $order_id);
        exit();
    }
}

/* ================= GET CART ITEMS ================= */
$query = "SELECT products.name, products.price, cart.quantity
          FROM cart
          JOIN products ON cart.product_id = products.id
          WHERE cart.user_id = $user_id";

$result = $conn->query($query);
$total = 0;

include "includes/header.php";
?>

<div class="checkout-wrapper">

    <div class="checkout-form card">
        <h2>Checkout</h2>

        <h3>Billing Information</h3>
        <input placeholder="Full Name">
        <input placeholder="Email">
        <input placeholder="Address">
        <input placeholder="City">
        <input placeholder="Postal Code">

        <h3>Payment Method</h3>

        <div class="payment-methods">
            <label><input type="radio" name="payment" checked onclick="showMethod('card')"> Credit/Debit Card</label>
            <label><input type="radio" name="payment" onclick="showMethod('paypal')"> PayPal</label>
            <label><input type="radio" name="payment" onclick="showMethod('bank')"> Bank Transfer</label>
            <label><input type="radio" name="payment" onclick="showMethod('crypto')"> Crypto</label>
            <label><input type="radio" name="payment" onclick="showMethod('cod')"> Cash on Delivery</label>
        </div>

        <div id="card" class="payment-box">
            <input placeholder="Card Number">
            <input placeholder="Cardholder Name">
            <input placeholder="MM/YY">
            <input placeholder="CVV">
        </div>

        <div id="paypal" class="payment-box hidden">
            <p>You will be redirected to PayPal (demo).</p>
        </div>

        <div id="bank" class="payment-box hidden">
            <p>Bank: Demo Bank<br>IBAN: GR00 0000 0000 0000</p>
        </div>

        <div id="crypto" class="payment-box hidden">
            <p>Wallet Address: 0xDEMOCRYPTO123</p>
        </div>

        <div id="cod" class="payment-box hidden">
            <p>Pay with cash upon delivery.</p>
        </div>

        <form method="POST">
            <button class="checkout-btn" name="complete_order">Complete Order (Demo)</button>
        </form>
    </div>

    <div class="checkout-summary card">
        <h3>Order Summary</h3>
        <?php if($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()):
                $subtotal = $row['price'] * $row['quantity'];
                $total += $subtotal;
            ?>
                <p><?= $row['name'] ?> x <?= $row['quantity'] ?> — €<?= $subtotal ?></p>
            <?php endwhile; ?>
            <hr>
            <h2>Total: €<?= $total ?></h2>
        <?php else: ?>
            <p>Your cart is empty.</p>
        <?php endif; ?>
    </div>

</div>

<script>
function showMethod(method) {
    document.querySelectorAll('.payment-box').forEach(el => el.classList.add('hidden'));
    document.getElementById(method).classList.remove('hidden');
}
</script>

<?php include "includes/footer.php"; ?>
