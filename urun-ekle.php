<?php
require_once __DIR__ . '/functions.php';
require_login();

$agents = $pdo->query("SELECT id, name FROM agents ORDER BY name")->fetchAll();
$categories = ['Kapı', 'Pencere','Duşakabin','Cambalkon','Sineklik'];
$markalar = ['Pensa','Nanopen','Süratpen','Sagepen','Hakpen','Yenipen','Saypen','Konopen'];
$renkOptions = ['Meşe', 'Maun', 'Gümüş', 'Beyaz', 'Siyah', 'Bej', 'Yeşil', 'Mavi', 'Gri', 'Toprak Rengi', 'Ceviz', 'Kahverengi', 'Maun', 'Vizon', 'Krem',  'Kiraz', 'Ardıç', 'Kestane', 'Antrasit'];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? 0;	
    $teknikbilgi = trim($_POST['teknikbilgi'] ?? '');
    $marka = $_POST['marka'] ?? 'sale';
    $status = $_POST['status'] ?? 'aktif';
    $agent_id = $_POST['agent_id'] ?: null;
    $category = $_POST['category'] ?? null;

    // renkler
    $renkler = $_POST['renkler'] ?? null;
    if ($renkler === '') $renkler = null;
    if ($renkler !== null && !in_array($renkler, $renkOptions, true)) {
        $errors[] = 'Geçersiz oda seçimi.';
    }


    if ($title === '') $errors[] = 'Başlık gerekli.';
    if (!is_numeric(str_replace([',','$',' '], '', $price))) $errors[] = 'Fiyat bir sayı olmalıdır.';	
	

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO properties
            (title, description, price, teknikbilgi, category, marka, status, agent_id, renkler)
            VALUES (:title, :description, :price, :teknikbilgi, :category, :marka, :status, :agent_id, :renkler)");
        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':price' => $price,            
            ':teknikbilgi' => $teknikbilgi,           
            ':category' => $category,
            ':marka' => $marka,
            ':status' => $status,
            ':agent_id' => $agent_id,
            ':renkler' => $renkler,           
        ]);
        $propertyId = $pdo->lastInsertId();

        if (!empty($_FILES['images'])) {
            handle_property_images_upload($pdo, $propertyId, $_FILES['images'], 12); /* kaç adet resim yüklenecek */
        }

        flash_set('success', 'Ürün eklendi.');
        header('Location: index.php');
        exit;
    }
}

include 'header.php';
?>

<div class="container">


<h2>Ürün Ekle</h2>

<?php if (!empty($errors)): ?>
  <div class="flash error"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
  <label>Başlık
    <input type="text" name="title" value="<?= h($_POST['title'] ?? '') ?>">
  </label>

  <label>Açıklama
    <textarea name="description"><?= h($_POST['description'] ?? '') ?></textarea>
  </label>

  <label>Fiyat
    <input type="text" name="price" value="<?= h($_POST['price'] ?? '') ?>">
  </label>

  <label>Renk
    <select name="renkler">
      <option value="">— Seçiniz —</option>
      <?php foreach ($renkOptions as $opt): ?>
        <option value="<?= h($opt) ?>" <?= (($_POST['renkler'] ?? '') === $opt) ? 'selected' : '' ?>><?= h($opt) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  
  <label>Teknik Bilgi
    <input type="text" name="teknikbilgi" value="<?= h($_POST['teknikbilgi'] ?? '') ?>">
  </label>

  
  <label>Kategori
    <select name="category">
      <option value="">— Yok —</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= h($c) ?>" <?= (($_POST['category'] ?? '') === $c) ? 'selected' : '' ?>><?= h($c) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  <label>Marka
    <select name="marka">
      <option value="">— Yok —</option>
      <?php foreach ($markalar as $t): ?>
        <option value="<?= h($t) ?>" <?= (($_POST['marka'] ?? '') === $t) ? 'selected' : '' ?>><?= h($t) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  <label>Durum
    <select name="status">
      <option value="aktif" <?= (($_POST['status'] ?? '') === 'aktif') ? 'selected' : '' ?>>Aktif</option>
      <option value="pasif" <?= (($_POST['status'] ?? '') === 'pasif') ? 'selected' : '' ?>>Pasif</option>     
    </select>
  </label>

 <!-- <label>Satış/Servis Sorumlusu
    <select name="agent_id">
      <option value="">— Yok —</option>
      <?php foreach ($agents as $a): ?>
        <option value="<?= $a['id'] ?>" <?= (($_POST['agent_id'] ?? '') == $a['id']) ? 'selected' : '' ?>><?= h($a['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>-->
  

  <label>Resimler (jpg, png, gif; en fazla 12 resim, her resim max 5MB)
    <input type="file" name="images[]" accept="image/*" multiple>
  </label>

  <button type="submit">Ürün Ekle</button>
  <a href="index.php">İptal</a>
</form>


</div> <!-- container kapatma -->

<?php include 'footer.php'; ?>