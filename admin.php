<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            width: 350px;
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .header img {
            width: 50px;
            margin-right: 10px;
        }

        .header h1 {
            font-size: 22px;
            font-weight: 600;
        }

        .input-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .input-group label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            outline: none;
        }

        .input-group input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #ff416c, #ff4b2b);
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-btn:hover {
            transform: scale(1.05);
            box-shadow: 0px 0px 20px rgba(255, 99, 71, 0.8);
        }

        .error {
            color: #ff4b2b;
            margin-top: 10px;
            font-size: 14px;
        }

        .footer {
            margin-top: 15px;
            font-size: 12px;
            color: #ddd;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="header">
            <img src="Logo.png" alt="Logo">
            <h1>Admin Login</h1>
        </div>

        <form id="loginForm">
            <div class="input-group">
                <label for="admin_id">Admin ID</label>
                <input type="text" name="admin_id" id="admin_id" required placeholder="Enter Admin ID">
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required placeholder="Enter Password">
            </div>

            <button type="button" class="login-btn" onclick="validateLogin()">Login</button>
            <p id="errorMessage" class="error"></p>
        </form>

        <div class="footer">
            &copy; 2025 SVCP IT Department
        </div>
    </div>

    <script>
        async function validateLogin() {
            const adminId = document.getElementById("admin_id").value;
            const password = document.getElementById("password").value;

            if (!adminId || !password) {
                document.getElementById("errorMessage").innerText = "Please enter Admin ID and Password.";
                return;
            }

            // Sending login request to validate_login.php
            const response = await fetch("validate_login.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ admin_id: adminId, password: password })
            });

            const result = await response.json();

            if (result.success) {
                console.log("ID & Password correct. Proceeding to fingerprint authentication...");
                authenticateFingerprint();
            } else {
                document.getElementById("errorMessage").innerText = "Invalid credentials!";
            }
        }

        async function authenticateFingerprint() {
            if (!window.PublicKeyCredential) {
                document.getElementById("errorMessage").innerText = "Fingerprint authentication not supported.";
                return;
            }

            console.log("Starting fingerprint authentication...");

            const challenge = new Uint8Array(32);
            window.crypto.getRandomValues(challenge);

            const publicKey = {
                challenge: challenge,
                timeout: 60000,
                userVerification: "required"
            };

            try {
                const assertion = await navigator.credentials.get({ publicKey });
                console.log("Fingerprint authentication successful:", assertion);
                window.location.href = "admin_dashboard.php";
            } catch (error) {
                console.error("Fingerprint authentication failed:", error);
                document.getElementById("errorMessage").innerText = "Fingerprint authentication failed!";
            }
        }
    </script>

</body>
</html>
