<?php
session_start();
include '../db.php';

// Check if user is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'student') {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'];
$query = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

$documents = [
    [
        'name' => 'Registration Form (Reg. Form)',
        'icon' => '📄'
    ],
    [
        'name' => 'Certificate of Grades (COG)',
        'icon' => '📄'
    ],
    [
        'name' => 'Certificate of Enrollment (COE)',
        'icon' => '📄'
    ],
    [
        'name' => 'Transcript of Records (TOR)',
        'icon' => '📄'
    ],
    [
        'name' => 'Good Moral Certificate',
        'icon' => '📄'
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Documents - CVSU</title>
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
            background: #1076d1;
            padding: 30px 20px;
            border-right: 1px solid #1076d1;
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
            background-color: white;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }

        .user-name {
            font-size: 16px;
            font-weight: 600;
            color: white;
            margin-bottom: 5px;
        }

        .user-role {
            display: inline-block;
            background: #a41d31;
            color: white;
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
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .nav-link:hover {
            background: #f0f0f0;
            color: #a41d31;
        }

        .nav-link.active {
            background: #1b7545;
            color: white;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 12px 15px;
            background: #a41d31;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: left;
        }

        .logout-btn:hover {
            background: #ffc107;
        }

        .main-content {
            flex: 1;
            padding: 40px;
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
            border-bottom: 3px solid #a41d31;
            padding-bottom: 10px;
        }

        .notification-icon {
            font-size: 24px;
            color: #a41d31;
            cursor: pointer;
        }

        .documents-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .documents-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .document-card {
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .document-card:hover {
            transform: translateY(-10px);
        }

        .document-icon {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #a41d31 0%, #a41d31 100%);
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            box-shadow: 0 5px 15px rgba(255, 165, 0, 0.3);
        }

        .document-name {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            line-height: 1.4;
        }

        .request-button {
            background: linear-gradient(135deg, #a41d31 0%, #a41d31 100%);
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
            margin-top: 30px;
        }

        .request-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(27, 117, 69, 0.3);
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

            .documents-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="container-wrapper">
        <!-- Sidebar -->
        
        <?php
          include '../components/sidebar.php'
        ?>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="header-title">
                    <h1>AVAILABLE DOCUMENTS</h1>
                </div>
                <div class="notification-icon">
                    <i class="fas fa-bell"></i>
                </div>
            </div>

            <div class="documents-container">
                <div class="documents-grid">
                    <?php foreach ($documents as $doc): ?>
                    <div class="document-card">
                        <div class="document-icon"><?php echo $doc['icon']; ?></div>
                        <div class="document-name"><?php echo htmlspecialchars($doc['name']); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div style="text-align: center;">
                    <a href="request_document.php" class="request-button">
                        REQUEST NOW <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="footer">
                CCDI Website | © Copyright 2024 Computer Communication Development Institute | Document Request System
            </div>
        </div>
    </div>
</body>
</html>