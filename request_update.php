<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit();
}

$servername = "";
$username = "";
$password = "";
$database = "";
$port = ;

$conn = mysqli_connect($servername, $username, $password, $database, $port);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$uid = $_SESSION['uid'];

// Fetch user details
$sql = "SELECT * FROM issue_update WHERE uid = '$uid'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
} else {
    die("User not found.");
}

// Handle Address Update Request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_address = mysqli_real_escape_string($conn, $_POST['address']);
    $document = $_FILES['document']['tmp_name'];

    if ($document) {
        $docData = file_get_contents($document);
        $docData = mysqli_real_escape_string($conn, $docData);

        // Update Address, Status & Upload Document
        $updateQuery = "UPDATE issue_update SET address='$new_address', status='Pending', request_type='Update', request_date=NOW() WHERE uid='$uid'";
        mysqli_query($conn, $updateQuery);
        
        // Store document in `documents` table (Separate Table)
        $docQuery = "INSERT INTO issue_update (uid, document) VALUES ('$uid', '$docData') ON DUPLICATE KEY UPDATE document='$docData'";
        mysqli_query($conn, $docQuery);
    } else {
        // Update Address and Status Only
        $updateQuery = "UPDATE issue_update SET address='$new_address', status='Pending', request_type='Update', request_date=NOW() WHERE uid='$uid'";
        mysqli_query($conn, $updateQuery);
    }

    echo "<script>alert('Address update request submitted!'); window.location.href='aadharuser.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="Logo.png" type="image/png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Address Update</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            width: 400px;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }
        .logo img {
            height: 40px;
            margin-right: 10px;
        }
        h2 {
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }
        label {
            font-weight: bold;
            display: block;
        }
        input[type="text"], input[type="file"], input[type="submit"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .disabled {
            background-color: #e9ecef;
            cursor: not-allowed;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="logo">
        <img src="Logo.png" alt="Logo">
        <h2>SVCPTEST</h2>
    </div>

    <h2>Request Address Update</h2>

    <form action="" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>UID:</label>
            <input type="text" value="<?= $user['uid']; ?>" disabled class="disabled">
        </div>

        <div class="form-group">
            <label>Name:</label>
            <input type="text" value="<?= $user['name']; ?>" disabled class="disabled">
        </div>

        <div class="form-group">
            <label>Date of Birth:</label>
            <input type="text" value="<?= $user['dob']; ?>" disabled class="disabled">
        </div>

        <div class="form-group">
            <label>Gender:</label>
            <input type="text" value="<?= $user['gender']; ?>" disabled class="disabled">
        </div>

        <div class="form-group">
            <label>Current Address:</label>
            <input type="text" value="<?= $user['address']; ?>" disabled class="disabled">
        </div>

        <div class="form-group">
            <label>New Address:</label>
            <input type="text" name="address" required>
        </div>

        <div class="form-group">
            <label>Upload Address Proof Document:</label>
            <input type="file" name="document" accept="application/pdf,image/*">
        </div>

        <input type="submit" value="Submit Request">
    </form>
</div>

</body>
</html>
