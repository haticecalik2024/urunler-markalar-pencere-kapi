<?php
require_once __DIR__ . '/functions.php';
require_login();

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}


// delete agent row
$stmt = $pdo->prepare("DELETE FROM agents WHERE id = ?");
$stmt->execute([$id]);
flash_set('success', 'Satýþ/Servis Sorumlusu Silindi.');
header('Location: servis-montaj-sorumlusu.php');
exit;