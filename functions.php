<?php
// functions.php - helper functions used by the app
require_once __DIR__ . '/config.php';

function flash_set($key, $message) {
    $_SESSION['flash'][$key] = $message;
}

function flash_get($key) {
    if (!isset($_SESSION['flash'][$key])) return null;
    $msg = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $msg;
}

function is_logged_in() {
    return !empty($_SESSION['user']);
}

function require_login() {
    if (!is_logged_in()) {
        flash_set('error', 'You must be logged in to access that page.');
        header('Location: login.php');
        exit;
    }
}

function get_user() {
    return $_SESSION['user'] ?? null;
}


function find_property($pdo, $id) {
    $stmt = $pdo->prepare("SELECT p.*, a.name AS agent_name
                           FROM properties p
                           LEFT JOIN agents a ON p.agent_id = a.id
                           WHERE p.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}



function find_servis($pdo, $id_servis) {
    $stmt = $pdo->prepare("SELECT p.*, a.name AS agent_name
                           FROM servisbolgeleri p
                           LEFT JOIN agents a ON p.agent_id = a.id
                           WHERE p.id_servis = ?");
    $stmt->execute([$id_servis]);
    return $stmt->fetch();
	}
	
	
	
	
function find_agent($pdo, $id) {
    $stmt = $pdo->prepare("SELECT *
                           FROM agents 
                           WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}






function h($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

/*
 * Image upload and thumbnail helpers
 *
 * - Thumbnails are saved in the same uploads directory with prefix 'thumb_'
 * - Uses GD extension for resizing
 * - Usage:
 *   handle_property_images_upload($pdo, $propertyId, $_FILES['images'])
 *   get_property_images($pdo, $propertyId)
 *   delete_property_image($pdo, $imageId)
 */

function ensure_upload_dir() {
    $dir = __DIR__ . '/uploads';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    return $dir;
}

function allowed_image_mime_types() {
    return [
        'image/jpeg' => '.jpg',
        'image/pjpeg' => '.jpg',
        'image/png'  => '.png',
        'image/gif'  => '.gif',
    ];
}

function validate_uploaded_image($tmpPath, $maxFileSize = 5242880) { // 5 MB
    if (!is_file($tmpPath)) {
        return 'Temporary file missing.';
    }

    if (filesize($tmpPath) > $maxFileSize) {
        return 'File is too large (max 5MB).';
    }

    $info = @getimagesize($tmpPath);
    if ($info === false) {
        return 'Uploaded file is not a valid image.';
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $tmpPath);
    finfo_close($finfo);

    $allowed = allowed_image_mime_types();
    if (!isset($allowed[$mime])) {
        return 'Unsupported image type. Allowed: jpg, png, gif.';
    }

    return true;
}

function generate_unique_filename($extension) {
    $random = bin2hex(random_bytes(8));
    $time = time();
    return $time . '_' . $random . $extension;
}

/**
 * create_thumbnail
 * - Creates a resized thumbnail for an image using GD.
 * - Maintains aspect ratio. Does not upscale if image is smaller.
 * - Preserves PNG/GIF transparency.
 *
 * @param string $srcPath Full path to source image
 * @param string $destPath Full path to write thumbnail
 * @param int $maxWidth
 * @param int $maxHeight
 * @return bool True on success
 */
function create_thumbnail($srcPath, $destPath, $maxWidth = 400, $maxHeight = 300) {
    if (!extension_loaded('gd')) {
        // GD not available
        return false;
    }

    $info = @getimagesize($srcPath);
    if ($info === false) return false;

    list($width, $height, $type) = $info;

    // calculate new size keeping aspect ratio
    $ratio = $width / $height;
    $targetWidth = $maxWidth;
    $targetHeight = (int)($maxWidth / $ratio);

    if ($targetHeight > $maxHeight) {
        $targetHeight = $maxHeight;
        $targetWidth = (int)($maxHeight * $ratio);
    }

    // don't upscale
    if ($width <= $targetWidth && $height <= $targetHeight) {
        // just copy original (but we still want a separate file)
        return copy($srcPath, $destPath);
    }

    // create source image resource
    switch ($type) {
        case IMAGETYPE_JPEG:
            $srcImg = @imagecreatefromjpeg($srcPath);
            break;
        case IMAGETYPE_PNG:
            $srcImg = @imagecreatefrompng($srcPath);
            break;
        case IMAGETYPE_GIF:
            $srcImg = @imagecreatefromgif($srcPath);
            break;
        default:
            return false;
    }
    if (!$srcImg) return false;

    $thumb = imagecreatetruecolor($targetWidth, $targetHeight);

    // preserve transparency for PNG and GIF
    if ($type === IMAGETYPE_PNG) {
        imagealphablending($thumb, false);
        imagesavealpha($thumb, true);
        $transparent = imagecolorallocatealpha($thumb, 255, 255, 255, 127);
        imagefilledrectangle($thumb, 0, 0, $targetWidth, $targetHeight, $transparent);
    } elseif ($type === IMAGETYPE_GIF) {
        $transparentIndex = imagecolortransparent($srcImg);
        if ($transparentIndex >= 0) {
            $transparentColor = imagecolorsforindex($srcImg, $transparentIndex);
            $transparentIndex2 = imagecolorallocate($thumb, $transparentColor['red'], $transparentColor['green'], $transparentColor['blue']);
            imagefill($thumb, 0, 0, $transparentIndex2);
            imagecolortransparent($thumb, $transparentIndex2);
        }
    }

    // resample
    $resampled = imagecopyresampled($thumb, $srcImg, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);
    if (!$resampled) {
        imagedestroy($srcImg);
        imagedestroy($thumb);
        return false;
    }

    // write thumbnail
    $saved = false;
    switch ($type) {
        case IMAGETYPE_JPEG:
            $saved = imagejpeg($thumb, $destPath, 85);
            break;
        case IMAGETYPE_PNG:
            // PNG quality: 0 (no compression) to 9
            $saved = imagepng($thumb, $destPath, 6);
            break;
        case IMAGETYPE_GIF:
            $saved = imagegif($thumb, $destPath);
            break;
    }

    imagedestroy($srcImg);
    imagedestroy($thumb);
    if ($saved) {
        @chmod($destPath, 0644);
    }
    return (bool)$saved;
}

function handle_property_images_upload($pdo, $propertyId, $filesInput, $maxFilesPerProperty = 12) { /* kaç adet resim yüklenecek */
    if (empty($filesInput) || !isset($filesInput['name'])) {
        return [];
    }

    $uploads = [];
    if (is_array($filesInput['name'])) {
        for ($i = 0; $i < count($filesInput['name']); $i++) {
            if ($filesInput['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
            $uploads[] = [
                'name' => $filesInput['name'][$i],
                'type' => $filesInput['type'][$i],
                'tmp_name' => $filesInput['tmp_name'][$i],
                'error' => $filesInput['error'][$i],
                'size' => $filesInput['size'][$i],
            ];
        }
    } else {
        if ($filesInput['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploads[] = $filesInput;
        }
    }

    if (empty($uploads)) return [];

    // count existing images
    $stmt = $pdo->prepare("SELECT COUNT(*) AS c FROM property_images WHERE property_id = ?");
    $stmt->execute([$propertyId]);
    $row = $stmt->fetch();
    $existingCount = $row ? (int)$row['c'] : 0;

    $allowed = allowed_image_mime_types();
    $saved = [];
    $uploadDir = ensure_upload_dir();

    foreach ($uploads as $u) {
        if (count($saved) + $existingCount >= $maxFilesPerProperty) {
            break; // reached limit
        }

        if ($u['error'] !== UPLOAD_ERR_OK) {
            continue;
        }

        $valid = validate_uploaded_image($u['tmp_name']);
        if ($valid !== true) {
            continue;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $u['tmp_name']);
        finfo_close($finfo);
        if (!isset($allowed[$mime])) {
            continue;
        }
        $ext = $allowed[$mime];

        $storedName = generate_unique_filename($ext);
        $destPath = $uploadDir . '/' . $storedName;

        if (!move_uploaded_file($u['tmp_name'], $destPath)) {
            continue;
        }

        @chmod($destPath, 0644);

        // create thumbnail
        $thumbName = 'thumb_' . $storedName;
        $thumbPath = $uploadDir . '/' . $thumbName;
        // attempt to create thumbnail (400x300) — if it fails, it's OK (we'll still have original)
        @create_thumbnail($destPath, $thumbPath, 400, 300);

        // insert DB record
        $stmt = $pdo->prepare("INSERT INTO property_images (property_id, filename, original_name) VALUES (?, ?, ?)");
        $stmt->execute([$propertyId, $storedName, $u['name']]);

        $saved[] = [
            'id' => $pdo->lastInsertId(),
            'filename' => $storedName,
            'original_name' => $u['name'],
            'thumb' => file_exists($thumbPath) ? $thumbName : null,
        ];
    }

    return $saved;
}

function get_property_images($pdo, $propertyId) {
    $stmt = $pdo->prepare("SELECT * FROM property_images WHERE property_id = ? ORDER BY created_at ASC");
    $stmt->execute([$propertyId]);
    return $stmt->fetchAll();
}

function delete_property_image($pdo, $imageId) {
    // fetch filename
    $stmt = $pdo->prepare("SELECT filename FROM property_images WHERE id = ?");
    $stmt->execute([$imageId]);
    $row = $stmt->fetch();
    if (!$row) return false;

    $uploadDir = __DIR__ . '/uploads/';
    $file = $uploadDir . $row['filename'];
    $thumb = $uploadDir . 'thumb_' . $row['filename'];

    if (is_file($file)) {
        @unlink($file);
    }
    if (is_file($thumb)) {
        @unlink($thumb);
    }

    $stmt = $pdo->prepare("DELETE FROM property_images WHERE id = ?");
    $stmt->execute([$imageId]);
    return true;
}

function delete_all_property_files($pdo, $propertyId) {
    $images = get_property_images($pdo, $propertyId);
    $uploadDir = __DIR__ . '/uploads/';
    foreach ($images as $img) {
        $file = $uploadDir . $img['filename'];
        $thumb = $uploadDir . 'thumb_' . $img['filename'];
        if (is_file($file)) {
            @unlink($file);
        }
        if (is_file($thumb)) {
            @unlink($thumb);
        }
    }
	
	
	
	
    // DB rows will be removed via ON DELETE CASCADE when property is deleted
}