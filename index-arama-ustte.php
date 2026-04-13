<?php
require_once __DIR__ . '/functions.php';

// simple search + advanced filters including location (Türkiye)
$search = trim($_GET['q'] ?? '');
$categoryFilter = $_GET['category'] ?? '';
$renklerFilter = trim($_GET['renkler'] ?? '');             // new renkler filter
$minPrice = $_GET['min_price'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';
$sort = $_GET['sort'] ?? 'created_desc';

$errors = []; // collect validation errors to show in the UI

// allowed categories and sort options (include renkler sorts)
$categories = ['Kapı', 'Pencere','Duşakabin','Cambalkon','Sineklik'];
$renkOptions = ['Meşe', 'Maun', 'Gümüş', 'Beyaz', 'Siyah', 'Bej', 'Yeşil', 'Mavi', 'Gri', 'Toprak Rengi', 'Ceviz', 'Kahverengi', 'Maun', 'Vizon', 'Krem',  'Kiraz', 'Ardıç', 'Kestane', 'Antrasit']; // renk select options
$allowedSorts = [
    'price_asc','price_desc',
    'renkler_asc','renkler_desc',  
    'created_desc'
];

// pagination settings
$perPage = 4;
$page = max(1, (int)($_GET['page'] ?? 1));

// Load Turkey locations JSON if available for server-side validation
$locationsFile = __DIR__ . '/turkiye_il_ilce_mahalle.json';
$turkeyLocations = [];
if (is_file($locationsFile)) {
    $raw = @file_get_contents($locationsFile);
    $turkeyLocations = $raw ? json_decode($raw, true) : [];
    if (!is_array($turkeyLocations)) $turkeyLocations = [];
}

// Normalize and validate price inputs
$minPriceVal = null;
$maxPriceVal = null;

if ($minPrice !== '') {
    $minClean = str_replace([',', '$', ' '], '', $minPrice);
    if (!is_numeric($minClean)) {
        $errors[] = 'Minimum fiyat geçerli bir rakam olmalıdır.';
    } else {
        $minPriceVal = (float)$minClean;
    }
}

if ($maxPrice !== '') {
    $maxClean = str_replace([',', '$', ' '], '', $maxPrice);
    if (!is_numeric($maxClean)) {
        $errors[] = 'Maksimum fiyat geçerli bir sayı olmalıdır.';
    } else {
        $maxPriceVal = (float)$maxClean;
    }
}

if ($minPriceVal !== null && $maxPriceVal !== null && $minPriceVal > $maxPriceVal) {
    $errors[] = 'Minimum fiyat, maksimum fiyattan büyük olamaz.';
}

// Validate renkler filter
if ($renklerFilter !== '' && !in_array($renklerFilter, $renkOptions, true)) {
    // ignore invalid renkler filter (could also add an error)
    $renklerFilter = '';
}


// build base query parts and params
$whereParts = [];
$params = [];

if ($search !== '') {
    $whereParts[] = "(p.title LIKE :q OR p.teknikbilgi LIKE :q)";
    $params[':q'] = "%$search%";
}

if ($categoryFilter !== '' && in_array($categoryFilter, $categories, true)) {
    $whereParts[] = "p.category = :category";
    $params[':category'] = $categoryFilter;
}

// renkler filter
if ($renklerFilter !== '') {
    $whereParts[] = "p.renkler = :renkler";
    $params[':renkler'] = $renklerFilter;
}

// price filters
if ($minPriceVal !== null) {
    $whereParts[] = "p.price >= :min_price";
    $params[':min_price'] = $minPriceVal;
}
if ($maxPriceVal !== null) {
    $whereParts[] = "p.price <= :max_price";
    $params[':max_price'] = $maxPriceVal;
}

$where = '';
if (!empty($whereParts)) {
    $where = 'WHERE ' . implode(' AND ', $whereParts);
}

// Determine ORDER BY (renkler uses CASE to enforce option order)
$sort = in_array($sort, $allowedSorts, true) ? $sort : 'created_desc';

$renklerOrderCase = "CASE p.renkler
    WHEN '1+0' THEN 1
    WHEN '1+1' THEN 2
    WHEN '2+1' THEN 3
    WHEN '3+1' THEN 4
    WHEN '4+2' THEN 5
    WHEN '5+2' THEN 6
    WHEN '6+2' THEN 7
    WHEN '7+2' THEN 8
    ELSE 999 END";

switch ($sort) {
    case 'price_asc':
        $orderBy = 'p.price ASC';
        break;
    case 'price_desc':
        $orderBy = 'p.price DESC';
        break;
    case 'renkler_asc':
        $orderBy = $renklerOrderCase . ' ASC';
        break;
    case 'renkler_desc':
        $orderBy = $renklerOrderCase . ' DESC';
        break;   
    default:
        $orderBy = 'p.created_at DESC';
        break;
}

// count total rows
$countSql = "SELECT COUNT(*) AS c FROM properties p $where";
$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$totalRow = $stmt->fetch();
$total = $totalRow ? (int)$totalRow['c'] : 0;

$totalPages = $total > 0 ? (int)ceil($total / $perPage) : 1;
if ($page > $totalPages) $page = $totalPages;

$offset = ($page - 1) * $perPage;

// fetch page rows with join and ordering
$sql = "SELECT p.*, a.name AS agent_name
        FROM properties p
        LEFT JOIN agents a ON p.agent_id = a.id
        $where
        ORDER BY $orderBy
        LIMIT :offset, :limit";
$stmt = $pdo->prepare($sql);

// bind params
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v, PDO::PARAM_STR);
}
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->execute();

