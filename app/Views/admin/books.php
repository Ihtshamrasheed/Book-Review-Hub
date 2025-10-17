<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Books - Admin</title>
</head>
<body>
    <h1>Manage Books</h1>
    <a href="/admin">Back to Dashboard</a>
    <a href="/admin/addBook">Add New Book</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data['books'] as $book): ?>
                <tr>
                    <td><?php echo $book['Book_ID']; ?></td>
                    <td><?php echo htmlspecialchars($book['Title']); ?></td>
                    <td><?php echo htmlspecialchars($book['Author']); ?></td>
                    <td>
                        <a href="/admin/editBook/<?php echo $book['Book_ID']; ?>">Edit</a>
                        <form action="/admin/deleteBook/<?php echo $book['Book_ID']; ?>" method="POST" onsubmit="return confirm('Are you sure?');">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>