<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Admin</title>
</head>
<body>
    <h1>Edit User: <?php echo htmlspecialchars($data['user']['Username']); ?></h1>
    <a href="/admin/users">Back to User List</a>

    <form action="/admin/editUser/<?php echo $data['user']['Person_ID']; ?>" method="POST">
        <div>
            <label for="role">Role:</label>
            <select id="role" name="role">
                <option value="0" <?php if ($data['user']['Role'] == 0) echo 'selected'; ?>>User</option>
                <option value="1" <?php if ($data['user']['Role'] == 1) echo 'selected'; ?>>Admin</option>
            </select>
        </div>
        <button type="submit">Update Role</button>
    </form>
</body>
</html>