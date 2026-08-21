<?php
session_start();
include('../login_register/config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['remove'])) {
    $product_id = intval($_POST['product_id']);
    $user_id = 1; // Replace with actual logged-in user ID

    $sql = "DELETE FROM cart WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $user_id, $product_id);
    $stmt->execute();

    header('Location: cart.php');
    exit();
}
?>