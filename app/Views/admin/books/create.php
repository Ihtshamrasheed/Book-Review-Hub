<?php // app/Views/admin/books/create.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Add Book</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/sidebar.css">
</head>
<body>
<?php include '../app/Views/admin/partials/sidebar.php'; ?>

<div class="content">
    <h2>Add a New Book</h2>
    <hr>
    <form action="/admin/books/add" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="form-group">
            <label for="author">Author</label>
            <input type="text" class="form-control" id="author" name="author" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
        </div>
        <div class="form-group">
            <label for="genre">Genre (comma-separated)</label>
            <input type="text" class="form-control" id="genre" name="genre">
        </div>
        <div class="form-group">
            <label for="cover_image">Cover Image (Upload)</label>
            <input type="file" class="form-control-file" id="cover_image" name="cover_image">
        </div>
        <div class="form-group">
            <label for="cover_url">Or Cover Image (URL)</label>
            <input type="text" class="form-control" id="cover_url" name="cover_url" placeholder="https://example.com/image.jpg">
        </div>
        <button type="submit" class="btn btn-success">Add Book</button>
        <a href="/admin/books" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>