<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Book-Review-Hub</title>
</head>
<body>
    <h1>Admin Dashboard</h1>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

    <h2>Management</h2>
    <ul>
        <li><a href="/admin/users">Manage Users</a></li>
        <li><a href="/admin/books">Manage Books</a></li>
        <li><a href="/admin/reviews">Manage Reviews</a></li>
    </ul>

    <a href="/">Back to site</a>
    <a href="/user/logout">Logout</a>
</body>
</html>