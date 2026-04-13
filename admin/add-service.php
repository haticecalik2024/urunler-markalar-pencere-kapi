<?php
session_start();
require '../config-hizmetler.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}



$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $short_description = trim($_POST['short_description'] ?? '');
    $long_description = trim($_POST['long_description'] ?? '');
    $status = $_POST['status'] ?? 'active';

    // Validasyon
    if (empty($title)) {
        $errors[] = 'Başlık boş bırakılamaz';
    }
    if (empty($short_description)) {
        $errors[] = 'Kısa açıklama boş bırakılamaz';
    }
    if (empty($long_description)) {
        $errors[] = 'Uzun açıklama boş bırakılamaz';
    }

    // Resim yükleme
    $thumbnail_image = '';
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['thumbnail']['name'];
        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($filetype, $allowed)) {
            $errors[] = 'Sadece resim dosyaları yükleyebilirsiniz (jpg, png, gif, webp)';
        } else {
            $new_filename = uniqid() . '.' . $filetype;
            $upload_path = '../images/thumb/' . $new_filename;

            if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $upload_path)) {
                $thumbnail_image = $new_filename;
            } else {
                $errors[] = 'Resim yükleme başarısız oldu';
            }
        }
    } else {
        $errors[] = 'Lütfen bir resim seçiniz';
    }

    // Galeri resimlerini yükle
    $gallery_images = [];
    if (isset($_FILES['gallery']) && is_array($_FILES['gallery']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        for ($i = 0; $i < count($_FILES['gallery']['name']); $i++) {
            if ($_FILES['gallery']['error'][$i] === UPLOAD_ERR_OK) {
                $filename = $_FILES['gallery']['name'][$i];
                $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

                if (in_array($filetype, $allowed)) {
                    $new_filename = uniqid() . '.' . $filetype;
                    $upload_path = '../images/gallery/' . $new_filename;

                    if (move_uploaded_file($_FILES['gallery']['tmp_name'][$i], $upload_path)) {
                        $gallery_images[] = $new_filename;
                    }
                }
            }
        }
    }

    if (empty($errors)) {
        try {
            // Hizmet ekle
            $stmt = $pdo->prepare("INSERT INTO services (title, short_description, long_description, thumbnail_image, status) 
                                   VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $short_description, $long_description, $thumbnail_image, $status]);
            $service_id = $pdo->lastInsertId();

            // Galeri resimlerini ekle
            if (!empty($gallery_images)) {
                $stmt = $pdo->prepare("INSERT INTO service_gallery (service_id, image_path, image_title, display_order) 
                                       VALUES (?, ?, ?, ?)");
                foreach ($gallery_images as $index => $image) {
                    $stmt->execute([$service_id, $image, '', $index]);
                }
            }

            $success = true;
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
    <title>Yeni Hizmet Ekle</title>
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

        .file-input-label {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .file-input-label:hover {
            background-color: #2980b9;
        }

        input[type="file"] {
            display: none;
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

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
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
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Geri Dön</a>

        <div class="form-container">
            <h1>Yeni Hizmet Ekle</h1>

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
                    <input type="text" id="title" name="title" required>
                </div>

                <div class="form-group">
                    <label for="short_description">Kısa Açıklama *</label>
                    <textarea id="short_description" name="short_description" required></textarea>
                </div>

                <div class="form-group">
                    <label for="long_description">Uzun Açıklama *</label>
                    <textarea id="long_description" name="long_description" required></textarea>
                </div>

                <div class="form-group">
                    <label for="thumbnail">Küçük Resim (Thumbnail) *</label>
                    <label for="thumbnail" class="file-input-label">
                        <i class="fas fa-upload"></i> Resim Seç
                    </label>
                    <input type="file" id="thumbnail" name="thumbnail" accept="image/*" required>
                    <p id="thumbnail-name" style="margin-top: 5px; color: #666;"></p>
                </div>

                <div class="form-group">
                    <label for="gallery">Galeri Resimleri (Birden fazla seçebilirsiniz)</label>
                    <label for="gallery" class="file-input-label">
                        <i class="fas fa-upload"></i> Resimleri Seç
                    </label>
                    <input type="file" id="gallery" name="gallery[]" accept="image/*" multiple>
                    <p id="gallery-count" style="margin-top: 5px; color: #666;"></p>
                </div>

                <div class="form-group">
                    <label for="status">Durum</label>
                    <select id="status" name="status">
                        <option value="active">Aktif</option>
                        <option value="inactive">İnaktif</option>
                    </select>
                </div>

                <div class="form-buttons">
                    <a href="dashboard.php" class="btn-cancel">İptal</a>
                    <button type="submit" class="btn-submit">Hizmet Ekle</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('thumbnail').addEventListener('change', function(e) {
            const filename = e.target.files[0]?.name || '';
            document.getElementById('thumbnail-name').textContent = filename ? 'Seçili: ' + filename : '';
        });

        document.getElementById('gallery').addEventListener('change', function(e) {
            const count = e.target.files.length;
            document.getElementById('gallery-count').textContent = count ? count + ' resim seçildi' : '';
        });
    </script>
</body>
</html>