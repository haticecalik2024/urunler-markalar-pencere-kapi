  <?php
// Server-side "Recently Added For Sale" and "Recently Added For Rent"
// Usage: include __DIR__ . '/recently-added.php' in your index.php
// Requires db.php (PDO $pdo)


require_once __DIR__ . '/db.php'; // adjust path if needed

// --- Configure: table and column names ---
// properties table and the columns used
$table_opr = 'properties';
$cols_opr = [
    'id' => 'id',
    'title' => 'title',
    'price' => 'price',    
    'created_at' => 'created_at', // timestamp column for ordering properties
];

// property_images table and columns (adjust if your names differ)
$imageTable_opr = 'property_images';
$imagePropertyIdCol_opr = 'property_id';
$imagePathCol_opr = 'filename';     // column that stores image URL/path
$imageCreatedCol_opr = 'created_at';  // timestamp column for ordering images

// Helper to fetch last N listings for a given Turkish type label,
// and include the most-recent image (if any) for each property.
function fetch_recent_by_type_opr(PDO $pdo, string $table_opr, array $cols_opr, string $marka_opr, int $limit_opr = 1, string $imageTable_opr = '', string $imagePropertyIdCol_opr = '', string $imagePathCol_opr = '', string $imageCreatedCol_opr = '') {
    // Build SQL with correlated subquery to get latest image path per property
    $sql_opr = sprintf(
        "SELECT p.%s AS id, p.%s AS title, p.%s AS price, " .
        "(SELECT img.%s FROM %s img WHERE img.%s = p.%s ORDER BY img.%s DESC LIMIT 1) AS thumbnail " .
        "FROM %s p WHERE p.`marka` = :marka and firsat='Evet' ORDER BY p.%s DESC LIMIT :limit",
        $cols_opr['id'], $cols_opr['title'], $cols_opr['price'],
        $imagePathCol_opr,            // image column returned by subquery
        $imageTable_opr,             // image table used by subquery
        $imagePropertyIdCol_opr,     // image table's FK column
        $cols_opr['id'],             // properties primary key to match
        $imageCreatedCol_opr,        // order images by created timestamp desc
        $table_opr,
        $cols_opr['created_at']
    );

    $stmt_opr = $pdo->prepare($sql_opr);
    $stmt_opr->bindValue(':marka', $marka_opr, PDO::PARAM_STR);
    $stmt_opr->bindValue(':limit', (int)$limit_opr, PDO::PARAM_INT);
    $stmt_opr->execute();
    return $stmt_opr->fetchAll(PDO::FETCH_ASSOC);
}

