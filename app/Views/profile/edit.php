<?php // app/Views/profile/edit.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Your Profile</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/styles.css">
    <link rel="stylesheet" href="/css/header.css">
</head>
<body>
<?php include '../app/Views/partials/header.php'; ?>

<div class="container mt-5" style="max-width: 600px;">
    <h3>Edit Your Profile</h3>
    <hr>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/profile/edit">
        <div class="form-group">
            <label>Name:</label>
            <input class="form-control" name="name" value="<?= htmlspecialchars($user['Username']) ?>" required>
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['Email']) ?>" required>
        </div>

        <hr>
        <h5>Change Password (leave blank to keep current password)</h5>
        
        <div class="form-group">
            <label>New Password:</label>
            <input type="password" name="new_password" class="form-control">
        </div>
        <div class="form-group">
            <label>Confirm New Password:</label>
            <input type="password" name="confirm_password" class="form-control">
        </div>
        
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="/profile" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

</body>
</html>