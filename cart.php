<?php
session_start();
include 'includes/db_connect.php';
include 'includes/header.php';

// Initialize cart array
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add item to cart
if (isset($_POST['add_to_cart'])) {
    $item_id = intval($_POST['item_id']);
    $quantity = intval($_POST['quantity']);

    if (isset($_SESSION['cart'][$item_id])) {
        $_SESSION['cart'][$item_id] += $quantity;
    } else {
        $_SESSION['cart'][$item_id] = $quantity;
    }

    $message = "Item added to cart!";
}

// Fetch cart items details
$cart_items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = implode(",", array_keys($_SESSION['cart']));
    $result = $conn->query("SELECT * FROM menu_items WHERE item_id IN ($ids)");
    while ($row = $result->fetch_assoc()) {
        $row['quantity'] = $_SESSION['cart'][$row['item_id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total += $row['subtotal'];
        $cart_items[] = $row;
    }
}

// Remove single item
if (isset($_GET['remove'])) {
    $remove_id = intval($_GET['remove']);
    unset($_SESSION['cart'][$remove_id]);
    header("Location: cart.php");
    exit();
}

// Clear entire cart
if (isset($_POST['clear_cart'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit();
}

// Proceed to checkout
if (isset($_POST['checkout'])) {
    if (!empty($_SESSION['cart'])) {
        header("Location: checkout.php");
        exit();
    } else {
        $error = "Your cart is empty!";
    }
}
?>

<main class="cart-section">
    <h2>Your Cart</h2>

    <?php if (isset($message)) echo "<p class='success'>$message</p>"; ?>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <?php if (!empty($cart_items)): ?>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price (₱)</th>
                    <th>Quantity</th>
                    <th>Subtotal (₱)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo number_format($item['price'], 2); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo number_format($item['subtotal'], 2); ?></td>
                        <td><a href="cart.php?remove=<?php echo $item['item_id']; ?>" class="remove">Remove</a></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td colspan="2"><strong>₱<?php echo number_format($total, 2); ?></strong></td>
                </tr>
            </tbody>
        </table>

        <div class="cart-actions">
            <form method="post">
                <button type="submit" name="clear_cart" class="clear-btn">Clear Cart</button>
                <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
            </form>
        </div>

    <?php else: ?>
        <p>Your cart is empty.</p>
    <?php endif; ?>
</main>

<style>
    /* ===== GLOBAL RESET ===== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        color: #fff;
        line-height: 1.6;
        min-height: 100vh;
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
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        color: #fff;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 4px 15px rgba(220, 20, 60, 0.2);
        border-bottom: 2px solid #dc143c;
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
        color: #dc143c;
        font-weight: 600;
    }

    /* ===== CART ===== */
    .cart-section {
        width: 90%;
        max-width: 900px;
        margin: 50px auto;
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(220, 20, 60, 0.2);
        border-top: 4px solid #dc143c;
    }

    .cart-section h2 {
        text-align: center;
        color: #dc143c;
        margin-bottom: 30px;
        font-weight: 700;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    th,
    td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
        text-align: center;
    }

    th {
        background: linear-gradient(135deg, #dc143c 0%, #8b0000 100%);
        color: #fff;
    }

    .remove {
        color: #dc143c;
        font-weight: 600;
    }

    .remove:hover {
        text-decoration: underline;
    }

    .cart-actions {
        display: flex;
        justify-content: center;
        gap: 15px;
    }

    .cart-actions button {
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: 0.3s;
    }

    .clear-btn {
        background: linear-gradient(135deg, #dc143c 0%, #8b0000 100%);
        color: #fff;
    }

    .clear-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 20, 60, 0.4);
    }

    .checkout-btn {
        background: linear-gradient(135deg, #dc143c 0%, #8b0000 100%);
        color: #fff;
        padding: 10px 20px;
        border-radius: 8px;
        display: inline-block;
    }

    .checkout-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 20, 60, 0.4);
    }

    .success {
        color: #4caf50;
        text-align: center;
        margin-bottom: 15px;
        background: rgba(76, 175, 80, 0.1);
        padding: 10px;
        border-radius: 6px;
        border-left: 4px solid #4caf50;
    }

    .error {
        color: #dc143c;
        text-align: center;
        margin-bottom: 15px;
        background: #ffe0e0;
        padding: 10px;
        border-radius: 6px;
        border-left: 4px solid #dc143c;
    }
</style>