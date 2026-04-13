<?php
// Server-side "Recently Added For Sale" and "Recently Added For Rent"
// Usage: include __DIR__ . '/recently-added.php' in your index.php
// Requires db.php (PDO $pdo)

require_once __DIR__ . '/db.php'; // adjust path if needed

// Configure: table and column names used below. Change if your schema differs.
$table = 'properties';
$cols = [
    'id' => 'id',
    'title' => 'title',
    'price' => 'price',   
    'created_at' => 'created_at', // timestamp column for ordering
];

// Helper to fetch last N listings for a given Turkish type label
function fetch_recent_by_type(PDO $pdo, string $table, array $cols, string $type, int $limit = 4) {
    $sql = sprintf(
        "SELECT %s, %s, %s FROM %s WHERE `type` = :type ORDER BY %s DESC LIMIT :limit",
        $cols['id'], $cols['title'], $cols['price'], 
        $table,
        $cols['created_at']
    );

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':type', $type, PDO::PARAM_STR);
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

$forSale = fetch_recent_by_type($pdo, $table, $cols, 'Satılık', 4);
$forRent = fetch_recent_by_type($pdo, $table, $cols, 'Kiralık', 4);
?>
<div class="recently-added-wrapper">
  <section class="recent-section">
    <h2>Son Eklenen Satılıklar </h2>
    <div class="recent-grid">
      <?php if (empty($forSale)): ?>
        <p class="no-results">No listings found.</p>
      <?php else: foreach ($forSale as $row): ?>
        <?php
          $id = $row[$cols['id']];
          $title = $row[$cols['title']] ?? 'Untitled';
          $price = $row[$cols['price']] ?? '';     
          // URL to listing detail — adjust if you use a different route
          $url = 'view_property2.php?id=' . urlencode($id);
        ?>
        <a class="recent-card" href="<?php echo e($url); ?>">
		
		
		
<?php

  $id = h($p['id']);
  $images = get_property_images($pdo, $id);
  
/* $dbh2 = new PDO("mysql:host=$hostname;dbname=$db; charset=utf8", $username, $password); */
$dbh2sorgu=$pdo->query("SELECT * FROM property_images where property_id=$id order by id desc limit 1");

if (is_array($dbh2sorgu) || is_object($dbh2sorgu))
{
    
foreach($dbh2sorgu as $row3) {
    ?>
	
	<img src=uploads/<?php echo $row3['filename']; ?> width="98%" style="object-fit:cover;height:70px;">
	
<?php } } ?>



       <!--   <div class="thumb">
            <?php if ($thumb): ?>
              <img src="<?php echo e($thumb); ?>" alt="<?php echo e($title); ?>">
            <?php else: ?>
              <div class="no-thumb">No image</div>
            <?php endif; ?>
          </div>-->
          <div class="meta">
            <h3 class="title"><?php echo e($title); ?></h3>
            <p class="price"><?php echo e($price); ?></p>
          
          </div>
        </a>
      <?php endforeach; endif; ?>
    </div>
  </section>

  <section class="recent-section">
    <h2>Son Eklenen Kiralıklar </h2>
    <div class="recent-grid">
      <?php if (empty($forRent)): ?>
        <p class="no-results">No listings found.</p>
      <?php else: foreach ($forRent as $row): ?>
        <?php
          $id = $row[$cols['id']];
          $title = $row[$cols['title']] ?? 'Untitled';
          $price = $row[$cols['price']] ?? '';       
          $url = 'view_property2.php?id=' . urlencode($id);
        ?>
        <a class="recent-card" href="<?php echo e($url); ?>">
		
				
<?php

  $id = h($p['id']);
  $images = get_property_images($pdo, $id);
  
/* $dbh2 = new PDO("mysql:host=$hostname;dbname=$db; charset=utf8", $username, $password); */
$dbh2sorgu=$pdo->query("SELECT * FROM property_images where property_id=$id order by id desc limit 1");

if (is_array($dbh2sorgu) || is_object($dbh2sorgu))
{
    
foreach($dbh2sorgu as $row3) {
    ?>
	
<img src=uploads/<?php echo $row3['filename']; ?> width="98%" style="object-fit:cover;height:70px;">
	
<?php } } ?>


          <!--<div class="thumb">
            <?php if ($thumb): ?>
              <img src="<?php echo e($thumb); ?>" alt="<?php echo e($title); ?>">
            <?php else: ?>
              <div class="no-thumb">No image</div>
            <?php endif; ?>
          </div>-->
          <div class="meta">
            <h3 class="title"><?php echo e($title); ?></h3>
            <p class="price"><?php echo e($price); ?></p>
        
          </div>
        </a>
      <?php endforeach; endif; ?>
    </div>
  </section>
</div>

<!-- Minimal inline styles. You can move these to your CSS file -->
<style>
.recently-added-wrapper { margin: 2rem auto; max-width:1200px; padding: 0 1rem; }
.recent-section { margin-bottom: 2rem; }
.recent-section h2 { font-size: 1.35rem; margin: 0 0 0.75rem; }
.recent-grid { display:grid; grid-template-columns: repeat(auto-fill,minmax(230px,1fr)); gap:1rem; }
.recent-card { display:block; border:1px solid #e6e6e6; border-radius:6px; overflow:hidden; text-decoration:none; color:inherit; background:#fff; }
.recent-card .thumb { width:100%; height:150px; background:#f5f5f5; display:flex; align-items:center; justify-content:center; overflow:hidden; }
.recent-card .thumb img { width:100%; height:100%; object-fit:cover; display:block; }
.recent-card .no-thumb { color:#777; padding:0.75rem; }
.recent-card .meta { padding:0.6rem 0.8rem; }
.recent-card .title { margin:0 0 .35rem; font-size:1rem; }
.recent-card .price { margin:0 0 .35rem; font-weight:700; }
.recent-card .info { margin:0; color:#666; font-size:0.9rem; }
@media (max-width:480px) { .recent-card .thumb { height:120px; } }
</style>