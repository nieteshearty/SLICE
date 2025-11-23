<?php
session_start();
include 'includes/db_connect.php';
include 'includes/header.php';

// Redirect if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all menu items
$stmt = $conn->prepare("SELECT * FROM menu_items ORDER BY category, name");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>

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

        /* ===== PAGE TITLE ===== */
        h2 {
            text-align: center;
            font-size: 32px;
            color: #dc143c;
            margin-bottom: 40px;
            font-weight: 700;
        }

        /* ===== MENU GRID ===== */
        .menu-items {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        /* ===== INDIVIDUAL MENU ITEM ===== */
        .menu-item {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(220, 20, 60, 0.15);
            padding: 20px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            border-top: 4px solid #dc143c;
            position: relative;
        }

        /* ===== CATEGORY BADGE ===== */
        .category-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .category-badge.pizza {
            background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
            color: #fff;
        }

        .category-badge.drinks {
            background: linear-gradient(135deg, #00d4ff 0%, #0099cc 100%);
            color: #fff;
        }

        .category-badge.pasta {
            background: linear-gradient(135deg, #f4a261 0%, #e76f51 100%);
            color: #fff;
        }

        .category-badge.burger {
            background: linear-gradient(135deg, #d4a574 0%, #a67c52 100%);
            color: #fff;
        }

        .category-badge.salad {
            background: linear-gradient(135deg, #52b788 0%, #2d6a4f 100%);
            color: #fff;
        }

        .category-badge.dessert {
            background: linear-gradient(135deg, #d896ff 0%, #b565d8 100%);
            color: #fff;
        }

        .category-badge.coffee {
            background: linear-gradient(135deg, #8b6f47 0%, #5a4a3a 100%);
            color: #fff;
        }

        .category-badge.appetizers {
            background: linear-gradient(135deg, #ff9a56 0%, #ff7e5f 100%);
            color: #fff;
        }

        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(220, 20, 60, 0.3);
        }

        .menu-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .menu-item h3 {
            font-size: 20px;
            color: #dc143c;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .menu-item p {
            font-size: 14px;
            margin-bottom: 10px;
            color: #333;
        }

        .menu-item p.price {
            font-weight: 700;
            font-size: 18px;
            color: #dc143c;
        }

        .menu-item form {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .menu-item input[type="number"] {
            width: 60px;
            padding: 6px;
            border-radius: 6px;
            border: 2px solid #ddd;
            text-align: center;
            transition: all 0.3s ease;
        }

        .menu-item input[type="number"]:focus {
            outline: none;
            border-color: #dc143c;
            box-shadow: 0 0 0 3px rgba(220, 20, 60, 0.1);
        }

        .menu-item button {
            padding: 8px 16px;
            background: linear-gradient(135deg, #dc143c 0%, #8b0000 100%);
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .menu-item button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 20, 60, 0.4);
        }

        /* ===== FOOTER ===== */
        footer {
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            color: #fff;
            margin-top: 50px;
            border-top: 2px solid #dc143c;
        }


        /* ===== RESPONSIVE ===== */
        @media screen and (max-width: 768px) {
            .menu-item img {
                height: 150px;
            }
        }
    </style>

</head>

<body>

    <section id="menu">
        <h2>Our Menu</h2>
        <div class="menu-items">
            <?php while ($row = $result->fetch_assoc()):
                $image = !empty($row['image']) ? $row['image'] : 'assets/images/default.png';
            ?>
                <div class="menu-item">
                    <span class="category-badge <?php echo strtolower($row['category']); ?>">
                        <?php 
                            $categoryEmojis = [
                                'Pizza' => '🍕',
                                'Pasta' => '🍝',
                                'Burger' => '🍔',
                                'Salad' => '🥗',
                                'Dessert' => '🍰',
                                'Drinks' => '🥤',
                                'Coffee' => '☕',
                                'Appetizers' => '🥟'
                            ];
                            $emoji = $categoryEmojis[$row['category']] ?? '';
                            echo $emoji . ' ' . htmlspecialchars($row['category']);
                        ?>
                    </span>
                    <img src="" alt="<?php echo htmlspecialchars($row['name']); ?>">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <p class="price">₱<?php echo number_format($row['price'], 2); ?></p>
                    <form method="post" action="cart.php">
                        <input type="hidden" name="item_id" value="<?php echo $row['item_id']; ?>">
                        <input type="number" name="quantity" value="1" min="1">
                        <button type="submit" name="add_to_cart">Add to Cart</button>
                    </form>

                </div>
                
                
            <?php endwhile; ?>
        </div>
    </section>

</body>

</html>


<?php include 'includes/footer.php'; ?>