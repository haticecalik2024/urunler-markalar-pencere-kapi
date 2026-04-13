<?php
require_once __DIR__ . '/functions.php';
require_login();

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: index.php'); exit; }
$prop = find_property($pdo, $id);
if (!$prop) { flash_set('error','Ürün bulunamadı.'); header('Location: index.php'); exit; }

$agents = $pdo->query("SELECT id, name FROM agents ORDER BY name")->fetchAll();
$existingImages = get_property_images($pdo, $id);
$categories = ['Kapı', 'Pencere','Duşakabin','Cambalkon','Sineklik'];
$markalar = ['Pensa','Nanopen','Süratpen','Sagepen','Hakpen','Yenipen','Saypen','Konopen'];
$renkOptions = ['Meşe', 'Maun', 'Gümüş', 'Beyaz', 'Siyah', 'Bej', 'Yeşil', 'Mavi', 'Gri', 'Toprak Rengi', 'Ceviz', 'Kahverengi', 'Maun', 'Vizon', 'Krem',  'Kiraz', 'Ardıç', 'Kestane', 'Antrasit'];
$slides = ['Evet', 'Hayır'];
$firsatlar = ['Evet', 'Hayır'];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deleteIds = $_POST['delete_image_ids'] ?? [];
    if (!empty($deleteIds) && is_array($deleteIds)) {
        foreach ($deleteIds as $imgId) delete_property_image($pdo, (int)$imgId);
    }

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? 0;
    $renkler = $_POST['renkler'] ?? null;
    if ($renkler === '') $renkler = null;
    if ($renkler !== null && !in_array($renkler, $renkOptions, true)) {
        $errors[] = 'Geçersiz oda seçimi.';
    }
    

    $teknikbilgi = trim($_POST['teknikbilgi'] ?? '');
    $marka = $_POST['marka'] ?? 'Yenipen';
    $status = $_POST['status'] ?? 'aktif';
    $agent_id = $_POST['agent_id'] ?: null;
    $category = $_POST['category'] ?? null;
    $slide = $_POST['slide'] ?? 'Hayır';
	$firsat = $_POST['firsat'] ?? 'Hayır';


    if ($title === '') $errors[] = 'Başlık gerekli.';
    if (!is_numeric(str_replace([',','$',' '], '', $price))) $errors[] = 'Price must be a number.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE properties SET
            title = :title,
            description = :description,
            price = :price,
            teknikbilgi = :teknikbilgi,          
            category = :category,
            marka = :marka,
            status = :status,
            agent_id = :agent_id,
            renkler = :renkler,          
			slide = :slide,
			firsat=:firsat
			
            WHERE id = :id");
        $stmt->execute([
            ':title'=>$title, ':description'=>$description, ':price'=>$price,
            ':teknikbilgi'=>$teknikbilgi, ':category'=>$category, ':marka'=>$marka,
            ':status'=>$status, ':agent_id'=>$agent_id, ':renkler'=>$renkler, ':slide'=>$slide,':firsat'=>$firsat,':id'=>$id
        ]);

        if (!empty($_FILES['images'])) handle_property_images_upload($pdo, $id, $_FILES['images'], 12); /* kaç adet resim yüklenecek */

        flash_set('success','Ürün güncellendi.');
        header('Location: view_property2.php?id=' . $id);
        exit;
    }
} else {
    // populate form values from DB
    $_POST = $prop;
    $existingImages = get_property_images($pdo, $id);
}

include 'header.php';
?>


<div class="container">

<h2>Ürün Düzenle</h2>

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
      <?php
        $selVal = $_POST['renkler'] ?? $prop['renkler'] ?? '';
        foreach ($renkOptions as $opt):
      ?>
        <option value="<?= h($opt) ?>" <?= ($selVal === $opt) ? 'selected' : '' ?>><?= h($opt) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  
  <label>Teknik Bilgi
    <input type="text" name="teknikbilgi" value="<?= h($_POST['teknikbilgi'] ?? $prop['teknikbilgi'] ?? '') ?>">
  </label>



  <label>Marka
    <select name="marka">
      <option value="">— Yok —</option>
      <?php foreach ($markalar as $t): ?>
        <option value="<?= h($t) ?>" <?= (($_POST['marka'] ?? '') === $t) ? 'selected' : '' ?>><?= h($t) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  
  
    <label>Kategori
    <select name="category">
      <option value="">— Yok —</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= h($c) ?>" <?= (($_POST['category'] ?? '') === $c) ? 'selected' : '' ?>><?= h($c) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  
  
 <!--   <label>Satış/Servis Sorumlusu
    <select name="agent_id">
      <option value="">— Yok —</option>
      <?php foreach ($agents as $a): ?>
        <option value="<?= $a['id'] ?>" <?= (($_POST['agent_id'] ?? '') == $a['id']) ? 'selected' : '' ?>><?= h($a['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>-->
  
  <label>Vitrin (Öne Çıkanlar):
    <select name="slide">
      <option value="">— Yok —</option>
      <?php foreach ($slides as $sl): ?>
        <option value="<?= h($sl) ?>" <?= (($_POST['slide'] ?? '') === $sl) ? 'selected' : '' ?>><?= h($sl) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  
  <label>Fırsat:
    <select name="firsat">
      <option value="">— Yok —</option>
      <?php foreach ($firsatlar as $firsat): ?>
        <option value="<?= h($firsat) ?>" <?= (($_POST['firsat'] ?? '') === $firsat) ? 'selected' : '' ?>><?= h($firsat) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  
  
  <?php if (!empty($existingImages)): ?>
    <fieldset>
      <legend>Mevcut Resimler (silmek için işaretle)</legend>
      <div class="image-list">
        <?php foreach ($existingImages as $img):
            $thumbFile = 'uploads/thumb_' . $img['filename'];
            $fullFile = 'uploads/' . $img['filename'];
            $thumbExists = is_file(__DIR__ . '/' . $thumbFile);
            $thumbSrc = $thumbExists ? $thumbFile : $fullFile;
        ?>
          <label class="image-item">
          <input type="checkbox" name="delete_image_ids[]" value="<?= $img['id'] ?>">
            <img src="<?= h($thumbSrc) ?>" alt="<?= h($img['original_name']) ?>" class="thumb">
            <div class="img-name"><?= h($img['original_name']) ?></div>
          </label>
        <?php endforeach; ?>
      </div>
    </fieldset>
  <?php endif; ?>

  <label>Resimler Ekle (jpg, png, gif; en fazla 12 resim, her resim max 5MB)
    <input type="file" name="images[]" accept="image/*" multiple>
  </label>

  <button type="submit">Kaydet</button>
  <a href="view_property2.php?id=<?= $id ?>">İptal</a>
</form>


</div> <!-- container kapatma -->

<?php include 'footer.php'; ?>