function f($t) { return htmlspecialchars((string)$t, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// Fetch latest 4 for both types
// Fetch latest 4 for both types
$forPensa_opr = fetch_recent_by_type_opr($pdo, $table_opr, $cols_opr, 'Pensa', 1, $imageTable_opr, $imagePropertyIdCol_opr, $imagePathCol_opr, $imageCreatedCol_opr);
$forNanopen_opr = fetch_recent_by_type_opr($pdo, $table_opr, $cols_opr, 'Nanopen', 1, $imageTable_opr, $imagePropertyIdCol_opr, $imagePathCol_opr, $imageCreatedCol_opr);
$forSagepen_opr = fetch_recent_by_type_opr($pdo, $table_opr, $cols_opr, 'Sagepen', 1, $imageTable_opr, $imagePropertyIdCol_opr, $imagePathCol_opr, $imageCreatedCol_opr);
$forFiratpen_opr = fetch_recent_by_type_opr($pdo, $table_opr, $cols_opr, 'Süratpen', 1, $imageTable_opr, $imagePropertyIdCol_opr, $imagePathCol_opr, $imageCreatedCol_opr);
$forHakpen_opr = fetch_recent_by_type_opr($pdo, $table_opr, $cols_opr, 'Hakpen', 1, $imageTable_opr, $imagePropertyIdCol_opr, $imagePathCol_opr, $imageCreatedCol_opr);
$forYenipen_opr = fetch_recent_by_type_opr($pdo, $table_opr, $cols_opr, 'Yenipen', 1, $imageTable_opr, $imagePropertyIdCol_opr, $imagePathCol_opr, $imageCreatedCol_opr);
$forSchucon_opr = fetch_recent_by_type_opr($pdo, $table_opr, $cols_opr, 'Saypen', 1, $imageTable_opr, $imagePropertyIdCol_opr, $imagePathCol_opr, $imageCreatedCol_opr);
$forKonopen_opr = fetch_recent_by_type_opr($pdo, $table_opr, $cols_opr, 'Konopen', 1, $imageTable_opr, $imagePropertyIdCol_opr, $imagePathCol_opr, $imageCreatedCol_opr);
?>
<div class="recently-added-wrapper">


    
	
	
<div class="row">
<?php if (!empty($forPensa)) { ?><div class="col-md-3">


	  <section class="recent-section" style="text-align:center;font-size:13px;color:grey;">
	<div class="recent-grid">
	   <div class="orangebaslik" style="font-size:20px;"> <img src='assets/img/pensa.png' height=30> Pensa </div>
	   <br>
      <?php if (empty($forPensa_opr)): ?>
        <p class="no-results">Pensa Ürün <br> Bulunamadı</p>
      <?php else: foreach ($forPensa_opr as $row_opr): ?>
        <?php
          $id = $row_opr['id'];
          $title = $row_opr['title'] ?? 'Untitled';
          $price = $row_opr['price'] ?? '';
          $thumb = $row_opr['thumbnail'] ?? ''; // now returned by subquery        
          // URL to listing detail — adjust if you use a different route
          $url = 'view_property2.php?id=' . urlencode($id);
        ?>
        <a class="recent-card" href="<?php echo f($url); ?>">
          <div class="thumb">
            <?php if ($thumb): ?>
              <img src="uploads/<?php echo f($thumb); ?>" alt="<?php echo f($title); ?>">
            <?php else: ?>
              <div class="no-thumb">No image</div>
            <?php endif; ?>
          </div>
          <div class="meta">
            <h3 class="title"><?php echo f($title); ?></h3>
            <p class="price"><?php echo number_format(f($price),0,',','.'); ?> TL </p>     
          </div>
        </a>
      <?php endforeach; endif; ?>
    </div>
  </section>





</div><?php }?>       <?php if (!empty($forNanopen)) { ?><div class="col-md-3">






  <section class="recent-section" style="text-align:center;font-size:13px;color:grey;">
  
    <div class="recent-grid">
	  <div class="orangebaslik" style="font-size:20px;"> <img src='assets/img/nanopen.png' height=30> Nanopen </div>
	  <br>
      <?php if (empty($forNanopen_opr)): ?>
        <p class="no-results">Nanopen Ürün <br> Bulunamadı</p>
      <?php else: foreach ($forNanopen_opr as $row_opr): ?>
        <?php
          $id = $row_opr['id'];
          $title = $row_opr['title'] ?? 'Untitled';
          $price = $row_opr['price'] ?? '';
          $thumb = $row_opr['thumbnail'] ?? '';        
          $url = 'view_property2.php?id=' . urlencode($id);
        ?>
        <a class="recent-card" href="<?php echo f($url); ?>">
          <div class="thumb">
            <?php if ($thumb): ?>
              <img src="uploads/<?php echo f($thumb); ?>" alt="<?php echo f($title); ?>">
            <?php else: ?>
              <div class="no-thumb">No image</div>
            <?php endif; ?>
          </div>
          <div class="meta">
            <h3 class="title"><?php echo f($title); ?></h3>
            <p class="price"><?php echo number_format(f($price),0,',','.'); ?> TL </p>           
          </div>
        </a>
      <?php endforeach; endif; ?>
    </div>

  </section>
  
  
  
  
  
</div><?php }?>       <?php if (!empty($forSagepen)) { ?><div class="col-md-3">





  <section class="recent-section" style="text-align:center;font-size:13px;color:grey;">
  
    <div class="recent-grid">
	  <div class="orangebaslik" style="font-size:20px;"> <img src='assets/img/sagepen.png' height=30> Sagepen </div>
	  <br>
      <?php if (empty($forSagepen_opr)): ?>
        <p class="no-results">Sagepen Ürün <br> Bulunamadı</p>
      <?php else: foreach ($forSagepen_opr as $row_opr): ?>
        <?php
          $id = $row_opr['id'];
          $title = $row_opr['title'] ?? 'Untitled';
          $price = $row_opr['price'] ?? '';
          $thumb = $row_opr['thumbnail'] ?? '';        
          $url = 'view_property2.php?id=' . urlencode($id);
        ?>
        <a class="recent-card" href="<?php echo f($url); ?>">
          <div class="thumb">
            <?php if ($thumb): ?>
              <img src="uploads/<?php echo f($thumb); ?>" alt="<?php echo f($title); ?>">
            <?php else: ?>
              <div class="no-thumb">No image</div>
            <?php endif; ?>
          </div>
          <div class="meta">
            <h3 class="title"><?php echo f($title); ?></h3>
            <p class="price"><?php echo number_format(f($price),0,',','.'); ?> TL </p>           
          </div>
        </a>
      <?php endforeach; endif; ?>
    </div>

  </section>






</div><?php }?>       <?php if (!empty($forFiratpen)) { ?><div class="col-md-3">






  <section class="recent-section" style="text-align:center;font-size:13px;color:grey;">
  
    <div class="recent-grid">
	  <div class="orangebaslik" style="font-size:20px;"> <img src='assets/img/suratpen.png' height=30> Süratpen </div>
	  <br>
      <?php if (empty($forFiratpen_opr)): ?>
        <p class="no-results">Süratpen Ürün <br> Bulunamadı</p>
      <?php else: foreach ($forFiratpen_opr as $row_opr): ?>
        <?php
          $id = $row_opr['id'];
          $title = $row_opr['title'] ?? 'Untitled';
          $price = $row_opr['price'] ?? '';
          $thumb = $row_opr['thumbnail'] ?? '';        
          $url = 'view_property2.php?id=' . urlencode($id);
        ?>
        <a class="recent-card" href="<?php echo f($url); ?>">
          <div class="thumb">
            <?php if ($thumb): ?>
              <img src="uploads/<?php echo f($thumb); ?>" alt="<?php echo f($title); ?>">
            <?php else: ?>
              <div class="no-thumb">No image</div>
            <?php endif; ?>
          </div>
          <div class="meta">
            <h3 class="title"><?php echo f($title); ?></h3>
            <p class="price"><?php echo number_format(f($price),0,',','.'); ?> TL </p>           
          </div>
        </a>
      <?php endforeach; endif; ?>
    </div>

  </section>





</div><?php }?>       <?php if (!empty($forHakpen)) { ?><div class="col-md-3">







  <section class="recent-section" style="text-align:center;font-size:13px;color:grey;">
  
    <div class="recent-grid">
	  <div class="orangebaslik" style="font-size:20px;"> <img src='assets/img/hakpen.png' height=30> Hakpen </div>
	  <br>
      <?php if (empty($forHakpen_opr)): ?>
        <p class="no-results">Hakpen Ürün <br> Bulunamadı</p>
      <?php else: foreach ($forHakpen_opr as $row_opr): ?>
        <?php
          $id = $row_opr['id'];
          $title = $row_opr['title'] ?? 'Untitled';
          $price = $row_opr['price'] ?? '';
          $thumb = $row_opr['thumbnail'] ?? '';        
          $url = 'view_property2.php?id=' . urlencode($id);
        ?>
        <a class="recent-card" href="<?php echo f($url); ?>">
          <div class="thumb">
            <?php if ($thumb): ?>
              <img src="uploads/<?php echo f($thumb); ?>" alt="<?php echo f($title); ?>">
            <?php else: ?>
              <div class="no-thumb">No image</div>
            <?php endif; ?>
          </div>
          <div class="meta">
            <h3 class="title"><?php echo f($title); ?></h3>
            <p class="price"><?php echo number_format(f($price),0,',','.'); ?> TL </p>           
          </div>
        </a>
      <?php endforeach; endif; ?>
    </div>
  </section>





</div><?php }?>       <?php if (!empty($forYenipen)) { ?><div class="col-md-3">






  <section class="recent-section" style="text-align:center;font-size:13px;color:grey;">
  
    <div class="recent-grid">
	  <div class="orangebaslik" style="font-size:20px;"> <img src='assets/img/yenipen.png' height=30> Yenipen </div>
	  <br>
      <?php if (empty($forYenipen_opr)): ?>
        <p class="no-results">Yenipen Ürün <br> Bulunamadı</p>
      <?php else: foreach ($forYenipen_opr as $row_opr): ?>
        <?php
          $id = $row_opr['id'];
          $title = $row_opr['title'] ?? 'Untitled';
          $price = $row_opr['price'] ?? '';
          $thumb = $row_opr['thumbnail'] ?? '';        
          $url = 'view_property2.php?id=' . urlencode($id);
        ?>
        <a class="recent-card" href="<?php echo f($url); ?>">
          <div class="thumb">
            <?php if ($thumb): ?>
              <img src="uploads/<?php echo f($thumb); ?>" alt="<?php echo f($title); ?>">
            <?php else: ?>
              <div class="no-thumb">No image</div>
            <?php endif; ?>
          </div>
          <div class="meta">
            <h3 class="title"><?php echo f($title); ?></h3>
            <p class="price"><?php echo number_format(f($price),0,',','.'); ?> TL </p>           
          </div>
        </a>
      <?php endforeach; endif; ?>
    </div>
  </section>






</div><?php }?>       <?php if (!empty($forSchucon)) { ?><div class="col-md-3">





  <section class="recent-section" style="text-align:center;font-size:13px;color:grey;">
  
    <div class="recent-grid">
	  <div class="orangebaslik" style="font-size:20px;"> <img src='assets/img/saypen.png' height=30> Saypen </div>
	  <br>
      <?php if (empty($forSchucon_opr)): ?>
        <p class="no-results">Saypenn Ürün <br> Bulunamadı</p>
      <?php else: foreach ($forSchucon_opr as $row_opr): ?>
        <?php
          $id = $row_opr['id'];
          $title = $row_opr['title'] ?? 'Untitled';
          $price = $row_opr['price'] ?? '';
          $thumb = $row_opr['thumbnail'] ?? '';        
          $url = 'view_property2.php?id=' . urlencode($id);
        ?>
        <a class="recent-card" href="<?php echo f($url); ?>">
          <div class="thumb">
            <?php if ($thumb): ?>
              <img src="uploads/<?php echo f($thumb); ?>" alt="<?php echo f($title); ?>">
            <?php else: ?>
              <div class="no-thumb">No image</div>
            <?php endif; ?>
          </div>
          <div class="meta">
            <h3 class="title"><?php echo f($title); ?></h3>
            <p class="price"><?php echo number_format(f($price),0,',','.'); ?> TL </p>           
          </div>
        </a>
      <?php endforeach; endif; ?>
    </div>
  </section>





</div><?php }?>       <?php if (!empty($forKonopen)) { ?><div class="col-md-3">






  <section class="recent-section" style="text-align:center;font-size:13px;color:grey;">
  
    <div class="recent-grid">
	  <div class="orangebaslik" style="font-size:20px;"> <img src='assets/img/konopen.png' height=30> Konopen </div>
	  <br>
      <?php if (empty($forKonopen_opr)): ?>
        <p class="no-results">Konopen Ürün <br> Bulunamadı</p>
      <?php else: foreach ($forKonopen_opr as $row_opr): ?>
        <?php
          $id = $row_opr['id'];
          $title = $row_opr['title'] ?? 'Untitled';
          $price = $row_opr['price'] ?? '';
          $thumb = $row_opr['thumbnail'] ?? '';        
          $url = 'view_property2.php?id=' . urlencode($id);
        ?>
        <a class="recent-card" href="<?php echo f($url); ?>">
          <div class="thumb">
            <?php if ($thumb): ?>
              <img src="uploads/<?php echo f($thumb); ?>" alt="<?php echo f($title); ?>">
            <?php else: ?>
              <div class="no-thumb">No image</div>
            <?php endif; ?>
          </div>
          <div class="meta">
            <h3 class="title"><?php echo f($title); ?></h3>
            <p class="price"><?php echo number_format(f($price),0,',','.'); ?> TL </p>           
          </div>
        </a>
      <?php endforeach; endif; ?>
    </div>
  </section>

  
</div><?php }?> 




</div><!-- row kapatma -->

  
</div>

<!-- Minimal inline styles. You can move these to your CSS file -->
<style>
<!--
.recently-added-wrapper { margin: 1rem auto; max-width:1200px; padding: 0 1rem; }
.recent-section { margin-bottom: 1rem;}
.recent-section h2 { font-size: 1.35rem; margin: 0 0 0.75rem; }
.recent-grid { display:grid; padding:0 10px; grid-template-columns: repeat(auto-fill,minmax(160px,1fr)); gap:1rem;}
.recent-card { display:block; border:1px solid #e6e6e6; border-radius:6px; overflow:hidden; text-decoration:none; color:inherit; background:#fff; }
.recent-card .thumb { width:100%;padding:10px;height:120px;background:#f5f5f5; }
.recent-card .thumb img { width:100%; height:120px; object-fit:cover; display:block;border:0px solid red; }
.recent-card .no-thumb { color:#777; padding:0.75rem; }
.recent-card .meta { padding:0.6rem 0.8rem;border:0px solid red;height:4.5rem; }
.recent-card .title { margin:0 0 .35rem; font-size:0.70rem; }
.recent-card .price { margin:0 0 .35rem; font-weight:500;font-size:14px; }
.recent-card .info { margin:0; color:#666; font-size:0.9rem; }
@media (max-width:480px) { .recent-card .thumb { height:120px; } }
-->
</style>