<?php
require_once __DIR__ . '/functions.php';
require_login();

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

// delete files associated with property (DB has ON DELETE CASCADE but files remain on disk)
delete_all_property_files($pdo, $id);

// delete property row (this will cascade-delete property_images rows)
$stmt = $pdo->prepare("DELETE FROM properties WHERE id = ?");
$stmt->execute([$id]);
flash_set('success', 'Ürün Silindi.');
header('Location: index.php');
exit;