<?php

try {
    $connection = new PDO('mysql:host=localhost;dbname=link_shorter', 'user', 'password');
} catch (PDOException $e) {
    throw new Exception('Ошибка: ' . $e->getMessage());
}
