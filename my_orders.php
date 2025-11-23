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
$reorder_success = false;

// Handle Cancel Order
if (isset($_GET['cancel'])) {
    $cancel_id = intval($_GET['cancel']);
    $stmt1 = $conn->prepare("DELETE FROM order_items WHERE order_id = ?");
    $stmt1->bind_param("i", $cancel_id);
    $stmt1->execute();

    $stmt2 = $conn->prepare("DELETE FROM orders WHERE order_id = ?");
    $stmt2->bind_param("i", $cancel_id);
    $stmt2->execute();

    header("Location: my_orders.php");
    exit();
}

// Handle Reorder
if (isset($_GET['reorder'])) {
    $reorder_id = intval($_GET['reorder']);

    $stmt = $conn->prepare("SELECT item_id, quantity FROM order_items WHERE order_id = ?");
    $stmt->bind_param("i", $reorder_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    while ($item = $result->fetch_assoc()) {
        if (isset($_SESSION['cart'][$item['item_id']])) {
            $_SESSION['cart'][$item['item_id']] += $item['quantity'];
        } else {
            $_SESSION['cart'][$item['item_id']] = $item['quantity'];
        }
    }

    $reorder_success = true; // Flag to trigger popup
}
?>
<main class="orders-section">
    <h2>My Orders</h2>

    <?php if ($reorder_success): ?>
        <div id="reorder-popup">Items added to your cart!</div>
    <?php endif; ?>

    <?php
    $orders_result = $conn->query("
        SELECT o.order_id, o.total_amount, o.order_date
        FROM orders o
        WHERE o.user_id = $user_id
        ORDER BY o.order_date DESC
    ");
    ?>

    <?php if ($orders_result->num_rows > 0): ?>
        <?php while ($order = $orders_result->fetch_assoc()): ?>
            <div class="order-card">
                <h3>Order #<?php echo $order['order_id']; ?></h3>
                <p>Date: <?php echo date("F j, Y, g:i A", strtotime($order['order_date'])); ?></p>
                <p>Total: ₱<?php echo number_format($order['total_amount'], 2); ?></p>

                <button onclick="document.getElementById('details-<?php echo $order['order_id']; ?>').classList.toggle('show')">View Items</button>

                <div class="order-items" id="details-<?php echo $order['order_id']; ?>">
                    <?php
                    $items_stmt = $conn->prepare("
                        SELECT oi.quantity, oi.price, m.name 
                        FROM order_items oi 
                        JOIN menu_items m ON m.item_id = oi.item_id 
                        WHERE oi.order_id = ?
                    ");
                    $items_stmt->bind_param("i", $order['order_id']);
                    $items_stmt->execute();
                    $items_result = $items_stmt->get_result();
                    ?>
                    <ul>
                        <?php while ($item = $items_result->fetch_assoc()): ?>
                            <li><?php echo htmlspecialchars($item['name']); ?> - <?php echo $item['quantity']; ?> x ₱<?php echo number_format($item['price'], 2); ?></li>
                        <?php endwhile; ?>
                    </ul>
                </div>

                <div class="order-actions">
                    <a href="my_orders.php?cancel=<?php echo $order['order_id']; ?>" onclick="return confirm('Are you sure you want to cancel this order?')">Cancel Order</a>
                    <a href="my_orders.php?reorder=<?php echo $order['order_id']; ?>">Reorder</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>You have no past orders.</p>
    <?php endif; ?>
</main>

<style>
    .orders-section {
        width: 90%;
        max-width: 800px;
        margin: 50px auto;
    }

    .orders-section h2 {
        text-align: center;
        color: #4e54c8;
        margin-bottom: 30px;
    }

    .order-card {
        background: #fff;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
    }

    .order-card h3 {
        color: #4e54c8;
        margin-bottom: 10px;
    }

    .order-card p {
        margin-bottom: 10px;
    }

    .order-card button {
        padding: 8px 12px;
        background: #4e54c8;
        color: #fff;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        margin-bottom: 10px;
    }

    .order-card button:hover {
        background: #3b3fc1;
    }

    .order-items {
        display: none;
        margin-top: 10px;
        padding-left: 20px;
    }

    .order-items.show {
        display: block;
    }

    .order-items ul {
        list-style-type: disc;
    }

    .order-items li {
        margin-bottom: 5px;
    }

    .order-actions {
        margin-top: 10px;
        display: flex;
        gap: 15px;
    }

    .order-actions a {
        color: #fff;
        padding: 6px 10px;
        border-radius: 6px;
        text-decoration: none;
        transition: 0.3s;
    }

    .order-actions a:first-child {
        background: #ff4b5c;
    }

    .order-actions a:first-child:hover {
        background: #e03e50;
    }

    .order-actions a:last-child {
        background: #4e54c8;
    }

    .order-actions a:last-child:hover {
        background: #3b3fc1;
    }

    /* Reorder popup */
    #reorder-popup {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #4e54c8;
        color: #fff;
        padding: 12px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        z-index: 1001;
        opacity: 0;
        animation: fadeInOut 3s forwards;
    }

    @keyframes fadeInOut {
        0% {
            opacity: 0;
            transform: translateY(-10px);
        }

        10% {
            opacity: 1;
            transform: translateY(0);
        }

        90% {
            opacity: 1;
            transform: translateY(0);
        }

        100% {
            opacity: 0;
            transform: translateY(-10px);
        }
    }
</style>