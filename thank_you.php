<?php
session_start();
include 'includes/header.php';

// Get order ID
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
?>

<main class="thank-you-section">
    <h2>Thank You!</h2>
    <p>Your order has been placed successfully.</p>
    <?php if ($order_id): ?>
        <p>Order ID: <strong><?php echo $order_id; ?></strong></p>
    <?php endif; ?>
    <a href="menu.php" class="btn">Back to Menu</a>
</main>

<style>
.thank-you-section {
    width: 90%;
    max-width: 500px;
    margin: 100px auto;
    text-align: center;
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
}

.thank-you-section h2 {
    color: #4e54c8;
    margin-bottom: 20px;
}

.thank-you-section p {
    font-size: 16px;
    margin-bottom: 15px;
}

.btn {
    display: inline-block;
    padding: 12px 25px;
    background: #4e54c8;
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
    transition: background 0.3s;
}

.btn:hover {
    background: #3b3fc1;
}
</style>
