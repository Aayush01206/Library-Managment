<?php
/**
 * Admin Dashboard
 * Shows statistics and overview
 */

$pageTitle = 'Dashboard';
require_once '../includes/db.php';
require_once '../includes/header.php';

// Get statistics
$stats = [];

// Total books
$stmt = $pdo->query("SELECT COUNT(*) as count FROM books");
$stats['total_books'] = $stmt->fetch()['count'];

// Total students
$stmt = $pdo->query("SELECT COUNT(*) as count FROM students");
$stats['total_students'] = $stmt->fetch()['count'];

// Issued books
$stmt = $pdo->query("SELECT COUNT(*) as count FROM issued_books WHERE status = 'issued'");
$stats['issued_books'] = $stmt->fetch()['count'];

// Returned books
$stmt = $pdo->query("SELECT COUNT(*) as count FROM issued_books WHERE status = 'returned'");
$stats['returned_books'] = $stmt->fetch()['count'];

// Available books (sum of available_quantity)
$stmt = $pdo->query("SELECT COALESCE(SUM(available_quantity), 0) as count FROM books");
$stats['available_books'] = $stmt->fetch()['count'];

// Recent issued books
$stmt = $pdo->query("
    SELECT ib.*, b.title as book_title, s.name as student_name 
    FROM issued_books ib
    JOIN books b ON ib.book_id = b.id
    JOIN students s ON ib.student_id = s.id
    WHERE ib.status = 'issued'
    ORDER BY ib.issue_date DESC
    LIMIT 5
");
$recentIssued = $stmt->fetchAll();

// Overdue books
$stmt = $pdo->prepare("
    SELECT ib.*, b.title as book_title, s.name as student_name 
    FROM issued_books ib
    JOIN books b ON ib.book_id = b.id
    JOIN students s ON ib.student_id = s.id
    WHERE ib.status = 'issued' AND ib.return_date < CURDATE()
    ORDER BY ib.return_date ASC
");
$stmt->execute();
$overdueBooks = $stmt->fetchAll();
?>

<!-- Dashboard Content -->
<div class="page-header">
    <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
    <span class="text-muted">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</span>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100 border-primary">
            <div class="card-body">
                <div class="card-icon"><i class="bi bi-book"></i></div>
                <h6 class="card-title text-muted">Total Books</h6>
                <p class="stat-number text-primary"><?php echo $stats['total_books']; ?></p>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100 border-success">
            <div class="card-body">
                <div class="card-icon"><i class="bi bi-people"></i></div>
                <h6 class="card-title text-muted">Total Students</h6>
                <p class="stat-number text-success"><?php echo $stats['total_students']; ?></p>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100 border-warning">
            <div class="card-body">
                <div class="card-icon"><i class="bi bi-box-arrow-right"></i></div>
                <h6 class="card-title text-muted">Issued Books</h6>
                <p class="stat-number text-warning"><?php echo $stats['issued_books']; ?></p>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100 border-info">
            <div class="card-body">
                <div class="card-icon"><i class="bi bi-check-circle"></i></div>
                <h6 class="card-title text-muted">Returned Books</h6>
                <p class="stat-number text-info"><?php echo $stats['returned_books']; ?></p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Available Books Summary -->
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-book-half"></i> Available Books</h5>
            </div>
            <div class="card-body text-center">
                <h1 class="display-4 text-success mb-2"><?php echo $stats['available_books']; ?></h1>
                <p class="text-muted mb-0">Books ready to be issued</p>
            </div>
        </div>
    </div>
    
    <!-- Recent Issued Books -->
    <div class="col-md-8 mb-4">
        <div class="card h-100">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recently Issued Books</h5>
                <a href="reports.php" class="btn btn-sm btn-light">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if ($recentIssued): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Book</th>
                                    <th>Student</th>
                                    <th>Issue Date</th>
                                    <th>Return Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentIssued as $issue): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($issue['book_title']); ?></td>
                                    <td><?php echo htmlspecialchars($issue['student_name']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($issue['issue_date'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($issue['return_date'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p class="text-muted">No books issued recently</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Overdue Books Alert -->
<?php if ($overdueBooks): ?>
<div class="card border-danger">
    <div class="card-header bg-danger text-white">
        <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Overdue Books (<?php echo count($overdueBooks); ?>)</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Student</th>
                        <th>Due Date</th>
                        <th>Days Overdue</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($overdueBooks, 0, 5) as $overdue): 
                        $daysOverdue = floor((time() - strtotime($overdue['return_date'])) / 86400);
                    ?>
                    <tr class="table-danger">
                        <td><?php echo htmlspecialchars($overdue['book_title']); ?></td>
                        <td><?php echo htmlspecialchars($overdue['student_name']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($overdue['return_date'])); ?></td>
                        <td><span class="badge bg-danger"><?php echo $daysOverdue; ?> days</span></td>
                        <td>
                            <a href="return_book.php?id=<?php echo $overdue['id']; ?>" class="btn btn-sm btn-success">
                                <i class="bi bi-check"></i> Return
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
