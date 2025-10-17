<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Book-Review-Hub</title>
</head>
<body>
    <h1>Login</h1>
    <?php if (isset($data['error'])): ?>
        <p style="color: red;"><?php echo htmlspecialchars($data['error']); ?></p>
    <?php endif; ?>
    <form action="/user/login" method="POST">
        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="/user/register">Register here</a>.</p>
</body>
</html>