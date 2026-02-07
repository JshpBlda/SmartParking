<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SmartParkMini-City</title>
    <link rel="stylesheet" href="style.css/style.css">
    <style>
        .admin-login-container {
            max-width: 400px;
            margin: 80px auto;
            background: #fff;
            padding: 32px 24px;
            border-radius: 10px;
            box-shadow: 0 0 18px 2px rgba(0,128,128,0.15), 0 0 10px rgba(0,0,0,0.08);
            border: 2.5px solid #008080;
            transition: box-shadow 0.2s, border 0.2s;
        }
        .admin-login-container h2 {
            text-align: center;
            margin-bottom: 24px;
            color: #002D62;
        }
        .admin-login-container input[type="text"],
        .admin-login-container input[type="password"],
        .admin-login-container select {
            width: 100%;
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        .admin-login-container button {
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
        .admin-login-container button:hover {
            background: #002D62;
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
        <div class="admin-login-container">
            <h2>Admin Login</h2>
            <?php if(isset($_GET['error'])): ?>
                <div class="error-message">Invalid username or password.</div>
            <?php endif; ?>
            <form id="admin-login-form" action="php/admin_login.php" method="POST">
                <input type="text" name="admin_user_id" placeholder="Admin User ID" required>
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" id="login-btn">Login</button>
            </form>
            <div id="login-loading" style="display:none;text-align:center;margin-top:10px;">
                <span style="color:#008080;font-weight:bold;">Logging in...</span>
            </div>
            <script>
            document.getElementById('admin-login-form').addEventListener('submit', function(e) {
                e.preventDefault();
                document.getElementById('login-btn').disabled = true;
                document.getElementById('login-loading').style.display = 'block';
                setTimeout(() => {
                    e.target.submit();
                }, 1200); // 1.2 seconds delay
            });
            </script>
            <div style="margin-top:18px; text-align:center;">
                <span>Don't have an account yet?</span><br>
                <a href="admin_signup.php">
                    <button type="button" style="margin-top:8px; width:60%; background:#002D62;">Signup</button>
                </a>
            </div>
        </div>
    </section>
</body>
</html>
