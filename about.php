<?php include 'includes/header.php'; ?>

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

/* ===== FOOTER ===== */
footer {
    text-align: center;
    padding: 20px;
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    color: #fff;
    border-top: 2px solid #dc143c;
}

/* ===== RESPONSIVE ===== */
@media(max-width: 768px){
    .about-hero h1 {
        font-size: 2.2rem;
    }

    .about-hero p {
        font-size: 1rem;
    }

    .header nav ul {
        flex-direction: column;
        gap: 10px;
    }
}

</style>
<main>
    <!-- HERO SECTION -->
    <section class="about-hero">
        <h1>About Slice & Sip</h1>
        <p>Bringing delicious pizzas and refreshing drinks straight to your door.</p>
    </section>

    <!-- OUR STORY SECTION -->
    <section class="our-story">
        <h2>Our Story</h2>
        <p>
            Slice & Sip started with a simple idea: to bring freshly baked pizzas and delightful beverages to everyone’s doorstep.
            We combine quality ingredients, passion for flavor, and fast delivery to ensure every bite is memorable.
        </p>
    </section>

    <!-- OUR VALUES / TEAM SECTION -->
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
</main>

<?php include 'includes/footer.php'; ?>
