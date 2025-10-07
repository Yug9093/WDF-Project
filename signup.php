<?php
session_start();
if (isset($_SESSION['errors'])) {
  echo '<div class="alert alert-danger"><ul>';
  foreach ($_SESSION['errors'] as $error) {
    echo '<li>' . htmlspecialchars($error) . '</li>';
  }
  echo '</ul></div>';
  unset($_SESSION['errors']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - HP Store</title>
    <style>
        body {
            margin: 0;
            background-color: #FFFFFF;
            color: #1F1F1F;
            font-family: 'Poppins', sans-serif;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 30px;
            background-color: #F0F4FC;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo img {
            height: 50px;
            display: block;
        }

        .head {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }

        .search {
            border: 2px solid #ccc;
            font-size: 15px;
            padding: 7px;
            border-radius: 6px;
            background-color: rgba(241, 235, 235, 0.753);
            min-width: 200px;
        }

        .button {
            border: none;
            padding: 9px 15px;
            font-size: 15px;
            border-radius: 4px;
            background-color: #0066CC;
            color: white;
            cursor: pointer;
            transition: 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .button:hover {
            background-color: #0056b3;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.2);
            transform: translateY(-2px);
        }
        
        .head a {
            text-decoration: none;
        }
        .signup-container { 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            flex-grow: 1; 
            padding: 20px; 
        }
        .signup-form { 
            width: 90%; 
            max-width: 400px; 
            padding: 30px; 
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1); 
            border-radius: 10px; 
            text-align: center; 
            background-color: #ecf2ff; 
        }
        .signup-form h1 { margin-bottom: 25px; }
        .input-field { 
            text-align: left; 
            font-size: 16px; 
            width: 100%; 
            padding: 12px; 
            margin-bottom: 15px; 
            border-radius: 8px; 
            border: 1px solid #17C1E8; 
            background-color: white; 
            box-sizing: border-box; 
        }
        .submit-btn { 
            font-size: 18px; 
            border-radius: 30px; 
            padding: 12px 30px; 
            background-color: #0066CC; 
            color: white; 
            border: none; 
            cursor: pointer; 
            transition: 0.3s ease; 
            width: 100%; 
            margin-top: 10px; 
        }
        .submit-btn:hover { 
            background-color: #0056b3; 
            box-shadow: 0px 4px 12px rgba(0, 102, 204, 0.4); 
        }
        .login-link { margin-top: 25px; }
        footer {
            background-color: black;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }
        @media (max-width: 768px) { header { flex-direction: column; } }
    </style>
</head>

<body>
    <header>
        <div class="logo">
            <a href="home.php"><img src="hp.png" alt="logo"></a>
        </div>
        <div class="head">
            <input type="text" placeholder="🔍What are you looking for?" class="search">
            <a href="login.php" class="button">Login</a>
            <a href="product.html" class="button">Products</a>
            <a href="cart.html" class="button">Cart</a>
            <a href="support.html" class="button support">Support</a>
            <a href="faq.html" class="button">FAQ</a>
        </div>
    </header>

    <div class="signup-container">
        <div class="signup-form">
            <h1>Create Account</h1>
            <form action="register-process.php" method="POST">
                <input type="text" name="name" placeholder="Enter Your Full Name" class="input-field" required>
                <input type="tel" pattern="^\d{10}$" name="phone" title="Please enter a 10-digit mobile number" placeholder="Enter 10-Digit Mobile No." class="input-field" required>
                <input type="email" name="email" id="Email" placeholder="Enter Your Email" class="input-field" required>
                <input type="password" name="password" id="password" placeholder="Create Password" class="input-field" required>
                <input type="password" name="repassword" id="repassword" placeholder="Re-Enter Password" class="input-field" required>
                <button type="submit" class="submit-btn" onsubmit="this.validatePassword()">Sign Up</button>
                <h3 class="login-link">
                    Already have an account?
                    <a href="login.html">Login</a>
                </h3>
            </form>
        </div>
        <br><br><br>
    </div>
    
    <footer>
        <h5>©2025 HP Development Company, L.P. The information contained herein is subject to change without notice.</h5>
    </footer>

    <script>
    function validatePassword(){
        const email = document.getElementById("Email").value;
        const password = document.getElementById("password").value;
        const rePassword = document.getElementById("repassword").value;
        
        // Regex for: 8-15 chars, at least one lowercase, one uppercase, one digit, one special character
        let regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@.#$!%*?&])[A-Za-z\d@.#$!%*?&]{8,15}$/;
        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailRegex.test(email)) {
            alert("Please enter a valid email address (e.g. username@example.com)");
            return false;
        }
        if (password.length < 8) {
            alert("Password must be at least 8 characters long.");
            return false;
        }

        if (!regex.test(password)) {
            alert("Password is not strong enough. It must contain at least one lowercase letter, one uppercase letter, one number, and one special character (@, #, $, !, %, *, ?, &).");
            return false;
        }
        if (password !== rePassword) {
            alert("Passwords do not match. Please re-enter.");
            return false;
        }
        
        // If all checks pass
        alert("Sign up successful!");
        return true;
    }
    </script>
</body>
</html>