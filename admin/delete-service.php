<?php
session_start();
require '../config-hizmetler.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}



if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$id = (int)$_GET['id'];

// Hizmet bilgilerini getir
$stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
$stmt->execute([$id]);
$service = $stmt->fetch();

if (!$service) {
    header('Location: dashboard.php');
    exit;
}

try {
    // Galeri resimlerini getir
    $galleryStmt = $pdo->prepare("SELECT * FROM service_gallery WHERE service_id = ?");
    $galleryStmt->execute([$id]);
    $gallery = $galleryStmt->fetchAll();

    // Galeri resimlerini sil
    foreach ($gallery as $image) {
        if (file_exists('../images/gallery/' . $image['image_path'])) {
            unlink('../images/gallery/' . $image['image_path']);
        }
    }

    // Thumbnail'i sil
    if (file_exists('../images/thumb/' . $service['thumbnail_image'])) {
        unlink('../images/thumb/' . $service['thumbnail_image']);
    }

    // Veritabanından sil (CASCADE nedeniyle galeri de silinecek)
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$id]);

    header('Location: dashboard.php?success=deleted');
} catch (Exception $e) {
    header('Location: dashboard.php?error=' . urlencode($e->getMessage()));
}
exit;
?>