$properties = $stmt->fetchAll();

include 'header.php';

// helper to build page URL preserving query, filters, sort and location (added $renkler)
function page_url($pageNum, $search, $category, $minPrice, $maxPrice, $sort, $renkler) {
    $qs = [];
    if ($search !== '') $qs['q'] = $search;
    if ($category !== '') $qs['category'] = $category;
    if ($minPrice !== '') $qs['min_price'] = $minPrice;
    if ($maxPrice !== '') $qs['max_price'] = $maxPrice;
    if ($sort !== '') $qs['sort'] = $sort;
    if ($renkler !== '') $qs['renkler'] = $renkler;   
    $qs['page'] = $pageNum;
    return 'index.php?' . http_build_query($qs);
}
?>


<div style="color:#AF1315;font-size:24px;margin:5px 0;"> Vitrin (Öne Çıkanlar) </div>
<?php /* include "slide/index.html"; */ ?>
<iframe src="slide.php" width="100%" scrolling="no" height="400" frameborder="0"></iframe>
<br><br>

<!-- <h2>Özellikler</h2> -->

<?php if (!empty($errors)): ?>
  <div class="flash error">
    <ul>
      <?php foreach ($errors as $e): ?>
        <li><?= h($e) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="get" class="search" id="searchForm" action="arama-sonuc.php">

<label style="display:inline-block; margin-left:8px;">
  <input type="text" name="q" placeholder="Başlık veya teknik bilgi ara" value="<?= h($search) ?>">
</label>
	<label style="display:inline-block; margin-left:8px;">
Kategori
  <select name="category"> 
    <option value="">Hepsi</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= h($c) ?>" <?= ($c === $categoryFilter) ? 'selected' : '' ?>><?= h($c) ?></option>
    <?php endforeach; ?>
  </select>
</label>

  <!-- renkler filter -->
  <label style="display:inline-block; margin-left:8px;">
    Renk
    <select name="renkler">
      <option value="">Hepsi</option>
      <?php foreach ($renkOptions as $opt): ?>
        <option value="<?= h($opt) ?>" <?= ($opt === $renklerFilter) ? 'selected' : '' ?>><?= h($opt) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

 
 

  
   <label style="display:inline-block; margin-left:8px;">
    En düşük fiyat
    <input type="text" name="min_price" placeholder="0" value="<?= h($minPrice) ?>" style="width:110px;">
  </label>

  <label style="display:inline-block; margin-left:8px;">
    En yüksek fiyat
    <input type="text" name="max_price" placeholder="Hepsi" value="<?= h($maxPrice) ?>" style="width:110px;">
  </label>

  <button type="submit" style="margin-left:8px;">Arama</button>
  <?php if ($search || $categoryFilter || $renklerFilter || $minPrice !== '' || $maxPrice !== ''): ?>
    <a href="index.php" style="margin-left:8px;">Temizle</a>
  <?php endif; ?>
</form>


<br><br>

<?php
// compute toggle sorts and indicators for price and renkler
$priceToggle = ($sort === 'price_asc') ? 'price_desc' : 'price_asc';
$renklerToggle = ($sort === 'renkler_asc') ? 'renkler_desc' : 'renkler_asc';


$priceIndicator = $sort === 'price_asc' ? ' ↑' : ($sort === 'price_desc' ? ' ↓' : '');
$renklerIndicator = $sort === 'renkler_asc' ? ' ↑' : ($sort === 'renkler_desc' ? ' ↓' : '');

?>

<?php if (empty($properties)): ?>
  <p>Hiçbir emlak bulunamadı.</p>
<?php else: ?>

