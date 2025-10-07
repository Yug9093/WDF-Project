<?php require __DIR__.'/database-config.php'; require_login(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HP Online Store - Home</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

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
        
        .hero-banner img {
            width: 100%;
            height: auto;
            display: block;
        }

        .intro-section {
            padding: 20px 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .product-item {
            border: 1px solid #F2F4F8;
            text-align: center;
            border-radius: 10px;
            background-color: #F2F4F8;
            color: #1C1C1C;
            box-shadow: 0px 4px 5px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .product-item:hover {
            border-color: #C0C0C0;
            background-color: #1A2B4C;
            color: aliceblue;
            box-shadow: 2px 4px 10px rgb(0, 0, 0);
            transform: translateY(-8px) scale(1.04);
        }

        .product-item a {
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            color: black;
        }
        
        .product-item img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        
        .product-item h3 {
            padding: 20px;
            margin: 0;
            background-color: white;
            font-size: 1.2em;
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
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
        
        @media (max-width: 480px) {
            .head {
                flex-direction: column;
                align-items: stretch;
            }
            .search, .button {
                width: 100%;
                box-sizing: border-box;
                text-align: center;
            }
            .intro-section {
                padding: 20px;
            }
        }

        .slider-container {
            position: relative;
            width: 100%;
            overflow: hidden;
        }

        .slider {
            display: flex;
            transition: transform 0.5s ease-in-out;
            height:100%;
        }

        .slide {
            min-width: 100%;
            box-sizing: border-box;
            height: 100%;
            object-fit: cover;
        }

        .prev, .next {
            cursor: pointer;
            position: absolute;
            top: 50%;
            width: auto;
            padding: 16px;
            margin-top: -22px;
            color: white;
            font-weight: bold;
            font-size: 18px;
            transition: 0.6s ease;
            border-radius: 0 3px 3px 0;
            user-select: none;
            background-color: rgba(0,0,0,0.5);
        }

        .next {
            right: 0;
            border-radius: 3px 0 0 3px;
        }

        .prev:hover, .next:hover {
            background-color: rgba(0,0,0,0.8);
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
            <?php if (!empty($_SESSION['is_admin'])): ?>
                <a href="admin.php" class="btn btn-admin" style="margin-left:10px;">Admin</a>
            <?php endif; ?>
            <a href="login.php" class="button">Login/Sign Up</a>
            <a href="logout.php" class="btn btn-danger" style="margin-left:10px;">Logout</a>
            <a href="product.html" class="button">Products</a>
            <a href="cart.html" class="button">Cart</a>
            <a href="support.html" class="button support">Support</a>
            <a href="faq.html" class="button">FAQ</a>
        </div>
    </header>

    <main>
        <div class="slider-container">
            <div class="slider">
                <a href="laptop.html"><img src="home.png" alt="Back to College Sale" class="slide"></a>
                <a href="printers.html"><img src="home2.png" alt="Back to College Sale" class="slide"></a>
                <a href="laptop.html"><img src="home3.png" alt="Back to College Sale" class="slide"></a>
            </div>
            <button class="prev" onclick="moveSlide(-1)">&#10094;</button>
            <button class="next" onclick="moveSlide(1)">&#10095;</button>
        </div>
        
        <div class="intro-section">
            <h1>Hey there!</h1>
            <hr>
            <h2>What can we help you find today?</h2>
        </div>

        <div class="product-grid">
            <div class="product-item">
                <a href="printers.html">
                    <img src="printer.jpeg" alt="A modern HP printer">
                    <h3>Printers</h3>
                </a>
            </div>
            <div class="product-item">
                <a href="laptop.html">
                    <img src="pcs.jpeg" alt="An HP laptop on a desk">
                    <h3>PCs</h3>
                </a>
            </div>
            <div class="product-item">
                <a href="accessories.html">
                    <img src="acc.jpeg" alt="An HP monitor and accessories">
                    <h3>Monitors and Accessories</h3>
                </a>
            </div>
        </div>
    </main>

    <footer>
        <h5>©2025 HP Development Company, L.P. The information contained herein is subject to change without notice.</h5>
    </footer>

    <script>
        let slideIndex = 0;
        showSlides();

        function moveSlide(n) {
          slideIndex += n;
          showSlides();
        }

        function showSlides() {
          const slides = document.querySelectorAll('.slide');
          const slider = document.querySelector('.slider');
          if (slideIndex >= slides.length) {slideIndex = 0}
          if (slideIndex < 0) {slideIndex = slides.length - 1}
          slider.style.transform = `translateX(${-slideIndex * 100}%)`;
        }
    </script>
</body>
</html>