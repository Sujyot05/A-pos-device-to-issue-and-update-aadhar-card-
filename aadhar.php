<?php
// Database connection details
$host = "";
$username = "";
$password = "";
$dbname = "";
$port = 3306;

// Establish connection
$conn = new mysqli($host, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$details = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $uid = trim($_POST["uid"]);
    if (!empty($uid)) {
        $stmt = $conn->prepare("SELECT uid, name, dob, gender, address, photo FROM aadhar WHERE uid = ?");
        $stmt->bind_param("s", $uid);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $details = $result->fetch_assoc();
        } else {
            $error = "No record found for the provided UID.";
        }

        $stmt->close();
    } else {
        $error = "Please enter a valid UID.";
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
    <title>SVCPTEST SuperAdminPortal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            text-align: center;
            padding: 20px;
            margin: 0;
        }

        .logo {
            width: 120px;
            margin-bottom: 10px;
        }

        h1 {
            font-size: 28px;
            color: #333;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        input[type="text"] {
            padding: 10px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            text-align: center;
        }

        button {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #5a67d8;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover {
            background-color: #4c51bf;
        }

        .user-info {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
        }

        .details {
            text-align: left;
            font-size: 18px;
            color: #333;
        }

        .details p {
            margin: 5px 0;
        }

        .photo-container {
            background-color: #98ff98; /* Mint green */
            padding: 15px;
            border-radius: 10px;
            width: 150px;
            height: 180px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .photo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 5px;
        }

        .error {
            color: red;
            font-size: 16px;
        }

        /* STRONG WARNING */
        .warning {
            color: red;
            font-size: 20px;
            font-weight: bold;
            margin-top: 40px;
            border: 2px solid red;
            padding: 15px;
            display: inline-block;
            width: 80%;
        }
    </style>
</head>
<body>
    <img src="Logo.png" alt="Logo" class="logo">
    <h1>SVCPTEST SuperAdminPortal</h1>

    <form method="POST">
        <div class="form-group">
            <input type="text" name="uid" placeholder="Enter UID" required>
        </div>
        <button type="submit">Fetch Details</button>
    </form>

    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if (!empty($details)): ?>
        <div class="user-info">
            <div class="details">
                <p><strong>UID:</strong> <?= htmlspecialchars($details['uid']) ?></p>
                <p><strong>Name:</strong> <?= htmlspecialchars($details['name']) ?></p>
                <p><strong>Date of Birth:</strong> <?= htmlspecialchars($details['dob']) ?></p>
                <p><strong>Gender:</strong> <?= htmlspecialchars($details['gender']) ?></p>
                <p><strong>Address:</strong> <?= htmlspecialchars($details['address']) ?></p>
            </div>
            <div class="photo-container">
                <?php if (!empty($details['photo'])): ?>
                    <img src="data:image/jpeg;base64,<?= base64_encode($details['photo']) ?>" alt="User Photo">
                <?php else: ?>
                    <p>No Photo</p>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="warning">
        ⚠ WARNING: This portal contains HIGHLY CONFIDENTIAL government data. Unauthorized access, distribution, or misuse of this information is a CRIMINAL OFFENSE and will result in SEVERE LEGAL CONSEQUENCES. Every access is being monitored. THINK TWICE before sharing or leaking any data.
    </div>
</body>
</html>
