<?php
require_once __DIR__ . '/functions.php';
require_login();


/* $id_servis = $_GET['id_servis'] ?? null;
if (!$id_servis) { header('Location: servis-bolgeleri.php'); exit; }  
$prop = find_servis($pdo, $id_servis);
if (!$prop) { flash_set('error','Ürün bulunamadı.'); header('Location: servis-bolgeleri.php'); exit; } */

$agents = $pdo->query("SELECT id, name FROM agents ORDER BY name")->fetchAll();


$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
	$satis = trim($_POST['satis'] ?? '');
	$montaj = trim($_POST['montaj'] ?? '');		
    $servis = trim($_POST['servis'] ?? '');
    $notlar = trim($_POST['notlar'] ?? '');	
    $durum = $_POST['durum'] ?? 'aktif';
    $agent_id = $_POST['agent_id'] ?? '1';		
    $min_servis_ucreti = $_POST['min_servis_ucreti'] ?? 0;
    $min_montaj_ucreti = $_POST['min_montaj_ucreti'] ?? 0;	

    // location fields
    $province = trim($_POST['province'] ?? '') ?: null;
	
    $district = trim($_POST['district'] ?? '') ?: null;
    $neighborhood = trim($_POST['neighborhood'] ?? '') ?: null;
	
    $agent_id = $_POST['agent_id'] ?: null;



    if ($satis === '') $errors[] = 'Satış bilgisi gerekli.';
	if ($montaj === '') $errors[] = 'Montaj bilgisi gerekli.';		
	if ($servis === '') $errors[] = 'Servis bilgisi gerekli.';	
	if ($province === null) $errors[] = 'Şehir bilgisi gerekli.';		

    if (!is_numeric(str_replace([',','$',' '], '', $min_servis_ucreti))) $errors[] = 'Minimum Servis Ücreti sayısal bir değer olmalı';
	if (!is_numeric(str_replace([',','$',' '], '', $min_montaj_ucreti))) $errors[] = 'Minimum Montaj Ücreti sayısal bir değer olmalı';

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE servisbolgeleri SET
            satis = :satis,
            montaj = :montaj,			
            servis = :servis,	
            notlar = :notlar,
            durum = :durum,	
			agent_id= :agent_id,
            min_servis_ucreti = :min_servis_ucreti,
            min_montaj_ucreti = :min_montaj_ucreti,		
			province = :province,
			district = :district
               
            
           

			
            WHERE district = :district");
        $stmt->execute([
            ':satis'=>$satis, ':montaj'=>$montaj, ':servis'=>$servis, ':notlar'=>$notlar, ':durum'=>$durum, ':agent_id'=>$agent_id, ':min_servis_ucreti'=>$min_servis_ucreti, ':min_montaj_ucreti'=>$min_montaj_ucreti, ':province'=>$province, ':district'=>$district
        ]);

      

          flash_set('success','İçerik güncellendi.');
        header('Location: servis-bolgeleri.php');
        exit;
    }
}

include 'header.php';
?>

<br><br>
<div class="container">


<h2>İlçe Bazında Servis Bölgesi Düzenle</h2>

<?php if (!empty($errors)): ?>
  <div class="flash error"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
  <label>Satış
    <!--<input type="text" name="satis" value="<?= h($_POST['satis'] ?? '') ?>">-->
	 <select name="satis">
      <option value="">— Seçiniz —</option>     
      <option value="Var" 'selected' >Var</option>
	  <option value="Yok" 'selected' >Yok</option>    
    </select>
  </label>


 <label>Montaj
   <!-- <input type="text" name="montaj" value="<?= h($_POST['montaj'] ?? '') ?>">-->
	 <select name="montaj">
      <option value="">— Seçiniz —</option>     
      <option value="Var" 'selected' >Var</option>
	  <option value="Yok" 'selected' >Yok</option>    
    </select>   
  </label>
  
  
  <label>Servis
    <!--<textarea name="servis"><?= h($_POST['servis'] ?? '') ?></textarea> -->
    <!--<input type="text" name="servis" value="<?= h($_POST['servis'] ?? '') ?>">	 -->
	
	<select name="servis">
      <option value="">— Seçiniz —</option>     
      <option value="Var" 'selected' >Var</option>
	  <option value="Yok" 'selected' >Yok</option>    
    </select>  
	
  </label>

 
  <label>Notlar
    <input type="text" name="notlar" value="<?= h($_POST['notlar'] ?? '') ?>">	
  </label>
  
  
  <label>Minimmum Servis Ücreti
    <input type="text" name="min_servis_ucreti" value="<?= h($_POST['min_servis_ucreti'] ?? '') ?>">
  </label>



  <label>Minimmum Montaj Ücreti
    <input type="text" name="min_montaj_ucreti" value="<?= h($_POST['min_montaj_ucreti'] ?? '') ?>">
  </label>



 <label>Şehir
    <select name="province" id="provinceSelect"><option value="">— Seçiniz —</option> <option value="<?= h($_POST['province'] ?? '') ?>">  <?= h($_POST['province'] ?? '') ?> </option></select>
  </label>

  
  <label>İlçe
    <select name="district" id="districtSelect" disabled><option value="<?= h($_POST['district'] ?? '') ?>"> <?= h($_POST['district'] ?? '') ?>  </option></select>
  </label>


