<?php
/**
 * Return Book Page
 * Form to return issued books
 */

$pageTitle = 'Return Book';
require_once '../includes/db.php';
require_once '../includes/header.php';

$error = '';
$success = '';

// Get all currently issued books with details
$stmt = $pdo->query("
    SELECT ib.id, ib.issue_date, ib.return_date as expected_return, 
           b.id as book_id, b.title as book_title, b.author as book_author,
           s.id as student_id, s.name as student_name, s.email as student_email
    FROM issued_books ib
    JOIN books b ON ib.book_id = b.id
    JOIN students s ON ib.student_id = s.id
    WHERE ib.status = 'issued'
    ORDER BY ib.return_date ASC
");
$issuedBooks = $stmt->fetchAll();

// Handle return action
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $issueId = (int)($_POST['issue_id'] ?? 0);
    
    if (!$issueId) {
        $error = 'Please select a book to return';
    } else {
        // Get issue details
        $stmt = $pdo->prepare("
            SELECT ib.*, b.id as book_id 
            FROM issued_books ib
            JOIN books b ON ib.book_id = b.id
            WHERE ib.id = ? AND ib.status = 'issued'
        ");
        $stmt->execute([$issueId]);
        $issue = $stmt->fetch();
        
        if (!$issue) {
            $error = 'Invalid issue record or book already returned';
        } else {
            try {
                $pdo->beginTransaction();
                
                // Update issue record
                $stmt = $pdo->prepare("
                    UPDATE issued_books 
                    SET status = 'returned', return_date = CURDATE() 
                    WHERE id = ?
                ");
                $stmt->execute([$issueId]);
                
                // Increase available quantity
                $stmt = $pdo->prepare("UPDATE books SET available_quantity = available_quantity + 1 WHERE id = ?");
                $stmt->execute([$issue['book_id']]);
                
                $pdo->commit();
                $success = 'Book returned successfully';
                
                // Refresh the list
                $stmt = $pdo->query("
                    SELECT ib.id, ib.issue_date, ib.return_date as expected_return, 
                           b.id as book_id, b.title as book_title, b.author as book_author,
                           s.id as student_id, s.name as student_name, s.email as student_email
                    FROM issued_books ib
                    JOIN books b ON ib.book_id = b.id
                    JOIN students s ON ib.student_id = s.id
                    WHERE ib.status = 'issued'
                    ORDER BY ib.return_date ASC
                ");
                $issuedBooks = $stmt->fetchAll();
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = 'Failed to return book: ' . $e->getMessage();
            }
        }
    }
}

// Handle return from URL parameter (from dashboard overdue books)
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $quickReturnId = (int)$_GET['id'];
}
?>

<div class="page-header">
    <h2><i class="bi bi-box-arrow-in-left"></i> Return Book</h2>
</div>

<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-box-arrow-in-left"></i> Return Issued Book</h5>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle"></i> <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (empty($issuedBooks)): ?>
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <h5>No Books to Return</h5>
                        <p class="text-muted">All books have been returned</p>
                        <a href="issue_book.php" class="btn btn-primary">
                            <i class="bi bi-box-arrow-right"></i> Issue a Book
                        </a>
                    </div>
                <?php else: ?>
                    <form method="POST" action="">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Select</th>
                                        <th>Book</th>
                                        <th>Student</th>
                                        <th>Issued</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($issuedBooks as $issued): 
                                        $isOverdue = strtotime($issued['expected_return']) < strtotime('today');
                                    ?>
                                        <tr class="<?php echo $isOverdue ? 'table-danger' : ''; ?>">
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="issue_id" 
                                                           value="<?php echo $issued['id']; ?>" required
                                                           <?php echo (isset($quickReturnId) && $quickReturnId == $issued['id']) ? 'checked' : ''; ?>>
                                                </div>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($issued['book_title']); ?></strong><br>
                                                <small class="text-muted"><?php echo htmlspecialchars($issued['book_author']); ?></small>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($issued['student_name']); ?><br>
                                                <small class="text-muted"><?php echo htmlspecialchars($issued['student_email']); ?></small>
                                            </td>
                                            <td><?php echo date('M d', strtotime($issued['issue_date'])); ?></td>
                                            <td><?php echo date('M d', strtotime($issued['expected_return'])); ?></td>
                                            <td>
                                                <?php if ($isOverdue): ?>
                                                    <span class="badge bg-danger">Overdue</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">On Time</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-grid gap-2 mt-3">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-lg"></i> Return Selected Book
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
