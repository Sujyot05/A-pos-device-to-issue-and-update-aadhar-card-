<?php
// Database connection details
$host = "";
$username = "";
$password = "";
$dbname = "";
$port = ;

// Establish connection
$conn = new mysqli($host, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$status = '';
$details = [];

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $uid = trim($_POST["uid"]);
    if (!empty($uid)) {
        $stmt = $conn->prepare("SELECT name, status FROM issue_update WHERE uid = ?");
        $stmt->bind_param("s", $uid);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $details = $result->fetch_assoc();
            $status = "Record found.";
        } else {
            $status = "No update information found for the provided UID.";
        }

        $stmt->close();
    } else {
        $status = "Please enter a valid UID.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<link rel="icon" href="Logo.png" type="image/png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status</title>
    <style>
        /* Global Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #ffffff;
            overflow: hidden;
        }
        
        /* Container Styling */
        .container {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 350px;
            padding: 30px;
            text-align: center;
            position: relative;
        }

        h1 {
            font-size: 32px;
            color: #5a67d8;
            margin-bottom: 20px;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .logo {
            width: 120px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ccc;
            border-radius: 10px;
            background-color: #f9f9f9;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus {
            border-color: #5a67d8;
            outline: none;
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #5a67d8;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        button:hover {
            background-color: #4c51bf;
            transform: translateY(-5px);
        }

        .status {
            font-size: 16px;
            color: #333;
            margin-top: 20px;
        }

        .status-image {
            width: 80px;
            margin-top: 20px;
            animation: bounce 1s infinite alternate;
        }

        @keyframes bounce {
            0% {
                transform: translateY(0);
            }
            100% {
                transform: translateY(-10px);
            }
        }

        .details p {
            font-size: 18px;
            color: #333;
            margin: 10px 0;
        }

        .floating-message {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #ffdf85;
            padding: 15px 30px;
            border-radius: 5px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            font-size: 16px;
            color: #6b4f00;
            animation: fadeIn 3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .home-link {
            margin-top: 25px;
        }

        .home-link a {
            color: #5a67d8;
            font-size: 18px;
            text-decoration: none;
            transition: text-decoration 0.3s ease;
        }

        .home-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="container">
        <img src="Logo.png" alt="Logo" class="logo">
        <h1>Check Application Status</h1>

        <form method="POST">
            <div class="form-group">
                <label for="uid">Enter UID:</label>
                <input type="text" id="uid" name="uid" placeholder="Enter your UID" required>
            </div>
            <button type="submit">Check Status</button>
        </form>

        <?php if ($status): ?>
            <div class="status"><?= htmlspecialchars($status) ?></div>
        <?php endif; ?>

        <?php if (!empty($details)): ?>
            <div class="details">
                <p><strong>Name:</strong> <?= htmlspecialchars($details['name']) ?></p>
                <p><strong>Status:</strong> <?= htmlspecialchars($details['status']) ?></p>
                <?php if ($details['status'] === "Pending"): ?>
                    <img src="pending-icon.png" alt="Pending" class="status-image">
                <?php elseif ($details['status'] === "Accepted"): ?>
                    <img src="approve.png" alt="Approved" class="status-image">
                <?php elseif ($details['status'] === "Rejected"): ?>
                    <img src="rejected.png" alt="Rejected" class="status-image">
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="home-link">
            <a href="index.html">Go to Home Page</a>
        </div>
    </div>

    <div class="floating-message">
        Update takes approximately 24 hours to update on the whole site of gov.
    </div>

    <script>
        document.addEventListener("contextmenu", function (e) {
            e.preventDefault();
        });
    </script>
</body>
</html>
