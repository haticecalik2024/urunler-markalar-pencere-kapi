<?php
require_once __DIR__ . '/functions.php';



$latitude="39.9";
$longitude="32.8";



/* Şehir Al Başla */
/* GET Konum Başla*/
if (!isset($_SESSION['latitude']) && !isset($_SESSION['longitude'])) {
?>
<script>
navigator.geolocation.getCurrentPosition(success);
function success(position) {
var latitude = position.coords.latitude;
var longitude = position.coords.longitude;
window.location = "servis-bolgeleri.php?latitude=" + latitude + "&longitude=" + longitude;
}
</script>
<?php
} else {
$latitude = $_SESSION['latitude'];
$longitude = $_SESSION['longitude'];
/* echo "Latitude: " . $latitude . "<br>Longitude: " . $longitude; */
}

if (isset($_GET['latitude']) && isset($_GET['longitude'])) {
$_SESSION['latitude'] = $_GET['latitude'];
$_SESSION['longitude'] = $_GET['longitude'];
}
?>



<script>
window.onload = function() {
navigator.geolocation.getCurrentPosition(success);
function success(position) {
var latitude = position.coords.latitude;
var longitude = position.coords.longitude;
console.log("Latitude: " + latitude);
console.log("Longitude: " + longitude);
}
}
</script> 



<?php
/* GET Konum Son */





if (($latitude > 36.9 && $latitude < 37.1) and ($longitude > 38.2 && $longitude < 38.4))
{
$GETprovince='ADANA';	
}


else if (($latitude > 37.7 && $latitude < 37.8) and ($longitude > 35.2 && $longitude < 35.4))
{
$GETprovince='ADIYAMAN';	
}


else if (($latitude > 38.6 && $latitude < 38.7) and ($longitude > 30.6 && $longitude < 30.7))
{
$GETprovince='AFYONKARAHİSAR';	
}


else if (($latitude > 39.5 && $latitude < 39.6) and ($longitude > 43.3 && $longitude < 43.4))
{
$GETprovince='AĞRI';	
}


else if (($latitude > 38.4 && $latitude < 38.5) and ($longitude > 33.9 && $longitude < 34))
{
$GETprovince='AKSARAY';	
}


else if (($latitude > 40.6 && $latitude < 40.7) and ($longitude > 35.8 && $longitude < 35.9))
{
$GETprovince='AMASYA';	
}



if (($latitude > 39.9 && $latitude < 40) and ($longitude > 32.8 && $longitude < 32.9)) {
$GETprovince='ANKARA';
}



else if (($latitude > 36.9 && $latitude < 40) and ($longitude > 30.6 && $longitude < 30.7))
{
$GETprovince='ANTALYA';	
}


else if (($latitude > 41.0 && $latitude < 41.1) and ($longitude > 42.7 && $longitude < 42.8))
{
$GETprovince='ARDAHAN';	
}


else if (($latitude > 41.1 && $latitude < 41.2) and ($longitude > 41.8 && $longitude < 41.9))
{
$GETprovince='ARTVİN';	
}


else if (($latitude > 37.8 && $latitude < 37.9) and ($longitude > 27.8 && $longitude < 27.9))
{
$GETprovince='AYDIN';	
}


else if (($latitude > 39.6 && $latitude < 39.7) and ($longitude > 27.8 && $longitude < 27.9))
{
$GETprovince='BALIKESİR';	
}


else if (($latitude > 41.4 && $latitude < 41.5) and ($longitude > 32.4 && $longitude < 32.5))
{
$GETprovince='BARTIN';	
}


else if (($latitude > 37.7 && $latitude < 37.8) and ($longitude > 41.2 && $longitude < 41.3))
{
$GETprovince='BATMAN';	
}


else if (($latitude > 40.2 && $latitude < 40.3) and ($longitude > 40.2 && $longitude < 40.3))
{
$GETprovince='BAYBURT';	
}

else if (($latitude > 40.1 && $latitude < 40.2) and ($longitude > 30.0 && $longitude < 30.1))
{
$GETprovince='BİLECİK';	
}


else if (($latitude >39.0 && $latitude < 39.1) and ($longitude > 40.7 && $longitude < 40.8))
{
$GETprovince='BİNGÖL';	
}


