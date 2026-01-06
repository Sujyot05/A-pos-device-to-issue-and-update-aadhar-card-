<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
            text-align: center;
        }

        body {
            background-color: #f4f4f4;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .header {
            position: absolute;
            top: 10px;
            left: 20px;
            display: flex;
            align-items: center;
        }

        .header img {
            width: 60px;
            height: 60px;
            margin-right: 10px;
        }

        .header h1 {
            font-size: 22px;
            font-weight: bold;
            color: #333;
        }

        .container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 400px;
        }

        .container img {
            width: 120px;
            margin: 20px 0;
        }

        .message {
            font-size: 18px;
            color: #333;
        }

        .redirect {
            margin-top: 15px;
            font-size: 16px;
            color: #555;
        }

        .redirect a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }

        .redirect a:hover {
            text-decoration: underline;
        }

        .countdown {
            font-size: 20px;
            font-weight: bold;
            color: #d9534f;
            margin-top: 10px;
        }
    </style>
    <script>
        let timeLeft = 5;
        function countdown() {
            document.getElementById("countdown").innerText = timeLeft;
            if (timeLeft === 0) {
                window.location.href = "index.php"; // Change to your main page URL
            } else {
                timeLeft--;
                setTimeout(countdown, 1000);
            }
        }
        window.onload = countdown;
    </script>
</head>
<body>

    <div class="header">
        <img src="Logo.png" alt="Logo">
        <h1>SVCPTEST</h1>
    </div>

    <div class="container">
        <img src="broken.png" alt="Broken Page">
        <p class="message">You are lost! Please click the link below to go to the main page or wait <span id="countdown">5</span> seconds to be redirected automatically.</p>
        <p class="redirect"><a href="index.html">Go to Main Page</a></p>
    </div>

</body>
</html>
