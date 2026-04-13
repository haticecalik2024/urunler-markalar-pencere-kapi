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
$markalar = ['Pensa','Nanopen','Süratpen','Sagepen','Hakpen','Yenipen','Saypen','Konopen'];
$renkOptions = ['Meşe', 'Maun', 'Gümüş', 'Beyaz', 'Siyah', 'Bej', 'Yeşil', 'Mavi', 'Gri', 'Toprak Rengi', 'Ceviz', 'Kahverengi', 'Maun', 'Vizon', 'Krem',  'Kiraz', 'Ardıç', 'Kestane', 'Antrasit']; // renk select options
$markaOptions = ['Pensa','Nanopen','Süratpen','Sagepen','Hakpen','Yenipen','Saypen','Konopen']; // marka select options
$categoryOptions = ['Kapı', 'Pencere','Duşakabin','Cambalkon','Sineklik']; // kategori select options
$allowedSorts = [
    'price_asc','price_desc',
    'renkler_asc','renkler_desc', 
	'marka_asc','marka_desc', 
	'category_asc','category_desc', 
    'created_desc'
];

// pagination settings
$perPage = 4;
$page = max(1, (int)($_GET['page'] ?? 1));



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


// Validate marka filter
if ($markaFilter !== '' && !in_array($markaFilter, $markaOptions, true)) {
    // ignore invalid renkler filter (could also add an error)
    $markaFilter = '';
}



