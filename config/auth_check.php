<?php
if(!isset($_SESSION['user_id'])){
    header("Location: /smartshop/auth/login.php");
    exit();
}
?>
