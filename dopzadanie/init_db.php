<?php
$db = new PDO('sqlite:books.db');
$db->exec("CREATE TABLE IF NOT EXISTS books (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    author TEXT NOT NULL,
    description TEXT,
    year INTEGER NOT NULL,
    genre TEXT NOT NULL
)");
echo "Таблица books создана!";
?>