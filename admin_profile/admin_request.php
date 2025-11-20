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

// Get all requests
$requests_query = "SELECT r.*, u.full_name FROM requests r LEFT JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC";
$requests_result = mysqli_query($conn, $requests_query);
$requests = ($requests_result) ? mysqli_fetch_all($requests_result, MYSQLI_ASSOC) : [];

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $request_id = mysqli_real_escape_string($conn, $_POST['request_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $scheduled_pickup = mysqli_real_escape_string($conn, $_POST['scheduled_pickup'] ?? '');
    
    $update_query = "UPDATE requests SET status='$status' WHERE id='$request_id'";
    if (!empty($scheduled_pickup)) {
        $update_query = "UPDATE requests SET status='$status', scheduled_pickup='$scheduled_pickup' WHERE id='$request_id'";
    }
    
    if (mysqli_query($conn, $update_query)) {
        header("Location: ../admin_requests.php");
        exit();
    }
}

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 13;
$offset = ($page - 1) * $per_page;
$total = count($requests);
$total_pages = ceil($total / $per_page);
$paginated_requests = array_slice($requests, $offset, $per_page);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Requests - Admin</title>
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
        }

        .header-title h1 {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
            border-bottom: 3px solid #1b7545;
            padding-bottom: 10px;
        }

        .header-title p {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }

        .download-btn {
            float: right;
            background: #ffc107;
            color: #333;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        table thead {
            background: linear-gradient(135deg, #1b7545 0%, #2a9d5f 100%);
            color: white;
        }

        table th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }

        table tbody tr:hover {
            background: #f9f9f9;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 10px;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-received {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-completed {
            background: #d4edda;
            color: #155724;
        }

        .status-select {
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 10px;
        }

        .action-btn {
            background: linear-gradient(135deg, #1b7545 0%, #2a9d5f 100%);
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 10px;
            font-weight: 600;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .pagination button, .pagination a {
            padding: 8px 12px;
            border: none;
            background: #e0e0e0;
            color: #333;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            font-size: 12px;
            text-decoration: none;
        }

        .pagination button:hover, .pagination a:hover {
            background: #1b7545;
            color: white;
        }

        .page-info {
            text-align: center;
            font-size: 12px;
            color: #666;
            margin-top: 15px;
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

            .table-container {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo-section">
                <img src="ccdi_logo.png" alt="CVSU Logo">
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
                    <a href="admin_dashboard.php" class="nav-link">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin_requests.php" class="nav-link active">
                        <i class="fas fa-file"></i> Document Requests
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin_account.php" class="nav-link">
                        <i class="fas fa-user-cog"></i> Account
                    </a>
                </li>
            </ul>

            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Log Out
            </a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1 class="header-title" style="margin-bottom: 0;">DOCUMENT REQUESTS</h1>
                <p style="font-size: 13px; color: #666; margin-top: 5px;">You can view and update the status and pick-up schedule of the document request.</p>
            </div>

            <button class="download-btn">
                <i class="fas fa-download"></i> DOWNLOAD REPORT
            </button>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>REQUEST NO.</th>
                            <th>STUDENT NUMBER</th>
                            <th>STUDENT NAME</th>
                            <th>COURSE</th>
                            <th>CONTACT #</th>
                            <th>CVSU EMAIL</th>
                            <th>PAYMENT METHOD</th>
                            <th>DATE REQUESTED</th>
                            <th>SCHEDULED PICK-UP</th>
                            <th>RESCHEDULED</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($paginated_requests)): ?>
                        <tr>
                            <td colspan="11" style="text-align: center; padding: 40px; color: #999;">
                                No requests found
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($paginated_requests as $req): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($req['id']); ?></td>
                                <td><?php echo htmlspecialchars($req['student_number']); ?></td>
                                <td><?php echo htmlspecialchars($req['firstname'] . ' ' . $req['surname']); ?></td>
                                <td><?php echo htmlspecialchars($req['course']); ?></td>
                                <td><?php echo htmlspecialchars($req['contact_no']); ?></td>
                                <td><?php echo htmlspecialchars($req['email']); ?></td>
                                <td><?php echo ucfirst(htmlspecialchars($req['payment_method'])); ?></td>
                                <td><?php echo date('m/d/Y', strtotime($req['created_at'])); ?></td>
                                <td><?php echo $req['scheduled_pickup'] ? date('m/d/Y', strtotime($req['scheduled_pickup'])) : '-'; ?></td>
                                <td>
                                    <?php if ($req['rescheduled']): ?>
                                        <i class="fas fa-check" style="color: #28a745;"></i>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <select class="status-select" onchange="updateStatus(<?php echo $req['id']; ?>, this.value)">
                                        <option value="pending" <?php echo $req['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="received" <?php echo $req['status'] == 'received' ? 'selected' : ''; ?>>Received</option>
                                        <option value="completed" <?php echo $req['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    </select>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=1">FIRST</a>
                    <a href="?page=<?php echo $page - 1; ?>">PREVIOUS</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if ($i == $page): ?>
                        <button disabled style="background: #1b7545; color: white;"><?php echo $i; ?></button>
                    <?php else: ?>
                        <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?php echo $page + 1; ?>">NEXT</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div class="page-info">
                viewing <?php echo min($offset + 1, $total); ?> out of <?php echo $total; ?> requests
            </div>
        </div>
    </div>

    <script>
        function updateStatus(requestId, status) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '';
            form.innerHTML = `
                <input type="hidden" name="request_id" value="${requestId}">
                <input type="hidden" name="status" value="${status}">
                <input type="hidden" name="update_status" value="1">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>