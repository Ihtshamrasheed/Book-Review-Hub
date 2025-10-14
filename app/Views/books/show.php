<?php // app/Views/books/show.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($book['Title'] ?? 'Book Details') ?> - Review Hub</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/book_details.css">
    <link rel="stylesheet" href="/css/styles.css">
    <link rel="stylesheet" href="/css/header.css">
</head>
<body>

<?php include '../app/Views/partials/header.php'; ?>

<div class="container main-content mt-4">
    <div class="row">
        <div class="col-md-3">
            <div class="book-cover" style="background-image: url('<?= htmlspecialchars($book['Cover_Image'] ?? ''); ?>');"></div>
            <div class="book-info mt-3">
                <h4 class="book-title d-flex justify-content-between align-items-start">
                    <span><?= htmlspecialchars($book['Title'] ?? ''); ?></span>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span id="wishlistHeart" class="wishlist-heart" data-book-id="<?= $book['Book_ID']; ?>">
                            <?= $inWishlist ? '&#9829;' : '&#9825;'; ?>
                        </span>
                    <?php endif; ?>
                </h4>
                <p class="book-author">by <?= htmlspecialchars($book['Author'] ?? ''); ?></p>
                <div class="book-rating">
                    <span style="color:#ffc107;">&#9733;</span>
                    <?= number_format($book['Curr_Rating'] ?? 0, 1) ?>/10 
                    <small>(<?= $book['Rating_User_Count'] ?? 0; ?> ratings)</small>
                </div>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="mt-2">
                        <?php if ($userRating): ?>
                            <div class="your-rating" data-book-id="<?= $book['Book_ID']; ?>">Your rating: <?= $userRating; ?>/10</div>
                        <?php else: ?>
                            <div class="rate-btn" data-book-id="<?= $book['Book_ID']; ?>">Rate this book</div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-9">
            <div class="description-bar">
                <div class="description-label">Description</div>
                <p><?= nl2br(htmlspecialchars($book['Description'] ?? '')); ?></p>
            </div>
            <div class="review-controls d-flex justify-content-between align-items-center mt-3">
                <h5>Reviews (<?= count($reviews); ?>)</h5>
                <div>
                    <label class="mr-3"><input type="checkbox" id="hideSpoilers"> Hide Spoilers</label>
                    <?php if (isset($_SESSION['user_id']) && !$userHasReviewed): ?>
                        <button class="btn btn-primary add-review-btn" id="openReviewModal">+ Add Review</button>
                    <?php elseif(isset($_SESSION['user_id']) && $userHasReviewed): ?>
                         <button class="btn btn-primary add-review-btn" id="openReviewModal">Edit Your Review</button>
                    <?php endif; ?>
                </div>
            </div>
            <hr>
            <div id="reviewsList">
                <?php if (empty($reviews)): ?>
                    <p>No reviews yet. Be the first to write one!</p>
                <?php else: ?>
                    <?php foreach($reviews as $review): ?>
                        <div class="card mb-3 review-card" data-spoiler="<?= $review['Contains_Spoilers'] ? 'true' : 'false'; ?>">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <strong><?= htmlspecialchars($review['Title']); ?></strong>
                                    <small class="text-muted">by <?= htmlspecialchars($review['reviewer_name']); ?></small>
                                </h6>
                                <p class="card-text"><?= nl2br(htmlspecialchars($review['Content'])); ?></p>
                                <small class="text-muted">Posted on <?= date('M d, Y', strtotime($review['Review_Date'])); ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="/js/book_details.js"></script>
</body>
</html>