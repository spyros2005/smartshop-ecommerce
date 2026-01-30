<?php
include "../config/db.php";
if($_SESSION['role'] !== 'admin'){ die("Access denied"); }

$id = $_GET['id'];
$conn->query("DELETE FROM products WHERE id=$id");

header("Location: dashboard.php");
