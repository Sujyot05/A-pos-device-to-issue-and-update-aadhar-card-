<?php
session_start();

// Hardcoded credentials
$hardcodedEmail = 'testpurposeforproject@gmail.com';
$hardcodedPassword = '1234';

// Generate captcha only if not already set
if (!isset($_SESSION['captcha'])) {
    $num1 = rand(1, 10);
    $num2 = rand(1, 10);
    $_SESSION['captcha'] = $num1 + $num2;
    $_SESSION['captcha_num1'] = $num1;
    $_SESSION['captcha_num2'] = $num2;
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $passwordInput = $_POST['password'] ?? '';
    $captchaAnswer = $_POST['captcha_answer'] ?? '';

    // Validate captcha
    $correctCaptcha = $_SESSION['captcha'] ?? null;
    if ((int)$captchaAnswer !== $correctCaptcha) {
        $error = 'Captcha is incorrect.';
    } elseif ($email === $hardcodedEmail && $passwordInput === $hardcodedPassword) {
        // Validate credentials
        $_SESSION['loggedin'] = true;
        unset($_SESSION['captcha'], $_SESSION['captcha_num1'], $_SESSION['captcha_num2']); // Clear captcha
        header('Location: empverifier.php');
        exit();
    } else {
        $error = 'Invalid email or password.';
    }
}

// Retrieve captcha numbers for display
$num1 = $_SESSION['captcha_num1'] ?? 0;
$num2 = $_SESSION['captcha_num2'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="Logo.png" type="image/png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Login</title>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #6a1b9a, #8e24aa);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #fff;
        }
        .header {
            position: absolute;
            top: 30px;
            left: 30px;
            display: flex;
            align-items: center;
        }
        .header img {
            width: 50px;
            height: auto;
            margin-right: 15px;
        }
        .header h2 {
            font-size: 22px;
            margin: 0;
            color: #fff;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .container {
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            width: 400px;
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }
        .container h1 {
            font-size: 30px;
            color: #6a1b9a;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            color: #333;
        }
        input[type="text"]:focus, input[type="password"]:focus {
            outline: none;
            border-color: #6a1b9a;
            box-shadow: 0 0 5px rgba(106, 27, 154, 0.5);
        }
        button {
            width: 100%;
            padding: 14px;
            background-color: #6a1b9a;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            transition: all 0.3s ease;
        }
        button:hover {
            background-color: #8e24aa;
            transform: translateY(-2px);
        }
        .error {
            color: red;
            margin-bottom: 15px;
            font-size: 14px;
        }
        .captcha-container {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        .captcha-container input {
            width: 60px;
            text-align: center;
            font-size: 18px;
        }
        .captcha-question {
            margin-right: 10px;
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        .footer {
            position: fixed;
            bottom: 20px;
            width: 100%;
            text-align: center;
            color: #fff;
            font-size: 14px;
        }
        @keyframes fadeIn {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="Logo.png" alt="UIDAI Logo">
        <h2>SVCPTEST</h2>
    </div>
    <div class="container">
        <h1>Employee Login</h1>
        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="text" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group captcha-container">
                <span class="captcha-question">What is <?= $num1 ?> + <?= $num2 ?>?</span>
                <input type="text" id="captcha" name="captcha_answer" required>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
    <div class="footer">
        <p>&copy; 2025 UIDAI. All Rights Reserved.</p>
    </div>
    <script>
        // Disable right-click context menu
        document.addEventListener("contextmenu", function (e) {
            e.preventDefault();
        });
    </script>
</body>
</html>
