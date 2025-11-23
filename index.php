<?php
include 'includes/header.php';
include 'includes/db_connect.php'; // Only include once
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

/* ===== HERO SECTION ===== */
.hero {
    text-align: center;
    padding: 100px 20px 50px;
    background: url('assets/images/hero.png') center/cover no-repeat;
    color: #fff;
}

.hero h1 {
    font-size: 3rem;
    margin-bottom: 20px;
}

.hero p {
    font-size: 1.2rem;
    margin-bottom: 30px;
}

.hero .btn {
    padding: 12px 30px;
    background: linear-gradient(135deg, #dc143c 0%, #8b0000 100%);
    color: #fff;
    font-weight: bold;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.hero .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(220, 20, 60, 0.4);
}

/* ===== ABOUT HERO ===== */
.about-hero {
    text-align: center;
    padding: 100px 20px;
    background: url('assets/images/about.png') center/cover no-repeat;
    color: #fff;
}

.about-hero h1 {
    font-size: 3rem;
    margin-bottom: 20px;
}

.about-hero p {
    font-size: 1.2rem;
}

/* ===== OUR STORY ===== */
.our-story {
    max-width: 900px;
    margin: 50px auto;
    padding: 0 20px;
    text-align: center;
}

.our-story h2 {
    font-size: 2rem;
    margin-bottom: 20px;
    color: #dc143c;
    font-weight: 700;
}

.our-story p {
    font-size: 1rem;
    line-height: 1.8;
    color: #fff;
}

/* ===== OUR VALUES / TEAM ===== */
.our-values {
    max-width: 1200px;
    margin: 50px auto;
    padding: 0 20px;
    text-align: center;
}

.our-values h2 {
    font-size: 2rem;
    margin-bottom: 40px;
    color: #dc143c;
    font-weight: 700;
}

.values-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 30px;
}

.value {
    background-color: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(220, 20, 60, 0.2);
    transition: all 0.3s ease;
    border-top: 4px solid #dc143c;
}

.value:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(220, 20, 60, 0.3);
}

.value h3 {
    font-size: 1.2rem;
    margin-bottom: 10px;
    color: #dc143c;
    font-weight: 700;
}

.value p {
    font-size: 1rem;
    color: #333;
}

/* ===== FEATURED & MENU ===== */
.featured, #menu {
    padding: 50px 20px;
    max-width: 1200px;
    margin: auto;
}

.featured h2, #menu h2 {
    text-align: center;
    margin-bottom: 40px;
    font-size: 2rem;
    color: #dc143c;
    font-weight: 700;
}

.featured .items, .menu-items {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 30px;
}

.featured .item, .menu-item {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(220, 20, 60, 0.2);
    padding: 20px;
    text-align: center;
    transition: all 0.3s ease;
    border-top: 4px solid #dc143c;
}

.featured .item:hover, .menu-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(220, 20, 60, 0.3);
}

.featured .item img, .menu-item img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 15px;
}

.featured .item h3, .menu-item h3 {
    font-size: 1.2rem;
    margin-bottom: 10px;
    color: #dc143c;
    font-weight: 700;
}

.featured .item p, .menu-item p {
    font-size: 1rem;
    margin-bottom: 15px;
    color: #333;
}

/* ===== MENU FORM ===== */
.menu-item form {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.menu-item input[type="number"] {
    width: 60px;
    padding: 5px;
    border: 2px solid #ddd;
    border-radius: 5px;
    text-align: center;
    transition: all 0.3s ease;
}

.menu-item input[type="number"]:focus {
    outline: none;
    border-color: #dc143c;
    box-shadow: 0 0 0 3px rgba(220, 20, 60, 0.1);
}

.menu-item button {
    padding: 8px 15px;
    background: linear-gradient(135deg, #dc143c 0%, #8b0000 100%);
    color: #fff;
    border: none;
    border-radius: 5px;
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
@media(max-width: 768px){
    header {
        flex-direction: column;
        gap: 15px;
    }

    .hero h1,
    .about-hero h1 {
        font-size: 2.2rem;
    }

    .hero p,
    .about-hero p {
        font-size: 1rem;
    }

    .featured .items,
    .menu-items {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    }
}

</style>

<main>
    <!-- HERO SECTION -->
    <section class="hero">
        <h1>Welcome to Slice & Sip!</h1>
        <p>Delicious pizzas and drinks delivered to your door.</p>
        <a href="menu.php" class="btn">Order Now</a>
    </section>

    <!-- ABOUT HERO -->
    <section class="about-hero">
        <h1>About Slice & Sip</h1>
        <p>Bringing delicious pizzas and refreshing drinks straight to your door.</p>
    </section>

    <!-- OUR STORY -->
    <section class="our-story">
        <h2>Our Story</h2>
        <p>
            Slice & Sip started with a simple idea: to bring freshly baked pizzas and delightful beverages to everyone’s doorstep.
            We combine quality ingredients, passion for flavor, and fast delivery to ensure every bite is memorable.
        </p>
    </section>

    <!-- OUR VALUES -->
    <section class="our-values">
        <h2>Our Values</h2>
        <div class="values-grid">
            <div class="value">
                <h3>Quality</h3>
                <p>We use only the freshest ingredients to make every pizza and drink taste amazing.</p>
            </div>
            <div class="value">
                <h3>Freshness</h3>
                <p>Every order is prepared on demand, ensuring the freshest experience for our customers.</p>
            </div>
            <div class="value">
                <h3>Fast Delivery</h3>
                <p>We value your time! Our team ensures your order reaches you hot and fresh.</p>
            </div>
            <div class="value">
                <h3>Customer Satisfaction</h3>
                <p>Your happiness is our priority. We strive to provide the best service and food quality.</p>
            </div>
        </div>
    </section>

    <!-- FEATURED ITEMS -->
    <section class="featured">
        <h2>Featured Items</h2>
        <div class="items">
            <?php
            $stmt = $conn->prepare("SELECT * FROM menu_items ORDER BY item_id ASC LIMIT 4");
            $stmt->execute();
            $result = $stmt->get_result();
            while($row = $result->fetch_assoc()):
                $image = !empty($row['image']) ? $row['image'] : '';
            ?>
            <div class="item">
                <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p>₱<?php echo number_format($row['price'],2); ?></p>
                <a href="#menu" class="btn">Order</a>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- FULL MENU -->
    <section id="menu">
        <h2>Our Menu</h2>
        <div class="menu-items">
            <?php
            $stmt = $conn->prepare("SELECT * FROM menu_items ORDER BY category, name");
            $stmt->execute();
            $result = $stmt->get_result();
            while($row = $result->fetch_assoc()):
                $image = !empty($row['image']) ? $row['image'] : '';
            ?>
            <div class="menu-item">
                <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p><?php echo htmlspecialchars($row['description']); ?></p>
                <p>₱<?php echo number_format($row['price'], 2); ?></p>
                <form method="post" action="cart.php">
                    <input type="hidden" name="item_id" value="<?php echo $row['item_id']; ?>">
                    <input type="number" name="quantity" value="1" min="1">
                    <button type="submit" name="add_to_cart">Add to Cart</button>
                </form>
            </div>
            <?php endwhile; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
