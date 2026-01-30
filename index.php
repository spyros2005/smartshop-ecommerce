<?php include "includes/header.php"; ?>
<?php include "config/db.php"; ?>

<section class="hero">
    <div class="hero-content">
        <h1>Next-Generation Online Shopping</h1>
        <p>SmartShop is a portfolio-level e-commerce system built with PHP & MySQL, featuring authentication, admin controls, and real-world application architecture.</p>
        <a href="products.php" class="hero-btn">Explore Store</a>
    </div>
</section>

<section class="stats">
    <div class="stat">
        <h2>⚡ Fast</h2>
        <p>Optimized database queries & clean backend logic.</p>
    </div>
    <div class="stat">
        <h2>🔒 Secure</h2>
        <p>Password hashing & session management.</p>
    </div>
    <div class="stat">
        <h2>⚙ Scalable</h2>
        <p>Structured project architecture ready for expansion.</p>
    </div>
</section>

<section class="featured">
    <h2>Featured Products</h2>
    <div class="grid">
        <?php
        $result = $conn->query("SELECT * FROM products LIMIT 3");
        while($row = $result->fetch_assoc()):
        ?>
        <div class="card">
            <h3><?= $row['name'] ?></h3>
            <p><?= $row['description'] ?></p>
            <p class="price">€<?= $row['price'] ?></p>
            <a href="cart.php?add=<?= $row['id'] ?>"><button>Add to Cart</button></a>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<section class="about">
    <h2>Why This Project Stands Out</h2>
    <p>This application demonstrates full-stack thinking: authentication systems, database relations, role-based access control, and real-world UI structure.</p>
</section>

<?php include "includes/footer.php"; ?>
