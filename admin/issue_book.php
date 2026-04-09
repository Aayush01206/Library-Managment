<?php
/**
 * Issue Book Page
 * Form to issue books to students
 */

$pageTitle = 'Issue Book';
require_once '../includes/db.php';
require_once '../includes/header.php';

$error = '';
$success = '';

// Get all available books (with stock > 0)
$stmt = $pdo->query("SELECT id, title, author, available_quantity FROM books WHERE available_quantity > 0 ORDER BY title");
$books = $stmt->fetchAll();

// Get all students
$stmt = $pdo->query("SELECT id, name, email FROM students ORDER BY name");
$students = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookId = (int)($_POST['book_id'] ?? 0);
    $studentId = (int)($_POST['student_id'] ?? 0);
    $returnDate = $_POST['return_date'] ?? '';
    
    // Validation
    if (!$bookId || !$studentId || empty($returnDate)) {
        $error = 'Please select book, student, and return date';
    } elseif (strtotime($returnDate) < strtotime('today')) {
        $error = 'Return date cannot be in the past';
    } else {
        // Check book availability
        $stmt = $pdo->prepare("SELECT available_quantity FROM books WHERE id = ? AND available_quantity > 0");
        $stmt->execute([$bookId]);
        $book = $stmt->fetch();
        
        if (!$book) {
            $error = 'Book is no longer available';
        } else {
            try {
                $pdo->beginTransaction();
                
                // Insert issue record
                $stmt = $pdo->prepare("
                    INSERT INTO issued_books (book_id, student_id, issue_date, return_date, status) 
                    VALUES (?, ?, CURDATE(), ?, 'issued')
                ");
                $stmt->execute([$bookId, $studentId, $returnDate]);
                
                // Decrease available quantity
                $stmt = $pdo->prepare("UPDATE books SET available_quantity = available_quantity - 1 WHERE id = ?");
                $stmt->execute([$bookId]);
                
                $pdo->commit();
                $success = 'Book issued successfully';
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = 'Failed to issue book: ' . $e->getMessage();
            }
        }
    }
}
?>

<div class="page-header">
    <h2><i class="bi bi-box-arrow-right"></i> Issue Book</h2>
</div>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-box-arrow-right"></i> Issue Book to Student</h5>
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
                
                <?php if (empty($books)): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-circle"></i> No books available for issue. 
                        <a href="add_book.php">Add books</a> to the library first.
                    </div>
                <?php elseif (empty($students)): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-circle"></i> No students registered. 
                        <a href="add_student.php">Add students</a> first.
                    </div>
                <?php else: ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="book_id" class="form-label">Select Book <span class="text-danger">*</span></label>
                            <select class="form-select" id="book_id" name="book_id" required>
                                <option value="">-- Choose a Book --</option>
                                <?php foreach ($books as $book): ?>
                                    <option value="<?php echo $book['id']; ?>">
                                        <?php echo htmlspecialchars($book['title']); ?> 
                                        by <?php echo htmlspecialchars($book['author']); ?>
                                        (<?php echo $book['available_quantity']; ?> available)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="student_id" class="form-label">Select Student <span class="text-danger">*</span></label>
                            <select class="form-select" id="student_id" name="student_id" required>
                                <option value="">-- Choose a Student --</option>
                                <?php foreach ($students as $student): ?>
                                    <option value="<?php echo $student['id']; ?>">
                                        <?php echo htmlspecialchars($student['name']); ?> 
                                        (<?php echo htmlspecialchars($student['email']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="return_date" class="form-label">Return Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="return_date" name="return_date" 
                                   min="<?php echo date('Y-m-d'); ?>" required>
                            <div class="form-text">Select the expected return date</div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-box-arrow-right"></i> Issue Book
                            </button>
                            <a href="dashboard.php" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
