<?php
require_once __DIR__ . '/functions.php';
require_login();

$id_servis = $_GET['id_servis'] ?? null;
if (!$id_servis) {
    header('Location: servis-bolgeleri.php');
    exit;
}



// delete property row (this will cascade-delete property_images rows)
$stmt = $pdo->prepare("DELETE FROM servisbolgeleri WHERE id_servis = ?");
$stmt->execute([$id_servis]);
flash_set('success', 'Servis Bölgesi Silindi.');
header('Location: servis-bolgeleri.php');
exit;