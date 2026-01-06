<?php
session_start();

// Auto logout after 20 minutes of inactivity
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1200)) {
    session_unset();
    session_destroy();
    header("Location: userlogin.php?session_expired=true");
    exit();
}
$_SESSION['last_activity'] = time(); // Update last activity time

// Check if user is logged in
if (!isset($_SESSION['uid'])) {
    header("Location: userlogin.php");
    exit();
}

// Database Connection
$servername = "";
$username = "";
$password = "";
$database = "";
$port = ;

$conn = mysqli_connect($servername, $username, $password, $database, $port);
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$uid = $_SESSION['uid']; 

// Fetch user details from the database
$sql = "SELECT uid, name, dob, gender, address, photo FROM aadhar WHERE uid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $uid);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "<h2>User data not found!</h2>";
    exit();
}
$stmt->close();
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="Logo.png" type="image/png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aadhar User Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        header {
            background-color: #007bff;
            color: white;
            padding: 15px;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo img {
            height: 40px;
            margin-right: 10px;
        }

        .logout a {
            text-decoration: none;
            background-color: red;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 16px;
        }

        .logout a:hover {
            background-color: darkred;
        }

        .container {
            width: 50%;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: left;
        }

        .profile-pic {
            display: block;
            margin: 10px auto;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #007bff;
        }

        .welcome {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
        }

        .details {
            font-size: 18px;
            line-height: 1.8;
        }

        .btn {
            display: block;
            width: 80%;
            margin: 10px auto;
            padding: 10px;
            background: #007bff;
            color: white;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
        }

        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">
        <img src="Logo.png" alt="Logo">
        <span>SVCPTEST</span>
    </div>
    <div class="logout">
        <a href="logout.php">Logout</a>
    </div>
</header>

<div class="container">
    <div class="welcome">
        Welcome, <?php echo htmlspecialchars($user['name']); ?>!
    </div>

    <?php
    if (!empty($user['photo'])) {
        echo '<img src="data:image/png;base64,' . base64_encode($user['photo']) . '" class="profile-pic" alt="Profile Picture">';
    } else {
        echo '<img src="defaulta.png" class="profile-pic" alt="Default Profile Picture">';
    }
    ?>

    <div class="details">
        <strong>UID:</strong> <?php echo htmlspecialchars($user['uid']); ?><br>
        <strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?><br>
        <strong>Date of Birth:</strong> <?php echo htmlspecialchars($user['dob']); ?><br>
        <strong>Gender:</strong> <?php echo htmlspecialchars($user['gender']); ?><br>
        <strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?><br>
    </div>

    <a href="downloadaadhar.php?uid=<?php echo $user['uid']; ?>" class="btn">Download Aadhar PDF</a>
    <a href="request_update.php" class="btn">Request Updates</a>
    <a href="complaint_history.php" class="btn">View Complaint History</a>
</div>

</body>
</html>
