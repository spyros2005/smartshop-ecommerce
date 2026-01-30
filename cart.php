<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . "/config/db.php";

if(!isset($_SESSION['user_id'])){
    die("Login required.");
}

$user_id = $_SESSION['user_id'];

/* ================= ADD TO CART ================= */
if(isset($_GET['add'])){
    $product_id = (int)$_GET['add'];

    $check = $conn->prepare("SELECT * FROM cart WHERE user_id=? AND product_id=?");
    $check->bind_param("ii", $user_id, $product_id);
    $check->execute();
    $res = $check->get_result();

    if($res->num_rows > 0){
        $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE user_id=$user_id AND product_id=$product_id");
    } else {
        $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
    }
}

/* ================= REMOVE ITEM ================= */
if(isset($_GET['remove'])){
    $product_id = (int)$_GET['remove'];
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id=? AND product_id=?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
}

/* ================= GET CART ITEMS ================= */
$query = "SELECT products.id, products.name, products.price, cart.quantity
          FROM cart
          JOIN products ON cart.product_id = products.id
          WHERE cart.user_id = $user_id";

$result = $conn->query($query);
$total = 0;

include "includes/header.php";
?>

<div class="cart-wrapper">

    <div class="cart-items">
        <h2>Your Cart</h2>

        <?php if($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()):
                $subtotal = $row['price'] * $row['quantity'];
                $total += $subtotal;
            ?>
                <div class="cart-item">
                    <div>
                        <strong><?= $row['name'] ?></strong><br>
                        €<?= $row['price'] ?> x <?= $row['quantity'] ?>
                        <br>
                        <a href="cart.php?remove=<?= $row['id'] ?>" class="remove-btn">Remove</a>
                    </div>
                    <div class="price">€<?= $subtotal ?></div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Your cart is empty.</p>
        <?php endif; ?>
    </div>

    <div class="cart-summary">
        <h3>Order Summary</h3>
        <p>Subtotal: €<?= $total ?></p>
        <p>Shipping: Free</p>
        <hr>
        <h2>Total: €<?= $total ?></h2>

        <?php if($total > 0): ?>
            <a href="checkout.php" class="checkout-btn" style="display:block; text-align:center;">
                Proceed to Checkout
            </a>
        <?php endif; ?>
    </div>

</div>

<?php include "includes/footer.php"; ?>
