<?php
session_start();
$name = $email = $message = "";
$nameErr = $emailErr = $messageErr = $successMessage = $errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ... (your existing form validation/sending code)
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Men's Essentials</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* 🌟 General Page Styling */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom right, #f5f7fa, #c3cfe2);
            margin: 0;
            padding: 0;
            color: #333;
        }

        /* 🌟 Header Navigation */
        header {
            background: linear-gradient(90deg, #1a1f36, #2b3a67);
            color: #fff;
            padding: 1rem 0;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        nav {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-size: 1.6rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 1.5rem;
            margin: 0;
            padding: 0;
        }

        nav ul li a {
            text-decoration: none;
            color: #f1f1f1;
            font-weight: 500;
            transition: 0.3s;
        }

        nav ul li a:hover {
            color: #2ecc71;
        }

        .contact-number {
            background: #2ecc71;
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.9rem;
        }

        /* 🌟 Contact Section */
        .contact-page {
            padding: 3rem 1rem;
            min-height: 80vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .contact-container {
            background: white;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            max-width: 700px;
            width: 100%;
            animation: fadeIn 1s ease-in-out;
        }

        .contact-title {
            text-align: center;
            color: #1a1f36;
            font-size: 2rem;
            margin-bottom: 1.2rem;
            font-weight: 700;
        }

        /* 🌟 Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.9rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: 0.3s;
            background: #fafafa;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #3498db;
            box-shadow: 0 0 6px rgba(52,152,219,0.3);
            background: #fff;
            outline: none;
        }

        .form-group textarea {
            resize: vertical;
            height: 140px;
        }

        /* 🌟 Buttons */
        .submit-btn {
            background: linear-gradient(90deg, #3498db, #2ecc71);
            color: white;
            padding: 1rem;
            width: 100%;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: linear-gradient(90deg, #2ecc71, #3498db);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        /* 🌟 Messages */
        .success-message, .error-message {
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
            margin-bottom: 1.5rem;
            animation: fadeIn 0.6s ease;
        }

        .success-message {
            background-color: #eafaf1;
            color: #2ecc71;
            border-left: 5px solid #2ecc71;
        }

        .error-message {
            background-color: #fdecea;
            color: #e74c3c;
            border-left: 5px solid #e74c3c;
        }

        .error {
            color: #e74c3c;
            font-size: 0.9rem;
            display: block;
            margin-top: 0.3rem;
        }

        /* 🌟 Footer */
        footer {
            background: linear-gradient(90deg, #1a1f36, #2b3a67);
            color: #fff;
            text-align: center;
            padding: 1rem;
            margin-top: 2rem;
            font-size: 0.95rem;
        }

        /* 🌟 Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* 🌟 Responsive */
        @media (max-width: 768px) {
            nav ul {
                flex-direction: column;
                gap: 0.8rem;
                align-items: center;
            }

            .contact-container {
                padding: 1.5rem;
            }

            .contact-title {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>

<header>
    <nav>
        <div class="logo">Men’s Essentials</div>
        <ul>
            <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
            <li><span class="contact-number"><i class="fas fa-phone"></i> 09554902355</span></li>
        </ul>
    </nav>
</header>

<section class="contact-page">
    <div class="contact-container">
        <h2 class="contact-title">Get In Touch</h2>

        <!-- Success/Error Messages -->
        <?php if (!empty($successMessage)): ?>
            <div class="success-message"><i class="fas fa-check-circle"></i> <?php echo $successMessage; ?></div>
        <?php endif; ?>

        <?php if (!empty($errorMessage)): ?>
            <div class="error-message"><i class="fas fa-exclamation-circle"></i> <?php echo $errorMessage; ?></div>
        <?php endif; ?>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" class="contact-form">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="<?php echo $name;?>">
                <span class="error"><?php echo $nameErr;?></span>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo $email;?>">
                <span class="error"><?php echo $emailErr;?></span>
            </div>

            <div class="form-group">
                <label for="message">Your Message</label>
                <textarea id="message" name="message"><?php echo $message;?></textarea>
                <span class="error"><?php echo $messageErr;?></span>
            </div>

            <button type="submit" class="submit-btn">Send Message</button>
        </form>
    </div>
</section>

<footer>
    &copy; <?php echo date("Y"); ?> Men's Essentials | All Rights Reserved
</footer>

</body>
</html>
