<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Signup - SmartParkMini-City</title>
    <link rel="stylesheet" href="style.css/style.css">
    <style>
        .admin-signup-container {
            max-width: 400px;
            margin: 80px auto;
            background: #fff;
            padding: 32px 24px;
            border-radius: 10px;
            box-shadow: 0 0 18px 2px rgba(0,128,128,0.15), 0 0 10px rgba(0,0,0,0.08);
            border: 2.5px solid #008080;
            transition: box-shadow 0.2s, border 0.2s;
        }
        .admin-signup-container h2 {
            text-align: center;
            margin-bottom: 24px;
            color: #002D62;
        }
        .admin-signup-container input[type="text"],
        .admin-signup-container input[type="password"],
        .admin-signup-container input[type="email"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        .admin-signup-container select {
            width: 100%;
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        .admin-signup-container button {
            width: 100%;
            padding: 10px;
            background: #008080;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .admin-signup-container button:hover {
            background: #002D62;
        }
        .success-message {
            color: #28a745;
            text-align: center;
            margin-bottom: 12px;
        }
        .error-message {
            color: #d9534f;
            text-align: center;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
    <header style="text-align:center;">
        <h1 style="margin:0;">SmartParkMini-City</h1>
    </header>
    <section>
        <div class="admin-signup-container">
            <h2>Admin Signup</h2>
            <?php if(isset($_GET['success'])): ?>
                <div class="success-message" id="success-message">
                    Account created successfully!<br>
                    <span style="color:#008080;font-weight:bold;display:block;margin-top:10px;">Redirecting to login...</span>
                    <div style="margin-top:8px;">
                        <svg width="32" height="32" viewBox="0 0 50 50">
                            <circle cx="25" cy="25" r="20" fill="none" stroke="#008080" stroke-width="5" stroke-linecap="round" stroke-dasharray="31.4 31.4" transform="rotate(-90 25 25)">
                                <animateTransform attributeName="transform" type="rotate" from="0 25 25" to="360 25 25" dur="1s" repeatCount="indefinite"/>
                            </circle>
                        </svg>
                    </div>
                </div>
                <script>
                setTimeout(function() {
                    window.location.href = 'admin_login.php';
                }, 2500);
                </script>
            <?php elseif(isset($_GET['error'])): ?>
                <div class="error-message"><?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>
            <form id="admin-signup-form" action="php/admin_signup.php" method="POST">
                <input type="text" name="admin_user_id" placeholder="Admin User ID (unique)" required>
                <input type="text" name="full_name" placeholder="Full Name" required>
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                <select name="role" required>
                    <option value="admin">Admin</option>
                    <option value="staff">Staff</option>
                </select>
                <button type="submit" id="signup-btn">Sign Up</button>
            </form>
            <div id="signup-loading" style="display:none;text-align:center;margin-top:10px;">
                <span style="color:#008080;font-weight:bold;">Creating account...</span>
                <div style="margin-top:8px;">
                    <svg width="32" height="32" viewBox="0 0 50 50">
                        <circle cx="25" cy="25" r="20" fill="none" stroke="#008080" stroke-width="5" stroke-linecap="round" stroke-dasharray="31.4 31.4" transform="rotate(-90 25 25)">
                            <animateTransform attributeName="transform" type="rotate" from="0 25 25" to="360 25 25" dur="1s" repeatCount="indefinite"/>
                        </circle>
                    </svg>
                </div>
            </div>
            <script>
            document.getElementById('admin-signup-form').addEventListener('submit', function(e) {
                document.getElementById('signup-btn').disabled = true;
                document.getElementById('signup-loading').style.display = 'block';
            });
            </script>
            <div style="margin-top:18px; text-align:center;">
                <span>Already have an account?</span><br>
                <a href="admin_login.php">
                    <button type="button" style="margin-top:8px; width:60%; background:#002D62;">Login</button>
                </a>
            </div>
        </div>
    </section>
</body>
</html>
