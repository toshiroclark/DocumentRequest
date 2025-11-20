<?php
session_start();
include '../db.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'];
$query = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Get statistics
$requests_query = "SELECT COUNT(*) as total FROM requests";
$requests_result = mysqli_query($conn, $requests_query);
$stats = mysqli_fetch_assoc($requests_result);

// Get announcements
$announcement_query = "SELECT * FROM announcements ORDER BY created_at DESC LIMIT 1";
$announcement_result = mysqli_query($conn, $announcement_query);
$announcement = ($announcement_result) ? mysqli_fetch_assoc($announcement_result) : null;

// Get transaction days
$transaction_query = "SELECT * FROM transaction_days ORDER BY updated_at DESC LIMIT 1";
$transaction_result = mysqli_query($conn, $transaction_query);
$transaction = ($transaction_result) ? mysqli_fetch_assoc($transaction_result) : null;

$success_message = '';
$error_message = '';

// Handle announcement update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_announcement'])) {
    $announcement_content = mysqli_real_escape_string($conn, $_POST['announcement_content'] ?? '');
    
    if (!empty($announcement_content)) {
        if ($announcement) {
            $update_query = "UPDATE announcements SET content='$announcement_content', updated_at=NOW() WHERE id='{$announcement['id']}'";
        } else {
            $update_query = "INSERT INTO announcements (content, created_at, updated_at) VALUES ('$announcement_content', NOW(), NOW())";
        }
        
        if (mysqli_query($conn, $update_query)) {
            $success_message = "Announcement updated successfully!";
            $announcement_result = mysqli_query($conn, $announcement_query);
            $announcement = mysqli_fetch_assoc($announcement_result);
        } else {
            $error_message = "Error: " . mysqli_error($conn);
        }
    }
}

