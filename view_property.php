<?php
require_once __DIR__ . '/functions.php';
$id = $_GET['id'] ?? null;
if (!$id) { header('Location: index.php'); exit; }
$prop = find_property($pdo, $id);
if (!$prop) { flash_set('error','Property not found.'); header('Location: index.php'); exit; }
$images = get_property_images($pdo, $id);
include 'header.php';
?>

<h2><?= h($prop['title']) ?></h2>

<?php if (!empty($images)): ?>
  <div class="gallery">
    <?php foreach ($images as $img):
        $thumbFile = 'uploads/thumb_' . $img['filename'];
        $fullFile = 'uploads/' . $img['filename'];
        $thumbExists = is_file(__DIR__ . '/' . $thumbFile);
        $thumbSrc = $thumbExists ? $thumbFile : $fullFile;
    ?>
      <a href="<?= h($fullFile) ?>" target="_blank">
        <img src="<?= h($thumbSrc) ?>" alt="<?= h($img['original_name']) ?>" class="thumb">
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>


<p><strong>Id:</strong> <?= h($prop['id'] ?? '—') ?></p>
<p><strong>Başlık:</strong> <?= h($prop['title'] ?? '—') ?></p>


<p><strong>Kategori:</strong> <?= h($prop['category'] ?? '—') ?></p>
<p><strong>Renk:</strong> <?= h($prop['renkler'] ?? '—') ?></p>
<p><strong>Fiyat:</strong> $<?= number_format($prop['price'], 2) ?></p>
<p><strong>Marka:</strong> <?= h($prop['type']) ?></p>
<p><strong>Durum:</strong> <?= h($prop['status']) ?></p>
<p><strong>Teknik Bilgi:</strong> <?= h($prop['teknikbilgi']) ?></p>
<p><strong>Satıl/Servis Sorumlusu:</strong> <?= h($prop['agent_name'] ?: '—') ?></p>
<p><strong>Oluşturulma Tarihi::</strong> <?= h($prop['created_at'] ?? '—') ?></p>
<p><strong>Değiştirilme Tarihi:</strong> <?= h($prop['updated_at'] ?? '—') ?></p>
<p><strong>Vitrin (Öne Çıkanlar):</strong> <?= h($prop['slide']) ?></p>
<hr>
<p><?= nl2br(h($prop['description'])) ?></p>

<br>
<?php if ($user): ?>
<p>
  <a href="urun-duzenle.php?id=<?= $prop['id'] ?>"><span style="color:green;font-size:18px;font-weight:400;">Düzenle</span></a>
  <a href="urun-sil.php?id=<?= $prop['id'] ?>" onclick="return confirm('Ürün Silinsin mi?')"><span style="color:red;font-size:18px;font-weight:400;">Sil</span></a>
  <a href="index.php"><span style="color:#1E88E5;font-size:18px;font-weight:400;">Listeye Dön</span></a>
</p>
<?php endif; ?>

<?php include 'footer.php'; ?>