<?php
/**
 * Reports Page
 * Shows issued books, returned books, and overdue books
 */

$pageTitle = 'Reports';
require_once '../includes/db.php';
require_once '../includes/header.php';

// Get filter parameter
$filter = $_GET['filter'] ?? 'all';

// Build query based on filter
$sql = "
    SELECT ib.*, 
           b.title as book_title, b.author as book_author, b.isbn,
           s.name as student_name, s.email as student_email, s.phone as student_phone
    FROM issued_books ib
    JOIN books b ON ib.book_id = b.id
    JOIN students s ON ib.student_id = s.id
";

$params = [];

if ($filter === 'issued') {
    $sql .= " WHERE ib.status = 'issued'";
} elseif ($filter === 'returned') {
    $sql .= " WHERE ib.status = 'returned'";
} elseif ($filter === 'overdue') {
    $sql .= " WHERE ib.status = 'issued' AND ib.return_date < CURDATE()";
}

$sql .= " ORDER BY ib.issue_date DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$records = $stmt->fetchAll();

// Get summary counts
$summary = [];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM issued_books WHERE status = 'issued'");
$summary['issued'] = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM issued_books WHERE status = 'returned'");
$summary['returned'] = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM issued_books WHERE status = 'issued' AND return_date < CURDATE()");
$summary['overdue'] = $stmt->fetch()['count'];

// Get stats by date range
$dateFrom = $_GET['from'] ?? '';
$dateTo = $_GET['to'] ?? '';

if ($dateFrom && $dateTo) {
    $stmt = $pdo->prepare("
        SELECT ib.*, 
               b.title as book_title, b.author as book_author, b.isbn,
               s.name as student_name, s.email as student_email, s.phone as student_phone
        FROM issued_books ib
        JOIN books b ON ib.book_id = b.id
        JOIN students s ON ib.student_id = s.id
        WHERE ib.issue_date BETWEEN ? AND ?
        ORDER BY ib.issue_date DESC
    ");
    $stmt->execute([$dateFrom, $dateTo]);
    $records = $stmt->fetchAll();
}
?>

<div class="page-header">
    <h2><i class="bi bi-file-text"></i> Reports</h2>
    <button onclick="window.print()" class="btn btn-secondary">
        <i class="bi bi-printer"></i> Print Report
    </button>
</div>

<!-- Summary Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card h-100 border-warning">
            <div class="card-body text-center">
                <h6 class="card-title text-muted">Currently Issued</h6>
                <p class="display-6 text-warning mb-0"><?php echo $summary['issued']; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-success">
            <div class="card-body text-center">
                <h6 class="card-title text-muted">Returned</h6>
                <p class="display-6 text-success mb-0"><?php echo $summary['returned']; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-danger">
            <div class="card-body text-center">
                <h6 class="card-title text-muted">Overdue</h6>
                <p class="display-6 text-danger mb-0"><?php echo $summary['overdue']; ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Filter by Status</label>
                <div class="btn-group w-100" role="group">
                    <a href="?filter=all" class="btn btn-outline-primary <?php echo $filter === 'all' ? 'active' : ''; ?>">All</a>
                    <a href="?filter=issued" class="btn btn-outline-warning <?php echo $filter === 'issued' ? 'active' : ''; ?>">Issued</a>
                    <a href="?filter=returned" class="btn btn-outline-success <?php echo $filter === 'returned' ? 'active' : ''; ?>">Returned</a>
                    <a href="?filter=overdue" class="btn btn-outline-danger <?php echo $filter === 'overdue' ? 'active' : ''; ?>">Overdue</a>
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label">Date From</label>
                <input type="date" class="form-control" name="from" value="<?php echo htmlspecialchars($dateFrom); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Date To</label>
                <input type="date" class="form-control" name="to" value="<?php echo htmlspecialchars($dateTo); ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-filter"></i> Filter by Date
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Records Table -->
<div class="table-container">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <?php 
            switch($filter) {
                case 'issued': echo 'Currently Issued Books'; break;
                case 'returned': echo 'Returned Books'; break;
                case 'overdue': echo 'Overdue Books'; break;
                default: echo 'All Book Transactions';
            }
            ?>
            (<?php echo count($records); ?>)
        </h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Book</th>
                    <th>Student</th>
                    <th>Issue Date</th>
                    <th>Return/Due Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($records): ?>
                    <?php foreach ($records as $record): 
                        $isOverdue = $record['status'] === 'issued' && strtotime($record['return_date']) < strtotime('today');
                    ?>
                        <tr class="<?php echo $isOverdue ? 'table-danger' : ''; ?>">
                            <td><?php echo $record['id']; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($record['book_title']); ?></strong><br>
                                <small class="text-muted">ISBN: <?php echo htmlspecialchars($record['isbn']); ?></small>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($record['student_name']); ?><br>
                                <small class="text-muted"><?php echo htmlspecialchars($record['student_email']); ?></small>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($record['issue_date'])); ?></td>
                            <td>
                                <?php if ($record['status'] === 'returned'): ?>
                                    <span class="text-success"><?php echo date('M d, Y', strtotime($record['return_date'])); ?></span>
                                <?php else: ?>
                                    <span class="<?php echo $isOverdue ? 'text-danger fw-bold' : ''; ?>">
                                        <?php echo date('M d, Y', strtotime($record['return_date'])); ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($record['status'] === 'returned'): ?>
                                    <span class="badge bg-success">Returned</span>
                                <?php elseif ($isOverdue): ?>
                                    <span class="badge bg-danger">Overdue</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Issued</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($record['status'] === 'issued'): ?>
                                    <a href="return_book.php?id=<?php echo $record['id']; ?>" class="btn btn-sm btn-success">
                                        <i class="bi bi-check"></i> Return
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted"><i class="bi bi-check-circle-fill text-success"></i> Done</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <h5>No records found</h5>
                                <p class="text-muted">No transactions match your criteria</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
