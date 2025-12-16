<?php
session_start();
$db = new PDO('sqlite:books.db');
$id = $_GET['id'] ?? 0;

if ($id) {
    $stmt = $db->prepare("DELETE FROM books WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['flash'] = ['type' => 'flash-success', 'message' => 'Книга удалена.'];
}

header("Location: index.php");
exit;
?>