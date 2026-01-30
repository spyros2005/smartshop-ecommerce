<?php
include "../config/db.php";
include "../includes/header.php";

if($_SESSION['role'] !== 'admin'){ die("Access denied"); }

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("INSERT INTO products (name, description, price) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $name, $desc, $price);
    $stmt->execute();

    header("Location: dashboard.php");
}
?>

<form method="POST" class="card">
    <h2>Add Product</h2>
    Name: <input name="name"><br>
    Description: <textarea name="description"></textarea><br>
    Price: <input type="number" step="0.01" name="price"><br>
    <button>Add</button>
</form>
