<?php // app/Views/admin/reviews/index.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Reviews</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/sidebar.css">
</head>
<body>
<?php include '../app/Views/admin/partials/sidebar.php'; ?>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manage Reviews</h2>
        <form method="GET" class="form-inline">
            <input type="text" name="search" class="form-control mr-sm-2" placeholder="Search reviews..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Book</th>
                <th>Reviewer</th>
                <th>Review Title</th>
                <th style="width: 30%;">Comment</th>
                <th>Spoilers</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reviews as $review): ?>
            <tr>
                <td><?= htmlspecialchars($review['book_title']) ?></td>
                <td><?= htmlspecialchars($review['reviewer']) ?></td>
                <td><?= htmlspecialchars($review['Title']) ?></td>
                <td><?= htmlspecialchars(mb_substr($review['Content'], 0, 100)) ?><?= mb_strlen($review['Content']) > 100 ? '...' : '' ?></td>
                <td><?= $review['Contains_Spoilers'] ? 'Yes' : 'No' ?></td>
                <td><?= date('M d, Y', strtotime($review['Review_Date'])) ?></td>
                <td>
                    <a href="/admin/reviews/delete?person_id=<?= $review['Person_ID'] ?>&book_id=<?= $review['Book_ID'] ?>" 
                       class="btn btn-danger btn-sm" 
                       onclick="return confirm('Are you sure you want to delete this review?');">
                       Delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>