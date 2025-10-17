<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reviews - Admin</title>
</head>
<body>
    <h1>Manage Reviews</h1>
    <a href="/admin">Back to Dashboard</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Book Title</th>
                <th>User</th>
                <th>Review Title</th>
                <th>Spoilers</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data['reviews'] as $review): ?>
                <tr>
                    <td><?php echo $review['Review_ID']; ?></td>
                    <td><?php echo htmlspecialchars($review['BookTitle']); ?></td>
                    <td><?php echo htmlspecialchars($review['Username']); ?></td>
                    <td><?php echo htmlspecialchars($review['Title']); ?></td>
                    <td><?php echo $review['Contains_Spoilers'] ? 'Yes' : 'No'; ?></td>
                    <td><?php echo $review['Review_Date']; ?></td>
                    <td>
                        <form action="/admin/deleteReview/<?php echo $review['Review_ID']; ?>" method="POST" onsubmit="return confirm('Are you sure?');">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>