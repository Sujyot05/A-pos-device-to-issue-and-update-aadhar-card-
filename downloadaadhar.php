<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$servername = "";
$username = "t";
$password = "";
$database = "";
$port = ;

$conn = mysqli_connect($servername, $username, $password, $database, $port);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$uid = $_SESSION['uid'];
$sql = "SELECT * FROM aadhar WHERE uid = '$uid'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="Logo.png" type="image/png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aadhar Card</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            text-align: center;
            background-color: #f4f4f4;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #007bff;
            color: white;
            padding: 10px;
        }
        .header img {
            height: 40px;
            margin-right: 10px;
        }
        .container {
            width: 80%;
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: white;
            position: relative;
        }
        .container-logo {
            width: 80px;
            position: absolute;
            top: 10px;
            left: 10px;
        }
        .profile-pic {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 2px solid #ddd;
            margin-bottom: 10px;
        }
        .print-button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
            margin-top: 10px;
        }
        .print-button:hover {
            background-color: #0056b3;
        }
        .footer {
            margin-top: 20px;
            font-size: 14px;
            color: gray;
        }
    </style>
</head>
<body>

<div class="header">
    <img src="Logo.png" alt="Logo">
    <h2>SVCPTEST</h2>
</div>

<div class="container">
    <img src="Logo.png" class="container-logo" alt="Logo Inside">
    <h2>Aadhar Card</h2>
    
    <?php if ($user): ?>
        <!-- Convert the binary data (BLOB) into base64 for display -->
        <img src="data:image/jpeg;base64,<?php echo base64_encode($user['photo']); ?>" class="profile-pic" alt="Profile Photo">
        <p><strong>UID:</strong> <?php echo htmlspecialchars($user['uid']); ?></p>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
        <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($user['dob']); ?></p>
        <p><strong>Gender:</strong> <?php echo htmlspecialchars($user['gender']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
        
        <!-- Print Button -->
        <button class="print-button" onclick="window.print()">Print / Save as PDF</button>
        
    <?php else: ?>
        <p>User details not found.</p>
    <?php endif; ?>
</div>

<div class="footer">
    Downloaded from <strong>svcptest.wuaze.com</strong>
</div>

</body>
</html>
