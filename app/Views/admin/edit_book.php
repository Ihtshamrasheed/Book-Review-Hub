<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book - Admin</title>
</head>
<body>
    <h1>Edit Book: <?php echo htmlspecialchars($data['book']['Title']); ?></h1>
    <a href="/admin/books">Back to Book List</a>

    <form action="/admin/editBook/<?php echo $data['book']['Book_ID']; ?>" method="POST">
        <div>
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($data['book']['Title']); ?>" required>
        </div>
        <div>
            <label for="author">Author:</label>
            <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($data['book']['Author']); ?>" required>
        </div>
        <div>
            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="5"><?php echo htmlspecialchars($data['book']['Description']); ?></textarea>
        </div>
        <div>
            <label for="cover_image">Cover Image URL:</label>
            <input type="text" id="cover_image" name="cover_image" value="<?php echo htmlspecialchars($data['book']['Cover_Image']); ?>">
        </div>
        <button type="submit">Update Book</button>
    </form>
</body>
</html>