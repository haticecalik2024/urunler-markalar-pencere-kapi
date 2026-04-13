<?php
require_once __DIR__ . '/functions.php';

// simple search + advanced filters including location (Türkiye)
$search = trim($_GET['q'] ?? '');
$minServisUcreti = $_GET['min_servis_ucreti'] ?? '';
$minMontajUcreti = $_GET['min_montaj_ucreti'] ?? '';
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


// Normalize and validate min_servis_ucreti and min_montaj_ucreti inputs
$minServisUcreti = null;
$minMontajUcreti = null;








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




// build base query parts and params
$whereParts = [];
$params = [];




// min_servis_ucreti and min_montaj_ucreti filters
if ($minServisUcreti !== null) {
    $whereParts[] = "p.min_servis_ucreti >= :min_servis_ucreti";
    $params[':min_servis_ucreti'] = $minServisUcreti;
}
if ($minMontajUcreti !== null) {
    $whereParts[] = "p.min_montaj_ucreti >= :min_montaj_ucreti";
    $params[':min_montaj_ucreti'] = $minMontajUcreti;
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


// Determine ORDER BY (renkler uses CASE to enforce option order)
$sort = in_array($sort, $allowedSorts, true) ? $sort : 'created_desc';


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
        $orderBy = 'p.created_at DESC';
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

$servisbolgeleri = $stmt->fetchAll();

include 'header.php';

// helper to build page URL preserving query, filters, sort and location
function page_url($pageNum, $search, $minServisUcreti, $minMontajUcreti, $sort, $province, $district, $neighborhood) {
    $qs = [];
    if ($search !== '') $qs['q'] = $search;   
    if ($minServisUcreti !== '') $qs['min_servis_ucreti'] = $minServisUcreti;
    if ($minMontajUcreti !== '') $qs['min_montaj_ucreti'] = $minMontajUcreti;
    if ($sort !== '') $qs['sort'] = $sort;  
	if ($province !== '') $qs['province'] = $province;
    if ($district !== '') $qs['district'] = $district;
    if ($neighborhood !== '') $qs['neighborhood'] = $neighborhood;	
    $qs['page'] = $pageNum;
    return 'arama-sonuc-servis-bolgeleri.php?' . http_build_query($qs);
}
?>

<!-- <h2>Özellikler</h2> -->

 <br><br>
 
  <br><br>
  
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



  <!-- Location selects (province -> district -> neighborhood) -->
  <label style="display:inline-block; margin-left:8px;">
    Şehir
    <select name="province" id="provinceFilter">
      <option value="">Tüm şehirler</option>
    </select>
  </label>

  <label style="display:inline-block; margin-left:8px;">
    İlçe
    <select name="district" id="districtFilter" disabled>
      <option value="">Tüm ilçeler</option>
    </select>
  </label>

  <label style="display:inline-block; margin-left:8px;">
    Mahalle
    <select name="neighborhood" id="neighborhoodFilter" disabled>
      <option value="">Tüm mahalleler</option>
    </select>
  </label>
  


  <button type="submit" style="margin-left:8px;">Arama</button>
  <?php if ($search || $minServisUcreti !== '' || $minMontajUcreti !== '' || $provinceFilter || $districtFilter || $neighborhoodFilter): ?>
    <a href="arama-sonuc-servis-bolgeleri.php" style="margin-left:8px;">Temizle</a>
  <?php endif; ?>
</form>


<br><br>

<?php
// compute toggle sorts and indicators for min_servis_ucreti and min_montaj_ucreti
$min_servis_ucretiToggle = ($sort === 'min_servis_ucreti_asc') ? 'min_servis_ucreti_desc' : 'min_servis_ucreti_asc';
$min_montaj_ucretiToggle = ($sort === 'min_montaj_ucreti_asc') ? 'min_montaj_ucreti_desc' : 'min_montaj_ucreti_asc';


$min_servis_ucretiIndicator = $sort === 'min_servis_ucreti_asc' ? ' ↑' : ($sort === 'min_servis_ucreti_desc' ? ' ↓' : '');
$min_montaj_ucretiIndicator = $sort === 'min_montaj_ucreti_asc' ? ' ↑' : ($sort === 'min_montaj_ucreti_desc' ? ' ↓' : '');

?>

<?php if (empty($servisbolgeleri)): ?>
  <p>Hiçbir kayıt bulunamadı.</p>
<?php else: ?>

  <table class="list">
    <thead>
      <tr>
	  
		<th class="baslik13">Şehir</th>
		<th class="baslik13">İlçe</th>
		<th class="baslik13">Mahalle</th>
		<th class="baslik13">Satış</th>	
		<th class="baslik13">Montaj</th>	
		<th class="baslik13">Servis</th>		

		
        <th class="baslik13">
          <a href="<?= h(page_url(1, $search, $minServisUcreti, $minMontajUcreti, $min_servis_ucretiToggle, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>"><img src="assets/img/az-za.png" height="15"> &nbsp Min Servis Ücreti <?= $min_servis_ucretiIndicator ?></a>
        </th>
		<th class="baslik13">
          <a href="<?= h(page_url(1, $search, $minServisUcreti, $minMontajUcreti,$min_montaj_ucretiToggle, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>"><img src="assets/img/az-za.png" height="15"> &nbsp Min Montaj Ücreti<?= $min_montaj_ucretiIndicator ?></a>
        </th>	       

        <th class="baslik13">Satış/Servis Sorumlusu:</th>					
		<th class="baslik13">Oluşturuldu</th>
		<th class="baslik13">Değiştirildi</th>		
		
        <?php if ($user): ?> <th class="baslik13">Eylemler</th><?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($servisbolgeleri as $p): ?>
        <tr>
		  <td class="icerik13"><?= h($p['province'] ?: '—') ?></td>
		  <td class="icerik13"><?= h($p['district'] ?: '—') ?></td>
		  <td class="icerik13"><?= h($p['neighborhood'] ?: '—') ?></td>	
		  <td class="icerik13"><?= h($p['satis'] ?: '—') ?></td>	
		  <td class="icerik13"><?= h($p['montaj'] ?: '—') ?></td>	
          <td class="icerik13"><?= h($p['servis'] ?: '—') ?></td>	
          <td class="icerik13"><?= number_format($p['min_servis_ucreti'],0,',','.'); ?> TL</td>
		  <td class="icerik13"><?= number_format($p['min_montaj_ucreti'],0,',','.'); ?> TL</td>      
          <td class="icerik13"><?= h($p['agent_name'] ?: '—') ?></td>	
					
		  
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
         
		 <?php if ($user): ?>
		 <td class="icerik13">
            <a href="servis-bolgeleri_edit.php?id_servis=<?= $p['id_servis'] ?>"><span style="color:green;">Düzenle</span></a> |
            <a href="servis_bolgeleri_delete.php?id_servis=<?= $p['id_servis'] ?>" onclick="return confirm('Servis bölgesi silinsin mi?')"><span style="color:red;">Sil</span></a>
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
        <a class="page-prev" href="<?= h(page_url($page - 1, $search, $minServisUcreti, $minMontajUcreti, $sort, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>">&laquo; Önceki</a>
      <?php else: ?>
        <span class="page-disabled">&laquo; Önceki</span>
      <?php endif; ?>

      <?php
        $start = max(1, $page - 2);
        $end = min($totalPages, $page + 2);

        if ($start > 1) {
            echo '<a class="page-num" href="' . h(page_url(1, $search, $minServisUcreti, $minMontajUcreti, $sort, $provinceFilter, $districtFilter, $neighborhoodFilter)) . '">1</a>';
            if ($start > 2) echo '<span class="page-ellipsis">…</span>';
        }

        for ($i = $start; $i <= $end; $i++):
          if ($i === $page):
      ?>
            <span class="page-current"><?= $i ?></span>
          <?php else: ?>
            <a class="page-num" href="<?= h(page_url($i, $search, $minServisUcreti, $minMontajUcreti, $sort, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>"><?= $i ?></a>
          <?php endif; ?>
        <?php endfor;

        if ($end < $totalPages) {
            if ($end < $totalPages - 1) echo '<span class="page-ellipsis">…</span>';
            echo '<a class="page-num" href="' . h(page_url($totalPages, $search, $minServisUcreti, $minMontajUcreti, $sort, $provinceFilter, $districtFilter, $neighborhoodFilter)) . '">' . $totalPages . '</a>';
        }
      ?>

      <?php if ($page < $totalPages): ?>
        <a class="page-next" href="<?= h(page_url($page + 1, $search, $minServisUcreti, $minMontajUcreti, $sort, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>">Sonraki &raquo;</a>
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

<?php include 'footer.php'; ?>