else if (($latitude > 38.4 && $latitude < 38.5) and ($longitude > 42.1 && $longitude < 42.2))
{
$GETprovince='BİTLİS';	
}


else if (($latitude > 40.6 && $latitude < 40.7) and ($longitude > 31.6 && $longitude < 31.7))
{
$GETprovince='BOLU';	
}


else if (($latitude > 37.5 && $latitude < 37.6) and ($longitude > 30.1 && $longitude < 30.2))
{
$GETprovince='BURDUR';	
}


else if (($latitude > 40.1 && $latitude < 40.2) and ($longitude > 29.0 && $longitude < 29.1))
{
$GETprovince='BURSA';	
}


else if (($latitude > 40.1 && $latitude < 40.2) and ($longitude > 26.4 && $longitude < 26.5))
{
$GETprovince='ÇANAKKALE';	
}


else if (($latitude > 40.6 && $latitude < 40.7) and ($longitude > 33.4 && $longitude < 33.5))
{
$GETprovince='ÇANKIRI';	
}


else if (($latitude > 40.5 && $latitude < 40.6) and ($longitude > 34.9 && $longitude < 35))
{
$GETprovince='ÇORUM';	
}


else if (($latitude > 37.7 && $latitude < 37.8) and ($longitude > 29.0 && $longitude < 29.1))
{
$GETprovince='DENİZLİ';	
}


else if (($latitude > 37.9 && $latitude < 38) and ($longitude > 40.2 && $longitude < 40.3))
{
$GETprovince='DİYARBAKIR';	
}


else if (($latitude > 40.8 && $latitude < 40.9) and ($longitude > 31.2 && $longitude < 31.3))
{
$GETprovince='DÜZCE';	
}


else if (($latitude > 41.6 && $latitude < 41.7) and ($longitude > 26.5 && $longitude < 26.6))
{
$GETprovince='EDİRNE';	
}


else if (($latitude > 38.7 && $latitude < 38.8) and ($longitude > 39.3 && $longitude < 39.4))
{
$GETprovince='ELAZIĞ';	
}


else if (($latitude > 39.6 && $latitude < 39.7) and ($longitude > 39.2 && $longitude < 39.3))
{
$GETprovince='ERZİNCAN';	
}


else if (($latitude > 39.9 && $latitude < 40) and ($longitude > 41.2 && $longitude < 41.3))
{
$GETprovince='ERZURUM';	
}


else if (($latitude > 39.7 && $latitude < 39.8) and ($longitude > 30.5 && $longitude < 30.6))
{
$GETprovince='ESKİŞEHİR';	
}

else if (($latitude > 37.0 && $latitude < 37.1) and ($longitude > 37.3 && $longitude < 37.4))
{
$GETprovince='GAZİANTEP';	
}


else if (($latitude > 40.9 && $latitude < 41) and ($longitude > 38.3 && $longitude < 38.4))
{
$GETprovince='GİRESUN';	
}


else if (($latitude > 40.2 && $latitude < 40.3) and ($longitude > 39.3 && $longitude < 39.4))
{
$GETprovince='GÜMÜŞHANE';	
}


else if (($latitude > 37.4 && $latitude < 37.5) and ($longitude > 44.1 && $longitude < 44.2))
{
$GETprovince='HAKKARİ';	
}


else if (($latitude > 36.2 && $latitude < 36.3) and ($longitude > 36.1 && $longitude < 36.2))
{
$GETprovince='HATAY';	
}


else if (($latitude > 39.8 && $latitude < 39.9) and ($longitude > 43.9 && $longitude < 44))
{
$GETprovince='IĞDIR';	
}


else if (($latitude > 37.0 && $latitude < 37.1) and ($longitude > 22.4 && $longitude < 22.5))
{
$GETprovince='ISPARTA';	
}


else if (($latitude > 41.0 && $latitude < 41.1) and ($longitude > 28.9 && $longitude < 29))
{
$GETprovince='İSTANBUL';	
}



else if (($latitude > 38.4 && $latitude < 38.5) and ($longitude > 27.1 && $longitude < 27.2))
{
$GETprovince='İZMİR';	
}


else if (($latitude > 37.5 && $latitude < 37.6) and ($longitude > 36.9 && $longitude < 37))
{
$GETprovince='KAHRAMANMARAŞ';	
}


