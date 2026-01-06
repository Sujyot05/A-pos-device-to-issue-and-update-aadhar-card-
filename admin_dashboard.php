<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        /* Import Google Fonts */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f4f4;
            color: #333;
            transition: background 0.3s, color 0.3s;
        }

        /* Dark Mode */
        body.dark-mode {
            background: #1a1a1a;
            color: #fff;
        }

        /* Header */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 30px;
            background: linear-gradient(to right, #ff3e3e, #1e90ff);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }

        .header img {
            width: 50px;
            border-radius: 50%;
        }

        .admin-info {
            display: flex;
            align-items: center;
        }

        .admin-info h2 {
            margin-left: 10px;
            font-size: 18px;
            font-weight: bold;
        }

        .marquee {
            flex-grow: 1;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            text-shadow: 2px 2px 5px rgba(255, 255, 255, 0.5);
        }

        .logout-btn {
            background-color: #ffcc00;
            color: black;
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            margin-right: 1.5cm;
        }

        .logout-btn:hover {
            background: #ffaa00;
            transform: scale(1.05);
        }

        /* Dashboard Content */
        .content {
            padding-top: 100px;
            text-align: center;
        }

        .content h1 {
            font-size: 26px;
            color: #ff3e3e;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.2);
        }

        /* Buttons */
        .btn-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        .btn {
            padding: 15px 30px;
            font-size: 18px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }

        .btn-list { background: #0077b6; }
        .btn-check { background: #90be6d; }
        .btn-complaints { background: #f94144; }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.3);
        }

        /* Privacy Guidelines */
        .guidelines {
            margin: 30px auto;
            padding: 20px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            width: 80%;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            text-align: left;
            font-size: 14px;
            line-height: 1.6;
            transition: 0.3s;
        }

        .guidelines h2 {
            color: #333;
            margin-bottom: 10px;
        }

        .guidelines ul {
            padding-left: 20px;
            list-style: disc;
        }

        /* Footer */
        .footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
            background: linear-gradient(to right, #ff3e3e, #1e90ff);
            color: white;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        .dark-mode-toggle {
            cursor: pointer;
            font-size: 18px;
            background: #ffcc00;
            color: black;
            padding: 6px 12px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .dark-mode-toggle:hover {
            background: #ffaa00;
        }

        .branding {
            position: absolute;
            bottom: -30px;
            width: 100%;
            text-align: center;
            font-size: 14px;
            color: #555;
        }

        /* Disable Right Click */
        body.dark-mode .guidelines {
            background: rgba(0, 0, 0, 0.9);
            color: white;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <div class="admin-info">
            <img src="admin.png" alt="Admin Photo">
            <h2>SUJYOT</h2>
        </div>
        <marquee class="marquee">WELCOME ADMIN</marquee>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <h1>Welcome to the Admin Dashboard</h1>
        <div class="btn-container">
            <a href="locate.html" class="btn btn-list">List of Centers</a>
            <a href="aadhar.php" class="btn btn-check">Check Aadhar Details</a>
            <a href="view_complaints.php" class="btn btn-complaints">View Complaints</a>
        </div>

        <div class="guidelines">
            <h2>Privacy Guidelines:</h2>
            <ul>
                <li>Ensure all data is handled with utmost confidentiality.</li>
                <li>Do not share sensitive information with unauthorized individuals.</li>
                <li>Regularly update your password to maintain security.</li>
                <li>Report any suspicious activity immediately to IT support.</li>
            </ul>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <span class="dark-mode-toggle" onclick="toggleDarkMode()">🌓 Dark Mode</span>
    </div>

    <!-- Branding -->
    <div class="branding">Developed by  sujyot5</div>

    <script>
        function toggleDarkMode() {
            document.body.classList.toggle("dark-mode");
        }
    </script>

</body>
</html>
