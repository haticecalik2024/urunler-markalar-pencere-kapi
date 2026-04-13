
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
  <p>Hiçbir emlak bulunamadı.</p>
<?php else: ?>