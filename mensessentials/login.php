<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Men’s Essentials Hub</title>
<style>
    /* Background Styling */
    body {
        font-family: 'Poppins', sans-serif;
        background: 
            linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
            url('https://cdn.pixabay.com/photo/2016/03/27/20/51/wallet-1283892_1280.jpg') 
            no-repeat center center fixed;
        background-size: cover;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    /* Frosted Glass Login Box */
    .login-container {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(10px);
        padding: 40px 35px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        width: 100%;
        max-width: 350px;
        text-align: center;
        animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .login-container h2 {
        margin-bottom: 1.5rem;
        color: #111;
        font-weight: 700;
        font-size: 1.8em;
        letter-spacing: 0.5px;
    }

    .login-container input {
        width: 100%;
        padding: 12px 15px;
        margin-bottom: 1rem;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 1em;
        box-sizing: border-box;
        transition: all 0.3s ease;
    }

    .login-container input:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        outline: none;
    }

    .login-container button {
        width: 100%;
        background: linear-gradient(135deg, #222, #444);
        color: white;
        border: none;
        padding: 12px 0;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1.05em;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: background 0.3s ease, transform 0.2s ease;
    }

    .login-container button:hover {
        background: linear-gradient(135deg, #000, #333);
        transform: scale(1.03);
    }

    .error-message {
        color: #dc3545;
        background: rgba(255, 0, 0, 0.1);
        border-left: 4px solid #dc3545;
        padding: 8px;
        margin-bottom: 1rem;
        border-radius: 5px;
        font-size: 0.9em;
    }

    .login-container p {
        margin-top: 1rem;
        color: #333;
        font-size: 0.95em;
    }

    .login-container a {
        color: #007bff;
        text-decoration: none;
        font-weight: 600;
    }

    .login-container a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="login-container">
    <h2>Men’s Essentials Hub</h2>
    <?php
    session_start(); 
    if (isset($_SESSION['error'])) {
        echo '<p class="error-message">' . htmlspecialchars($_SESSION['error']) . '</p>';
        unset($_SESSION['error']);
    } 
    ?>
    <form action="authenticate.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Sign In</button>
    </form>
    <p>Don’t have an account? <a href="register.php">Register</a></p>
</div>

</body>
</html>
