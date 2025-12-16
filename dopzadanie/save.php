<?php
session_start();
$db = new PDO('sqlite:books.db');

$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$genre = trim($_POST['genre'] ?? '');
$year = $_POST['year'] ?? '';
$description = trim($_POST['description'] ?? '');
$id = $_POST['id'] ?? null;

// Валидация
$errors = [];
if (!$title || !$author || !$genre || !$year) {
    $errors[] = "Все обязательные поля должны быть заполнены.";
}
if (!is_numeric($year) || $year < 0 || $year > date('Y')) {
    $errors[] = "Год издания должен быть корректным числом.";
}

if (!empty($errors)) {
    $_SESSION['flash'] = ['type' => 'flash-error', 'message' => implode(' ', $errors)];
    if ($id) {
        header("Location: form.php?id=$id");
    } else {
        header("Location: form.php");
    }
    exit;
}

$year = (int)$year;

try {
    if ($id) {
        // Обновление
        $stmt = $db->prepare("UPDATE books SET title = ?, author = ?, description = ?, year = ?, genre = ? WHERE id = ?");
        $stmt->execute([$title, $author, $description, $year, $genre, $id]);
        $_SESSION['flash'] = ['type' => 'flash-success', 'message' => 'Книга обновлена!'];
        header("Location: book.php?id=$id");
    } else {
        // Добавление
        $stmt = $db->prepare("INSERT INTO books (title, author, description, year, genre) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $author, $description, $year, $genre]);
        $new_id = $db->lastInsertId();
        $_SESSION['flash'] = ['type' => 'flash-success', 'message' => 'Книга добавлена!'];
        header("Location: book.php?id=$new_id");
    }
} catch (Exception $e) {
    $_SESSION['flash'] = ['type' => 'flash-error', 'message' => 'Ошибка сохранения: ' . $e->getMessage()];
    if ($id) {
        header("Location: form.php?id=$id");
    } else {
        header("Location: form.php");
    }
}
exit;
?>