else if (($latitude > 41.1 && $latitude < 41.2) and ($longitude > 32.6 && $longitude < 32.7))
{
$GETprovince='KARABÜK';	
}

else if (($latitude > 37.1 && $latitude < 37.2) and ($longitude > 33.3 && $longitude < 33.4))
{
$GETprovince='KARAMAN';	
}

else if (($latitude > 40.6 && $latitude < 40.7) and ($longitude > 43.0 && $longitude < 43.1))
{
$GETprovince='KARS';	
}

else if (($latitude > 41.3 && $latitude < 41.4) and ($longitude > 33.7 && $longitude < 33.8))
{
$GETprovince='KASTAMONU';	
}

else if (($latitude > 38.7 && $latitude < 38.8) and ($longitude > 35.4 && $longitude < 35.5))
{
$GETprovince='KAYSERİ';	
}

else if (($latitude > 39.8 && $latitude < 39.9) and ($longitude > 33.8 && $longitude < 33.9))
{
$GETprovince='KIRIKKALE';	
}

else if (($latitude > 41.7 && $latitude < 41.8) and ($longitude > 27.6 && $longitude < 27.7))
{
$GETprovince='KIRKLARELİ';	
}

else if (($latitude > 39.3 && $latitude < 39.4) and ($longitude > 34.1 && $longitude < 34.2))
{
$GETprovince='KIRŞEHİR';	
}

else if (($latitude > 36.7 && $latitude < 36.8) and ($longitude > 37.1 && $longitude < 37.2))
{
$GETprovince='KİLİS';	
}

else if (($latitude > 40.8 && $latitude < 40.9) and ($longitude > 29.9 && $longitude < 30))
{
$GETprovince='KOCAELİ';	
}

else if (($latitude > 37.8 && $latitude < 37.9) and ($longitude > 32.4 && $longitude < 32.5))
{
$GETprovince='KONYA';	
}

else if (($latitude > 39.4 && $latitude < 39.5) and ($longitude > 29.9 && $longitude < 30))
{
$GETprovince='KÜTAHYA';	
}

else if (($latitude > 38.4 && $latitude < 38.5) and ($longitude > 38.1 && $longitude < 38.2))
{
$GETprovince='MALATYA';	
}

else if (($latitude > 38.6 && $latitude < 38.7) and ($longitude > 27.4 && $longitude < 27.5))
{
$GETprovince='MANİSA';	
}

else if (($latitude > 37.3 && $latitude < 37.4) and ($longitude > 40.7 && $longitude < 40.8))
{
$GETprovince='MARDİN';	
}

else if (($latitude > 36.8 && $latitude < 36.9) and ($longitude > 34.6 && $longitude < 34.7))
{
$GETprovince='MERSİN';	
}

else if (($latitude > 37.1 && $latitude < 37.2) and ($longitude > 28.2 && $longitude < 28.3))
{
$GETprovince='MUĞLA';	
}

else if (($latitude > 38.9 && $latitude < 39) and ($longitude > 41.9 && $longitude < 42))
{
$GETprovince='MUŞ';	
}

else if (($latitude > 38.7 && $latitude < 38.8) and ($longitude > 34.7 && $longitude < 34.8))
{
$GETprovince='NEVŞEHİR';	
}

else if (($latitude > 38.0 && $latitude < 38.1) and ($longitude > 34.7 && $longitude < 34.8))
{
$GETprovince='NİĞDE';	
}

else if (($latitude > 40.8 && $latitude < 40.9) and ($longitude > 37.4 && $longitude < 37.5))
{
$GETprovince='ORDU';	
}

else if (($latitude > 37.2 && $latitude < 37.3) and ($longitude > 36.2 && $longitude < 36.3))
{
$GETprovince='OSMANİYE';	
}

else if (($latitude > 40.9 && $latitude < 41) and ($longitude > 40.8 && $longitude < 40.9))
{
$GETprovince='RİZE';	
}

else if (($latitude > 40.7 && $latitude < 40.8) and ($longitude > 30.4 && $longitude < 30.5))
{
$GETprovince='SAKARYA';	
}

else if (($latitude > 41.2 && $latitude < 41.3) and ($longitude > 36.3 && $longitude < 36.4))
{
$GETprovince='SAMSUN';	
}


else if (($latitude > 37.8 && $latitude < 37.9) and ($longitude > 42.0 && $longitude < 42.1))
{
$GETprovince='SİİRT';	
}


