<?php
include "../includes/header.php";
include "../config/db.php";

// Έλεγχος admin
if($_SESSION['role'] !== 'admin'){
    die("Access denied.");
}

$result = $conn->query("SELECT * FROM products");
?>

<h2>Admin Dashboard</h2>
<a href="add_product.php">➕ Add Product</a>

<?php while($row = $result->fetch_assoc()): ?>
    <div class="card">
        <?= $row['name'] ?> — €<?= $row['price'] ?>
        <a href="delete_product.php?id=<?= $row['id'] ?>">❌ Delete</a>
    </div>
<?php endwhile; ?>
