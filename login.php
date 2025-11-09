<?php
// Start session for user authentication
session_start();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Basic validation
    if (empty($role) || empty($username) || empty($password)) {
        $error = "All fields are required.";
    } else {
        // Placeholder authentication logic (replace with actual database check)
        // Example: Assume admin:admin123 and faculty:faculty123 as valid credentials
        $validCredentials = false;
        if ($role == "admin" && $username == "admin" && $password == "admin123") {
            $validCredentials = true;
            $_SESSION['role'] = 'admin';
            $_SESSION['username'] = $username;
            if ($validCredentials) {
            // Redirect to dashboard
            header("Location: admin_view.php");
            exit();
        } else {
            $error = "Invalid username, password, or role.";
        }
        } elseif ($role == "faculty" && $username == "faculty" && $password == "faculty123") {
            $validCredentials = true;
            $_SESSION['role'] = 'faculty';
            $_SESSION['username'] = $username;
        }

        if ($validCredentials) {
            // Redirect to dashboard
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid username, password, or role.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.1);
            width: 380px;
            text-align: center;
        }

        .login-box h2 {
            margin-bottom: 25px;
            color: #1f2a44;
        }

        .login-box select,
        .login-box input {
            width: 90%;
            padding: 12px;
            margin: 12px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        .login-box button {
            width: 95%;
            padding: 12px;
            background: #1f2a44; /* dark navy blue */
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        .login-box button:hover {
            background: #0f172a;
        }

        .role-select {
            background: #eef1f6;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <img src="pimr logo.png" width="200" alt="PIMR Logo">
        <h2>Login</h2>

        <?php if (isset($error)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <select name="role" class="role-select" required>
                <option value="" disabled selected>Select Role</option>
                <option value="admin">Admin</option>
                <option value="faculty">Faculty</option>
            </select><br>
            
            <input type="text" name="username" placeholder="Enter Username" required><br>    
            <input type="password" name="password" placeholder="Enter Password" required><br>
            
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>