else if (($latitude > 42.0 && $latitude < 42.1) and ($longitude > 35.1 && $longitude < 35.2))
{
$GETprovince='SİNOP';	
}


else if (($latitude > 39.7 && $latitude < 39.8) and ($longitude > 37.0 && $longitude < 37.1))
{
$GETprovince='SİVAS';	
}


else if (($latitude > 37.1 && $latitude < 37.2) and ($longitude > 38.7 && $longitude < 38.8))
{
$GETprovince='ŞANLIURFA';	
}


else if (($latitude > 37.4 && $latitude < 37.5) and ($longitude > 42.5 && $longitude < 42.6))
{
$GETprovince='ŞIRNAK';	
}


else if (($latitude > 41.1 && $latitude < 41.2) and ($longitude > 27.4 && $longitude < 27.5))
{
$GETprovince='TEKİRDAĞ';	
}


else if (($latitude > 40.3 && $latitude < 40.4) and ($longitude > 36.3 && $longitude < 36.4))
{
$GETprovince='TOKAT';	
}


else if (($latitude > 41.0 && $latitude < 41.1) and ($longitude > 39.7 && $longitude < 39.8))
{
$GETprovince='TRABZON';	
}


else if (($latitude > 39.2 && $latitude < 39.3) and ($longitude > 39.4 && $longitude < 39.5))
{
$GETprovince='TUNCELİ';	
}


else if (($latitude > 38.6 && $latitude < 38.7) and ($longitude > 29.3 && $longitude < 29.4))
{
$GETprovince='UŞAK';	
}


else if (($latitude > 38.5 && $latitude < 38.6) and ($longitude > 43.3 && $longitude < 43.4))
{
$GETprovince='VAN';	
}


else if (($latitude > 40.6 && $latitude < 40.7) and ($longitude > 29.2 && $longitude < 29.3))
{
$GETprovince='YALOVA';	
}

else if (($latitude > 39.7 && $latitude < 39.8) and ($longitude > 35.1 && $longitude < 35.2))
{
$GETprovince='YOZGAT';	
}

else if (($latitude > 41.2 && $latitude < 41.3) and ($longitude > 31.8 && $longitude < 31.9))
{
$GETprovince='ZONGULDAK';	
}


else
{
$latitude="39.9";
$longitude="32.8";
$GETprovince='Ankara';	
}

/* Şehir Al Son */


/*
echo "<font color=red>";
echo $latitude;
echo $longitude;
echo "</font>";
*/


// simple search + advanced filters including location (Türkiye)
$search = trim($_GET['q'] ?? '');
$min_servis_ucreti = $_GET['min_servis_ucreti'] ?? '';
$min_montaj_ucreti = $_GET['min_montaj_ucreti'] ?? '';
$sort = $_GET['sort'] ?? 'id_servis_asc';

// location filters from GET
$provinceFilter = trim($_GET['province'] ?? '');
$districtFilter = trim($_GET['district'] ?? '');
$neighborhoodFilter = trim($_GET['neighborhood'] ?? '');


$errors = []; // collect validation errors to show in the UI





// allowed categories and sort options
$allowedSorts = [
    'min_servis_ucreti_asc','min_servis_ucreti_desc',   
	'min_montaj_ucreti_asc','min_montaj_ucreti_desc',    
    'created_desc',
	'id_servis_asc','id_servis_desc'
];



// pagination settings
$perPage = 2;
$page = max(1, (int)($_GET['page'] ?? 1));



// Normalize and validate min_servis_ucreti and min_montaj_ucreti inputs
$min_servis_ucreti = null;
$min_montaj_ucreti = null;







// Validate location filters against JSON (if present). If invalid, ignore them.
$validProvince = false;
$validDistrict = false;
$validNeighborhood = false;

if ($provinceFilter !== '') {
    if (isset($turkeyLocations[$provinceFilter])) {
        $validProvince = true;
    } else {
        $provinceFilter = '';
    }
}

if ($districtFilter !== '' && $validProvince) {
    if (isset($turkeyLocations[$provinceFilter][$districtFilter])) {
        $validDistrict = true;
    } else {
        $districtFilter = '';
    }
}

