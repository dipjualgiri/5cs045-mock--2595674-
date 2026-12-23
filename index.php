<?php
require __DIR__ . '/connect.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $pages = (int)($_POST['pages'] ?? 0);

    if ($title !== '' && $pages > 0) {
        $stmt = $pdo->prepare('INSERT INTO books (title, pages) VALUES (:title, :pages)');
        $stmt->bindParam(':title', $title, PDO::PARAM_STR);
        $stmt->bindParam(':pages', $pages, PDO::PARAM_INT);

        $stmt->execute();

        $title2 = $title . ' (Part 2)';
        $pages2 = $pages;
        $stmt->bindParam(':title', $title2, PDO::PARAM_STR);
        $stmt->bindParam(':pages', $pages2, PDO::PARAM_INT);
        $stmt->execute();

        $message = 'Inserted 2 book rows.';
    } else {
        $message = 'Please enter a valid title and page count.';
    }
}

$stmt = $pdo->query('SELECT * FROM books ORDER BY id DESC');
$books = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Books</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 24px;
      background: #f6f8fa;
    }
    form {
      background: #fff;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      padding: 16px;
      max-width: 400px;
      margin-bottom: 24px;
    }
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 16px;
    }
    .card {
      background: #fff;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      padding: 16px;
    }
    .card dl {
      margin: 0;
    }
    .card dt {
      font-weight: bold;
      color: #334155;
      margin-top: 8px;
    }
    .card dt:first-child {
      margin-top: 0;
    }
    .card dd {
      margin: 2px 0 0;
      color: #0f172a;
    }
  </style>
</head>
<body>

<h1>Books</h1>

<?php if ($message !== ''): ?>
  <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form method="post">
  <label for="title">Title:</label><br>
  <input type="text" id="title" name="title" required><br><br>
  <label for="pages">Pages:</label><br>
  <input type="number" id="pages" name="pages" min="1" required><br><br>
  <input type="submit" value="Submit">
</form>

<?php if (!$books): ?>
  <p>No books found.</p>
<?php else: ?>
  <div class="cards">
    <?php foreach ($books as $book): ?>
      <div class="card">
        <dl>
          <?php foreach ($book as $column => $value): ?>
            <dt><?= htmlspecialchars((string)$column, ENT_QUOTES, 'UTF-8') ?></dt>
            <dd><?= htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8') ?></dd>
          <?php endforeach; ?>
        </dl>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

</body>
</html>