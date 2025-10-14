<?php // app/Views/partials/header.php ?>
<header class="site-header d-flex justify-content-between align-items-center">
  <a href="/home" class="logo">Review Hub</a>
  
  <form action="/home" method="get" class="w-50 mx-3">
    <?php if(isset($_GET['sort'])): ?>
        <input type="hidden" name="sort" value="<?= htmlspecialchars($_GET['sort']) ?>">
    <?php endif; ?>
    <?php if(isset($_GET['genres'])): ?>
        <?php foreach($_GET['genres'] as $genre): ?>
            <input type="hidden" name="genres[]" value="<?= htmlspecialchars($genre) ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    <input type="text" name="search" class="form-control search-bar" placeholder="Search books, authors..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
  </form>

  <div>
    <?php if(isset($_SESSION['user_id'])): ?>
      <a href="/profile" class="profile-link"><?= htmlspecialchars($_SESSION['user_name']) ?>'s Profile</a>
      <a href="/logout" class="logout-btn pfd ml-3" onclick="return confirm('Are you sure you want to log out?')">Logout</a>
    <?php else: ?>
      <a href="/login" class="profile-link">Login</a>
    <?php endif; ?>
  </div>
</header>