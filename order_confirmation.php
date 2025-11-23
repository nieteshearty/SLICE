<?php
include 'includes/header.php';
$order_id = $_GET['order_id'] ?? null;
?>
<style>
        /* ===== GLOBAL RESET ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background-color: #fff8f0;
    color: #3b2f2f;
    line-height: 1.6;
}

a {
    text-decoration: none;
    color: inherit;
}

/* ===== HEADER ===== */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 50px;
    background-color: #6b3e26;
    color: #fff;
    position: sticky;
    top: 0;
    z-index: 1000;
}

header .logo img {
    width: 80px;
}

header nav ul {
    list-style: none;
    display: flex;
    gap: 20px;
}

header nav ul li a {
    color: #fff;
    font-weight: 500;
    transition: 0.3s;
}

header nav ul li a:hover {
    color: #ffd700;
}

</style>
<main>
<h2>Order Confirmation</h2>
<?php if($order_id): ?>
<p>Thank you! Your order #<?php echo $order_id; ?> has been placed successfully.</p>
<a href="menu.php">Continue Ordering</a>
<?php else: ?>
<p>No order found.</p>
<?php endif; ?>
</main>
<?php include 'includes/footer.php'; ?>
