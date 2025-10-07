<?php
session_start();
if (isset($_SESSION['email'])) {
    header("Location: home.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HP Store</title>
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

        .login_container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-grow: 1;
            padding: 20px;
        }

        .login-form {
            width: 90%;
            max-width: 400px;
            padding: 30px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            text-align: center;
            background-color: #ecf2ff;
        }
        
        .login-form h1 {
            margin-bottom: 25px;
        }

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

        .forgot-password {
            border: none;
            background: none;
            cursor: pointer;
            color: #0066CC;
            text-decoration: underline;
            margin-top: 15px;
            display: inline-block;
        }
        
        .signup-link {
            margin-top: 25px;
        }

        footer {
            background-color: black;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="logo">
            <a href="home.php"><img src="hp.png" alt="logo"></a>
        </div>
        <div class="head">
            <label>
                <input type="text" placeholder="🔍What are you looking for?" class="search">
            </label>
            <a href="signup.php" class="button">Sign Up</a>
            <a href="product.html" class="button">Products</a>
            <a href="cart.html" class="button">Cart</a>
            <a href="support.html" class="button support">Support</a>
            <a href="faq.html" class="button">FAQ</a>
        </div>
    </header>

    <div class="login_container">
        <div class="login-form">
            <h1>Login</h1>
            <form action="login_process.php" method="POST">
                <input type="email" name="email" id="Email" placeholder="Enter Your Email" class="input-field" required>
                <input type="password" name="password" placeholder="Enter Your Password" class="input-field" required>
                <button type="button" class="forgot-password">Forgot Password?</button>
                <br><br>
                <button type="submit" name="login" class="submit-btn">Login</button>
                <h3 class="signup-link">
                    Not Registered?
                    <a href="signup.php">Sign Up</a>
                </h3>
            </form>
        </div>
    </div>

    <footer>
        <h5>©2025 HP Development Company, L.P. The information contained herein is subject to change without notice.</h5>
    </footer>

    <script>
    function validateEmail(){
        const email = document.getElementById("Email").value;

        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailRegex.test(email)) {
            alert("Please enter a valid email address (e.g. username@example.com)");
            return false;
        }

        alert("Login successful!");
        return true;
    }
    </script>
</body>
</html>