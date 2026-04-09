<?php
/**
 * Library Management System - Landing Page
 * Public landing page for the library system
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        
        .hero-section {
            background: var(--primary-gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }
        
        .hero-icon {
            font-size: 6rem;
            margin-bottom: 1rem;
        }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 1rem;
            padding: 1.5rem;
            transition: transform 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 0.75rem;
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <i class="bi bi-book-half hero-icon"></i>
                    <h1 class="display-4 fw-bold mb-3">Library Management System</h1>
                    <p class="lead mb-4">Efficiently manage your library with our comprehensive admin system. Track books, students, and book lending with ease.</p>
                    
                    <a href="admin/login.php" class="btn btn-light btn-lg px-5 py-3 fw-semibold">
                        <i class="bi bi-box-arrow-in-right"></i> Admin Login
                    </a>
                    
                    <div class="row mt-5 g-4">
                        <div class="col-md-4">
                            <div class="feature-card">
                                <i class="bi bi-book feature-icon"></i>
                                <h5>Book Management</h5>
                                <p class="small mb-0">Add, edit, and track all library books</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-card">
                                <i class="bi bi-people feature-icon"></i>
                                <h5>Student Records</h5>
                                <p class="small mb-0">Manage student information</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-card">
                                <i class="bi bi-arrow-left-right feature-icon"></i>
                                <h5>Issue & Return</h5>
                                <p class="small mb-0">Track book lending and returns</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-5 text-white-50 small">
                        <p class="mb-1">Built with PHP, MySQL, and Bootstrap 5</p>
                        <p class="mb-0">Default Login: admin@library.com / admin123</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
