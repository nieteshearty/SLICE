<?php
include 'includes/db_connect.php';
include 'includes/header.php';

if(isset($_POST['send_message'])){
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contact_messages (fullname, email, subject, message) 
            VALUES ('$fullname', '$email', '$subject', '$message')";

    if($conn->query($sql)){
        $success = "Your message has been sent successfully!";
    } else {
        $error = "Failed to send message. Please try again.";
    }
}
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
.contact-hero {
    text-align: center;
    padding: 100px 20px;
    background: url('assets/images/contact.png') center/cover no-repeat;
    color: #fff;
}

.contact-hero h1 {
    font-size: 3rem;
    margin-bottom: 20px;
    color: black;
}

.contact-hero p {
    font-size: 1.2rem;
    color: black;
}

/* ===== CONTACT FORM ===== */
.contact-form-section {
    max-width: 700px;
    margin: 50px auto;
    padding: 0 20px;
    text-align: center;
}

.contact-form-section h2 {
    font-size: 2rem;
    margin-bottom: 30px;
    color: #dc143c;
    font-weight: 700;
}

.contact-form-section form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.contact-form-section input,
.contact-form-section textarea {
    padding: 12px 15px;
    border: 2px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
    background: #fff;
    color: #333;
    transition: all 0.3s ease;
}

.contact-form-section input:focus,
.contact-form-section textarea:focus {
    outline: none;
    border-color: #dc143c;
    box-shadow: 0 0 0 3px rgba(220, 20, 60, 0.1);
}

.contact-form-section button {
    padding: 12px;
    background: linear-gradient(135deg, #dc143c 0%, #8b0000 100%);
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.3s ease;
}

.contact-form-section button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(220, 20, 60, 0.4);
}

/* Success & Error Messages */
.success {
    color: #4caf50;
    margin-bottom: 15px;
    background: rgba(76, 175, 80, 0.1);
    padding: 10px;
    border-radius: 6px;
    border-left: 4px solid #4caf50;
}

.error {
    color: #dc143c;
    margin-bottom: 15px;
    background: #ffe0e0;
    padding: 10px;
    border-radius: 6px;
    border-left: 4px solid #dc143c;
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
    .contact-hero h1 {
        font-size: 2.2rem;
    }

    .contact-hero p {
        font-size: 1rem;
    }
}

</style>

<main>
    <section class="contact-hero">
        <h1>Contact Us</h1>
        <p>Have questions or feedback? We’d love to hear from you!</p>
    </section>

    <section class="contact-form-section">
        <h2>Send Us a Message</h2>

        <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

        <form method="post">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="subject" placeholder="Subject" required>
            <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
            <button type="submit" name="send_message">Send Message</button>
        </form>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
