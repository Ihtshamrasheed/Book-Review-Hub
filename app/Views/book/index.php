<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Books - Book-Review-Hub</title>
</head>
<body>
    <h1>All Books</h1>

    <!-- Search and Sort Forms -->
    <form action="/book/index" method="GET">
        <input type="text" name="search" placeholder="Search by title or author..." value="<?php echo htmlspecialchars($data['searchTerm']); ?>">
        <select name="sort">
            <option value="Title" <?php if ($data['sortBy'] === 'Title') echo 'selected'; ?>>Sort by Title</option>
            <option value="Author" <?php if ($data['sortBy'] === 'Author') echo 'selected'; ?>>Sort by Author</option>
            <option value="Curr_Rating" <?php if ($data['sortBy'] === 'Curr_Rating') echo 'selected'; ?>>Sort by Rating</option>
        </select>
        <button type="submit">Search</button>
    </form>

    <!-- Book List -->
    <div class="book-list">
        <?php if (empty($data['books'])): ?>
            <p>No books found.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($data['books'] as $book): ?>
                    <li>
                        <a href="/book/show/<?php echo $book['Book_ID']; ?>">
                            <strong><?php echo htmlspecialchars($book['Title']); ?></strong>
                        </a>
                        by <?php echo htmlspecialchars($book['Author']); ?>
                        - Rating: <?php echo number_format($book['Curr_Rating'] ?? 0, 1); ?>/5.0
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</body>
</html>