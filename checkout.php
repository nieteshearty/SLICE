<?php
session_start();
include 'includes/db_connect.php';
include 'includes/header.php';

// Redirect if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$stmt = $conn->prepare("SELECT username, address, phone_number FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();

// Fetch cart items
$cart_items = [];
$total_amount = 0;

if (!empty($_SESSION['cart'])) {
    $ids = implode(",", array_keys($_SESSION['cart']));
    $result = $conn->query("SELECT * FROM menu_items WHERE item_id IN ($ids)");
    while ($row = $result->fetch_assoc()) {
        $row['quantity'] = $_SESSION['cart'][$row['item_id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total_amount += $row['subtotal'];
        $cart_items[] = $row;
    }
}

// Handle checkout
if (isset($_POST['confirm_checkout'])) {
    if (empty($cart_items)) {
        $error = "Your cart is empty!";
    } else {
        $stmt = $conn->prepare("INSERT INTO orders (user_id, customer_name, customer_address, customer_phone, total_amount) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param(
            "isssd",
            $user_id,
            $user['username'],
            $user['address'],
            $user['phone_number'],
            $total_amount
        );
        $stmt->execute();

        // Clear cart after checkout
        unset($_SESSION['cart']);
        $success = "Order placed successfully!";
    }
}
?>

<main class="checkout-section">
    <h2>Checkout</h2>

    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>

    <?php if (!empty($cart_items)): ?>
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price (₱)</th>
                    <th>Quantity</th>
                    <th>Subtotal (₱)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo number_format($item['price'], 2); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo number_format($item['subtotal'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td><strong>₱<?php echo number_format($total_amount, 2); ?></strong></td>
                </tr>
            </tbody>
        </table>

        <form method="post">
            <button type="submit" name="confirm_checkout">Confirm Checkout</button>
        </form>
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

    .checkout-section {
        width: 90%;
        max-width: 800px;
        margin: 40px auto;
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
    }

    .checkout-section h2 {
        text-align: center;
        color: #4e54c8;
        margin-bottom: 20px;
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
        background: #4e54c8;
        color: #fff;
    }

    button {
        padding: 10px 20px;
        background: #4e54c8;
        color: #fff;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }

    button:hover {
        background: #3b3fc1;
    }

    .success {
        color: green;
        text-align: center;
        margin-bottom: 15px;
    }

    .error {
        color: red;
        text-align: center;
        margin-bottom: 15px;
    }
</style>