<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($data['book']['Title']); ?> - Book-Review-Hub</title>
</head>
<body>
    <h1><?php echo htmlspecialchars($data['book']['Title']); ?></h1>
    <p><strong>Author:</strong> <?php echo htmlspecialchars($data['book']['Author']); ?></p>
    <p><strong>Rating:</strong> <?php echo number_format($data['book']['Curr_Rating'] ?? 0, 1); ?>/5.0 (<?php echo $data['book']['Rating_User_Count']; ?> ratings)</p>

    <img src="<?php echo htmlspecialchars($data['book']['Cover_Image']); ?>" alt="Cover image for <?php echo htmlspecialchars($data['book']['Title']); ?>" style="max-width: 200px;">

    <h2>Description</h2>
    <p><?php echo nl2br(htmlspecialchars($data['book']['Description'])); ?></p>

    <a href="/book/index">Back to all books</a>

    <hr>

    <!-- Wishlist Button -->
    <?php if (isset($_SESSION['user_id'])): ?>
        <?php if ($data['in_wishlist']): ?>
            <form action="/book/removeFromWishlist/<?php echo $data['book']['Book_ID']; ?>" method="POST" style="display:inline;">
                <button type="submit">Remove from Wishlist</button>
            </form>
        <?php else: ?>
            <form action="/book/addToWishlist/<?php echo $data['book']['Book_ID']; ?>" method="POST" style="display:inline;">
                <button type="submit">Add to Wishlist</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Rating Form -->
    <?php if (isset($_SESSION['user_id'])): ?>
        <h2>Rate this book</h2>
        <form action="/book/rate/<?php echo $data['book']['Book_ID']; ?>" method="POST">
            <select name="rating">
                <option value="1">1 Star</option>
                <option value="2">2 Stars</option>
                <option value="3">3 Stars</option>
                <option value="4">4 Stars</option>
                <option value="5">5 Stars</option>
            </select>
            <button type="submit">Submit Rating</button>
        </form>
    <?php endif; ?>

    <hr>

    <!-- Reviews Section -->
    <h2>Reviews</h2>
    <?php if (empty($data['reviews'])): ?>
        <p>No reviews yet. Be the first to write one!</p>
    <?php else: ?>
        <?php foreach ($data['reviews'] as $review): ?>
            <div class="review">
                <h3><?php echo htmlspecialchars($review['Title']); ?></h3>
                <p>by <strong><?php echo htmlspecialchars($review['Username']); ?></strong> on <?php echo date('F j, Y', strtotime($review['Review_Date'])); ?></p>
                <?php if ($review['Contains_Spoilers']): ?>
                    <p><em>Warning: This review contains spoilers!</em></p>
                <?php endif; ?>
                <p><?php echo nl2br(htmlspecialchars($review['Content'])); ?></p>
            </div>
            <hr>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Add Review Form -->
    <?php if (isset($_SESSION['user_id'])): ?>
        <h2>Write a Review</h2>
        <form action="/book/addReview/<?php echo $data['book']['Book_ID']; ?>" method="POST">
            <div>
                <label for="title">Title:</label>
                <input type="text" id="title" name="title" required>
            </div>
            <div>
                <label for="content">Review:</label>
                <textarea id="content" name="content" rows="5" required></textarea>
            </div>
            <div>
                <input type="checkbox" id="spoilers" name="spoilers">
                <label for="spoilers">This review contains spoilers.</label>
            </div>
            <button type="submit">Submit Review</button>
        </form>
    <?php endif; ?>

</body>
</html>