<!--
  <label>Mahalle
    <select name="neighborhood" id="neighborhoodSelect" disabled><option value="<?= h($_POST['neighborhood'] ?? '') ?>">  <?= h($_POST['neighborhood'] ?? '') ?>  </option></select>
  </label>
 -->
 
   
    <label>Satış/Servis Sorumlusu:
    <select name="agent_id">
      <option value="">— Seçiniz —</option>
      <?php foreach ($agents as $a): ?>
        <option value="<?= $a['id'] ?>" <?= (($_POST['agent_id'] ?? '') == $a['id']) ? 'selected' : '' ?>><?= h($a['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  
  


   
    <label>Durum
    <select name="durum">
      <option value=""> <?= h($_POST['durum'] ?? '') ?> </option>
     
        <option value="aktif" selected'> aktif </option>
        <option value="pasif" selected'> pasif </option>		
     
    </select>
  </label>
  

  <button type="submit">Kaydet</button>
  <a href="view_servis.php?id_servis=<?= $id_servis ?>">İptal</a>
</form>




<script>
(function(){
  fetch('turkiye_il_ilce_mahalle.json').then(function(r){ return r.json(); }).then(function(data){
    var provinceSelect = document.getElementById('provinceSelect');
    var districtSelect = document.getElementById('districtSelect');
    /* var neighborhoodSelect = document.getElementById('neighborhoodSelect'); */

    Object.keys(data).forEach(function(prov){
      var opt = document.createElement('option');
      opt.value = prov; opt.textContent = prov;
      provinceSelect.appendChild(opt);
    });

    var selProvince = <?= json_encode($_POST['province'] ?? $prop['province'] ?? '') ?>;
    var selDistrict = <?= json_encode($_POST['district'] ?? $prop['district'] ?? '') ?>;
   /* var selNeighborhood = <?= json_encode($_POST['neighborhood'] ?? $prop['neighborhood'] ?? '') ?>;*/

    function populateDistricts(prov) {
      districtSelect.innerHTML = '<option value="">— İlçe Seçiniz —</option>';
      /* neighborhoodSelect.innerHTML = '<option value="">— Mahalle Seçiniz —</option>'; */
    /*  neighborhoodSelect.disabled = true; */
      if (!prov || !data[prov]) { districtSelect.disabled = true; return; }
      Object.keys(data[prov]).forEach(function(d){
        var o = document.createElement('option'); o.value = d; o.textContent = d;
        districtSelect.appendChild(o);
      });
      districtSelect.disabled = false;
    }

/*    function populateNeighborhoods(prov, dist) {
      neighborhoodSelect.innerHTML = '<option value="">— Mahalle Seçiniz —</option>';
      if (!prov || !dist || !data[prov] || !data[prov][dist]) { neighborhoodSelect.disabled = true; return; }
      data[prov][dist].forEach(function(n){
        var o = document.createElement('option'); o.value = n; o.textContent = n;
        neighborhoodSelect.appendChild(o);
      });
      neighborhoodSelect.disabled = false;
    }*/

    provinceSelect.addEventListener('change', function(){ populateDistricts(this.value); });
    /* districtSelect.addEventListener('change', function(){ populateNeighborhoods(provinceSelect.value, this.value); }); */

    if (selProvince) {
      provinceSelect.value = selProvince; populateDistricts(selProvince);
     /* if (selDistrict) { districtSelect.value = selDistrict; populateNeighborhoods(selProvince, selDistrict); if (selNeighborhood) neighborhoodSelect.value = selNeighborhood; } */
    }
  }).catch(function(err){ console.error('Failed to load turkiye_il_ilce_mahalle.json', err); });
})();
</script>

</div> <!-- container kapatma -->

<?php include 'footer.php'; ?>