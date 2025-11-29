<?php
// register.php
include 'config.php';

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = htmlspecialchars($_POST['firstname'] ?? '');
    $lastname = htmlspecialchars($_POST['lastname'] ?? '');
    $gender = htmlspecialchars($_POST['gender'] ?? '');
    $username = htmlspecialchars($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($firstname) || empty($lastname) || empty($gender) || empty($username) || empty($password)) {
        $message = "Error: All fields are required.";
        $message_type = "error";
    } else {
        $check_sql = "SELECT COUNT(*) FROM users WHERE username = :username";
        $check_stmt = $pdo->prepare($check_sql);

        if ($check_stmt) {
            $check_stmt->bindParam(":username", $username, PDO::PARAM_STR);
            $check_stmt->execute();
            $count = $check_stmt->fetchColumn();

            if ($count > 0) {
                $message = "Error: Username already exists. Please choose a different one.";
                $message_type = "error";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (firstname, lastname, gender, username, password)
                        VALUES (:firstname, :lastname, :gender, :username, :password)";
                $stmt = $pdo->prepare($sql);

                if ($stmt) {
                    $stmt->bindParam(":firstname", $firstname);
                    $stmt->bindParam(":lastname", $lastname);
                    $stmt->bindParam(":gender", $gender);
                    $stmt->bindParam(":username", $username);
                    $stmt->bindParam(":password", $hashed_password);

                    if ($stmt->execute()) {
                        $message = "Registration successful! <a href='login.php'>Log in here</a>";
                        $message_type = "success";
                    } else {
                        $message = "Error: Could not register user.";
                        $message_type = "error";
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | Men’s Essentials Hub</title>
<style>
    /* Background & General Styling */
    body {
        font-family: 'Poppins', sans-serif;
        background: 
            linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
            url('https://cdn.pixabay.com/photo/2016/03/27/20/51/wallet-1283892_1280.jpg') 
            no-repeat center center fixed;
        background-size: cover;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    /* Registration Container */
    .container {
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 40px 35px;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
        animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-title {
        text-align: center;
        font-size: 1.8em;
        font-weight: 700;
        color: #111;
        margin-bottom: 1.5rem;
    }

    /* Input Fields */
    .registration-form label {
        display: block;
        margin-bottom: 6px;
        color: #333;
        font-weight: 600;
        font-size: 0.95em;
    }

    .registration-form input[type="text"],
    .registration-form input[type="password"],
    .registration-form select {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 1em;
        transition: all 0.3s ease;
    }

    .registration-form input:focus,
    .registration-form select:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        outline: none;
    }

    /* Buttons */
    .submit-button {
        width: 100%;
        background: linear-gradient(135deg, #222, #444);
        color: white;
        border: none;
        padding: 12px;
        border-radius: 8px;
        font-size: 1.05em;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease, transform 0.2s ease;
    }

    .submit-button:hover {
        background: linear-gradient(135deg, #000, #333);
        transform: scale(1.03);
    }

    /* Messages */
    .success-message,
    .error-message {
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 15px;
        text-align: center;
        font-weight: 600;
        font-size: 0.95em;
    }

    .success-message {
        color: #155724;
        background: rgba(212, 237, 218, 0.8);
        border-left: 5px solid #28a745;
    }

    .success-message a {
        color: #0a662e;
        font-weight: 700;
        text-decoration: none;
    }

    .success-message a:hover {
        text-decoration: underline;
    }

    .error-message {
        color: #721c24;
        background: rgba(248, 215, 218, 0.8);
        border-left: 5px solid #dc3545;
    }

    /* Login Link Below Form */
    .login-link {
        text-align: center;
        margin-top: 1rem;
        font-size: 0.95em;
        color: #333;
    }

    .login-link a {
        color: #007bff;
        text-decoration: none;
        font-weight: 600;
    }

    .login-link a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
    <div class="container">
        <h1 class="form-title">Create Your Account</h1>

        <?php if (!empty($message)): ?>
            <?php if ($message_type === "success"): ?>
                <p class="success-message"><?php echo $message; ?></p>
            <?php else: ?>
                <p class="error-message"><?php echo $message; ?></p>
            <?php endif; ?>
        <?php endif; ?>

        <form class="registration-form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <label for="firstname">First Name:</label>
            <input type="text" id="firstname" name="firstname" required>

            <label for="lastname">Last Name:</label>
            <input type="text" id="lastname" name="lastname" required>

            <label for="gender">Gender:</label>
            <select id="gender" name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <input type="submit" class="submit-button" value="Register">
        </form>

        <div class="login-link">
            Already have an account? <a href="login.php">Log in here</a>
        </div>
    </div>
</body>
</html>


