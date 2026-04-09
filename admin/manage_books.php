<?php
/**
 * Manage Books Page
 * Lists all books with search and delete functionality
 */

$pageTitle = 'Manage Books';
require_once '../includes/db.php';
require_once '../includes/header.php';

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $bookId = (int)$_GET['delete'];
    
    // Check if book is currently issued
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM issued_books WHERE book_id = ? AND status = 'issued'");
    $stmt->execute([$bookId]);
    $issuedCount = $stmt->fetch()['count'];
    
    if ($issuedCount > 0) {
        $error = 'Cannot delete book: It is currently issued to students';
    } else {
        $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
        if ($stmt->execute([$bookId])) {
            $success = 'Book deleted successfully';
        } else {
            $error = 'Failed to delete book';
        }
    }
}

// Search functionality
$search = $_GET['search'] ?? '';

if ($search) {
    $stmt = $pdo->prepare("
        SELECT * FROM books 
        WHERE title LIKE ? OR author LIKE ? OR isbn LIKE ? OR category LIKE ?
        ORDER BY id DESC
    ");
    $searchTerm = "%$search%";
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
} else {
    $stmt = $pdo->query("SELECT * FROM books ORDER BY id DESC");
}

$books = $stmt->fetchAll();
?>

<div class="page-header">
    <h2><i class="bi bi-book"></i> Manage Books</h2>
    <a href="add_book.php" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add New Book
    </a>
</div>

<!-- Search -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-8">
                <div class="search-box">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" class="form-control" name="search" 
                           placeholder="Search by title, author, ISBN, or category..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Messages -->
<?php if (isset($success)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> <?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Books Table -->
<div class="table-container">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>ISBN</th>
                    <th>Quantity</th>
                    <th>Available</th>
                    <th>Added</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($books): ?>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><?php echo $book['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($book['title']); ?></strong></td>
                            <td><?php echo htmlspecialchars($book['author']); ?></td>
                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($book['category']); ?></span></td>
                            <td><code><?php echo htmlspecialchars($book['isbn']); ?></code></td>
                            <td><?php echo $book['quantity']; ?></td>
                            <td>
                                <?php if ($book['available_quantity'] > 0): ?>
                                    <span class="badge bg-success"><?php echo $book['available_quantity']; ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger">0</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($book['added_date'])); ?></td>
                            <td>
                                <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="?delete=<?php echo $book['id']; ?>" class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this book?')" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <i class="bi bi-book"></i>
                                <h5>No books found</h5>
                                <p><?php echo $search ? 'Try different search terms' : 'Add your first book to get started'; ?></p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
