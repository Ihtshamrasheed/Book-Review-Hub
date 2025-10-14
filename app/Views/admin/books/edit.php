<?php // app/Views/admin/books/edit.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Edit Book</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/sidebar.css">
</head>
<body>
<?php include '../app/Views/admin/partials/sidebar.php'; ?>

<div class="content">
    <h2>Edit "<?= htmlspecialchars($book['Title']) ?>"</h2>
    <hr>
    <form action="/admin/books/edit" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="book_id" value="<?= $book['Book_ID'] ?>">
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($book['Title']) ?>" required>
        </div>
        <div class="form-group">
            <label for="author">Author</label>
            <input type="text" class="form-control" id="author" name="author" value="<?= htmlspecialchars($book['Author']) ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea class="form-control" id="description" name="description" rows="5" required><?= htmlspecialchars($book['Description']) ?></textarea>
        </div>
        <div class="form-group">
            <label for="genre">Genre (comma-separated)</label>
            <input type="text" class="form-control" id="genre" name="genre" value="<?= htmlspecialchars($book['Genre']) ?>">
        </div>
        <div class="form-group">
            <p>Current Cover:</p>
            <img src="<?= htmlspecialchars($book['Cover_Image']) ?>" alt="Current Cover" style="max-width: 150px; margin-bottom: 10px;">
        </div>
        <div class="form-group">
            <label for="cover_image">Upload New Cover Image</label>
            <input type="file" class="form-control-file" id="cover_image" name="cover_image">
        </div>
        <div class="form-group">
            <label for="cover_url">Or Update Cover Image URL</label>
            <input type="text" class="form-control" id="cover_url" name="cover_url" placeholder="https://example.com/image.jpg">
        </div>
        <button type="submit" class="btn btn-success">Update Book</button>
        <a href="/admin/books" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>