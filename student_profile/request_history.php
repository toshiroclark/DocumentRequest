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

// Get all requests for this user
$request_query = "SELECT * FROM requests WHERE user_id='{$user['id']}' ORDER BY created_at DESC";
$request_result = mysqli_query($conn, $request_query);
$all_requests = ($request_result) ? mysqli_fetch_all($request_result, MYSQLI_ASSOC) : [];

// Group requests by document type
$requests_by_doc = [];
$requests_by_doc['All Request'] = $all_requests;

foreach ($all_requests as $req) {
    $docs = explode(',', $req['documents']);
    foreach ($docs as $doc) {
        $doc = trim($doc);
        if (!isset($requests_by_doc[$doc])) {
            $requests_by_doc[$doc] = [];
        }
        if (!in_array($req, $requests_by_doc[$doc])) {
            $requests_by_doc[$doc][] = $req;
        }
    }
}

$active_filter = 'All Request';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request History - CCDI</title>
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
            background: #a41d31;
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

        .header-title p {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }

        .notification-icon {
            font-size: 24px;
            color: #a41d31;
            cursor: pointer;
        }

        .history-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .accordion {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .accordion-item {
            border: none;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .accordion-button {
            background: linear-gradient(135deg, #1b7545 0%, #2a9d5f 100%);
            color: white;
            padding: 15px 20px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            transition: all 0.3s ease;
        }

        .accordion-button:hover {
            opacity: 0.9;
        }

        .accordion-button.active {
            background: linear-gradient(135deg, #155a38 0%, #1b7545 100%);
        }

        .accordion-icon {
            transition: transform 0.3s ease;
        }

        .accordion-button.active .accordion-icon {
            transform: rotate(180deg);
        }

        .accordion-content {
            display: none;
            padding: 20px;
            background: #f9f9f9;
            max-height: 500px;
            overflow-y: auto;
        }

        .accordion-content.active {
            display: block;
        }

        .request-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-left: 4px solid #1b7545;
            font-size: 12px;
        }

        .request-item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .request-item-title {
            font-weight: 600;
            color: #333;
        }

        .request-item-date {
            color: #999;
            font-size: 11px;
        }

        .request-item-status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-completed {
            background: #d4edda;
            color: #155724;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .request-item-details {
            font-size: 12px;
            color: #666;
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px solid #e0e0e0;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 40px;
            margin-bottom: 15px;
            opacity: 0.5;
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
        }
    </style>
</head>
<body>
    <div class="container-wrapper">
        <!-- Sidebar -->
    
        <?php
            include '../components/sidebar.php';
        ?>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="header-title">
                    <h1>REQUEST HISTORY</h1>
                    <p>You can set pick-up schedule and view all the document request transactions you made on this section.</p>
                </div>
                <div class="notification-icon">
                    <i class="fas fa-bell"></i>
                </div>
            </div>

            <div class="history-container">
                <div class="accordion">
                    <?php if (empty($all_requests)): ?>
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>No requests found</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($requests_by_doc as $doc_type => $requests): ?>
                        <div class="accordion-item">
                            <button class="accordion-button" onclick="toggleAccordion(this)">
                                <span><?php echo htmlspecialchars($doc_type); ?></span>
                                <i class="fas fa-chevron-down accordion-icon"></i>
                            </button>
                            <div class="accordion-content">
                                <?php foreach ($requests as $req): ?>
                                <div class="request-item">
                                    <div class="request-item-header">
                                        <div class="request-item-title">Request ID: <?php echo htmlspecialchars($req['id']); ?></div>
                                        <span class="request-item-status status-<?php echo htmlspecialchars($req['status']); ?>">
                                            <?php echo ucfirst(htmlspecialchars($req['status'])); ?>
                                        </span>
                                    </div>
                                    <div class="request-item-date">
                                        Requested: <?php echo date('M d, Y', strtotime($req['created_at'])); ?>
                                    </div>
                                    <div class="request-item-details">
                                        <strong>Documents:</strong> <?php echo htmlspecialchars($req['documents']); ?><br>
                                        <strong>Payment Method:</strong> <?php echo ucfirst(htmlspecialchars($req['payment_method'])); ?><br>
                                        <a href="request_summary.php?id=<?php echo $req['id']; ?>" style="color: #1b7545; text-decoration: none; font-weight: 600;">
                                            View Details <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="footer">
                CCDI Website | © Copyright 2025 Computer Communication Development Institute | Document Request System
            </div>
        </div>
    </div>

    <script>
        function toggleAccordion(button) {
            const content = button.nextElementSibling;
            const isActive = button.classList.contains('active');

            // Close all accordions
            document.querySelectorAll('.accordion-button').forEach(btn => {
                btn.classList.remove('active');
                btn.nextElementSibling.classList.remove('active');
            });

            // Open clicked accordion
            if (!isActive) {
                button.classList.add('active');
                content.classList.add('active');
            }
        }

        // Open first accordion by default
        document.addEventListener('DOMContentLoaded', function() {
            const firstButton = document.querySelector('.accordion-button');
            if (firstButton) {
                firstButton.click();
            }
        });
    </script>
</body>
</html>