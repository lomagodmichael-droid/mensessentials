<?php
session_start(); // Start the session if you want to use user login status later
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Men's Essentials Hub - Home</title>
  <style>
    /* General Styles */
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      color: #222;
      background: linear-gradient(180deg, #f4efe9 0%, #f0ece7 50%, #ece8e3 100%);
      background-attachment: fixed;
      line-height: 1.6;
    }

    .container {
      width: 85%;
      margin: auto;
      overflow: hidden;
    }

    /* Top Banner */
    #top-banner {
      background: linear-gradient(90deg, #d4af37, #c38f24);
      color: #fff;
      padding: 10px 0;
      text-align: center;
      font-weight: 600;
      letter-spacing: 0.5px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    /* Header */
    header {
      background: #1f1f1f;
      color: #fff;
      padding: 20px 0;
      border-bottom: 3px solid #d4af37;
      box-shadow: 0 3px 10px rgba(0,0,0,0.3);
    }

    header .container {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    #branding h1 {
      margin: 0;
      font-size: 2.2em;
      letter-spacing: 1px;
    }

    #branding .highlight {
      color: #d4af37;
    }

    nav ul {
      list-style: none;
      margin: 0;
      padding: 0;
    }

    nav ul li {
      display: inline-block;
      margin-left: 20px;
    }

    nav ul li a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    nav ul li a:hover,
    nav ul li.current a {
      color: #d4af37;
    }

    /* Showcase */
    #showcase {
      min-height: 480px;
      background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
                  url('image/elegant_mens_bg.jpg') no-repeat center center/cover;
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      text-align: center;
      padding: 60px 20px;
      box-shadow: 0 8px 15px rgba(0,0,0,0.3);
    }

    #showcase h1 {
      font-size: 3.5em;
      margin: 0;
      text-shadow: 2px 2px 5px rgba(0,0,0,0.6);
      letter-spacing: 1px;
    }

    #showcase p {
      font-size: 1.3em;
      max-width: 700px;
      margin: 20px auto;
      color: #f0f0f0;
    }

    .shop-now-button {
      display: inline-block;
      padding: 14px 35px;
      background: #d4af37;
      color: #fff;
      border-radius: 50px;
      text-decoration: none;
      font-weight: bold;
      font-size: 1.1em;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      transition: all 0.3s ease;
    }

    .shop-now-button:hover {
      background: #c19a2e;
      transform: scale(1.05);
    }

    /* Middle Content Area */
    main {
      background: #fff;
      margin: 40px auto;
      padding: 40px 30px;
      border-radius: 10px;
      max-width: 1000px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }

    main h2 {
      color: #1f1f1f;
      text-align: center;
      font-size: 2em;
      margin-bottom: 20px;
    }

    main p {
      color: #555;
      font-size: 1.05em;
      text-align: center;
      margin-bottom: 10px;
    }

    /* Newsletter */
    #newsletter {
      background: linear-gradient(90deg, #1f1f1f, #2c2c2c);
      color: #fff;
      text-align: center;
      padding: 50px 20px;
      margin-top: 30px;
      border-top: 3px solid #d4af37;
    }

    #newsletter h1 {
      font-size: 1.8em;
      margin-bottom: 15px;
      color: #d4af37;
    }

    #newsletter form input[type="email"] {
      padding: 12px;
      border-radius: 30px;
      border: none;
      width: 280px;
      margin-right: 10px;
      outline: none;
      font-size: 1em;
    }

    #newsletter button {
      background: #d4af37;
      border: none;
      padding: 12px 25px;
      border-radius: 30px;
      color: #fff;
      font-size: 1em;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    #newsletter button:hover {
      background: #c19a2e;
    }

    /* Footer */
    footer {
      background: #1f1f1f;
      color: #fff;
      text-align: center;
      padding: 25px 0;
      border-top: 3px solid #d4af37;
      margin-top: 40px;
      font-size: 0.9em;
    }

    footer p {
      margin: 0;
      color: #ccc;
    }

    /* Responsive */
    @media(max-width: 768px) {
      header .container {
        flex-direction: column;
      }
      nav ul li {
        display: block;
        margin: 10px 0;
      }
      #showcase h1 {
        font-size: 2.2em;
      }
      #showcase p {
        font-size: 1.1em;
      }
      #newsletter form input[type="email"] {
        width: 80%;
        margin-bottom: 10px;
      }
    }
  </style>
</head>
<body>

  <!-- Top Banner -->
  <div id="top-banner">
    <p>✨ Free Shipping & Easy Returns on All Orders! ✨</p>
  </div>

  <!-- Header -->
  <header>
    <div class="container">
      <div id="branding">
        <h1><span class="highlight">Men's</span> Essentials Hub</h1>
      </div>
      <nav>
        <ul>
          <li class="current"><a href="index.php">Home</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="contact.php">Contact</a></li>
          <li><a href="admin_login.php">Admin Login</a></li>
          <?php if (!isset($_SESSION['user_id'])): ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
          <?php else: ?>
            <li><a href="logout.php">Logout</a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Hero Section -->
  <section id="showcase">
    <div class="content">
      <h1>Premium Men's Essentials</h1>
      <p>Elevate your style with curated collections that define confidence and sophistication.</p>
      <a href="shop.php" class="shop-now-button">Shop Now</a>
    </div>
  </section>

 
  <!-- Newsletter -->
   <!-- Newsletter Section -->
<section id="newsletter">
  <h1>Subscribe to Our Newsletter</h1>
  <p>Stay updated with the latest collections and exclusive offers.</p>

  <form action="subscriber.php" method="POST">
    <input type="email" name="email" placeholder="Enter your email..." required>
    <button type="submit" class="button_subscribe">Subscribe</button>
  </form>
</section>

<style>
  /* Newsletter Section */
  #newsletter {
    background: linear-gradient(135deg, #2c2c2c, #3a3a3a);
    color: #fff;
    text-align: center;
    padding: 60px 20px;
    margin-top: 40px;
    border-top: 3px solid #d4af37;
    border-bottom: 3px solid #d4af37;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
  }

  #newsletter h1 {
    font-size: 2em;
    margin-bottom: 10px;
    color: #d4af37;
    letter-spacing: 1px;
  }

  #newsletter p {
    color: #ccc;
    font-size: 1.1em;
    margin-bottom: 25px;
  }

  #newsletter form {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
  }

  #newsletter input[type="email"] {
    padding: 14px 20px;
    border-radius: 30px;
    border: none;
    width: 300px;
    max-width: 90%;
    outline: none;
    font-size: 1em;
    transition: all 0.3s ease;
  }

  #newsletter input[type="email"]:focus {
    box-shadow: 0 0 8px #d4af37;
  }

  #newsletter button {
    background: #d4af37;
    border: none;
    padding: 14px 28px;
    border-radius: 30px;
    color: #fff;
    font-size: 1em;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
  }

  #newsletter button:hover {
    background: #c19a2e;
    transform: translateY(-2px);
  }

  /* Responsive Design */
  @media (max-width: 768px) {
    #newsletter form {
      flex-direction: column;
    }

    #newsletter input[type="email"] {
      width: 80%;
    }

    #newsletter button {
      width: 80%;
    }
  }
</style>

    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Men's Essentials Hub | Designed with Elegance & Passion</p>
  </footer>

</body>
</html>
