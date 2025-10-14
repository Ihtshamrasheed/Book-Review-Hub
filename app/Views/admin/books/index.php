<?php // app/Views/admin/books/index.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Books</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/sidebar.css">
</head>
<body>
<?php include '../app/Views/admin/partials/sidebar.php'; ?>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manage Books (<?= $totalBooks ?? 0; ?>)</h2>
        <div>
            <form class="form-inline d-inline-block" method="get" action="/admin/books">
                <input type="text" name="search" class="form-control mr-2" placeholder="Search books..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
            <a href="/admin/books/add" class="btn btn-success ml-2">Add a Book</a>
        </div>
    </div>
    
    <div class="row">
        <?php foreach($books as $book): ?>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <img src="<?= htmlspecialchars($book['Cover_Image']) ?>" class="card-img-top" style="height: 300px; object-fit: cover;" alt="<?= htmlspecialchars($book['Title']) ?>">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($book['Title']) ?></h5>
                    <p class="card-text text-muted">by <?= htmlspecialchars($book['Author']) ?></p>
                </div>
                <div class="card-footer text-center">
                    <a href="/admin/books/edit?id=<?= $book['Book_ID'] ?>" class="btn btn-warning btn-sm">Update</a>
                    <a href="/admin/books/delete?id=<?= $book['Book_ID'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>