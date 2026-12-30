<?php
require_once __DIR__ . '/config/db.php';
checkAuth();


$id = (int) ($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $pdo->prepare('DELETE FROM orders WHERE id = ?');
    $stmt->execute([$id]);
}


header("Location: index.php");
exit;
