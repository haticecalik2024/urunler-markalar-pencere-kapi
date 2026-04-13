<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Örnek Kapı Pencere Şirketi </title>
    <link rel="stylesheet" href="hizmetler-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>


<?php
include 'header.php';
?>
	
	
<div class="container">


<h2 style="color: #2980b9;">Hizmetler</h2>





<?php
require 'config-hizmetler.php';

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 6;
$offset = ($page - 1) * $limit;

try {
    // Toplam hizmet sayısını getir
    $countStmt = $pdo->query("SELECT COUNT(*) as total FROM services WHERE status = 'active'");
    $total = $countStmt->fetch()['total'];
    $pages = ceil($total / $limit);

    // Hizmetleri getir - LIMIT ve OFFSET parametreleri doğrudan sayı olarak eklenmeli
    $stmt = $pdo->prepare("SELECT * FROM services WHERE status = 'active' ORDER BY created_at DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset);
    $stmt->execute();
    $services = $stmt->fetchAll();
    
} catch (PDOException $e) {
    die('Veritabanı Hatası: ' . $e->getMessage());
}
?>


<body>
    <div class="container">

        

        <div class="services-grid">
            <?php if (!empty($services)): ?>
                <?php foreach ($services as $service): ?>
                    <div class="service-card">
                        <div class="service-image">
                            <img src="images/thumb/<?php echo htmlspecialchars($service['thumbnail_image']); ?>" 
                                 alt="<?php echo htmlspecialchars($service['title']); ?>">
                        </div>
                        <div class="service-content">
                            <a href="hizmetler-detail.php?id=<?php echo $service['id']; ?>" class="service-title">
                                <?php echo htmlspecialchars($service['title']); ?>
                            </a>
                            <p class="service-description" style="min-height:100px;">
                                <?php echo htmlspecialchars(substr($service['short_description'], 0, 150)) . '...'; ?>
                            </p>
                            <a href="hizmetler-detail.php?id=<?php echo $service['id']; ?>" class="btn-read-more">
                                Devamını Oku <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; grid-column: 1/-1;">
                    <p style="color: #666; font-size: 1.1rem;">Henüz hizmet eklenmemiştir.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sayfalama -->
        <?php if ($pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=1" class="page-link">İlk</a>
                    <a href="?page=<?php echo $page - 1; ?>" class="page-link">Önceki</a>
                <?php endif; ?>

                <?php 
                // Sayfa numaralarını akıllı şekilde göster
                $start = max(1, $page - 2);
                $end = min($pages, $page + 2);
                
                if ($start > 1): ?>
                    <span class="page-link">...</span>
                <?php endif; ?>
                
                <?php for ($i = $start; $i <= $end; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" 
                       class="page-link <?php echo $i == $page ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($end < $pages): ?>
                    <span class="page-link">...</span>
                <?php endif; ?>

                <?php if ($page < $pages): ?>
                    <a href="?page=<?php echo $page + 1; ?>" class="page-link">Sonraki</a>
                    <a href="?page=<?php echo $pages; ?>" class="page-link">Son</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>


</div> <!-- contaier kapatma-->


<?php include 'footer.php'; ?>