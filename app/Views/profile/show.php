<?php // app/Views/profile/show.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($user['Username'] ?? 'Profile') ?>'s Profile - Review Hub</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/profile.css">
    <link rel="stylesheet" href="/css/styles.css">
    <link rel="stylesheet" href="/css/header.css">
</head>
<body>

<?php include '../app/Views/partials/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><?= htmlspecialchars($user['Username'] ?? '') ?>'s Profile</h2>
            <p class="text-muted">Email: <?= htmlspecialchars($user['Email'] ?? '') ?></p>
        </div>
        <a href="/profile/edit" class="btn btn-secondary">Edit Profile</a>
    </div>

    <div class="profile-section">
        <h3>Your Ratings</h3>
        <?php if (!empty($ratings)): ?>
            <div class="row">
                <?php foreach ($ratings as $ratedBook): ?>
                    <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>You have not rated any books yet.</p>
        <?php endif; ?>
    </div>
    <hr>

    <div class="profile-section">
        <h3>Your Wishlist</h3>
        <?php if (!empty($wishlist)): ?>
            <div class="row">
                <?php foreach ($wishlist as $book): ?>
                    <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Your wishlist is empty.</p>
        <?php endif; ?>
    </div>
    <hr>
    
    <div class="profile-section">
        <h3>Your Reviews</h3>
        <?php if (!empty($reviews)): ?>
            <?php foreach ($reviews as $review): ?>
                <?php endforeach; ?>
        <?php else: ?>
            <p>You have not posted any reviews yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php // You can include a footer for JS files here ?>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="/js/profile.js"></script>

</body>
</html>