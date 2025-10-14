<?php // app/Views/admin/users/index.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Users</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/sidebar.css">
</head>
<body>
<?php include '../app/Views/admin/partials/sidebar.php'; ?>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manage Users</h2>
        <form method="GET" class="form-inline">
            <input type="text" name="search" class="form-control mr-sm-2" placeholder="Search username or email" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['Person_ID']) ?></td>
                <td><?= htmlspecialchars($user['Username']) ?></td>
                <td><?= htmlspecialchars($user['Email']) ?></td>
                <td><?= $user['Role'] == 1 ? 'Admin' : 'User' ?></td>
                <td>
                    <a href="/admin/users/toggle-role?id=<?= $user['Person_ID'] ?>" class="btn btn-secondary btn-sm" onclick="return confirm('Change user role?');">
                        <?= $user['Role'] == 1 ? 'Make User' : 'Make Admin' ?>
                    </a>
                    <a href="/admin/users/edit?id=<?= $user['Person_ID'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="/admin/users/delete?id=<?= $user['Person_ID'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>