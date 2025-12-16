<?php
$db = new PDO('sqlite:books.db');
$id = $_GET['id'] ?? null;

$book = null;
$title = "Добавить книгу";
if ($id) {
    $stmt = $db->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$id]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$book) die('Книга не найдена.');
    $title = "Редактировать книгу";
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 Каталог книг</h1>
        </header>

        <h2><?= $title ?></h2>

        <form method="POST" action="save.php">
            <?php if ($id): ?>
                <input type="hidden" name="id" value="<?= $id ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="title">Название книги *</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($book['title'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="author">Автор *</label>
                <input type="text" id="author" name="author" value="<?= htmlspecialchars($book['author'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="genre">Жанр *</label>
                <input type="text" id="genre" name="genre" value="<?= htmlspecialchars($book['genre'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="year">Год издания *</label>
                <input type="number" id="year" name="year" value="<?= htmlspecialchars($book['year'] ?? '') ?>" min="0" max="2025" required>
            </div>

            <div class="form-group">
                <label for="description">Описание</label>
                <textarea id="description" name="description" rows="5"><?= htmlspecialchars($book['description'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn">Сохранить</button>
            <a href="index.php" class="btn">Отмена</a>
        </form>
    </div>
</body>
</html>