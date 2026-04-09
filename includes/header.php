<?php
/**
 * Admin Header Template
 * Included in all admin pages
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if admin is logged in
$currentPage = basename($_SERVER['PHP_SELF']);
if ($currentPage !== 'login.php' && !isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Library Management System'; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php if (isset($_SESSION['admin_id'])): ?>
    <!-- Top Navbar -->
    <nav class="navbar navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <button class="navbar-toggler d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand" href="dashboard.php">
                <i class="bi bi-book-half"></i> Library System
            </a>
            <div class="dropdown">
                <a href="#" class="text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="sidebar">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title"><i class="bi bi-book-half"></i> Library Menu</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo in_array($currentPage, ['manage_books.php', 'add_book.php', 'edit_book.php']) ? 'active' : ''; ?>" href="manage_books.php">
                        <i class="bi bi-book"></i> Manage Books
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo in_array($currentPage, ['manage_students.php', 'add_student.php', 'edit_student.php']) ? 'active' : ''; ?>" href="manage_students.php">
                        <i class="bi bi-people"></i> Manage Students
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'issue_book.php' ? 'active' : ''; ?>" href="issue_book.php">
                        <i class="bi bi-box-arrow-right"></i> Issue Book
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'return_book.php' ? 'active' : ''; ?>" href="return_book.php">
                        <i class="bi bi-box-arrow-in-left"></i> Return Book
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'reports.php' ? 'active' : ''; ?>" href="reports.php">
                        <i class="bi bi-file-text"></i> Reports
                    </a>
                </li>
                <li class="nav-item mt-3">
                    <a class="nav-link text-danger" href="logout.php">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Desktop Sidebar -->
    <div class="sidebar d-none d-md-block">
        <div class="sidebar-header">
            <h5><i class="bi bi-book-half"></i> Library Menu</h5>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo in_array($currentPage, ['manage_books.php', 'add_book.php', 'edit_book.php']) ? 'active' : ''; ?>" href="manage_books.php">
                    <i class="bi bi-book"></i> Manage Books
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo in_array($currentPage, ['manage_students.php', 'add_student.php', 'edit_student.php']) ? 'active' : ''; ?>" href="manage_students.php">
                    <i class="bi bi-people"></i> Manage Students
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $currentPage == 'issue_book.php' ? 'active' : ''; ?>" href="issue_book.php">
                    <i class="bi bi-box-arrow-right"></i> Issue Book
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $currentPage == 'return_book.php' ? 'active' : ''; ?>" href="return_book.php">
                    <i class="bi bi-box-arrow-in-left"></i> Return Book
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $currentPage == 'reports.php' ? 'active' : ''; ?>" href="reports.php">
                    <i class="bi bi-file-text"></i> Reports
                </a>
            </li>
            <li class="nav-item mt-3">
                <a class="nav-link text-danger" href="logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </li>
        </ul>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="main-content <?php echo isset($_SESSION['admin_id']) ? '' : 'no-sidebar'; ?>">
        <div class="container-fluid p-4">
