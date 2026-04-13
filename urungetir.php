<?php
require_once __DIR__ . '/functions.php';


// simple search + advanced filters including location (Türkiye)
$search = trim($_GET['q'] ?? '');
$categoryFilter = $_GET['category'] ?? '';
$markaFilter = $_GET['marka'] ?? '';
$renklerFilter = trim($_GET['renkler'] ?? '');             // new renkler filter
$priceFilter = trim($_GET['price'] ?? '');             // new price filter
$minPrice = $_GET['min_price'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';
$sort = $_GET['sort'] ?? 'created_desc';


$errors = []; // collect validation errors to show in the UI

// allowed categories and sort options (include renkler sorts)
$categories = ['Kapı', 'Pencere','Duşakabin','Cambalkon','Sineklik'];
$markas = ['Pensa','Nanopen','Süratpen','Sagepen','Hakpen','Yenipen','Saypen','Konopen'];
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

if ($markaFilter !== '' && in_array($markaFilter, $markas, true)) {
    $whereParts[] = "p.marka = :marka";
    $params[':marka'] = $markaFilter;
}


if (isset($_GET['markagetir'])){
$markagetir=$_GET['markagetir'];
/* Sadece örnek Nanopen Marka'ları listele */
    $whereParts[] = "p.marka = :marka";
    $params[':marka'] = $markagetir;
}


if (isset($_GET['kategorigetir'])){
$kategorigetir=$_GET['kategorigetir'];
/* Sadece örnek Kapı Kategorisindekileri listele */
    $whereParts[] = "p.category = :category";
    $params[':category'] = $kategorigetir;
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
    WHEN 'Antrasit' THEN 1
    WHEN 'Ardıç' THEN 2		
    WHEN 'Bej' THEN 3
    WHEN 'Beyaz' THEN 4	
    WHEN 'Ceviz' THEN 5	
    WHEN 'Duman Rengi' THEN 6	
	WHEN 'Gri' THEN 7	
    WHEN 'Gümüş' THEN 8	
    WHEN 'Kahverengi' THEN 9
	WHEN 'Kestane' THEN 10	
    WHEN 'Kiraz' THEN 11
    WHEN 'Krem' THEN 12	
    WHEN 'Maun' THEN 13
    WHEN 'Mavi' THEN 14	
	WHEN 'Meşe' THEN 15
    WHEN 'Siyah' THEN 16	
    WHEN 'Toprak Rengi' THEN 17
    WHEN 'Vizon' THEN 18
    WHEN 'Yeşil' THEN 19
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
function page_url($pageNum, $search, $category, $marka, $minPrice, $maxPrice, $sort, $renkler) {
	
if (isset($_GET['markagetir'])) {$markagetirveri=$_GET['markagetir'];} else {$markagetirveri='';}	
if (isset($_GET['kategorigetir'])) {$kategorigetir=$_GET['kategorigetir'];} else {$kategorigetir='';}
	

    $qs = [];
    if ($search !== '') $qs['q'] = $search;
    if ($category !== '') $qs['category'] = $category;
	if ($marka !== '') $qs['marka'] = $marka;
    if ($minPrice !== '') $qs['min_price'] = $minPrice;
    if ($maxPrice !== '') $qs['max_price'] = $maxPrice;
    if ($sort !== '') $qs['sort'] = $sort;
    if ($renkler !== '') $qs['renkler'] = $renkler;   
    $qs['page'] = $pageNum;
    return 'urungetir.php?markagetir='.$markagetirveri.'&kategorigetir='.$kategorigetir.'&'. http_build_query($qs);
}
?>

<!-- <h2>Özellikler</h2> -->






<br><br><br>


<!-- arama kutuları başla-->

<?php if (!empty($errors)): ?>
  <div class="flash error">
    <ul>
      <?php foreach ($errors as $e): ?>
        <li><?= h($e) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>



<form method="get" class="search" id="searchForm">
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


	<label style="display:inline-block; margin-left:8px;">
Marka
  <select name="marka"> 
    <option value="">Hepsi</option>
    <?php foreach ($markas as $c): ?>
      <option value="<?= h($c) ?>" <?= ($c === $markaFilter) ? 'selected' : '' ?>><?= h($c) ?></option>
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
  <?php if ($search || $categoryFilter || $markaFilter ||$renklerFilter || $minPrice !== '' || $maxPrice !== ''): ?>
    <a href="arama-sonuc.php" style="margin-left:8px;">Temizle</a>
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
  <p>Hiçbir ürün bulunamadı.</p>
<?php else: ?>
<!-- arama kutuları son-->







  <table class="list">
    <thead>
      <tr>
	  <!-- <th class="baslik13">Id</th>-->
	  <th class="baslik13">Resim</th>
        <th class="baslik13">Başlık</th>
        <th class="baslik13">Kategori</th>
        <th class="baslik13">Marka</th>
        <th class="baslik13">
          <a href="<?= h(page_url(1, $search, $categoryFilter, $markaFilter, $minPrice, $maxPrice, $renklerToggle, $priceFilter, $renklerFilter)) ?>"> <img src="assets/img/az-za.png" height="15"> &nbsp Renk<?= $renklerIndicator ?></a>
        </th>
        <th class="baslik13">
          <a href="<?= h(page_url(1, $search, $categoryFilter, $markaFilter, $minPrice, $maxPrice, $priceToggle, $priceFilter, $renklerFilter)) ?>"><img src="assets/img/az-za.png" height="15"> &nbsp Fiyat (Metretül)<?= $priceIndicator ?></a>
        </th>       
        <!-- <th class="baslik13">Satış/Servis Sorumlusu</th>-->		
		<?php if ($user): ?> <th class="baslik13">Durum</th>
		<th class="baslik13">Oluşturuldu</th>
		<th class="baslik13">Değiştirildi</th>			 
		<th class="baslik13">Vitrin</th><?php endif; ?>	
		<th class="baslik13">Fırsat</th>		
		
        <?php if ($user): ?> <th class="baslik13">Eylemler</th> <?php endif; ?>	
      </tr>
    </thead>
    <tbody>
      <?php foreach ($properties as $p): ?>
        <tr>
		<!-- <td class="icerik13"><a href="view_property.php?id=<?= $p['id'] ?>"><?= h($p['id']) ?></a></td>-->
		 <td>

<?php

  $id = h($p['id']);
  $images = get_property_images($pdo, $id);
  
/* $dbh2 = new PDO("mysql:host=$hostname;dbname=$db; charset=utf8", $username, $password); */
$dbh2sorgu=$pdo->query("SELECT * FROM property_images where property_id=$id order by id desc limit 1");

if (is_array($dbh2sorgu) || is_object($dbh2sorgu))
{
    
foreach($dbh2sorgu as $row3) {
    ?>
	
	<a href="view_property2.php?id=<?= $p['id'] ?>"><img src=uploads/<?php echo $row3['filename']; ?> width="98%" style="object-fit:cover;height:70px;"></a>
	
<?php } } ?>

</td>
          <td class="icerik13"><a href="view_property2.php?id=<?= $p['id'] ?>"><?= h($p['title']) ?></a></td>
          <td class="icerik13"><?= h($p['category'] ?? '—') ?></td>
          <td class="icerik13">
		  <?php
if(($p['marka'])=="Pensa") { echo "<img src='assets/img/pensa.png' height=30>"; }
elseif
(($p['marka'])=="Nanopen") { echo "<img src='assets/img/nanopen.png' height=30>"; }
elseif
(($p['marka'])=="Süratpen") { echo "<img src='assets/img/suratpen.png' height=30>"; }
elseif
(($p['marka'])=="Sagepen") { echo "<img src='assets/img/sagepen.png' height=30>"; }
elseif
(($p['marka'])=="Hakpen") { echo "<img src='assets/img/hakpen.png' height=30>"; }
elseif
(($p['marka'])=="Yenipen") { echo "<img src='assets/img/yenipen.png' height=30>"; }
elseif
(($p['marka'])=="Saypen") { echo "<img src='assets/img/saypen.png' height=30>"; }
elseif
(($p['marka'])=="Konopen") { echo "<img src='assets/img/konopen.png' height=30>"; }
else
{}
?>
<?= h($p['marka']) ?></td>
          <td class="icerik13"><?= h($p['renkler'] ?? '—') ?></td>
          <td class="icerik13"><?= number_format($p['price'],0,',','.'); ?> TL</td>         
          <!-- <td class="icerik13"><?= h($p['agent_name'] ?: '—') ?></td>	-->	 
		 <?php if ($user): ?>  <td class="icerik13"><?= h($p['status'] ?: '—') ?></td><?php endif; ?>	
	
	
<?php if ($user): ?>
		<td class="icerik13">
		  <?php 
$oDate = new DateTime(h($p['created_at'] ?: '—'));
/* $sDate = $oDate->format("Y-m-d H:i:s"); */ 
$o2Date = $oDate->format("Y-m-d");
?>
<?/*= h($p['created_at'] ?: '—') */ ?>
<?php echo $o2Date; ?></td>
		  <td class="icerik13">
		  <?php 
$dDate = new DateTime(h($p['updated_at'] ?: '—'));
$d2Date = $oDate->format("Y-m-d");
?>
<?php echo $d2Date; ?>

<?/* = h($p['updated_at'] ?: '—') */ ?></td>

 <?php endif; ?>
 
 
 
 <?php if ($user): ?><td class="icerik13"><?= h($p['slide'] ?: '—') ?></td><?php endif; ?>
 <td class="icerik13"><!--<?= h($p['firsat'] ?: '—') ?>--> <?php if($p['firsat']=="Evet") { ?> <img src="assets/img/okyesil.png" height="15"><?php } ?></td>
 
<?php if ($user): ?>
          <td class="icerik13">		   
            <a href="urun-duzenle.php?id=<?= $p['id'] ?>"><span style="color:green;">Düzenle</span></a> |
            <a href="urun-sil.php?id=<?= $p['id'] ?>" onclick="return confirm('Delete property?')"><span style="color:red;">Sil</span></a>
          </td>
<?php endif; ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  
  
  
  

<div style="clear:both;"><br><br></div>




  <!-- Pagination -->
  <?php if ($totalPages > 1): ?>
    <nav class="pagination" aria-label="Property list pages">
      <?php if ($page > 1): ?>
        <a class="page-prev" href="<?= h(page_url($page - 1, $search, $categoryFilter, $markaFilter, $minPrice, $maxPrice, $sort, $renklerFilter)) ?>">&laquo; Önceki</a>
      <?php else: ?>
        <span class="page-disabled">&laquo; Önceki</span>
      <?php endif; ?>

      <?php
        $start = max(1, $page - 2);
        $end = min($totalPages, $page + 2);

        if ($start > 1) {
            echo '<a class="page-num" href="' . h(page_url(1, $search, $categoryFilter, $markaFilter, $minPrice, $maxPrice, $sort, $renklerFilter)) . '">1</a>';
            if ($start > 2) echo '<span class="page-ellipsis">…</span>';
        }

        for ($i = $start; $i <= $end; $i++):
          if ($i === $page):
      ?>
            <span class="page-current"><?= $i ?></span>
          <?php else: ?>
            <a class="page-num" href="<?= h(page_url($i, $search, $categoryFilter, $markaFilter, $minPrice, $maxPrice, $sort, $renklerFilter)) ?>"><?= $i ?></a>
          <?php endif; ?>
        <?php endfor;

        if ($end < $totalPages) {
            if ($end < $totalPages - 1) echo '<span class="page-ellipsis">…</span>';
            echo '<a class="page-num" href="' . h(page_url($totalPages, $search, $categoryFilter, $markaFilter, $minPrice, $maxPrice, $sort, $renklerFilter)) . '">' . $totalPages . '</a>';
        }
      ?>

      <?php if ($page < $totalPages): ?>
        <a class="page-next" href="<?= h(page_url($page + 1, $search, $categoryFilter, $markaFilter, $minPrice, $maxPrice, $sort, $renklerFilter)) ?>">Sonraki &raquo;</a>
      <?php else: ?>
        <span class="page-disabled">Sonraki &raquo;</span>
      <?php endif; ?>
    </nav>


<br><br>
    <!-- <p class="page-summary">Gösterilen sayfa:<b> <?= $page ?> </b>&nbsp&nbsp Toplam sayfa: <?= $totalPages ?> — --> Toplam kayıt: <?= $total ?>  <!-- <?= $total !== 1 ? 's' : '' ?></p>--> 
  <?php endif; ?>

<?php endif; ?>


<?php include 'footer.php'; ?>