if ($neighborhoodFilter !== '' && $validProvince && $validDistrict) {
    if (in_array($neighborhoodFilter, $turkeyLocations[$provinceFilter][$districtFilter], true)) {
        $validNeighborhood = true;
    } else {
        $neighborhoodFilter = '';
    }
}


include 'header.php';


// build base query parts and params
$whereParts = [];
$params = [];

if ($search !== '') {
    $whereParts[] = "(p.satis LIKE :q OR p.servis LIKE :q)";
    $params[':q'] = "%$search%";
}

/* Yönetici girişi yapılmadıysa sadece aktif'leri listele */
if (!($user)):
    $whereParts[] = "p.durum = :durum";
    $params[':durum'] = "aktif";
endif;



// min_servis_ucreti and min_montaj_ucreti filters
if ($min_servis_ucreti !== null) {
    $whereParts[] = "p.min_servis_ucreti >= :min_servis_ucreti";
    $params[':min_servis_ucreti'] = $min_servis_ucreti;
}
if ($min_montaj_ucreti !== null) {
    $whereParts[] = "p.min_montaj_ucreti <= :min_montaj_ucreti";
    $params[':min_montaj_ucreti'] = $min_montaj_ucreti;
}




// location filters (use COLLATE to avoid collation mix issues; preferred to fix DB collation permanently)
if ($provinceFilter !== '') {
    $whereParts[] = "p.province COLLATE utf8mb4_general_ci = :province";
    $params[':province'] = $provinceFilter;
}
if ($districtFilter !== '') {
    $whereParts[] = "p.district COLLATE utf8mb4_general_ci = :district";
    $params[':district'] = $districtFilter;
}
if ($neighborhoodFilter !== '') {
    $whereParts[] = "p.neighborhood COLLATE utf8mb4_general_ci = :neighborhood";
    $params[':neighborhood'] = $neighborhoodFilter;
}



$where = '';
if (!empty($whereParts)) {
    $where = 'WHERE ' . implode(' AND ', $whereParts);
}

switch ($sort) {
    case 'min_servis_ucreti_asc':
        $orderBy = 'p.min_servis_ucreti ASC';
        break;
    case 'min_servis_ucreti_desc':
        $orderBy = 'p.min_servis_ucreti DESC';
        break; 

    case 'min_montaj_ucreti_asc':
        $orderBy = 'p.min_montaj_ucreti ASC';
        break;
    case 'min_montaj_ucreti_desc':
        $orderBy = 'p.min_montaj_ucreti DESC';
        break; 
   case 'id_servis_desc':
        $orderBy = 'p.id_servis DESC';
        break;		
   case 'id_servis_asc':
        $orderBy = 'p.id_servis ASC';
        break;		
    default:
        $orderBy = 'p.created_at ASC';
        break;
}

// count total rows
$countSql = "SELECT COUNT(*) AS c FROM servisbolgeleri p $where";
$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$totalRow = $stmt->fetch();
$total = $totalRow ? (int)$totalRow['c'] : 0;

$totalPages = $total > 0 ? (int)ceil($total / $perPage) : 1;
if ($page > $totalPages) $page = $totalPages;

$offset = ($page - 1) * $perPage;










// fetch page rows with join and ordering
$sql = "SELECT p.*, a.name AS agent_name
        FROM servisbolgeleri p
        LEFT JOIN agents a ON p.agent_id = a.id
        $where and province='$GETprovince'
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

$servisbolgeleri = $stmt->fetchAll();

/* include 'header.php'; yukarı taşıdım */

// helper to build page URL preserving query, filters, sort and location
function page_url($pageNum, $search, $min_servis_ucreti, $min_montaj_ucreti, $sort, $province, $district, $neighborhood) {
    $qs = [];
    if ($search !== '') $qs['q'] = $search;
    if ($min_servis_ucreti !== '') $qs['min_servis_ucreti'] = $min_servis_ucreti;
    if ($min_montaj_ucreti !== '') $qs['min_montaj_ucreti'] = $min_montaj_ucreti;
    if ($sort !== '') $qs['sort'] = $sort;   
	if ($province !== '') $qs['province'] = $province;
    if ($district !== '') $qs['district'] = $district;
    if ($neighborhood !== '') $qs['neighborhood'] = $neighborhood;	
    $qs['page'] = $pageNum;
    return 'servis-bolgeleri.php?' . http_build_query($qs);
}
?>


