<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
</head>
<body>
    <h1>Manage Users</h1>
    <a href="/admin">Back to Dashboard</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Join Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data['users'] as $user): ?>
                <tr>
                    <td><?php echo $user['Person_ID']; ?></td>
                    <td><?php echo htmlspecialchars($user['Username']); ?></td>
                    <td><?php echo htmlspecialchars($user['Email']); ?></td>
                    <td><?php echo $user['Role'] ? 'Admin' : 'User'; ?></td>
                    <td><?php echo $user['Join_Date']; ?></td>
                    <td>
                        <a href="/admin/editUser/<?php echo $user['Person_ID']; ?>">Edit</a>
                        <form action="/admin/deleteUser/<?php echo $user['Person_ID']; ?>" method="POST" onsubmit="return confirm('Are you sure?');">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>