// Validate category filter
if ($categoryFilter !== '' && !in_array($categoryFilter, $categoryOptions, true)) {
    // ignore invalid renkler filter (could also add an error)
    $categoryFilter = '';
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


if ($markaFilter !== '' && in_array($markaFilter, $markalar, true)) {
    $whereParts[] = "p.marka = :marka";
    $params[':marka'] = $markaFilter;
}

if ($categoryFilter !== '' && in_array($categoryFilter, $category, true)) {
    $whereParts[] = "p.category = :category";
    $params[':category'] = $categoryFilter;
}


// renkler filter
if ($renklerFilter !== '') {
    $whereParts[] = "p.renkler = :renkler";
    $params[':renkler'] = $renklerFilter;
}


// marka filter
if ($markaFilter !== '') {
    $whereParts[] = "p.marka = :marka";
    $params[':marka'] = $markaFilter;
}


// marka filter
if ($categoryFilter !== '') {
    $whereParts[] = "p.category = :category";
    $params[':category'] = $categoryFilter;
}



// ADMİN GİRİŞİ YAPILMADIYSA sadece DURUMU AKTİF olanları listele
if (get_user()==''){
$whereParts[] = "p.status = :status";  
$params[':status'] = 'aktif';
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
	
	
$markaOrderCase = "CASE p.marka
    WHEN 'Pensa' THEN 1
    WHEN 'Nanopen' THEN 2		
    WHEN 'Süratpen' THEN 3
    WHEN 'Sagepen' THEN 4	
    WHEN 'Hakpen' THEN 5	
    WHEN 'Yenipen' THEN 6	
	WHEN 'Saypen' THEN 7	
    WHEN 'Konopen' THEN 8    
    ELSE 999 END";
	

$categoryOrderCase = "CASE p.category
    WHEN 'Kapı' THEN 1
    WHEN 'Pencere' THEN 2		
    WHEN 'Duşakabin' THEN 3
    WHEN 'Cambalkon' THEN 4	
    WHEN 'Sineklik' THEN 5	     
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
    case 'marka_asc':
        $orderBy = $markaOrderCase . ' ASC';
        break;
    case 'marka_desc':
        $orderBy = $markaOrderCase . ' DESC';
		break; 
    case 'category_asc':
        $orderBy = $categoryOrderCase . ' ASC';
        break;
    case 'category_desc':
        $orderBy = $categoryOrderCase . ' DESC';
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
    $qs = [];
    if ($search !== '') $qs['q'] = $search;
    if ($category !== '') $qs['category'] = $category;
	if ($marka !== '') $qs['marka'] = $marka;
    if ($minPrice !== '') $qs['min_price'] = $minPrice;
    if ($maxPrice !== '') $qs['max_price'] = $maxPrice;
    if ($sort !== '') $qs['sort'] = $sort;
    if ($renkler !== '') $qs['renkler'] = $renkler; 
	if ($category !== '') $qs['category'] = $category; 
    $qs['page'] = $pageNum;
    return 'index.php?' . http_build_query($qs);
}
?>


<!-- <div style="color:#AF1315;font-size:24px;margin:105px 0px 0 0;"> Vitrin (Öne Çıkanlar) </div> -->
<?php /* include "slide/index.html"; */ ?>


<iframe src="slide.php" width="100%" scrolling="no" height="600" frameborder="0"></iframe>



<div class="container" style="margin-top:-100px;">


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




<br><br>

<?php
// compute toggle sorts and indicators for price and renkler
$priceToggle = ($sort === 'price_asc') ? 'price_desc' : 'price_asc';
$renklerToggle = ($sort === 'renkler_asc') ? 'renkler_desc' : 'renkler_asc';
$markaToggle = ($sort === 'marka_asc') ? 'marka_desc' : 'marka_asc';
$categoryToggle = ($sort === 'category_asc') ? 'category_desc' : 'category_asc';


$priceIndicator = $sort === 'price_asc' ? ' ↑' : ($sort === 'price_desc' ? ' ↓' : '');
$renklerIndicator = $sort === 'renkler_asc' ? ' ↑' : ($sort === 'renkler_desc' ? ' ↓' : '');
$markaIndicator = $sort === 'marka_asc' ? ' ↑' : ($sort === 'marka_desc' ? ' ↓' : '');
$categoryIndicator = $sort === 'category_asc' ? ' ↑' : ($sort === 'category_desc' ? ' ↓' : '');

?>

<?php if (empty($properties)): ?>
  <p>Hiçbir içerik bulunamadı.</p>
<?php else: ?>

  
  
  
  

  
  <div class="row">
  <div class="col-md-2">
<?php include "arama-kutulari.php"; ?>  
</div>
  <div class="col-md-10">
  
<div style="color:#fff;background-color:#2C3E50;font-size:24px;margin:5px 0;text-align:center;padding:5px;margin-bottom:50px;"> Ürün / Marka Grupları </div>



<div class="row">


<div class="col-md-2" style="border:0px solid red;padding-left:8px;">
<div class="image-container">
<img src="assets/img/pexels-abdellah-benziane-2153835967-35705942.jpg" style="width:100%;">
</div>
</div>


<div class="col-md-2" style="padding-left:10px;">
<div style="color:orange;text-align:center;width:100%;margin-top:-40px;margin-bottom:40px;"> ÜRÜN GRUPLARI <br></div>
	 <?php
	 
$stmt = $pdo->prepare("
    SELECT COLUMN_TYPE 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = :db 
      AND TABLE_NAME = :table 
      AND COLUMN_NAME = :column
");

$stmt->execute([
    'db' => 'database',
    'table' => 'properties',
    'column' => 'category'
]);

$row = $stmt->fetch(PDO::FETCH_ASSOC);

preg_match("/^enum\((.*)\)$/", $row['COLUMN_TYPE'], $matches);
$enumValues = str_getcsv($matches[1], ',', "'");

/* print_r($enumValues);*/

/*
echo $enumValues[0];
echo $enumValues[1];
echo $enumValues[2];
echo $enumValues[3];
echo $enumValues[4];
*/
?>



<!-- Kapı Başla -->
<a href="urungetir.php?kategorigetir=<?php echo $enumValues[0]; ?>">
<div class="card">
  <div class="card-inner">
    
	<div class="card-front">
	<?php echo $enumValues[0]; ?>
	</div>
	
    <div class="card-back">
	<?php echo $enumValues[0]; ?>
	</div>
	
  </div>
</div>
</a>
<!-- Kapı Son -->



<!-- Pencere Başla -->
<a href="urungetir.php?kategorigetir=<?php echo $enumValues[1]; ?>">
<div class="card">
  <div class="card-inner">
    
	<div class="card-front">
	<?php echo $enumValues[1]; ?>
	</div>
	
    <div class="card-back">
	<?php echo $enumValues[1]; ?>
	</div>
	
  </div>
</div>
</a>
<!-- Pencere Son -->



<!-- Duşakabin Başla -->
<a href="urungetir.php?kategorigetir=<?php echo $enumValues[2]; ?>">
<div class="card">
  <div class="card-inner">
    
	<div class="card-front">
	<?php echo $enumValues[2]; ?>
	</div>
	
    <div class="card-back">
	<?php echo $enumValues[2]; ?>
	</div>
	
  </div>
</div>
</a>
<!-- Duşakabin Son -->



<!-- Cambalkon Başla -->
<a href="urungetir.php?kategorigetir=<?php echo $enumValues[3]; ?>">
<div class="card">
  <div class="card-inner">
    
	<div class="card-front">
	<?php echo $enumValues[3]; ?>
	</div>
	
    <div class="card-back">
<?php echo $enumValues[3]; ?>
	</div>
	
  </div>
</div>
</a>
<!-- Cambalkon Son -->



<!-- Sineklik Başla -->
<a href="urungetir.php?kategorigetir=<?php echo $enumValues[4]; ?>">
<div class="card">
  <div class="card-inner">
    
	<div class="card-front">
<?php echo $enumValues[4]; ?>
	</div>
	
    <div class="card-back">
	<?php echo $enumValues[4]; ?>
	</div>
	
  </div>
</div>
</a>
<!-- Sineklik Son -->






</div>


<div class="col-md-2" style="border:0px solid red;padding-left:8px;">
<div class="image-container">
<img src="assets/img/pexels-dropshado-31737860.jpg" style="width:100%;">
</div>
</div>

<div class="col-md-2" style="padding-right:10px;padding-left:5px;">

<div style="color:orange;text-align:center;width:100%;margin-top:-40px;margin-bottom:40px;"> MARKA GRUPLARI <br></div>
	 <?php
	 
$stmt = $pdo->prepare("
    SELECT COLUMN_TYPE 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = :db 
      AND TABLE_NAME = :table 
      AND COLUMN_NAME = :column
");

$stmt->execute([
    'db' => 'database',
    'table' => 'properties',
    'column' => 'marka'
]);

$row = $stmt->fetch(PDO::FETCH_ASSOC);

preg_match("/^enum\((.*)\)$/", $row['COLUMN_TYPE'], $matches);
$enumValues = str_getcsv($matches[1], ',', "'");

/* print_r($enumValues);*/

/*
echo $enumValues[0];
echo $enumValues[1];
echo $enumValues[2];
echo $enumValues[3];
echo $enumValues[4];
*/
?>

<div style="margin-top:-30px;">



<!-- Pensa Başla -->

 <a href="urungetir.php?markagetir=<?php echo $enumValues[0]; ?>">
<div class="card-marka">
  <div class="card-inner-marka">
    
	<div class="card-marka-front">
	
<table><tr><td>
<img src="assets/img/pensa.png" width="28">&nbsp&nbsp <?php echo $enumValues[0]; ?>
</td></tr><tr><td>
<div style="font-size:11px;margin-left:40px;margin-top:-8px;color:grey">Tüm Ürünler</div>
</td></tr></table>

	</div>
	
    <div class="card-marka-back">
	
<table><tr><td>
<img src="assets/img/pensa.png" width="28">&nbsp&nbsp <?php echo $enumValues[0]; ?>
</td></tr><tr><td>
<div style="font-size:11px;margin-left:40px;margin-top:-8px;">Tüm Ürünler</div>
</td></tr></table>

	</div>
	
  </div>
</div>
</a>
<!-- Pensa Son -->



<!-- Nanopen Başla -->

 <a href="urungetir.php?markagetir=<?php echo $enumValues[1]; ?>">
<div class="card-marka">
  <div class="card-inner-marka">
    
	<div class="card-marka-front">
	
<table><tr><td>
<img src="assets/img/nanopen.png" width="28">&nbsp&nbsp <?php echo $enumValues[1]; ?>
</td></tr><tr><td>
<div style="font-size:11px;margin-left:40px;margin-top:-8px;color:grey">Tüm Ürünler</div>
</td></tr></table>

	</div>
	
    <div class="card-marka-back">
	
<table><tr><td>
<img src="assets/img/nanopen.png" width="28">&nbsp&nbsp <?php echo $enumValues[1]; ?>
</td></tr><tr><td>
<div style="font-size:11px;margin-left:40px;margin-top:-8px;">Tüm Ürünler</div>
</td></tr></table>

	</div>
	
  </div>
</div>
</a>
<!-- Nanopen Son -->




<!-- Süratpen Başla -->

 <a href="urungetir.php?markagetir=<?php echo $enumValues[2]; ?>">
<div class="card-marka">
  <div class="card-inner-marka">
    
	<div class="card-marka-front">
	
<table><tr><td>
<img src="assets/img/suratpen.png" width="28">&nbsp&nbsp <?php echo $enumValues[2]; ?>
</td></tr><tr><td>
<div style="font-size:11px;margin-left:40px;margin-top:-8px;color:grey">Tüm Ürünler</div>
</td></tr></table>

	</div>
	
    <div class="card-marka-back">
	
<table><tr><td>
<img src="assets/img/suratpen.png" width="28">&nbsp&nbsp <?php echo $enumValues[2]; ?>
</td></tr><tr><td>
<div style="font-size:11px;margin-left:40px;margin-top:-8px;">Tüm Ürünler</div>
</td></tr></table>

	</div>
	
  </div>
</div>
</a>
<!-- Süratpen Son -->




<!-- Sagepen Başla -->

 <a href="urungetir.php?markagetir=<?php echo $enumValues[3]; ?>">
<div class="card-marka">
  <div class="card-inner-marka">
    
	<div class="card-marka-front">
	
<table><tr><td>
<img src="assets/img/sagepen.png" width="28">&nbsp&nbsp <?php echo $enumValues[3]; ?>
</td></tr><tr><td>
<div style="font-size:11px;margin-left:40px;margin-top:-8px;color:grey">Tüm Ürünler</div>
</td></tr></table>

	</div>
	
    <div class="card-marka-back">
	
<table><tr><td>
<img src="assets/img/sagepen.png" width="28">&nbsp&nbsp <?php echo $enumValues[3]; ?>
</td></tr><tr><td>
<div style="font-size:11px;margin-left:40px;margin-top:-8px;">Tüm Ürünler</div>
</td></tr></table>

	</div>
	
  </div>
</div>
</a>
<!-- Sagepen Son -->





<!-- Hakpen Başla -->

 <a href="urungetir.php?markagetir=<?php echo $enumValues[4]; ?>">
<div class="card-marka">
  <div class="card-inner-marka">
    
	<div class="card-marka-front">
	
<table><tr><td>
<img src="assets/img/hakpen.png" width="28">&nbsp&nbsp <?php echo $enumValues[4]; ?>
</td></tr><tr><td>
<div style="font-size:11px;margin-left:40px;margin-top:-8px;color:grey">Tüm Ürünler</div>
</td></tr></table>

	</div>
	
    <div class="card-marka-back">
	
<table><tr><td>
<img src="assets/img/hakpen.png" width="28">&nbsp&nbsp <?php echo $enumValues[4]; ?>
</td></tr><tr><td>
<div style="font-size:11px;margin-left:40px;margin-top:-8px;">Tüm Ürünler</div>
</td></tr></table>

	</div>
	
  </div>
</div>
</a>
<!-- Hakpen Son -->






<!-- Yenipen Başla -->

 <a href="urungetir.php?markagetir=<?php echo $enumValues[5]; ?>">
<div class="card-marka">
  <div class="card-inner-marka">
    
	<div class="card-marka-front">
	
<table><tr><td>
<img src="assets/img/yenipen.png" width="28">&nbsp&nbsp <?php echo $enumValues[5]; ?>
</td></tr><tr><td>
<div style="font-size:11px;margin-left:40px;margin-top:-8px;color:grey">Tüm Ürünler</div>
</td></tr></table>

	</div>
	
    <div class="card-marka-back">
	
<table><tr><td>
<img src="assets/img/yenipen.png" width="28">&nbsp&nbsp <?php echo $enumValues[5]; ?>
</td></tr><tr><td>
<div style="font-size:11px;margin-left:40px;margin-top:-8px;">Tüm Ürünler</div>
</td></tr></table>

	</div>
	
  </div>
</div>
</a>
<!-- Yenipen Son -->






<!-- Saypen Başla -->

 <a href="urungetir.php?markagetir=<?php echo $enumValues[6]; ?>">
<div class="card-marka">
  <div class="card-inner-marka">
    
	<div class="card-marka-front">
	
<table><tr><td>
<img src="assets/img/saypen.png" width="28">&nbsp&nbsp <?php echo $enumValues[6]; ?>
</td></tr><tr><td>
<div style="font-size:11px;margin-left:40px;margin-top:-8px;color:grey">Tüm Ürünler</div>
</td></tr></table>

	</div>
	
    <div class="card-marka-back">
	
<table><tr><td>
<img src="assets/img/saypen.png" width="28">&nbsp&nbsp <?php echo $enumValues[6]; ?>
</td></tr><tr><td>
<div style="font-size:11px;margin-left:40px;margin-top:-8px;">Tüm Ürünler</div>
</td></tr></table>

	</div>
	
  </div>
</div>
</a>
<!-- Saypen Son -->






<!-- Konopen Başla -->

 <a href="urungetir.php?markagetir=<?php echo $enumValues[7]; ?>">
<div class="card-marka">
  <div class="card-inner-marka">
    
	<div class="card-marka-front">
	
<table><tr><td>
<img src="assets/img/konopen.png" width="28">&nbsp&nbsp <?php echo $enumValues[7]; ?>
</td></tr><tr><td>
<div style="font-size:11px;margin-left:40px;margin-top:-8px;color:grey">Tüm Ürünler</div>
</td></tr></table>

	</div>
	
    <div class="card-marka-back">
	
<table><tr><td>
<img src="assets/img/konopen.png" width="28">&nbsp&nbsp <?php echo $enumValues[7]; ?>
</td></tr><tr><td>
<div style="font-size:11px;margin-left:40px;margin-top:-8px;">Tüm Ürünler</div>
</td></tr></table>

	</div>
	
  </div>
</div>
</a>
<!-- Konopen Son -->



</div>

</div>

<div class="col-md-2">
<div class="image-container">
<img src="assets/img/pexels-umutdagli-24818960.jpg" style="width:100%;">
</div>
</div>



<div class="col-md-1">
<div class="dikeyyazi">
<!-- Dört Mevsim Konfor <br> Yeni Bir Yaşam Tarzı... -->
<!--Sadece Bir Pencere Değil<br> Yeni Bir Yaşam Tarzı -->
Dört Mevsim Konfor <br>

</div>

</div>


<div class="col-md-1">
<div class="image-container">
<img src="assets/img/villa9.png" style="width:100%;">
</div>
</div>




</div>

</div>

</div>
</div>
  <?php include "video1.php"; ?>
  
<div>  
<div class="container">  

  <div class="row">
  <div class="col-md-12">	
	
	<div style="color:#fff;background-color:#2C3E50;font-size:24px;margin:5px 0;text-align:center;padding:5px;margin-bottom:50px;"> Ürün ve Hizmetler </div>
	    <!-- <div style="color:#AF1315;font-size:20px;margin:5px 0;text-align:center;margin-bottom:30px;">  Ürün ve Hizmetler </div>-->
	
	

	 
  <div class="row">
	 
 <?php foreach ($properties as $p): ?>
<div class="col-md-3" style="min-height:430px;border:0px solid purple;">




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
 <div class="col-md-3" style="border:0px solid red;min-height:430px;"> 
<table>



<tr height="50">
<td class="icerik orangebaslik">
<!--<b> Başlık:</b> --> <a href="view_property2.php?id=<?= $p['id'] ?>"> <span style="color:#FB8C00;font-size:18px;"><?= h($p['title']) ?></span></a>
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
<a href="<?= h(page_url(1, $search, $categoryFilter, $markaFilter, $minPrice, $maxPrice, $categoryToggle, $renklerFilter, $priceFilter)) ?>">  <img src="assets/img/az-za.png" height="15"> &nbsp <span style="color:#1E88E5;"><b> Kategori: </b></span> <?= $categoryIndicator ?></a>

 <?= h($p['category'] ?? '—') ?>
 
 </td>
 
</tr><tr>

<td class="icerik">
<a href="<?= h(page_url(1, $search, $categoryFilter, $markaFilter, $minPrice, $maxPrice, $markaToggle, $renklerFilter, $priceFilter)) ?>">  <img src="assets/img/az-za.png" height="15"> &nbsp <span style="color:#1E88E5;"><b> Marka: </b></span> <?/*= $markaIndicator */?></a>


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


 <?= h($p['marka'] ?? '—') ?>


  </td>
 
</tr><tr>

<td class="icerik">
<a href="<?= h(page_url(1, $search, $categoryFilter, $markaFilter, $minPrice, $maxPrice, $renklerToggle, $renklerFilter, $priceFilter)) ?>"> <img src="assets/img/az-za.png" height="15"> &nbsp  <span style="color:#1E88E5;"><b> Renk: </b></span> <?= $renklerIndicator ?></a>

 <?= h($p['renkler'] ?? '—') ?>
 </td>
 
</tr><tr>

<td class="icerik">
<a href="<?= h(page_url(1, $search, $categoryFilter, $markaFilter, $minPrice, $maxPrice, $priceToggle, $renklerFilter,$priceFilter)) ?>"> <img src="assets/img/az-za.png" height="15"> &nbsp <span style="color:#1E88E5;"><b> Fiyat  (Metretül): </b></span> <?= $priceIndicator ?></a>

 <?= number_format($p['price'],0,',','.'); ?> TL
  </td>
 
</tr>
<!--<tr>

<td class="icerik">
<?/* = h($p['agent_name'] ?: '—') */ ?>
</td>

</tr>-->



<?php if ($user): ?>
<tr>

<td class="icerik">
<b> Durum: </b> <?= h($p['status'] ?: '—') ?>
 </td>
 
</tr>




<tr>


<td class="icerik">
<b> Vitrin (Öne Çıkanlar): </b> <?= h($p['slide'] ?? '—') ?>
 </td>
 
</tr>

<tr>


<td class="icerik">
<b> Fırsat: </b> <?= h($p['firsat'] ?? '—') ?>
 </td>
 
</tr><?php endif; ?>







<tr>

<td class="icerik" style="font-size:11px;font-family:calibri;color:grey;">
<b> Oluşturulma: </b> <span style="font-size:11px;font-family:calibri;color:grey;">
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

<td class="icerik" style="font-size:11px;font-family:calibri;color:grey;">
<b> Güncelleme: </b> <span style="font-size:11px;font-family:calibri;color:grey;">
<?php 
$dDate = new DateTime(h($p['updated_at'] ?: '—'));
$d2Date = $dDate->format("Y-m-d");
?>
<?php echo $d2Date; ?>

<?/* = h($p['updated_at'] ?: '—') */ ?></span>	
  </td>
 
</tr>


<tr>
<td align=right style="padding-right:10px;">
<a href="view_property2.php?id=<?= $p['id'] ?>"> <span style="color:#FB8C00;font-size:14px;">Detaylar</span></a>
</td>
</tr>

<td class="icerik">
<?php if ($user): ?>
<a href="urun-duzenle.php?id=<?= $p['id'] ?>"><span style="color:green;font-size:18px;font-weight:800;"> Düzenle </span></a>  |
<a href="urun-sil.php?id=<?= $p['id'] ?>" onclick="return confirm('Ürün silinsin mi?')"><span style="color:red;font-size:18px;font-weight:800;"> Sil </span></a>
<?php endif; ?>
<br><br>
</td></tr></table>
  
 

 </div>
     <?php endforeach; ?>
  </div>  

</div> <!-- col-md-6 kapatma-->


</div> <!-- col-md-6 row kapatma-->




<div style="clear:both;"><br><br></div>




  <!-- Pagination -->
  <?php if ($totalPages > 1): ?>
    <nav class="pagination" aria-label="Property list pages">
      <?php if ($page > 1): ?>
        <a class="page-prev" href="<?= h(page_url($page - 1, $search, $categoryFilter, $markaFilter, $minPrice, $maxPrice, $sort, $renklerFilter,$markaFilter)) ?>">&laquo; Önceki</a>
      <?php else: ?>
        <span class="page-disabled">&laquo; Önceki</span>
      <?php endif; ?>

      <?php
        $start = max(1, $page - 2);
        $end = min($totalPages, $page + 2);

        if ($start > 1) {
            echo '<a class="page-num" href="' . h(page_url(1, $search, $categoryFilter, $markaFilter, $minPrice, $maxPrice, $sort, $renklerFilter, $markaFilter)) . '">1</a>';
            if ($start > 2) echo '<span class="page-ellipsis">…</span>';
        }

        for ($i = $start; $i <= $end; $i++):
          if ($i === $page):
      ?>
            <span class="page-current"><?= $i ?></span>
          <?php else: ?>
            <a class="page-num" href="<?= h(page_url($i, $search, $categoryFilter, $markaFilter, $minPrice, $maxPrice, $sort, $renklerFilter, $markaFilter)) ?>"><?= $i ?></a>
          <?php endif; ?>
        <?php endfor;

        if ($end < $totalPages) {
            if ($end < $totalPages - 1) echo '<span class="page-ellipsis">…</span>';
            echo '<a class="page-num" href="' . h(page_url($totalPages, $search, $categoryFilter, $markaFilter, $minPrice, $maxPrice, $sort, $renklerFilter, $markaFilter)) . '">' . $totalPages . '</a>';
        }
      ?>

      <?php if ($page < $totalPages): ?>
        <a class="page-next" href="<?= h(page_url($page + 1, $search, $categoryFilter, $markaFilter, $minPrice, $maxPrice, $sort, $renklerFilter, $markaFilter)) ?>">Sonraki &raquo;</a>
      <?php else: ?>
        <span class="page-disabled">Sonraki &raquo;</span>
      <?php endif; ?>
    </nav>

<br><br>
    <!-- <p class="page-summary">Gösterilen sayfa:<b> <?= $page ?> </b>&nbsp&nbsp Toplam sayfa: <?= $totalPages ?> — --> Toplam Ürün: <?= $total ?>  <!-- <?= $total !== 1 ? 's' : '' ?></p>--> 
  <?php endif; ?>

<?php endif; ?>







  </main>
  
  
  
  
  
  <?php include "video2.php"; ?>
  
<table style="background-color:white;width:90%;margin:auto;"><tr><td>
  
  <div class="row">
  <div class="col-md-6">
  <div style="color:#fff;background-color:#2C3E50;font-size:24px;margin:5px 0;text-align:center;padding:5px;"> Son Eklenenler </div>
<?php include __DIR__ . '/recently-added.php'; ?>
</div>

  <div class="col-md-1">
  &nbsp
  </div>
  <div class="col-md-5" style="background-color:white;text-align:center;">
  <div style="color:#fff;font-size:24px;background-color:#2C3E50;margin:5px 0;padding:5px;"> Fırsat Ürünler </div>
<?php include __DIR__ . '/recently-added-opportunity.php'; ?>
</div>
</div>

</td></tr></table>

 
 </div><!-- container kapatma -->
 
<?php include 'footer.php'; ?>