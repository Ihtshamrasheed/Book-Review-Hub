<?php // app/Views/admin/users/edit.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Edit User</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/sidebar.css">
</head>
<body>
<?php include '../app/Views/admin/partials/sidebar.php'; ?>

<div class="content">
    <h3>Edit User: <?= htmlspecialchars($user['Username']) ?></h3>
    <hr>
    <form method="POST" action="/admin/users/edit">
        <input type="hidden" name="user_id" value="<?= $user['Person_ID'] ?>">
        
        <div class="form-group">
            <label>Name:</label>
            <input class="form-control" name="name" value="<?= htmlspecialchars($user['Username']) ?>" required>
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['Email']) ?>" required>
        </div>
        
        <hr>
        <h5>Change Password (Optional)</h5>
        <div class="form-group">
            <label>New Password:</label>
            <input type="password" name="new_password" class="form-control">
        </div>
        <div class="form-group">
            <label>Confirm Password:</label>
            <input type="password" name="confirm_password" class="form-control">
        </div>
        
        <button type="submit" class="btn btn-success">Save Changes</button>
        <a href="/admin/users" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>