<?php
session_start();
$db = new PDO('sqlite:books.db');
$id = $_GET['id'] ?? 0;
$stmt = $db->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    die('Книга не найдена.');
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($book['title']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 Каталог книг</h1>
        </header>

        <?php if (isset($_SESSION['flash'])): ?>
            <div class="flash <?= $_SESSION['flash']['type'] ?>">
                <?= htmlspecialchars($_SESSION['flash']['message']) ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

        <div class="book-detail">
            <h2><?= htmlspecialchars($book['title']) ?></h2>
            <p><strong>Автор:</strong> <?= htmlspecialchars($book['author']) ?></p>
            <p><strong>Год издания:</strong> <?= htmlspecialchars($book['year']) ?></p>
            <p><strong>Жанр:</strong> <?= htmlspecialchars($book['genre']) ?></p>
            <?php if (!empty($book['description'])): ?>
                <p><strong>Описание:</strong><br><?= htmlspecialchars($book['description']) ?></p>
            <?php endif; ?>

            <br>
            <a href="form.php?id=<?= $book['id'] ?>" class="btn">✏️ Редактировать</a>
            <a href="delete.php?id=<?= $book['id'] ?>" class="btn" onclick="return confirm('Удалить книгу?')">🗑️ Удалить</a>
            <br><br>
            <a href="index.php">← Назад к списку</a>
        </div>
    </div>
</body>
</html>