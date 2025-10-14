<?php // app/Views/admin/dashboard.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/styles.css">
    <style>
        /* It's better to keep component-specific styles in their own CSS files, 
           but for simplicity, this is kept here as in your original file. */
        body { display: flex; }
        .content { margin-left: 220px; padding: 20px; width: 100%; }
    </style>
</head>
<body>

<?php include '../app/Views/admin/partials/sidebar.php'; ?>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4><strong>Admin:</strong> <?= htmlspecialchars($_SESSION['user_name']); ?></h4>
            <p class="text-muted mb-0"><?= htmlspecialchars($_SESSION['user_email'] ?? 'No email'); ?></p>
        </div>
        <a href="/admin/profile/edit" class="btn btn-secondary btn-sm">Edit Profile</a>
    </div>

    <h4>Statistics Overview</h4>
    <div class="row mt-3">
        <div class="col-md-4">
            <div class="card bg-light p-3">
                <h5>Total Books</h5>
                <p class="h2"><?= $totalBooks; ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light p-3">
                <h5>Total Users</h5>
                <p class="h2"><?= $totalUsers; ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light p-3">
                <h5>Total Reviews</h5>
                <p class="h2"><?= $totalReviews; ?></p>
            </div>
        </div>
    </div>
</div>

</body>
</html>