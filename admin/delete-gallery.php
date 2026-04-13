<?php
session_start();
require '../config-hizmetler.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}




if (!isset($_GET['id']) || !isset($_GET['service_id'])) {
    header('Location: dashboard.php');
    exit;
}

$id = (int)$_GET['id'];
$service_id = (int)$_GET['service_id'];

try {
    // Resim bilgilerini getir
    $stmt = $pdo->prepare("SELECT * FROM service_gallery WHERE id = ? AND service_id = ?");
    $stmt->execute([$id, $service_id]);
    $image = $stmt->fetch();

    if ($image) {
        // Dosyayı sil
        if (file_exists('../images/gallery/' . $image['image_path'])) {
            unlink('../images/gallery/' . $image['image_path']);
        }

        // Veritabanından sil
        $stmt = $pdo->prepare("DELETE FROM service_gallery WHERE id = ?");
        $stmt->execute([$id]);
    }

    header('Location: edit-service.php?id=' . $service_id);
} catch (Exception $e) {
    header('Location: edit-service.php?id=' . $service_id . '&error=' . urlencode($e->getMessage()));
}
exit;
?>