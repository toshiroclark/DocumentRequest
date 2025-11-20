<div class="sidebar">
            <div class="logo-section">
                <img src="../images/ccdi_logo.png" alt="CVSU Logo">
            </div>

            <div class="user-profile">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="user-name"><?php echo htmlspecialchars(explode(' ', $user['username'])[0]); ?></div>
                <span class="user-role">Student</span>
            </div>

            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="student_dashboard.php" class="nav-link">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="documents.php" class="nav-link">
                        <i class="fas fa-file"></i> Documents
                    </a>
                </li>
                <li class="nav-item">
                    <a href="request_history.php" class="nav-link">
                        <i class="fas fa-history"></i> Request History
                    </a>
                </li>
                <li class="nav-item">
                    <a href="account.php" class="nav-link">
                        <i class="fas fa-user-cog"></i> Account
                    </a>
                </li>
            </ul>

            <a href="../logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Log Out
            </a>
        </div>