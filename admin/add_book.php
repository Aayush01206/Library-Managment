<?php
/**
 * Add Book Page
 * Form to add new books to the library
 */

$pageTitle = 'Add Book';
require_once '../includes/db.php';
require_once '../includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 1);
    
    // Validation
    if (empty($title) || empty($author) || empty($isbn)) {
        $error = 'Please fill in all required fields';
    } elseif ($quantity < 1) {
        $error = 'Quantity must be at least 1';
    } else {
        // Check if ISBN already exists
        $stmt = $pdo->prepare("SELECT id FROM books WHERE isbn = ?");
        $stmt->execute([$isbn]);
        if ($stmt->fetch()) {
            $error = 'A book with this ISBN already exists';
        } else {
            // Insert book using prepared statement
            $stmt = $pdo->prepare("
                INSERT INTO books (title, author, category, isbn, quantity, available_quantity, added_date) 
                VALUES (?, ?, ?, ?, ?, ?, CURDATE())
            ");
            
            if ($stmt->execute([$title, $author, $category, $isbn, $quantity, $quantity])) {
                $success = 'Book added successfully';
                // Clear form
                $_POST = [];
            } else {
                $error = 'Failed to add book';
            }
        }
    }
}
?>

<div class="page-header">
    <h2><i class="bi bi-plus-circle"></i> Add New Book</h2>
    <a href="manage_books.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Books
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-book"></i> Book Details</h5>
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
                               value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="author" class="form-label">Author <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="author" name="author" 
                               value="<?php echo htmlspecialchars($_POST['author'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-select" id="category" name="category">
                            <option value="">Select Category</option>
                            <option value="Fiction" <?php echo ($_POST['category'] ?? '') === 'Fiction' ? 'selected' : ''; ?>>Fiction</option>
                            <option value="Non-Fiction" <?php echo ($_POST['category'] ?? '') === 'Non-Fiction' ? 'selected' : ''; ?>>Non-Fiction</option>
                            <option value="Science" <?php echo ($_POST['category'] ?? '') === 'Science' ? 'selected' : ''; ?>>Science</option>
                            <option value="Technology" <?php echo ($_POST['category'] ?? '') === 'Technology' ? 'selected' : ''; ?>>Technology</option>
                            <option value="History" <?php echo ($_POST['category'] ?? '') === 'History' ? 'selected' : ''; ?>>History</option>
                            <option value="Mathematics" <?php echo ($_POST['category'] ?? '') === 'Mathematics' ? 'selected' : ''; ?>>Mathematics</option>
                            <option value="Literature" <?php echo ($_POST['category'] ?? '') === 'Literature' ? 'selected' : ''; ?>>Literature</option>
                            <option value="Reference" <?php echo ($_POST['category'] ?? '') === 'Reference' ? 'selected' : ''; ?>>Reference</option>
                            <option value="Other" <?php echo ($_POST['category'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="isbn" class="form-label">ISBN <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="isbn" name="isbn" 
                               value="<?php echo htmlspecialchars($_POST['isbn'] ?? ''); ?>" required>
                        <div class="form-text">Enter unique ISBN number</div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="quantity" name="quantity" 
                               value="<?php echo htmlspecialchars($_POST['quantity'] ?? '1'); ?>" min="1" required>
                        <div class="form-text">Total number of copies</div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-lg"></i> Add Book
                        </button>
                        <a href="manage_books.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
