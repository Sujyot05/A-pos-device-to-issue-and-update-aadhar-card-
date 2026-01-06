<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="Logo.png" type="image/png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SVCPTEST Mail ADMIN</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f6f8fc;
            margin: 0;
            padding: 0;
        }

        /* HEADER */
        .header {
            background: #d93025;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }

        .header img {
            height: 40px;
            margin-left: 15px;
        }

        /* PROFILE DROPDOWN */
        .profile {
            position: relative;
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid white;
        }

        .dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 50px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            width: 200px;
            text-align: center;
            padding: 10px;
        }

        .dropdown p {
            font-size: 14px;
            color: #555;
            margin: 5px 0;
        }

        .dropdown button {
            background: skyblue;
            border: none;
            color: white;
            font-size: 16px;
            padding: 8px;
            width: 90%;
            margin: 5px;
            border-radius: 20px;
            cursor: pointer;
        }

        .dropdown button:hover {
            background: #3399ff;
        }

        /* TABLE */
        .container {
            width: 80%;
            margin: 20px auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border-bottom: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f1f3f4;
            font-weight: normal;
        }

        tr:hover {
            background: #f9f9f9;
        }

        .subject {
            font-weight: bold;
            color: #1a73e8;
        }

        .message {
            color: #555;
            max-width: 500px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .date {
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <img src="Logo.png" alt="Logo">
   SVCPTEST Mail ADMIN
    <div class="profile" onclick="toggleDropdown()">
        <img src="face.png" alt="Profile">
        <div class="dropdown" id="dropdownMenu">
            <p>Mail ID: <br> <strong>complaints@uidai.gov.in</strong></p>
            <button>My Account</button>
            <button>Settings</button>
            <button>Sign Out</button>
        </div>
    </div>
</div>

<!-- TABLE -->
<div class="container">
    <h2>Inbox</h2>
    <table>
        <tr>
            <th>Sender</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Date</th>
        </tr>
        <tr>
            <td>Machine1@uidai.gov.in</td>
            <td class="subject">Issue with Login</td>
            <td class="message">I am unable to log into Device Showing Error101n</td>
            <td class="date">March 5, 2025</td>
        </tr>
        <tr>
            <td>Sujyot@gmail.com</td>
            <td class="subject">Card Not Issued</td>
            <td class="message">My Aadhar card has not been issued yet...</td>
            <td class="date">March 4, 2025</td>
        </tr>
        <tr>
            <td>65687@yahho.com</td>
            <td class="subject">Verification Delay</td>
            <td class="message">The verification process is taking too long...</td>
            <td class="date">March 3, 2025</td>
        </tr>
        <tr>
            <td>bhakti@sinhgad.edu.com</td>
            <td class="subject">Update Request</td>
            <td class="message">I need to update my address on the card...</td>
            <td class="date">March 2, 2025</td>
        </tr>
        <tr>
            <td>Machine3Uidai.athash@uidai.gov.in</td>
            <td class="subject">Fingerprint Issue</td>
            <td class="message">My Face Not Getting recognized for Forget Password</td>
            <td class="date">March 1, 2025</td>
        </tr>
    </table>
</div>

<script>
    function toggleDropdown() {
        var dropdown = document.getElementById("dropdownMenu");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }

    // Close dropdown when clicking outside
    document.addEventListener("click", function(event) {
        var dropdown = document.getElementById("dropdownMenu");
        var profile = document.querySelector(".profile");
        if (!profile.contains(event.target)) {
            dropdown.style.display = "none";
        }
    });
</script>

</body>
</html>
