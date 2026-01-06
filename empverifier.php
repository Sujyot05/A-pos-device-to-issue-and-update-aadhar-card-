<?php
session_start();

// Set session timeout
$timeout = 1800; // 30 minutes
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout) {
    session_unset();
    session_destroy();
    header('Location: index.html');
    exit();
}
$_SESSION['last_activity'] = time();

// Redirect to login page if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: index.html');
    exit();
}

// Regenerate session ID to prevent session fixation attacks
session_regenerate_id(true);

// Database credentials
$host = '';
$dbname = '';
$user = '';
$password = '';
$port = ;

// Handle accept/reject actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $action = $_POST['action'];

    $conn = new mysqli($host, $user, $password, $dbname, $port);
    if ($conn->connect_error) {
        die('Connection failed: ' . $conn->connect_error);
    }

    if ($action === 'accept') {
        // Fetch user details from issue_update table
        $stmt = $conn->prepare("SELECT uid, name, dob, gender, address, photo, fingerprint, request_type FROM issue_update WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($uid, $name, $dob, $gender, $new_address, $photo, $fingerprint, $request_type);

        if ($stmt->fetch()) {
            // Check if UID exists in aadhar table
            $check_stmt = $conn->prepare("SELECT uid FROM aadhar WHERE uid = ?");
            $check_stmt->bind_param("s", $uid);
            $check_stmt->execute();
            $check_stmt->store_result();

            if ($check_stmt->num_rows > 0 && $request_type === 'Update') {
                // If request is Update & UID exists → Update address
                $update_stmt = $conn->prepare("UPDATE aadhar SET address = ? WHERE uid = ?");
                $update_stmt->bind_param("ss", $new_address, $uid);
                if (!$update_stmt->execute()) {
                    die("Error updating address: " . $update_stmt->error);
                }
                $update_stmt->close();
            } elseif ($check_stmt->num_rows == 0 && $request_type === 'Issue') {
                // If request is Issue & UID does not exist → Insert new record
                $insert_stmt = $conn->prepare("INSERT INTO aadhar (uid, name, dob, gender, address, photo, fingerprint) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $insert_stmt->bind_param("sssssss", $uid, $name, $dob, $gender, $new_address, $photo, $fingerprint);
                if (!$insert_stmt->execute()) {
                    die("Error inserting new record: " . $insert_stmt->error);
                }
                $insert_stmt->close();
            } else {
                die("Invalid request type or UID conflict.");
            }

            $check_stmt->close();
        }
        $stmt->close();

        // Update status in issue_update table
        $update_status_stmt = $conn->prepare("UPDATE issue_update SET status = 'Accepted' WHERE id = ?");
        $update_status_stmt->bind_param("i", $id);
        $update_status_stmt->execute();
        $update_status_stmt->close();
    } elseif ($action === 'reject') {
        // Update status to rejected
        $update_stmt = $conn->prepare("UPDATE issue_update SET status = 'Rejected' WHERE id = ?");
        $update_stmt->bind_param("i", $id);
        $update_stmt->execute();
        $update_stmt->close();
    }

    $conn->close();
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch pending requests
$conn = new mysqli($host, $user, $password, $dbname, $port);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$sql = "SELECT id, uid, name, address, photo, document FROM issue_update WHERE status = 'Pending'";
$result = $conn->query($sql);
$pendingRequests = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pendingRequests[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="Logo.png" type="image/png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Requests</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #5a67d8;
            color: white;
            padding: 10px 20px;
        }
        .header img {
            height: 40px;
        }
        .header .clock {
            font-size: 18px;
        }
        .header button {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        .header button:hover {
            opacity: 0.9;
        }
        .container {
            max-width: 900px;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #5a67d8;
            color: white;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-accept {
            background-color: #4CAF50;
            color: white;
        }
        .btn-decline {
            background-color: #F44336;
            color: white;
        }
        .btn:hover {
            opacity: 0.9;
        }
    </style>
    <script>
        function logout() {
            if (confirm("Are you sure you want to log out?")) {
                window.location.href = "logout.php";
            }
        }
    </script>
</head>
<body>
    <div class="header">
        <img src="Logo.png" alt="Logo">
        <div class="clock" id="clock"></div>
        <button onclick="logout()">Logout</button>
    </div>
    <div class="container">
        <h1>Pending Requests</h1>
        <table>
            <thead>
                <tr>
                    <th>UID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Photo</th>
                    <th>Document</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendingRequests as $request): ?>
                    <tr>
                        <td><?= htmlspecialchars($request['uid']) ?></td>
                        <td><?= htmlspecialchars($request['name']) ?></td>
                        <td><?= htmlspecialchars($request['address']) ?></td>
                        <td>
                            <!-- Debugging: check if photo is not null or empty -->
                            <?php if (!empty($request['photo'])): ?>
                                <img src="data:image/png;base64,<?= base64_encode($request['photo']) ?>" style="width:80px;height:80px;">
                            <?php else: ?>
                                <span>No Photo Available</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <!-- Debugging: check if document is not null or empty -->
                            <?php if (!empty($request['document'])): ?>
                                <img src="data:image/png;base64,<?= base64_encode($request['document']) ?>" style="width:100px;height:100px;">
                            <?php else: ?>
                                No Document
                            <?php endif; ?>
                        </td>
                        <td>
                            <form action="" method="POST">
                                <input type="hidden" name="id" value="<?= $request['id'] ?>">
                                <button type="submit" name="action" value="accept" class="btn btn-accept">Accept</button>
                                <button type="submit" name="action" value="reject" class="btn btn-decline">Reject</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>