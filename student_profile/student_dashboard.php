<?php
session_start();
include '../db.php';

// Check if user is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'student') {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'];

// Get user details
$query = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Error: " . mysqli_error($conn));
}

$user = mysqli_fetch_assoc($result);

if (!$user) {
    header("Location: ../index.php");
    exit();
}

// Get user's request history
$request_query = "SELECT * FROM requests WHERE user_id='{$user['id']}' ORDER BY created_at DESC LIMIT 10";
$request_result = mysqli_query($conn, $request_query);
$requests = ($request_result) ? mysqli_fetch_all($request_result, MYSQLI_ASSOC) : [];

// Get announcements
$announcement_query = "SELECT * FROM announcements ORDER BY created_at DESC LIMIT 1";
$announcement_result = mysqli_query($conn, $announcement_query);
$announcement = ($announcement_result) ? mysqli_fetch_assoc($announcement_result) : null;

// Get transaction days info
$transaction_query = "SELECT * FROM transaction_days ORDER BY updated_at DESC LIMIT 1";
$transaction_result = mysqli_query($conn, $transaction_query);
$transaction = ($transaction_result) ? mysqli_fetch_assoc($transaction_result) : null;
?>

<!DOCTYPE html>
<html lang="en">
<?php
  include '../components/head.php';
?>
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
                    <p>Computer Communication Development Institute Document Request System</p>
                    <h1>REQUEST ACADEMIC DOCUMENTS WITH EASE</h1>
                    <span>Request your Academic Records from the School Online.</span>
                </div>
                <div class="notification-icon">
                    <i class="fas fa-bell"></i>
                </div>
            </div>

            <!-- Hero Section -->
            <div class="hero-section">
                <div class="hero-content">
                    <p>Request your Academic Records from the University<br><strong>Online.</strong></p>
                    <a href="request_document.php" class="request-btn">
                        REQUEST NOW <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Steps Section -->
            <div class="steps-section">
                <div class="steps-title">
                    <i class="fas fa-check-circle"></i> 4 EASY STEPS TO CREATE A REQUEST
                </div>
                <div class="steps-grid">
                    <div class="step-card">
                        <div class="step-number">Step #1</div>
                        <div class="step-title">Click the "Request Now" button</div>
                        <div class="step-description">Start your document request by clicking the request button.</div>
                    </div>
                    <div class="step-card">
                        <div class="step-number">Step #2</div>
                        <div class="step-title">Fill-out the request form</div>
                        <div class="step-description">Complete all required fields with your information.</div>
                    </div>
                    <div class="step-card">
                        <div class="step-number">Step #3</div>
                        <div class="step-title">Choose your preferred payment method</div>
                        <div class="step-description">Select from available payment options for your request.</div>
                    </div>
                    <div class="step-card">
                        <div class="step-number">Step #4</div>
                        <div class="step-title">Set appointment date and wait for confirmation</div>
                        <div class="step-description">Schedule your pickup and receive confirmation via email.</div>
                    </div>
                </div>
            </div>

            <!-- Info Section -->
            <div class="info-section">
                <div class="info-card">
                    <h3>Announcement</h3>
                    <div class="info-content">
                        <?php if ($announcement): ?>
                            <p><?php echo htmlspecialchars($announcement['content']); ?></p>
                        <?php else: ?>
                            <p>Please be advised that the Office of the University Registrar will be conducting in-office transactions during office hours. Date-Date-Year. Hence, in-person transaction of our clients on the said dates will be accommodated from 7:00 a.m. to 11:30 a.m.</p>
                            <p>Furthermore, there will be limited and no in-person transaction on dates listed below to allow for the preparation of the office year-end reports.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="info-card">
                    <h3>Transaction Days</h3>
                    <div class="info-content">
                        <?php if ($transaction): ?>
                            <p><?php echo htmlspecialchars($transaction['content']); ?></p>
                        <?php else: ?>
                            <p><strong>m/d/y</strong> - no transaction</p>
                            <p><strong>m/d/y</strong> - 7:00 a.m. to 11:30 a.m.</p>
                            <p><strong>m/d/y</strong> - no in-person transaction</p>
                            <p style="margin-top: 15px; font-style: italic;">In-person transactions will resume on m-d-y.</p>
                            <p>Thank you.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="footer">
                CCDI Website | © Copyright 2025 Computer Communication Development Institute | Document Request System
            </div>
        </div>
    </div>
</body>
</html>