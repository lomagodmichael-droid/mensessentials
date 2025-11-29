<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Men's Essentials</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        /* 🌿 General Page Styling */
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom right, #f8f9fa, #e3eeff);
            color: #333;
            overflow-x: hidden;
        }

        /* 🌿 Header */
        header {
            background: linear-gradient(90deg, #1a1f36, #2b3a67);
            color: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        .top-bar {
            background: #2ecc71;
            color: white;
            text-align: center;
            padding: 0.5rem 0;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        .main-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.2rem 2rem;
        }

        .logo {
            font-size: 1.6rem;
            font-weight: 700;
        }

        .main-nav ul {
            list-style: none;
            display: flex;
            gap: 1.5rem;
            margin: 0;
            padding: 0;
        }

        .main-nav ul li a {
            text-decoration: none;
            color: #f1f1f1;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .main-nav ul li a:hover {
            color: #2ecc71;
        }

        /* 🌿 About Section */
        .about-section {
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: auto;
        }

        .section-title {
            text-align: center;
            font-size: 2.4rem;
            font-weight: 700;
            color: #1a1f36;
            margin-bottom: 2.5rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: #2ecc71;
            margin: 1rem auto 0;
            border-radius: 2px;
        }

        .about-content {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 2.5rem;
        }

        .about-image {
            flex: 1 1 45%;
        }

        .about-image img {
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }

        .about-text {
            flex: 1 1 50%;
            line-height: 1.8;
            font-size: 1.05rem;
            color: #555;
        }

        .about-text h3 {
            color: #2b3a67;
            margin-bottom: 0.5rem;
            margin-top: 1.5rem;
        }

        /* 🌿 Team Section */
        .team-section {
            text-align: center;
            margin-top: 4rem;
        }

        .team-section h3 {
            font-size: 2rem;
            color: #1a1f36;
            margin-bottom: 2rem;
        }

        .team-members {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 2rem;
        }

        .team-member {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            width: 260px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .team-member:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .team-member img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .team-member h4 {
            font-size: 1.2rem;
            margin-bottom: 0.4rem;
            color: #2b3a67;
        }

        .team-member p {
            font-size: 0.95rem;
            color: #777;
        }

        /* 🌿 Footer */
        footer.simple-footer {
            background: linear-gradient(90deg, #1a1f36, #2b3a67);
            color: white;
            padding: 2rem 1rem;
            text-align: center;
            margin-top: 4rem;
        }

        .footer-content {
            max-width: 1000px;
            margin: auto;
        }

        .footer-left h3 {
            margin-bottom: 0.5rem;
            color: #2ecc71;
        }

        .footer-bottom {
            margin-top: 1rem;
            font-size: 0.9rem;
            color: #ddd;
        }

        /* 🌿 Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .about-section, .team-member {
            animation: fadeInUp 1s ease-in-out;
        }

        /* 🌿 Responsive Design */
        @media (max-width: 768px) {
            .about-content {
                flex-direction: column;
            }

            .about-image img {
                max-height: 300px;
                object-fit: cover;
            }

            .main-nav {
                flex-direction: column;
                gap: 1rem;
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
            <div class="logo">Men's Essentials</div>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="about-section">
            <div class="container">
                <h2 class="section-title">About Men's Essentials</h2>

                <div class="about-content">
                    <div class="about-image">
                        <img src="image/about-us.jpg" alt="Our Story">
                    </div>

                    <div class="about-text">
                        <h3>Our Story</h3>
                        <p>Founded in 2025, Men's Essentials began with a simple mission: to provide high-quality, stylish, and affordable men's fashion for every occasion. We believe that looking good shouldn't break the bank, and confidence starts with the right outfit.</p>

                        <h3>Our Vision</h3>
                        <p>To become the go-to destination for men's fashion in the Philippines, offering curated collections that blend timeless classics with modern trends. We aim to empower men to express their unique style effortlessly.</p>

                        <h3>Our Mission</h3>
                        <p>To provide men with everyday essentials that combine comfort, durability, and style — making quality basics accessible and affordable. We believe that confidence starts with the right foundation, so we deliver products designed to fit seamlessly into every man’s lifestyle, from work to leisure.</p>
                    </div>
                </div>

                <div class="team-section">
                    <h3>Meet Our Team</h3>
                    <div class="team-members">
                        <div class="team-member">
                            <img src="image/team1.jpg" alt="Founder">
                            <h4>JOHN MICHAEL LOMAGOD</h4>
                            <p>Founder & CEO</p>
                        </div>
                        <div class="team-member">
                            <img src="image/team2.jpg" alt="tiglubot">
                            <h4>BUDOY</h4>
                            <p>kusog mang kijud</p>
                        </div>
                        <div class="team-member">
                            <img src="image/team3.jpg" alt="kusog mang kijurrd">
                            <h4>KUNOT</h4>
                            <p>tiglubot</p>
                        </div>
                        <div class="team-member">
                            <img src="image/team4.jpg" alt="mamayotay">
                            <h4>amado</h4>
                            <p>mamayotay</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="simple-footer">
        <div class="footer-content">
            <div class="footer-left">
                <h3>Men's Essentials</h3>
                <p>Your trusted source for stylish men's fashion since 2025.</p>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Men's Essentials. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
