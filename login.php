<?php
session_start(); // Start session

// Database Connection
$servername = "";
$username = "";
$password = "";
$database = "";
$port = ;

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database, $port);

// Check connection
if (!$conn) {
    die('<div class="message">Connection failed: ' . mysqli_connect_error() . '</div>');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uid = $_POST['uid'];
    $dob = $_POST['dob'];

    // Ensure input is exactly 8 digits (YYYYMMDD)
    if (!preg_match('/^\d{8}$/', $dob)) {
        echo '<div class="message">Invalid DOB format. Use YYYYMMDD.</div>';
    } else {
        // Convert YYYYMMDD to YYYY-MM-DD for database comparison
        $dobFormatted = substr($dob, 0, 4) . '-' . substr($dob, 4, 2) . '-' . substr($dob, 6, 2);

        // Query to check UID and DOB
        $sql = "SELECT * FROM aadhar WHERE uid = ? AND dob = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $uid, $dobFormatted);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $_SESSION['uid'] = $uid; // Store UID in session
            $_SESSION['last_activity'] = time(); // Track session time

            header('Location: aadharuser.php');
            exit();
        } else {
            echo '<div class="message">Invalid UID or DOB</div>';
        }

        $stmt->close();
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="Logo.png" type="image/png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #1f1c2c, #928DAB);
            color: white;
            overflow: hidden;
        }

        .header {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 20px;
            position: absolute;
            top: 0;
            left: 0;
        }

        .header img {
            width: 60px;
            height: auto;
            margin-right: 15px;
        }

        .header h1 {
            font-size: 1.8rem;
            color: #ffeb3b;
            text-shadow: 0px 0px 10px rgba(255, 235, 59, 0.8);
        }

        .container {
            width: 400px;
            padding: 30px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .container h1 {
            margin-bottom: 20px;
            font-size: 2rem;
            color: #ffeb3b;
            text-shadow: 0px 0px 10px rgba(255, 235, 59, 0.8);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #ffeb3b;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            box-sizing: border-box;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            outline: none;
        }

        .form-group input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #ff8c00, #ff3b3b);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        button:hover {
            transform: scale(1.05);
            box-shadow: 0px 0px 20px rgba(255, 59, 59, 0.8);
        }

        .footer {
            position: absolute;
            bottom: 10px;
            text-align: center;
            font-size: 14px;
            color: white;
        }
    </style>
</head>
<body>

<div class="header">
    <img src="Logo.png" alt="Logo">
    <h1>SVCPTEST</h1>
</div>

<div class="container">
    <h1>User Login</h1>
    <form action="" method="post">
        <div class="form-group">
            <label for="uid">UID:</label>
            <input type="text" id="uid" name="uid" required placeholder="Enter UID">
        </div>

        <div class="form-group">
            <label for="dob">Date of Birth (YYYYMMDD):</label>
            <input type="text" id="dob" name="dob" required pattern="\d{8}" placeholder="YYYYMMDD">
        </div>

        <button type="submit">Login</button>
    </form>
</div>

<div class="footer">
    <p>&copy; 2025 SVCP IT Department</p>
</div>

</body>
</html>