<!--
<div style="color:#AF1315;font-size:24px;margin:105px 0px 0 0;"> Vitrin (Öne Çıkanlar) </div>
<?php /* include "slide/index.html"; */ ?>
<iframe src="slide.php" width="100%" scrolling="no" height="400" frameborder="0"></iframe>
<br><br>
-->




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
// compute toggle sorts and indicators for min_servis_ucreti and min_montaj_ucreti
$min_servis_ucretiToggle = ($sort === 'min_servis_ucreti_asc') ? 'min_servis_ucreti_desc' : 'min_servis_ucreti_asc';
$min_montaj_ucretiToggle = ($sort === 'min_montaj_ucreti_asc') ? 'min_montaj_ucreti_desc' : 'min_montaj_ucreti_asc';

$min_servis_ucretiIndicator = $sort === 'min_servis_ucreti_asc' ? ' ↑' : ($sort === 'min_servis_ucreti_desc' ? ' ↓' : '');
$min_montaj_ucretiIndicator = $sort === 'min_montaj_ucreti_asc' ? ' ↑' : ($sort === 'min_montaj_ucreti_desc' ? ' ↓' : '');

?>

<?php if (empty($servisbolgeleri)): ?>
  <p>Hiçbir içerik bulunamadı.</p>
<?php else: ?>

  
  
  
  
<br>
<div style="text-align:center;">
<?php
/*
echo "Bulunduğunuz Bölge Enlem: <b>".$_SESSION['latitude']."&nbsp&nbsp&nbsp </b>";
echo "Bulunduğunuz Bölge Boylam: <b>".$_SESSION['longitude']."&nbsp&nbsp&nbsp </b>";
echo "Bölgeniz: <b>".$GETprovince."</b>";*/

echo "Bulunduğunuz Bölge Enlem: <b>".$latitude."&nbsp&nbsp&nbsp </b>";
echo "Bulunduğunuz Bölge Boylam: <b>".$longitude."&nbsp&nbsp&nbsp </b>";
echo "Bölgeniz: <b>".$GETprovince."</b>";
?>
<br>
<div>


  <div class="row">
  <div class="col-md-4">
<?php include "arama-kutulari-servis.php"; ?>  
</div>
  <div class="col-md-8">
    <!--<div style="color:#AF1315;font-size:18px;margin:5px 0;text-align:center;margin-bottom:30px;">  Servis Bölgeleri Mahalleler ve Köyler </div> -->
	<div style="color:#fff;background-color:#2C3E50;font-size:24px;margin:5px 0;text-align:center;padding:5px;"> Servis Bölgeleri, İl, İlçe, Mahalleler ve Köyler </div>
	
	
	


  <div class="row">
	 
 <?php foreach ($servisbolgeleri as $p): ?>

 <div class="col-md-6" style="border:0px solid red;min-height:430px;"> 
<table>



<tr height="50">
<td class="icerik orangebaslik">
<!--<b> Başlık:</b> --> <a href="view_servis.php?id_servis=<?= h($p['id_servis'] ?: '—') ?>"> <span style="color:#FB8C00;font-size:20px;"><?= h($p['province'] ?: '—') ?> --> <?= h($p['district'] ?: '—') ?> --> <?= h($p['neighborhood'] ?: '—') ?> </span></a>
</td>
 
</tr>

<!--
<tr>
<td class="icerik">
<b> Kayıt No:</b> <a href="view_servis.php?id_servis=<?= $id_servis ?>"><?= h($p['id']) ?></a>
</td>

</tr>-->

<tr>
<td class="icerik">
<span style="font-size:18px;"><b> Satış: </b></span>

 <?= h($p['satis'] ?: '—') ?>
  </td> 
</tr>


<tr>
<td class="icerik">
<span style="font-size:18px;"><b> Montaj: </b></span>

 <?= h($p['montaj'] ?: '—') ?>
  </td> 
</tr>


<tr>
<td class="icerik">
<span style="font-size:18px;"><b> Servis: </b></span>

 <?= h($p['servis'] ?: '—') ?>
  </td> 
</tr>



