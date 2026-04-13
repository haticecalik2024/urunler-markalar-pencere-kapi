  <!--<div style="color:#AF1315;font-size:20px;margin:5px 0;text-align:center;margin-bottom:30px;"> Arama </div> -->
  
	<div style="color:#fff;background-color:#2C3E50;font-size:24px;margin:5px 0;text-align:center;padding:5px;margin-right:15px;margin-bottom:50px;"> Arama </div>
	
	
  <form method="get" class="search" id="searchForm" action="arama-sonuc.php">
Başlık veya Teknik Bilgi
<label style="display:inline-block; margin-left:8px;">
  <input type="text" name="q" placeholder="Başlık veya teknik bilgi ara" value="<?= h($search) ?>" style="width:250px;">
</label>
<br>

	<label style="display:inline-block; margin-left:8px;">
Kategori
  <select name="category"> 
    <option value="">Hepsi</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= h($c) ?>" <?= ($c === $categoryFilter) ? 'selected' : '' ?>><?= h($c) ?></option>
    <?php endforeach; ?>
  </select>
</label>

<br>

	<label style="display:inline-block; margin-left:8px;">
Marka
  <select name="marka"> 
    <option value="">Hepsi</option>
    <?php foreach ($markalar as $d): ?>
      <option value="<?= h($d) ?>" <?= ($d === $markaFilter) ? 'selected' : '' ?>><?= h($d) ?></option>
    <?php endforeach; ?>
  </select>
</label>

<br>

  <!-- renkler filter -->
  <label style="display:inline-block; margin-left:8px;">
    Renkler
    <select name="renkler">
      <option value="">Hepsi</option>
      <?php foreach ($renkOptions as $opt): ?>
        <option value="<?= h($opt) ?>" <?= ($opt === $renklerFilter) ? 'selected' : '' ?>><?= h($opt) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

 <br>

 
   <label style="display:inline-block; margin-left:8px;">
    En düşük fiyat <span style="font-size:13px;font-family:calibri;color:grey;">(M.tül) </span>
    <input type="text" name="min_price" placeholder="0" value="<?= h($minPrice) ?>" style="width:110px;">
  </label>

<br>

  <label style="display:inline-block; margin-left:8px;">
    En yüksek fiyat <span style="font-size:13px;font-family:calibri;color:grey;"> (M.tül) </span>
    <input type="text" name="max_price" placeholder="Hepsi" value="<?= h($maxPrice) ?>" style="width:110px;">
  </label>

<br>
  <button type="submit" style="margin-left:8px;">Arama</button>
  <?php if ($search || $categoryFilter || $renklerFilter || $minPrice !== '' || $maxPrice !== ''): ?>
    <a href="index.php" style="margin-left:8px;">Temizle</a>
  <?php endif; ?>
</form>