// Handle transaction days update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_transaction'])) {
    $transaction_content = mysqli_real_escape_string($conn, $_POST['transaction_content'] ?? '');
    
    if (!empty($transaction_content)) {
        if ($transaction) {
            $update_query = "UPDATE transaction_days SET content='$transaction_content', updated_at=NOW() WHERE id='{$transaction['id']}'";
        } else {
            $update_query = "INSERT INTO transaction_days (content, created_at, updated_at) VALUES ('$transaction_content', NOW(), NOW())";
        }
        
        if (mysqli_query($conn, $update_query)) {
            $success_message = "Transaction days updated successfully!";
            $transaction_result = mysqli_query($conn, $transaction_query);
            $transaction = mysqli_fetch_assoc($transaction_result);
        } else {
            $error_message = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Document Request System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        .container-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: white;
            padding: 30px 20px;
            border-right: 1px solid #e0e0e0;
            display: flex;
            flex-direction: column;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-section img {
            width: 60px;
            height: 60px;
            margin-bottom: 15px;
        }

        .user-profile {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e0e0e0;
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1b7545 0%, #2a9d5f 100%);
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: white;
        }

        .user-name {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .user-role {
            display: inline-block;
            background: #ffc107;
            color: #333;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .nav-menu {
            flex: 1;
            list-style: none;
            margin-bottom: 20px;
        }

        .nav-item {
            margin-bottom: 15px;
        }

        .nav-link {
            display: block;
            padding: 12px 15px;
            color: #666;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .nav-link.active {
            background: #1b7545;
            color: white;
        }

        .nav-link:hover {
            background: #f0f0f0;
            color: #1b7545;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 12px 15px;
            background: #fff3cd;
            color: #333;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            text-align: left;
        }

        .main-content {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        .header {
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-title h1 {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .header-title p {
            font-size: 13px;
            color: #666;
        }

        .view-requests-btn {
            background: linear-gradient(135deg, #1b7545 0%, #2a9d5f 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .view-requests-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(27, 117, 69, 0.3);
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .card-header {
            background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
            color: #333;
            padding: 15px 20px;
            margin: -25px -25px 15px -25px;
            border-radius: 15px 15px 0 0;
            font-weight: 700;
            font-size: 14px;
        }

        .card-content {
            font-size: 12px;
            color: #666;
            line-height: 1.8;
            margin-bottom: 15px;
            max-height: 200px;
            overflow-y: auto;
        }

        .card-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn {
            flex: 1;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 12px;
            text-decoration: none;
            text-align: center;
        }

        .btn-edit {
            background: #ffc107;
            color: #333;
        }

        .btn-edit:hover {
            background: #ffb300;
        }

        .btn-publish {
            background: linear-gradient(135deg, #1b7545 0%, #2a9d5f 100%);
            color: white;
        }

        .btn-publish:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(27, 117, 69, 0.3);
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }

        .modal-header {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .close {
            font-size: 24px;
            font-weight: bold;
            color: #999;
            cursor: pointer;
        }

        .close:hover {
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
            font-size: 12px;
        }

        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 12px;
            min-height: 150px;
        }

        .modal-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #f5c6cb;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #999;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            margin-top: 40px;
        }

        @media (max-width: 768px) {
            .container-wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                flex-direction: row;
            }

            .main-content {
                padding: 20px;
            }

            .cards-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo-section">
                <img src="../images/ccdi_logo.png" alt="CVSU Logo">
            </div>

            <div class="user-profile">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="user-name">Administrator</div>
                <span class="user-role">Admin</span>
            </div>

            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="admin_dashboard.php" class="nav-link active">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../admin_profile/admin_requests.php" class="nav-link">
                        <i class="fas fa-file"></i> Document Requests
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin_account.php" class="nav-link">
                        <i class="fas fa-user-cog"></i> Account
                    </a>
                </li>
            </ul>

            <a href="../logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Log Out
            </a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="header-title">
                    <h1>PROCESS DOCUMENTS WITH EASE</h1>
                    <p>View Document Requests submitted by the students.</p>
                </div>
                <a href="admin_requests.php" class="view-requests-btn">
                    VIEW REQUESTS <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <?php if (!empty($success_message)): ?>
                <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <div class="cards-grid">
                <!-- Announcement Board -->
                <div class="card">
                    <div class="card-header">Announcement Board</div>
                    <div class="card-content">
                        <strong>Currently Published:</strong><br><br>
                        <?php if ($announcement): ?>
                            <?php echo nl2br(htmlspecialchars($announcement['content'])); ?>
                        <?php else: ?>
                            No announcement published yet.
                        <?php endif; ?>
                    </div>
                    <div class="card-buttons">
                        <button class="btn btn-edit" onclick="openModal('announcementModal')">Edit</button>
                        <button class="btn btn-publish" onclick="openModal('announcementModal')">Publish</button>
                    </div>
                </div>

                <!-- Transaction Days -->
                <div class="card">
                    <div class="card-header">Transaction Days</div>
                    <div class="card-content">
                        <strong>Currently Published:</strong><br><br>
                        <?php if ($transaction): ?>
                            <?php echo nl2br(htmlspecialchars($transaction['content'])); ?>
                        <?php else: ?>
                            No transaction days published yet.
                        <?php endif; ?>
                    </div>
                    <div class="card-buttons">
                        <button class="btn btn-edit" onclick="openModal('transactionModal')">Edit</button>
                        <button class="btn btn-publish" onclick="openModal('transactionModal')">Publish</button>
                    </div>
                </div>
            </div>

            <div class="footer">
                CCDI Website | © Copyright 2025 Computer Communication Development Institute | Document Request System
            </div>
        </div>
    </div>

    <!-- Announcement Modal -->
    <div id="announcementModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <span>Edit Announcement</span>
                <span class="close" onclick="closeModal('announcementModal')">&times;</span>
            </div>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Announcement Content</label>
                    <textarea name="announcement_content" required><?php echo htmlspecialchars($announcement['content'] ?? ''); ?></textarea>
                </div>
                <div class="modal-buttons">
                    <button type="button" class="btn btn-edit" onclick="closeModal('announcementModal')">Cancel</button>
                    <button type="submit" name="update_announcement" class="btn btn-publish">Update</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Transaction Modal -->
    <div id="transactionModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <span>Edit Transaction Days</span>
                <span class="close" onclick="closeModal('transactionModal')">&times;</span>
            </div>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Transaction Days Content</label>
                    <textarea name="transaction_content" required><?php echo htmlspecialchars($transaction['content'] ?? ''); ?></textarea>
                </div>
                <div class="modal-buttons">
                    <button type="button" class="btn btn-edit" onclick="closeModal('transactionModal')">Cancel</button>
                    <button type="submit" name="update_transaction" class="btn btn-publish">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>