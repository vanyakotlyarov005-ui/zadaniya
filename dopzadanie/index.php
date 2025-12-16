<?php
session_start();
$db = new PDO('sqlite:books.db');

$search = $_GET['search'] ?? '';
if ($search) {
    $stmt = $db->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ?");
    $like = "%$search%";
    $stmt->execute([$like, $like]);
} else {
    $stmt = $db->query("SELECT * FROM books");
}
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог книг</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 Каталог книг</h1>
            <p>Управляйте своей библиотекой</p>
        </header>

        <?php if (isset($_SESSION['flash'])): ?>
            <div class="flash <?= $_SESSION['flash']['type'] ?>">
                <?= htmlspecialchars($_SESSION['flash']['message']) ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

        <div class="search-box">
            <form method="GET">
                <input type="text" name="search" placeholder="Поиск по названию или автору..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn">Найти</button>
            </form>
        </div>

        <a href="form.php" class="btn">➕ Добавить книгу</a>

        <?php if ($books): ?>
            <div class="book-list">
                <?php foreach ($books as $book): ?>
                    <div class="book-card">
                        <h3><?= htmlspecialchars($book['title']) ?></h3>
                        <p><strong>Автор:</strong> <?= htmlspecialchars($book['author']) ?></p>
                        <p><strong>Жанр:</strong> <?= htmlspecialchars($book['genre']) ?></p>
                        <p><strong>Год:</strong> <?= htmlspecialchars($book['year']) ?></p>
                        <a href="book.php?id=<?= $book['id'] ?>">Подробнее</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Нет книг в каталоге.</p>
        <?php endif; ?>
    </div>
</body>
</html>