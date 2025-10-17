<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book - Admin</title>
</head>
<body>
    <h1>Add New Book</h1>
    <a href="/admin/books">Back to Book List</a>

    <form action="/admin/addBook" method="POST">
        <div>
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" required>
        </div>
        <div>
            <label for="author">Author:</label>
            <input type="text" id="author" name="author" required>
        </div>
        <div>
            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="5"></textarea>
        </div>
        <div>
            <label for="cover_image">Cover Image URL:</label>
            <input type="text" id="cover_image" name="cover_image">
        </div>
        <button type="submit">Add Book</button>
    </form>
</body>
</html>