<tr>
<td class="icerik">
<a href="<?= h(page_url(1, $search, $min_servis_ucreti, $min_montaj_ucreti, $min_servis_ucretiToggle, $min_montaj_ucretiToggle, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>"> <img src="assets/img/az-za.png" height="15"> &nbsp <span style="color:#1E88E5; font-size:18px;"><b>  	Minimum Servis Ücreti </b></span> <?= $min_montaj_ucretiIndicator ?></a>

 <?= number_format($p['min_servis_ucreti'],0,',','.'); ?> TL
  </td> 
</tr>




<tr>
<td class="icerik">
<a href="<?= h(page_url(1, $search, $min_servis_ucreti, $min_montaj_ucreti, $min_servis_ucretiToggle, $min_montaj_ucretiToggle, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>"> <img src="assets/img/az-za.png" height="15"> &nbsp <span style="color:#1E88E5; font-size:18px;"><b>  	Minimum Montaj Ücreti </b></span> <?= $min_montaj_ucretiIndicator ?></a>

 <?= number_format($p['min_montaj_ucreti'],0,',','.'); ?> TL
  </td> 
</tr>

<!--<tr>

<td class="icerik">
<?/* = h($p['agent_name'] ?: '—') */ ?>
</td>

</tr>--><tr>

<td class="icerik">
<span style="font-size:18px;"><b>  Şehir: </b></span> <?= h($p['province'] ?: '—') ?>
  <br>
<span style="font-size:18px;"><b>  İlçe: </b></span> <?= h($p['district'] ?: '—') ?>
 <br>
<span style="font-size:18px;"><b>  Mahalle: </b></span> <?= h($p['neighborhood'] ?: '—') ?>
 </td>
 
</tr>


<tr>
<td class="icerik">
<span style="font-size:18px;"><b> Notlar: </b></span>

 <?= h($p['notlar'] ?: '—') ?>
  </td> 
</tr>



<tr>
<td class="icerik">
<span style="font-size:18px;"><b> Satış/Servis Sorumlusu: </b></span>

<a href="servis-montaj-sorumlusu.php" style="color:blue"> <?= h($p['agent_name'] ?: '—') ?></a>
  </td> 
</tr>








<tr>
<td class="icerik">
<span style="font-size:18px;"><b> Durum: </b></span>

 <?= h($p['durum'] ?: '—') ?>
  </td> 
</tr>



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
<td align=right style="padding-right:70px;">
<a href="view_servis.php?id_servis=<?= h($p['id_servis'] ?: '—') ?>"> <span style="color:#FB8C00;font-size:20px;">Detaylar</span></a>
</td>
</tr>

<td class="icerik">
<?php if ($user): ?>
<a href="servis-bolgeleri_edit.php?id_servis=<?= $p['id_servis'] ?>"><span style="color:green;font-size:18px;font-weight:800;"> Düzenle </span></a>  |
<a href="servis_bolgeleri_delete.php?id_servis=<?= $p['id_servis'] ?>" onclick="return confirm('Servis bölgesi silinsin mi?')"><span style="color:red;font-size:18px;font-weight:800;"> Sil </span></a>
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
  <?php $sayfalamayatayuzunluk=10;?>
  
  <?php if ($totalPages > 1): ?>
    <nav class="pagination" aria-label="Property list pages">
      <?php if ($page > 1): ?>
        <a class="page-prev" href="<?= h(page_url($page - 1, $search, $min_servis_ucreti, $min_montaj_ucreti, $sort, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>">&laquo; Önceki</a>
      <?php else: ?>
        <span class="page-disabled">&laquo; Önceki</span>
      <?php endif; ?>

      <?php
        $start = max(1, $page - $sayfalamayatayuzunluk);
        $end = min($totalPages, $page + $sayfalamayatayuzunluk);

        if ($start > 1) {
            echo '<a class="page-num" href="' . h(page_url(1, $search, $min_servis_ucreti, $min_montaj_ucreti, $sort, $provinceFilter, $districtFilter, $neighborhoodFilter)) . '">1</a>';
            if ($start > $sayfalamayatayuzunluk) echo '<span class="page-ellipsis">…</span>';
        }

        for ($i = $start; $i <= $end; $i++):
          if ($i === $page):
      ?>
            <span class="page-current"><?= $i ?></span>
          <?php else: ?>
            <a class="page-num" href="<?= h(page_url($i, $search, $min_servis_ucreti, $min_montaj_ucreti, $sort, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>"><?= $i ?></a>
          <?php endif; ?>
        <?php endfor;

        if ($end < $totalPages) {
            if ($end < $totalPages - 1) echo '<span class="page-ellipsis">…</span>';
            echo '<a class="page-num" href="' . h(page_url($totalPages, $search, $min_servis_ucreti, $min_montaj_ucreti, $sort, $provinceFilter, $districtFilter, $neighborhoodFilter)) . '">' . $totalPages . '</a>';
        }
      ?>

      <?php if ($page < $totalPages): ?>
        <a class="page-next" href="<?= h(page_url($page + 1, $search, $min_servis_ucreti, $min_montaj_ucreti, $sort, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>">Sonraki &raquo;</a>
      <?php else: ?>
        <span class="page-disabled">Sonraki &raquo;</span>
      <?php endif; ?>
    </nav>

