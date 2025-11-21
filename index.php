<?php
session_start();
include 'db.php';

$error = '';
$current_tab = isset($_POST['role']) ? $_POST['role'] : 'student';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    // Query to check if user exists with matching role
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password' AND role='$role'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['user_id'] = $row['id'];

        if ($row['role'] == 'admin') {
            header("Location: admin_profile/admin_dashboard.php");
        } else {
            header("Location: student_profile/student_dashboard.php");
        }
        exit();
    } else {
        $error = "Invalid username, password, or role!";
        $current_tab = $_POST['role'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Document Request System - CVSU</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ffcd03 0%, #ffcd03 50%, #ffcd03 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            display: flex;
            gap: 40px;
            max-width: 1200px;
            width: 100%;
            align-items: center;
        }

        .left-section {
            flex: 1;
            color: white;
            text-align: center;
            display: none;
        }

        @media (min-width: 768px) {
            .left-section {
                display: block;
            }
        }
        .left-section h1 {
            font-size: 32px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .left-section p {
            font-size: 16px;
            opacity: 0.95;
            line-height: 1.6;
        }

        .right-section {
            flex: 1;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 450px;
        }

        .tabs {
            display: flex;
            gap: 0;
            margin-bottom: 30px;
            border-bottom: 2px solid #e0e0e0;
        }

        .tab-button {
            flex: 1;
            padding: 15px 20px;
            border: none;
            background: none;
            font-size: 16px;
            font-weight: 600;
            color: #999;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .tab-button.active {
            color: #1177d1;
            border-bottom-color: #1177d1;
        }

        .tab-button:hover {
            color: #1177d1;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .form-group input:focus {
            outline: none;
            border-color: #1177d1;
            box-shadow: 0 0 0 3px rgba(27, 117, 69, 0.1);
        }

        .error-message {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #c33;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #1177d1 0%, #1177d1 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(27, 117, 69, 0.3);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .help-text {
            text-align: center;
            font-size: 12px;
            color: #999;
            margin-top: 15px;
        }

        .help-text a {
            color: #1177d1;
            text-decoration: none;
            font-weight: 600;
        }

        .help-text a:hover {
            text-decoration: underline;
        }

        .heading {
            color: #1177d1;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .subheading {
            color: #999;
            font-size: 13px;
            margin-bottom: 25px;
        }

        input::placeholder {
            color: #bbb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-section">
            <div class="logo">
                <img src="images/ccdi_logo.png" alt="CCDI Logo" style="width: 100px; height: 200%">
            </div>
            <h1 style="color: #1177d1">Online Document Request System</h1>
            <p>Computer Communication Development Institure, <br>Online Document Request System</p>
        </div>

        <div class="right-section">
            <div class="tabs">
                <button type="button" class="tab-button <?php echo $current_tab === 'student' ? 'active' : ''; ?>" onclick="switchTab('student')">
                    Student
                </button>
                <button type="button" class="tab-button <?php echo $current_tab === 'admin' ? 'active' : ''; ?>" onclick="switchTab('admin')">
                    Admin
                </button>
            </div>

            <?php if (!empty($error)): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="heading">LOG IN YOUR ACCOUNT</div>
                <div class="subheading">Effortlessly request documents online</div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="••••••••••••" required>
                </div>

                <input type="hidden" id="role" name="role" value="student">

                <button type="submit" class="login-button">Login</button>

                <div class="help-text">
                    For document request assistance, <a href="#help">click here</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            document.getElementById('role').value = tab;
        }
    </script>
</body>
</html>