<!--
  <table class="list">
    <thead>
      <tr>
	  <th>Id</th>
        <th>Başlık</th>
        <th>Kategori</th>
        <th>Marka</th>
        <th>
          <a href="<?= h(page_url(1, $search, $categoryFilter, $minPrice, $maxPrice, $renklerToggle, $renklerFilter)) ?>">Renk<?= $renklerIndicator ?></a>
        </th>
        <th>
          <a href="<?= h(page_url(1, $search, $categoryFilter, $minPrice, $maxPrice, $priceToggle, $renklerFilter)) ?>">Fiyat<?= $priceIndicator ?></a>
        </th>        
        <th>Satıl/Servis Sorumlusu</th>
		<th>Şehir</th>
		<th>İlçe</th>
		<th>Mahalle</th>
		<th>Durum</th>
		<th>Oluşturuldu</th>
		<th>Değiştirildi</th>		
		
        <th>Eylemler</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($properties as $p): ?>
        <tr>
		 <td><a href="view_property.php?id=<?= $p['id'] ?>"><?= h($p['id']) ?></a></td>
          <td><a href="view_property.php?id=<?= $p['id'] ?>"><?= h($p['title']) ?></a></td>
          <td><?= h($p['category'] ?? '—') ?></td>
          <td><?= h($p['type']) ?></td>
          <td><?= h($p['renkler'] ?? '—') ?></td>
          <td>$<?= number_format($p['price'], 0) ?></td>         
          <td><?= h($p['agent_name'] ?: '—') ?></td>		 
		  <td><?= h($p['status'] ?: '—') ?></td>
		  <td><?= h($p['created_at'] ?: '—') ?></td>
		  <td><?= h($p['updated_at'] ?: '—') ?></td>
          <td>
            <a href="urun-duzenle.php?id=<?= $p['id'] ?>">Düzenle</a> |
            <a href="urun-sil.php?id=<?= $p['id'] ?>" onclick="return confirm('Delete property?')">Sil</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  -->
  
  
  
  
  <div style="color:#AF1315;font-size:20px;margin:5px 0;text-align:center;margin-bottom:30px;">  Aktif Ürünler </div>
  
  
     
  <div class="row">

 <?php foreach ($properties as $p): ?>
<div class="col-md-3">




<!-- İPTAL Tüm resimler gerekirse kullan başla
  <?php 
  $id = h($p['id']);
  $images = get_property_images($pdo, $id);
  
  if (!empty($images)): ?>
  <div class="gallery">
    <?php foreach ($images as $img):
        $thumbFile = 'uploads/thumb_' . $img['filename'];
        $fullFile = 'uploads/' . $img['filename'];
        $thumbExists = is_file(__DIR__ . '/' . $thumbFile);
        $thumbSrc = $thumbExists ? $thumbFile : $fullFile;
    ?>
      <a href="<?= h($fullFile) ?>" target="_blank">
        <img src="<?= h($thumbSrc) ?>" alt="<?= h($img['original_name']) ?>" class="thumb2">
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?> İPTAL Tüm resimler gerekirse kullan son -->





<?php
/* $dbh2 = new PDO("mysql:host=$hostname;dbname=$db; charset=utf8", $username, $password); */
$dbh2sorgu=$pdo->query("SELECT * FROM property_images where property_id=$id order by id desc limit 1");

if (is_array($dbh2sorgu) || is_object($dbh2sorgu))
{
    
foreach($dbh2sorgu as $row3) {
    ?>
	
	<a href="view_property2.php?id=<?= $p['id'] ?>"><img src=uploads/<?php echo $row3['filename']; ?> width="90%" style="object-fit:cover;height:250px;"></a>
	
<?php } } ?>



</div>
 <div class="col-md-3"> 
<table>



<tr height="50">
<td class="icerik" style="font-size:18px;color:#FB8C00;">
<!--<b> Başlık:</b> --> <a href="view_property2.php?id=<?= $p['id'] ?>"> <span style="color:#FB8C00;font-size:14px;"><?= h($p['title']) ?></span></a>
</td>
 
</tr>

<!--
<tr>
<td class="icerik">
<b> Kayıt No:</b> <a href="view_property.php?id=<?= $p['id'] ?>"><?= h($p['id']) ?></a>
</td>

</tr>-->


<tr>


<td class="icerik">
<b> Kategori: </b> <?= h($p['category'] ?? '—') ?>
 </td>
 
</tr><tr>

<td class="icerik">
<b> Marka: </b> <?= h($p['type']) ?>
  </td>
 
</tr><tr>

<td class="icerik">
<a href="<?= h(page_url(1, $search, $categoryFilter, $minPrice, $maxPrice, $renklerToggle, $renklerFilter)) ?>"> <img src="assets/img/az-za.png" height="15"> &nbsp  <span style="color:#1E88E5;"><b> Renk</b></span> <?= $renklerIndicator ?></a>

 <?= h($p['renkler'] ?? '—') ?>
 </td>
 
</tr><tr>

