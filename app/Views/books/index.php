<?php // app/Views/books/index.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Home - Review Hub</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/user_home.css">
  <link rel="stylesheet" href="/css/styles.css">
  <link rel="stylesheet" href="/css/header.css">
</head>
<body>
  
  <?php include '../app/Views/partials/header.php'; ?>
  
  <div class="container mt-4">
    <div class="d-flex align-items-center mb-3">
        <h3>Books (<?= count($books); ?>)</h3>
        <form method="get" action="/home" class="form-inline ml-4">
            <input type="hidden" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            
            <select class="form-control" name="sort" onchange="this.form.submit()">
                <option value="Title_asc" <?= ($_GET['sort'] ?? '') == 'Title_asc' ? 'selected' : '' ?>>Title (A-Z)</option>
                <option value="Title_desc" <?= ($_GET['sort'] ?? '') == 'Title_desc' ? 'selected' : '' ?>>Title (Z-A)</option>
                <option value="Author_asc" <?= ($_GET['sort'] ?? '') == 'Author_asc' ? 'selected' : '' ?>>Author (A-Z)</option>
                <option value="Author_desc" <?= ($_GET['sort'] ?? '') == 'Author_desc' ? 'selected' : '' ?>>Author (Z-A)</option>
                </select>
        </form>
    </div>

    <div class="row">
      <?php foreach($books as $book): ?>
        <div class="col-md-3">
          <div class="book-tile">
            <a href="/book?id=<?= $book['Book_ID'] ?>">
              <div class="book-cover" style="background-image: url('<?= htmlspecialchars($book['Cover_Image']) ?>');"></div>
              <div class="book-title">
                <?= htmlspecialchars($book['Title']) ?>
                <div class="wishlist-heart" data-book-id="<?= $book['Book_ID'] ?>">
                  <?= (in_array($book['Book_ID'], $userWishlist)) ? '&#9829;' : '&#9825;'; ?>
                </div>
              </div>
              <div class="book-author">
                  by <?= htmlspecialchars($book['Author']) ?>
                  <div class="book-rating">
                    </div>
              </div>
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="/js/user_home.js"></script> </body>
</html>