<?php 
session_start(); 
// Initialize cart if not exists 
if (!isset($_SESSION['cart'])) { 
    $_SESSION['cart'] = array(); 
} 
?> 

<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <title>Men’s Essentials | Shop</title> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
</head>
<body>

</body>
</html>


    <style>
        :root {
            --primary: #1a1f36;
            --accent: #f4c542;
            --bg-light: #f8f8f8;
            --text-dark: #222;
            --text-light: #777;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            background: linear-gradient(135deg, #f7f7f7, #ffffff);
            color: var(--text-dark);
        }

        /* Header & Navbar */
        header {
            background-color: var(--primary);
            color: white;
            padding-bottom: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .top-bar {
            background-color: var(--accent);
            color: var(--primary);
            text-align: center;
            padding: 8px 0;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .main-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
        }

        .main-nav .logo {
            font-size: 1.8em;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .main-nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 30px;
        }

        .main-nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .main-nav a:hover {
            color: var(--accent);
        }

        /* Section Title */
        .section-title {
            text-align: center;
            margin-top: 50px;
            font-size: 2.2em;
            font-weight: 700;
            color: var(--primary);
        }

        /* Product Grid */
        .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            padding: 50px 80px;
        }

        .product {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            text-align: center;
            padding-bottom: 20px;
            transition: all 0.3s ease;
        }

        .product:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .product img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .product h3 {
            margin: 15px 0 10px;
            font-size: 1.2em;
            font-weight: 600;
            color: var(--primary);
        }

        .product .price {
            color: var(--accent);
            font-weight: 700;
            font-size: 1.1em;
            margin-bottom: 10px;
        }

        select.size, input.quantity {
            padding: 8px;
            margin: 5px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
            outline: none;
            transition: all 0.2s;
        }

        select.size:focus, input.quantity:focus {
            border-color: var(--accent);
        }

        .add-to-cart {
            margin-top: 10px;
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .add-to-cart:hover {
            background-color: var(--accent);
            color: var(--primary);
            transform: scale(1.05);
        }

        /* Footer */
        footer {
            background-color: var(--primary);
            color: white;
            text-align: center;
            padding: 25px 0;
            margin-top: 60px;
            font-size: 0.9em;
        }

        @media (max-width: 768px) {
            .main-nav {
                flex-direction: column;
                gap: 10px;
            }

            .products {
                padding: 20px;
                gap: 20px;
            }

            .product img {
                height: 200px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="top-bar">
        <span>FREE SHIPPING AND RETURNS</span>
    </div>

    <nav class="main-nav">
        <div class="logo">Men’s Essentials</div>
        <ul>
            <li><a href="index.php">HOME</a></li>
            <li><a href="cart.php">CART
                <?php if (isset($_SESSION['cart'])): ?>
                    <span id="cart-count">(<?php echo count($_SESSION['cart']); ?>)</span>
                <?php else: ?>
                    <span id="cart-count">(0)</span>
                <?php endif; ?>
            </a></li>
            <?php if (isset($_SESSION['username'])): ?>
                <li><a href="logout.php">LOGOUT</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

    <main>
        <h2 class="section-title">All Products</h2>
        <div class="products">
            <!-- Product 1: Shirt -->
            <div class="product">
                <img src="image/shirt1.jpg" alt="Stylish Shirt">
                <h3>Stylish Shirt</h3>
                <p class="price">₱500</p>
                <select class="size">
                    <option value="S">Small</option>
                    <option value="M">Medium</option>
                    <option value="L">Large</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="1">
                    <input type="hidden" name="product_name" value="Stylish Shirt">
                    <input type="hidden" name="product_price" value="500">
                    <input type="hidden" name="product_image" value="image/shirt1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 2: Pants -->
            <div class="product">
                <img src="image/pants1.jpg" alt="Slim Pants">
                <h3>Slim Pants</h3>
                <p class="price">₱700</p>
                <select class="size">
                    <option value="S">Small</option>
                    <option value="M">Medium</option>
                    <option value="L">Large</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="2">
                    <input type="hidden" name="product_name" value="Slim Pants">
                    <input type="hidden" name="product_price" value="700">
                    <input type="hidden" name="product_image" value="image/pants1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 3: Belt -->
            <div class="product">
                <img src="image/belt1.jpg" alt="Leather Belt">
                <h3>Leather Belt</h3>
                <p class="price">₱350</p>
                <select class="size">
                    <option value="S">Small</option>
                    <option value="M">Medium</option>
                    <option value="L">Large</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="3">
                    <input type="hidden" name="product_name" value="Leather Belt">
                    <input type="hidden" name="product_price" value="350">
                    <input type="hidden" name="product_image" value="image/belt1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 4: Shoes -->
            <div class="product">
                <img src="image/shoes1.jpg" alt="Casual Shoes">
                <h3>Casual Shoes</h3>
                <p class="price">₱1,200</p>
                <select class="size">
                    <option value="40">40</option>
                    <option value="41">41</option>
                    <option value="42">42</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="4">
                    <input type="hidden" name="product_name" value="Casual Shoes">
                    <input type="hidden" name="product_price" value="1200">
                    <input type="hidden" name="product_image" value="image/shoes1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 5: Slippers -->
            <div class="product">
                <img src="image/slippers1.jpg" alt="Flip-Flop Slippers">
                <h3>Flip-Flop Slippers</h3>
                <p class="price">₱250</p>
                <select class="size">
                    <option value="M">Medium</option>
                    <option value="L">Large</option>
                    <option value="XL">XL</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="5">
                    <input type="hidden" name="product_name" value="Flip-Flop Slippers">
                    <input type="hidden" name="product_price" value="250">
                    <input type="hidden" name="product_image" value="image/slippers1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 6: Cap -->
            <div class="product">
                <img src="image/cap1.jpg" alt="Baseball Cap">
                <h3>Baseball Cap</h3>
                <p class="price">₱300</p>
                <select class="size">
                    <option value="OS">One Size</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="6">
                    <input type="hidden" name="product_name" value="Baseball Cap">
                    <input type="hidden" name="product_price" value="300">
                    <input type="hidden" name="product_image" value="image/cap1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 7: Socks -->
            <div class="product">
                <img src="image/socks1.jpg" alt="Cotton Socks">
                <h3>Cotton Socks (3-Pack)</h3>
                <p class="price">₱200</p>
                <select class="size">
                    <option value="M">Medium</option>
                    <option value="L">Large</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="7">
                    <input type="hidden" name="product_name" value="Cotton Socks (3-Pack)">
                    <input type="hidden" name="product_price" value="200">
                    <input type="hidden" name="product_image" value="image/socks1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 8: Hoodie -->
            <div class="product">
                <img src="image/hoodie1.jpg" alt="Graphic Hoodie">
                <h3>Graphic Hoodie</h3>
                <p class="price">₱850</p>
                <select class="size">
                    <option value="M">Medium</option>
                    <option value="L">Large</option>
                    <option value="XL">XL</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="8">
                    <input type="hidden" name="product_name" value="Graphic Hoodie">
                    <input type="hidden" name="product_price" value="850">
                    <input type="hidden" name="product_image" value="image/hoodie1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 9: Polo -->
            <div class="product">
                <img src="image/polo1.jpg" alt="Polo Shirt">
                <h3>Polo Shirt</h3>
                <p class="price">₱600</p>
                <select class="size">
                    <option value="M">Medium</option>
                    <option value="L">Large</option>
                    <option value="XL">XL</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="9">
                    <input type="hidden" name="product_name" value="Polo Shirt">
                    <input type="hidden" name="product_price" value="600">
                    <input type="hidden" name="product_image" value="image/polo1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 10: Jacket -->
            <div class="product">
                <img src="image/jacket1.jpg" alt="Denim Jacket">
                <h3>Denim Jacket</h3>
                <p class="price">₱1,500</p>
                <select class="size">
                    <option value="M">Medium</option>
                    <option value="L">Large</option>
                    <option value="XL">XL</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="10">
                    <input type="hidden" name="product_name" value="Denim Jacket">
                    <input type="hidden" name="product_price" value="1500">
                    <input type="hidden" name="product_image" value="image/jacket1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 11: Trouser -->
            <div class="product">
                <img src="image/trouser1.jpg" alt="Chino Trousers">
                <h3>Chino Trousers</h3>
                <p class="price">₱750</p>
                <select class="size">
                    <option value="30">30</option>
                    <option value="32">32</option>
                    <option value="34">34</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="11">
                    <input type="hidden" name="product_name" value="Chino Trousers">
                    <input type="hidden" name="product_price" value="750">
                    <input type="hidden" name="product_image" value="image/trouser1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 12: Denim Jeans -->
            <div class="product">
                <img src="image/jeans1.jpg" alt="Slim Fit Jeans">
                <h3>Slim Fit Jeans</h3>
                <p class="price">₱900</p>
                <select class="size">
                    <option value="30">30</option>
                    <option value="32">32</option>
                    <option value="34">34</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="12">
                    <input type="hidden" name="product_name" value="Slim Fit Jeans">
                    <input type="hidden" name="product_price" value="900">
                    <input type="hidden" name="product_image" value="image/jeans1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 13: Bag -->
            <div class="product">
                <img src="image/bag1.jpg" alt="Backpack">
                <h3>Backpack</h3>
                <p class="price">₱1,100</p>
                <select class="size">
                    <option value="OS">One Size</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="13">
                    <input type="hidden" name="product_name" value="Backpack">
                    <input type="hidden" name="product_price" value="1100">
                    <input type="hidden" name="product_image" value="image/bag1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 14: Watch -->
            <div class="product">
                <img src="image/watch1.jpg" alt="Rolex Watch">
                <h3>Rolex Watch</h3>
                <p class="price">₱1,800</p>
                <select class="size">
                    <option value="OS">One Size</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="14">
                    <input type="hidden" name="product_name" value="Analog Watch">
                    <input type="hidden" name="product_price" value="1800">
                    <input type="hidden" name="product_image" value="image/watch1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 15: Sneakers -->
            <div class="product">
                <img src="image/sneakers1.jpg" alt="Running Sneakers">
                <h3>Running Sneakers</h3>
                <p class="price">₱2,200</p>
                <select class="size">
                    <option value="40">40</option>
                    <option value="41">41</option>
                    <option value="42">42</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="15">
                    <input type="hidden" name="product_name" value="Running Sneakers">
                    <input type="hidden" name="product_price" value="2200">
                    <input type="hidden" name="product_image" value="image/sneakers1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 16: Leather Shoes -->
            <div class="product">
                <img src="image/leathershoes1.jpg" alt="Formal Leather Shoes">
                <h3>Formal Leather Shoes</h3>
                <p class="price">₱2,500</p>
                <select class="size">
                    <option value="40">40</option>
                    <option value="41">41</option>
                    <option value="42">42</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="16">
                    <input type="hidden" name="product_name" value="Formal Leather Shoes">
                    <input type="hidden" name="product_price" value="2500">
                    <input type="hidden" name="product_image" value="image/leathershoes1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 17: Sunglasses -->
            <div class="product">
                <img src="image/sunglasses1.jpg" alt="Aviator Sunglasses">
                <h3>Aviator Sunglasses</h3>
                <p class="price">₱500</p>
                <select class="size">
                    <option value="OS">One Size</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="17">
                    <input type="hidden" name="product_name" value="Aviator Sunglasses">
                    <input type="hidden" name="product_price" value="500">
                    <input type="hidden" name="product_image" value="image/sunglasses1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 18: Wallet -->
            <div class="product">
                <img src="image/wallet1.jpg" alt="Leather Wallet">
                <h3>Leather Wallet</h3>
                <p class="price">₱450</p>
                <select class="size">
                    <option value="OS">One Size</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="18">
                    <input type="hidden" name="product_name" value="Leather Wallet">
                    <input type="hidden" name="product_price" value="450">
                    <input type="hidden" name="product_image" value="image/wallet1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 19: Tie -->
            <div class="product">
                <img src="image/tie1.jpg" alt="Silk Tie">
                <h3>Silk Tie</h3>
                <p class="price">₱300</p>
                <select class="size">
                    <option value="OS">One Size</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="19">
                    <input type="hidden" name="product_name" value="Silk Tie">
                    <input type="hidden" name="product_price" value="300">
                    <input type="hidden" name="product_image" value="image/tie1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>

            <!-- Product 20: Jacket (Bomber) -->
            <div class="product">
                <img src="image/bomber1.jpg" alt="Bomber Jacket">
                <h3>Bomber Jacket</h3>
                <p class="price">₱1,300</p>
                <select class="size">
                    <option value="M">Medium</option>
                    <option value="L">Large</option>
                    <option value="XL">XL</option>
                </select>
                <input type="number" class="quantity" min="1" value="1">
                <form method="post" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="20">
                    <input type="hidden" name="product_name" value="Bomber Jacket">
                    <input type="hidden" name="product_price" value="1300">
                    <input type="hidden" name="product_image" value="image/bomber1.jpg">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Men's Essentials. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>