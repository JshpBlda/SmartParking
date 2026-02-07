<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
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
            background: linear-gradient(135deg, #1d2b64, #f8cdda);
        }
        .container {
            width: 350px;
            background: white;
            border-radius: 10px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            position: relative;
        }
        .form {
            width: 100%;
            padding: 40px;
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
            font-weight: bold;
            color: #333;
        }
        label {
            display: block;
            text-align: left;
            margin-bottom: 6px;
            color: #333;
            font-size: 15px;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0 18px 0;
            border: none;
            border-radius: 5px;
            background: #f4f4f4;
            transition: all 0.3s ease;
            outline: none;
        }
        input:focus {
            background: #e0e0e0;
        }
        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background: #1d2b64;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        button:hover {
            background: #14204e;
        }
        .back-link {
            display: inline-block;
            background: #1d2b64;
            color: white;
            border-radius: 5px;
            padding: 6px 18px;
            font-size: 15px;
            font-weight: bold;
            text-decoration: none;
            margin-top: 18px;
            transition: background 0.3s ease;
        }
        .back-link:hover {
            background: #14204e;
        }
    </style>
</head>
<body>
    <div class="container">
        <form class="form" action="php/forgot_password_request.php" method="POST">
            <h2>Forgot Password</h2>
            <label for="email">Enter your email address:</label>
            <input type="email" id="email" name="email" required>
            <button type="submit">Send Reset Link</button>
            <a href="index.html" class="back-link">Back to Login</a>
        </form>
    </div>
</body>
</html>