<br><br>
    <!-- <p class="page-summary">Gösterilen sayfa:<b> <?= $page ?> </b>&nbsp&nbsp Toplam sayfa: <?= $totalPages ?> — --> Toplam kayıt: <?= $total ?>  <!-- <?= $total !== 1 ? 's' : '' ?></p>--> 
  <?php endif; ?>

<?php endif; ?>










<!-- Client-side: populate province/district/neighborhood selects from turkiye_il_ilce_mahalle.json and preselect values -->
<script>
(function(){
  var provSel = document.getElementById('provinceFilter');
  var distSel = document.getElementById('districtFilter');
  var neighSel = document.getElementById('neighborhoodFilter');

  var selProvince = <?= json_encode($provinceFilter) ?>;
  var selDistrict = <?= json_encode($districtFilter) ?>;
  var selNeighborhood = <?= json_encode($neighborhoodFilter) ?>;

  fetch('turkiye_il_ilce_mahalle.json')
    .then(function(r){ return r.json(); })
    .then(function(data){
      // populate provinces
      Object.keys(data).forEach(function(p){
        var o = document.createElement('option');
        o.value = p; o.textContent = p;
        provSel.appendChild(o);
      });

      function populateDistricts(p){
        distSel.innerHTML = '<option value="">Tüm İlçeler</option>';
        neighSel.innerHTML = '<option value="">Tüm mahalleler</option>';
        neighSel.disabled = true;
        if (!p || !data[p]) { distSel.disabled = true; return; }
        Object.keys(data[p]).forEach(function(d){
          var od = document.createElement('option');
          od.value = d; od.textContent = d;
          distSel.appendChild(od);
        });
        distSel.disabled = false;
      }
      function populateNeighborhoods(p,d){
        neighSel.innerHTML = '<option value="">Tüm mahalleler</option>';
        if (!p || !d || !data[p] || !data[p][d]) { neighSel.disabled = true; return; }
        data[p][d].forEach(function(n){
          var on = document.createElement('option');
          on.value = n; on.textContent = n;
          neighSel.appendChild(on);
        });
        neighSel.disabled = false;
      }

      provSel.addEventListener('change', function(){
        populateDistricts(this.value);
      });
      distSel.addEventListener('change', function(){
        populateNeighborhoods(provSel.value, this.value);
      });

      // preselect if values supplied
      if (selProvince) {
        provSel.value = selProvince;
        populateDistricts(selProvince);
        if (selDistrict) {
          distSel.value = selDistrict;
          populateNeighborhoods(selProvince, selDistrict);
          if (selNeighborhood) neighSel.value = selNeighborhood;
        }
      }
    })
    .catch(function(err){
      console.error('Failed to load turkiye_il_ilce_mahalle.json', err);
    });
})();
</script>





  </main>
  
  
  
  <!--
  
  
<table style="background-color:white;width:90%;margin:auto;"><tr><td>
  
  <div class="row">
  <div class="col-md-6">
  <div style="color:#AF1315;font-size:24px;margin:5px 0;text-align:center;"> Son Eklenenler </div>
<?php /* include __DIR__ . '/recently-added.php'; */ ?>
</div>

  <div class="col-md-1">
  &nbsp
  </div>
  <div class="col-md-5" style="background-color:white;text-align:center;">
  <div style="color:#AF1315;font-size:24px;margin:5px 0;"> Fırsat Ürünleri </div>
<?php /* include __DIR__ . '/recently-added-opportunity.php'; */ ?>
</div>
</div>

</td></tr></table>
-->



 
<?php include 'footer.php'; ?>