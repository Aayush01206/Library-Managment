<?php
/**
 * Edit Book Page
 * Form to edit existing books
 */

$pageTitle = 'Edit Book';
require_once '../includes/db.php';
require_once '../includes/header.php';

$error = '';
$success = '';

// Get book ID
$bookId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch book details
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$bookId]);
$book = $stmt->fetch();

if (!$book) {
    header("Location: manage_books.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 1);
    
    // Calculate issued count
    $issuedCount = $book['quantity'] - $book['available_quantity'];
    $availableQuantity = $quantity - $issuedCount;
    
    // Validation
    if (empty($title) || empty($author) || empty($isbn)) {
        $error = 'Please fill in all required fields';
    } elseif ($quantity < 1) {
        $error = 'Quantity must be at least 1';
    } elseif ($availableQuantity < 0) {
        $error = 'Cannot reduce quantity below number of issued books (' . $issuedCount . ' issued)';
    } else {
        // Check if ISBN exists for another book
        $stmt = $pdo->prepare("SELECT id FROM books WHERE isbn = ? AND id != ?");
        $stmt->execute([$isbn, $bookId]);
        if ($stmt->fetch()) {
            $error = 'Another book with this ISBN already exists';
        } else {
            // Update book using prepared statement
            $stmt = $pdo->prepare("
                UPDATE books SET title = ?, author = ?, category = ?, isbn = ?, 
                quantity = ?, available_quantity = ? WHERE id = ?
            ");
            
            if ($stmt->execute([$title, $author, $category, $isbn, $quantity, $availableQuantity, $bookId])) {
                $success = 'Book updated successfully';
                // Refresh book data
                $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
                $stmt->execute([$bookId]);
                $book = $stmt->fetch();
            } else {
                $error = 'Failed to update book';
            }
        }
    }
}
?>

<div class="page-header">
    <h2><i class="bi bi-pencil"></i> Edit Book</h2>
    <a href="manage_books.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Books
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-book"></i> Edit Book Details</h5>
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
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="title" class="form-label">Book Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?php echo htmlspecialchars($book['title']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="author" class="form-label">Author <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="author" name="author" 
                               value="<?php echo htmlspecialchars($book['author']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-select" id="category" name="category">
                            <option value="">Select Category</option>
                            <option value="Fiction" <?php echo $book['category'] === 'Fiction' ? 'selected' : ''; ?>>Fiction</option>
                            <option value="Non-Fiction" <?php echo $book['category'] === 'Non-Fiction' ? 'selected' : ''; ?>>Non-Fiction</option>
                            <option value="Science" <?php echo $book['category'] === 'Science' ? 'selected' : ''; ?>>Science</option>
                            <option value="Technology" <?php echo $book['category'] === 'Technology' ? 'selected' : ''; ?>>Technology</option>
                            <option value="History" <?php echo $book['category'] === 'History' ? 'selected' : ''; ?>>History</option>
                            <option value="Mathematics" <?php echo $book['category'] === 'Mathematics' ? 'selected' : ''; ?>>Mathematics</option>
                            <option value="Literature" <?php echo $book['category'] === 'Literature' ? 'selected' : ''; ?>>Literature</option>
                            <option value="Reference" <?php echo $book['category'] === 'Reference' ? 'selected' : ''; ?>>Reference</option>
                            <option value="Other" <?php echo $book['category'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="isbn" class="form-label">ISBN <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="isbn" name="isbn" 
                               value="<?php echo htmlspecialchars($book['isbn']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="quantity" name="quantity" 
                               value="<?php echo $book['quantity']; ?>" min="1" required>
                        <div class="form-text">Currently issued: <?php echo $book['quantity'] - $book['available_quantity']; ?> copies</div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> 
                        <strong>Available:</strong> <?php echo $book['available_quantity']; ?> copies
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-lg"></i> Update Book
                        </button>
                        <a href="manage_books.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
