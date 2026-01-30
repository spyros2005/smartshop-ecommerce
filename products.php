<?php
include "includes/header.php";
include "config/db.php";

$result = $conn->query("SELECT * FROM products");
?>

<h2>Our Products</h2>

<div class="grid">
<?php while($row = $result->fetch_assoc()): ?>
    <div class="card">
        <h3><?= $row['name'] ?></h3>
        <p><?= $row['description'] ?></p>
        <p class="price">€<?= $row['price'] ?></p>
        <a href="cart.php?add=<?= $row['id'] ?>">
            <button>Add to Cart</button>
        </a>
    </div>
<?php endwhile; ?>
</div>

<?php include "includes/footer.php"; ?>
