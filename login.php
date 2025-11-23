<?php
session_start();
include 'includes/db_connect.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $remember = isset($_POST['remember']); // Remember Me checkbox

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];

            // Set cookie if Remember Me is checked
            if ($remember) {
                setcookie("user_email", $email, time() + (86400 * 30), "/"); // 30 days
            }

            header("Location: index.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "Email not found.";
    }
}
?>

<main class="login-section">
    <h2>Login</h2>

    <form method="post" class="login-form">
        <input type="email" name="email" placeholder="Email" value="<?php echo isset($_COOKIE['user_email']) ? $_COOKIE['user_email'] : ''; ?>" required>
        <input type="password" name="password" placeholder="Password" required>

        <div class="options">
            <label><input type="checkbox" name="remember"> Remember Me</label>
            <a href="forgot_password.php">Forgot Password?</a>
        </div>

        <button type="submit" name="login">Login</button>
    </form>

    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <p class="register-link">Don't have an account? <a href="register.php">Register here</a></p>
    <a href="admin/admin_login.php" class="btn-floating">Admin</a>

</main>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.login-section {
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(220, 20, 60, 0.2);
    width: 100%;
    max-width: 400px;
    text-align: center;
    border-top: 4px solid #dc143c;
}

.login-section h2 {
    color: #dc143c;
    margin-bottom: 30px;
    font-size: 28px;
    font-weight: 700;
}

.login-form input[type="email"],
.login-form input[type="password"] {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 2px solid #ddd;
    font-size: 14px;
    transition: all 0.3s ease;
}

.login-form input[type="email"]:focus,
.login-form input[type="password"]:focus {
    outline: none;
    border-color: #dc143c;
    box-shadow: 0 0 0 3px rgba(220, 20, 60, 0.1);
}

.options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    font-size: 14px;
}

.options label {
    display: flex;
    align-items: center;
    gap: 5px;
}

.options a {
    text-decoration: none;
    color: #dc143c;
    transition: color 0.3s;
    font-weight: 600;
}

.options a:hover {
    color: #8b0000;
}

.login-form button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, #dc143c 0%, #8b0000 100%);
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.login-form button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(220, 20, 60, 0.5);
}

p.error {
    color: #dc143c;
    margin-top: 15px;
    font-size: 14px;
    background: #ffe0e0;
    padding: 10px;
    border-radius: 6px;
    border-left: 4px solid #dc143c;
}

.register-link {
    margin-top: 20px;
    font-size: 14px;
}

.register-link a {
    color: #dc143c;
    text-decoration: none;
    font-weight: 600;
}

.register-link a:hover {
    color: #8b0000;
}

/* Floating Admin Button */
.btn-floating {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background: linear-gradient(135deg, #dc143c 0%, #8b0000 100%);
    color: white;
    padding: 15px 22px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: bold;
    font-size: 14px;
    box-shadow: 0 8px 20px rgba(220, 20, 60, 0.4);
    transition: all 0.3s ease;
}

.btn-floating:hover {
    transform: scale(1.08);
    box-shadow: 0 12px 25px rgba(220, 20, 60, 0.6);
}

</style>