<td class="icerik">
<a href="<?= h(page_url(1, $search, $categoryFilter, $minPrice, $maxPrice, $priceToggle, $renklerFilter)) ?>"> <img src="assets/img/az-za.png" height="15"> &nbsp <span style="color:#1E88E5;"><b> Fiyat </b></span> <?= $priceIndicator ?></a>

 <?= number_format($p['price'], 0) ?> TL
  </td>
 
</tr>
<!--<tr>

<td class="icerik">
<?/* = h($p['agent_name'] ?: '—') */ ?>
</td>

</tr>--><tr>

<td class="icerik">
<b> Durum: </b> <?= h($p['status'] ?: '—') ?>
 </td>
 
</tr><tr>

<td class="icerik">
<b> Oluşturulma: </b> <span style="font-size:12px;font-family:calibri;">
<?php 
$oDate = new DateTime(h($p['created_at'] ?: '—'));
/* $sDate = $oDate->format("Y-m-d H:i:s"); */ 
$o2Date = $oDate->format("Y-m-d");
?>
<?/*= h($p['created_at'] ?: '—') */ ?>
<?php echo $o2Date; ?>
</span>

 </td>
 
</tr><tr>

<td class="icerik">
<b> Güncelleme: </b> <span style="font-size:12px;font-family:calibri;">
<?php 
$dDate = new DateTime(h($p['updated_at'] ?: '—'));
$d2Date = $oDate->format("Y-m-d");
?>
<?php echo $d2Date; ?>

<?/* = h($p['updated_at'] ?: '—') */ ?></span>	
  </td>
 
</tr><tr>


<td class="icerik">
<b> Vitrin (Öne Çıkanlar): </b> <?= h($p['slide'] ?? '—') ?>
 </td>
 
</tr><tr>

<td class="icerik">
<a href="urun-duzenle.php?id=<?= $p['id'] ?>"><span style="color:green;font-size:18px;font-weight:800;"> Düzenle </span></a>  |
<a href="urun-sil.php?id=<?= $p['id'] ?>" onclick="return confirm('Delete property?')"><span style="color:red;font-size:18px;font-weight:800;"> Sil </span></a>
<br><br>
</td></tr></table>
  
 

 </div>
     <?php endforeach; ?>
  </div>  


<div style="clear:both;"><br><br></div>




  <!-- Pagination -->
  <?php if ($totalPages > 1): ?>
    <nav class="pagination" aria-label="Property list pages">
      <?php if ($page > 1): ?>
        <a class="page-prev" href="<?= h(page_url($page - 1, $search, $categoryFilter, $minPrice, $maxPrice, $sort, $renklerFilter)) ?>">&laquo; Önceki</a>
      <?php else: ?>
        <span class="page-disabled">&laquo; Önceki</span>
      <?php endif; ?>

      <?php
        $start = max(1, $page - 2);
        $end = min($totalPages, $page + 2);

        if ($start > 1) {
            echo '<a class="page-num" href="' . h(page_url(1, $search, $categoryFilter, $minPrice, $maxPrice, $sort, $renklerFilter)) . '">1</a>';
            if ($start > 2) echo '<span class="page-ellipsis">…</span>';
        }

        for ($i = $start; $i <= $end; $i++):
          if ($i === $page):
      ?>
            <span class="page-current"><?= $i ?></span>
          <?php else: ?>
            <a class="page-num" href="<?= h(page_url($i, $search, $categoryFilter, $minPrice, $maxPrice, $sort, $renklerFilter)) ?>"><?= $i ?></a>
          <?php endif; ?>
        <?php endfor;

        if ($end < $totalPages) {
            if ($end < $totalPages - 1) echo '<span class="page-ellipsis">…</span>';
            echo '<a class="page-num" href="' . h(page_url($totalPages, $search, $categoryFilter, $minPrice, $maxPrice, $sort, $renklerFilter)) . '">' . $totalPages . '</a>';
        }
      ?>

      <?php if ($page < $totalPages): ?>
        <a class="page-next" href="<?= h(page_url($page + 1, $search, $categoryFilter, $minPrice, $maxPrice, $sort, $renklerFilter)) ?>">Sonraki &raquo;</a>
      <?php else: ?>
        <span class="page-disabled">Sonraki &raquo;</span>
      <?php endif; ?>
    </nav>

<br><br>
    <!-- <p class="page-summary">Gösterilen sayfa:<b> <?= $page ?> </b>&nbsp&nbsp Toplam sayfa: <?= $totalPages ?> — --> Toplam kayıt: <?= $total ?>  <!-- <?= $total !== 1 ? 's' : '' ?></p>--> 
  <?php endif; ?>

<?php endif; ?>






  </main>
  
  
<div style="padding:60px 0;"><?php include __DIR__ . '/recently-added.php'; ?></div>


<?php include 'footer.php'; ?>