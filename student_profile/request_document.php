<?php
session_start();
include '../db.php';

// Check if user is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'student') {
    header("Location: ../ndex.php");
    exit();
}

$username = $_SESSION['username'];
$query = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_number = isset($_POST['student_number']) ? mysqli_real_escape_string($conn, $_POST['student_number']) : '';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
    $contact = isset($_POST['contact']) ? mysqli_real_escape_string($conn, $_POST['contact']) : '';
    $surname = isset($_POST['surname']) ? mysqli_real_escape_string($conn, $_POST['surname']) : '';
    $firstname = isset($_POST['firstname']) ? mysqli_real_escape_string($conn, $_POST['firstname']) : '';
    $middle_initial = isset($_POST['middle_initial']) ? mysqli_real_escape_string($conn, $_POST['middle_initial']) : '';
    $course = isset($_POST['course']) ? mysqli_real_escape_string($conn, $_POST['course']) : '';
    $year = isset($_POST['year']) ? mysqli_real_escape_string($conn, $_POST['year']) : '';
    $section = isset($_POST['section']) ? mysqli_real_escape_string($conn, $_POST['section']) : '';
    
    $documents = isset($_POST['documents']) ? $_POST['documents'] : [];
    $payment_method = isset($_POST['payment_method']) ? mysqli_real_escape_string($conn, $_POST['payment_method']) : '';
    $sender_name = isset($_POST['sender_name']) ? mysqli_real_escape_string($conn, $_POST['sender_name']) : '';
    $reference_no = isset($_POST['reference_no']) ? mysqli_real_escape_string($conn, $_POST['reference_no']) : '';
    
    if (!empty($documents) && !empty($student_number) && !empty($payment_method)) {
        // Sanitize documents array
        $safe_documents = array_map(function($doc) use ($conn) {
            return mysqli_real_escape_string($conn, $doc);
        }, $documents);
        $documents_str = implode(',', $safe_documents);
        
        $insert_query = "INSERT INTO requests (user_id, student_number, email, contact_no, surname, firstname, middle_initial, course, year, section, documents, payment_method, sender_name, reference_no, status, created_at) VALUES ('{$user['id']}', '$student_number', '$email', '$contact', '$surname', '$firstname', '$middle_initial', '$course', '$year', '$section', '$documents_str', '$payment_method', '$sender_name', '$reference_no', 'pending', NOW())";
        
        if (mysqli_query($conn, $insert_query)) {
            $last_id = mysqli_insert_id($conn);
            header("Location: request_summary.php?id=$last_id");
            exit();
        } else {
            $error_message = "Database Error: " . mysqli_error($conn);
        }
    } else {
        if (empty($student_number)) $error_message = "Student number is required.";
        elseif (empty($payment_method)) $error_message = "Payment method is required.";
        elseif (empty($documents)) $error_message = "Please select at least one document.";
        else $error_message = "Please fill all required fields.";
    }
}

$document_prices = [
    'Registration Form' => 80.00,
    'Certificate of Grades' => 75.00,
    'Certificate of Enrollment' => 50.00,
    'Transcript of Records' => 70.00,
    'Good Moral Certificate' => 50.00
];
?>

<!DOCTYPE html>
<html lang="en">

<?php
    include '../components/rd.php';
?>

<body>
    <div class="container-wrapper">
        <!-- Sidebar -->
        
        <?php
            include '../components/sidebar.php';
        ?>

        <!-- Main Content -->
        <div class="main-content">
            <div class="form-container">
                <div class="form-header">
                    <h2>DOCUMENT REQUEST FORM</h2>
                    <div class="date-display">Date: <?php echo date('m/d/Y'); ?></div>
                </div>

                <?php if (!empty($error_message)): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <!-- Student Information -->
                    <div class="form-section">
                        <h3>STUDENT INFORMATION</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Student Number *</label>
                                <input type="text" name="student_number" required>
                            </div>
                            <div class="form-group">
                                <label>CvSU Email *</label>
                                <input type="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label>Contact No. *</label>
                                <input type="text" name="contact" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Surname *</label>
                                <input type="text" name="surname" required>
                            </div>
                            <div class="form-group">
                                <label>First name *</label>
                                <input type="text" name="firstname" required>
                            </div>
                            <div class="form-group">
                                <label>Middle Initial *</label>
                                <input type="text" name="middle_initial" maxlength="1" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Course / Program *</label>
                                <input type="text" name="course" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Year *</label>
                                <input type="text" name="year" required>
                            </div>
                            <div class="form-group">
                                <label>Section *</label>
                                <input type="text" name="section" required>
                            </div>
                        </div>
                    </div>

                    <!-- Documents Available -->
                    <div class="form-section">
                        <h3>DOCUMENTS AVAILABLE</h3>
                        <table class="documents-table">
                            <thead>
                                <tr>
                                    <th>Select</th>
                                    <th>Document</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($document_prices as $doc => $price): ?>
                                <tr>
                                    <td><input type="checkbox" name="documents" value="<?php echo htmlspecialchars($doc); ?>"></td>
                                    <td><?php echo htmlspecialchars($doc); ?></td>
                                    <td>₱<?php echo number_format($price, 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div class="total-amount">Total: <span id="total">₱0.00</span></div>
                    </div>

                    <!-- Payment Method -->
                    <div class="form-section">
                        <h3>PAYMENT METHOD</h3>
                        <div class="payment-section">
                            <label class="payment-option">
                                <div style="display: flex; gap: 10px; align-items: flex-start;">
                                    <input type="radio" name="payment_method" value="cash" required style="margin-top: 2px;">
                                    <div>
                                        <div class="payment-option-title">Cash</div>
                                        <div class="payment-option-details">Pay at the office during office hours</div>
                                    </div>
                                </div>
                            </label>

                            <label class="payment-option">
                                <div style="display: flex; gap: 10px; align-items: flex-start;">
                                    <input type="radio" name="payment_method" value="e-wallet" required style="margin-top: 2px;">
                                    <div>
                                        <div class="payment-option-title">E-wallet</div>
                                        <div class="payment-option-details">G-cash or Maya</div>
                                    </div>
                                </div>
                            </label>
                        </div>

                        <div class="form-row" style="margin-top: 20px;">
                            <div class="form-group">
                                <label>Sender Name (for E-wallet)</label>
                                <input type="text" name="sender_name" placeholder="Your name">
                            </div>
                            <div class="form-group">
                                <label>Reference No.</label>
                                <input type="text" name="reference_no" placeholder="Transaction reference">
                            </div>
                        </div>
                    </div>

                    <div class="button-group">
                        <a href="documents.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">SUBMIT</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const checkboxes = document.querySelectorAll('input[name="documents"]');
        const prices = {
            'Registration Form': 80.00,
            'Certificate of Grades': 75.00,
            'Certificate of Enrollment': 50.00,
            'Transcript of Records': 70.00,
            'Good Moral Certificate': 50.00
        };

        function calculateTotal() {
            let total = 0;
            checkboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    total += prices[checkbox.value] || 0;
                }
            });
            document.getElementById('total').textContent = '₱' + total.toFixed(2);
        }

        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', calculateTotal);
        });
    </script>
</body>
</html>