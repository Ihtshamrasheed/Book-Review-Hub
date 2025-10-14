<?php // app/Views/admin/partials/sidebar.php ?>
<nav class="sidebar">
    <div class="sidebar-header">
        <h3>Admin Panel</h3>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?= ($activePage == 'dashboard') ? 'active' : '' ?>" href="/admin/dashboard">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= ($activePage == 'books') ? 'active' : '' ?>" href="/admin/books">Books</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= ($activePage == 'users') ? 'active' : '' ?>" href="/admin/users">Users</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= ($activePage == 'reviews') ? 'active' : '' ?>" href="/admin/reviews">Reviews</a>
        </li>
        <li class="nav-item mt-auto">
            <a class="nav-link" href="/logout" onclick="return confirm('Are you sure you want to log out?');">Logout</a>
        </li>
    </ul>
</nav>