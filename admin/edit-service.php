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

// Galeri resimlerini getir
$galleryStmt = $pdo->prepare("SELECT * FROM service_gallery WHERE service_id = ? ORDER BY display_order ASC");
$galleryStmt->execute([$id]);
$gallery = $galleryStmt->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $short_description = trim($_POST['short_description'] ?? '');
    $long_description = trim($_POST['long_description'] ?? '');
    $status = $_POST['status'] ?? 'active';
    $thumbnail_image = $service['thumbnail_image'];

    // Validasyon
    if (empty($title)) $errors[] = 'Başlık boş bırakılamaz';
    if (empty($short_description)) $errors[] = 'Kısa açıklama boş bırakılamaz';
    if (empty($long_description)) $errors[] = 'Uzun açıklama boş bırakılamaz';

    // Yeni resim yükleme
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['thumbnail']['name'];
        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($filetype, $allowed)) {
            $errors[] = 'Sadece resim dosyaları yükleyebilirsiniz';
        } else {
            $new_filename = uniqid() . '.' . $filetype;
            $upload_path = '../images/thumb/' . $new_filename;

            if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $upload_path)) {
                // Eski resmi sil
                if (file_exists('../images/thumb/' . $service['thumbnail_image'])) {
                    unlink('../images/thumb/' . $service['thumbnail_image']);
                }
                $thumbnail_image = $new_filename;
            } else {
                $errors[] = 'Resim yükleme başarısız oldu';
            }
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE services SET title = ?, short_description = ?, long_description = ?, thumbnail_image = ?, status = ? WHERE id = ?");
            $stmt->execute([$title, $short_description, $long_description, $thumbnail_image, $status, $id]);

            // Galeri resimleri ekle
            if (isset($_FILES['gallery']) && is_array($_FILES['gallery']['name'])) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $maxOrder = $pdo->query("SELECT MAX(display_order) as max_order FROM service_gallery WHERE service_id = $id")->fetch()['max_order'] ?? 0;

                for ($i = 0; $i < count($_FILES['gallery']['name']); $i++) {
                    if ($_FILES['gallery']['error'][$i] === UPLOAD_ERR_OK) {
                        $filename = $_FILES['gallery']['name'][$i];
                        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

                        if (in_array($filetype, $allowed)) {
                            $new_filename = uniqid() . '.' . $filetype;
                            $upload_path = '../images/gallery/' . $new_filename;

                            if (move_uploaded_file($_FILES['gallery']['tmp_name'][$i], $upload_path)) {
                                $stmt = $pdo->prepare("INSERT INTO service_gallery (service_id, image_path, image_title, display_order) VALUES (?, ?, ?, ?)");
                                $stmt->execute([$id, $new_filename, '', ++$maxOrder]);
                            }
                        }
                    }
                }
            }

            header('Location: dashboard.php');
            exit;
        } catch (Exception $e) {
            $errors[] = 'Hata: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hizmet Düzenle</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            margin: 20px auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }

        input[type="text"],
        input[type="file"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 1rem;
        }

        textarea {
            resize: vertical;
            min-height: 150px;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .form-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-submit,
        .btn-cancel {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
            display: inline-block;
        }

        .btn-submit {
            background-color: #27ae60;
            color: white;
        }

        .btn-cancel {
            background-color: #95a5a6;
            color: white;
        }

        .current-thumbnail {
            margin-top: 10px;
        }

        .current-thumbnail img {
            max-width: 200px;
            border-radius: 5px;
        }

        .gallery-preview {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }

        .preview-item {
            position: relative;
        }

        .preview-item img {
            width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
        }

        .delete-gallery-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background-color: rgba(231, 76, 60, 0.9);
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            cursor: pointer;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Geri Dön</a>

        <div class="form-container">
            <h1>Hizmet Düzenle</h1>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <strong>Hata!</strong>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Başlık *</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($service['title']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="short_description">Kısa Açıklama *</label>
                    <textarea id="short_description" name="short_description" required><?php echo htmlspecialchars($service['short_description']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="long_description">Uzun Açıklama *</label>
                    <textarea id="long_description" name="long_description" required><?php echo htmlspecialchars($service['long_description']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="thumbnail">Küçük Resim (Thumbnail)</label>
                    <input type="file" id="thumbnail" name="thumbnail" accept="image/*">
                    <div class="current-thumbnail">
                        <strong>Mevcut Resim:</strong>
                        <img src="../images/thumb/<?php echo htmlspecialchars($service['thumbnail_image']); ?>" 
                             alt="Current thumbnail">
                    </div>
                </div>

                <div class="form-group">
                    <label for="gallery">Galeri Resimleri Ekle</label>
                    <input type="file" id="gallery" name="gallery[]" accept="image/*" multiple>
                    
                    <?php if (!empty($gallery)): ?>
                        <div style="margin-top: 15px;">
                            <strong>Mevcut Galeri Resimleri:</strong>
                            <div class="gallery-preview">
                                <?php foreach ($gallery as $image): ?>
                                    <div class="preview-item">
                                        <img src="../images/gallery/<?php echo htmlspecialchars($image['image_path']); ?>" 
                                             alt="Gallery image">
                                        <a href="delete-gallery.php?id=<?php echo $image['id']; ?>&service_id=<?php echo $id; ?>" 
                                           class="delete-gallery-btn" 
                                           onclick="return confirm('Silmek istediğinizden emin misiniz?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="status">Durum</label>
                    <select id="status" name="status">
                        <option value="active" <?php echo $service['status'] == 'active' ? 'selected' : ''; ?>>Aktif</option>
                        <option value="inactive" <?php echo $service['status'] == 'inactive' ? 'selected' : ''; ?>>İnaktif</option>
                    </select>
                </div>

                <div class="form-buttons">
                    <a href="dashboard.php" class="btn-cancel">İptal</a>
                    <button type="submit" class="btn-submit">Değişiklikleri Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>