<style type="text/css">
		/* jQuery lightBox plugin - Gallery thumbnails styles */
		* {
			-webkit-box-sizing: border-box;
			-moz-box-sizing: border-box;
			box-sizing: border-box;
			border-radius: 0px;
		}
		#lightbox-container-image-data-box,
		.gallery img {
			/* Revert to default box-sizing for the data-box and the images */
			-webkit-box-sizing: content-box;
			-moz-box-sizing: content-box;
			box-sizing: content-box;
			 border: 1px solid #ddd;
  border-radius: 0px;
  padding: 5px;
  box-shadow: 0 0 2px 1px rgba(196, 196, 196, 0.5);
		}
		.gallery {
			background-color: transparent;
			padding: 10px;
			width: 100%;
		}
		.gallery ul {
		    list-style: none;
			padding: 0;
			margin: 0;
		}
		.gallery ul li { display: inline; }
		.gallery ul img {
			border-style: solid;
			border-color: #444;
			border-width: 5px 5px 20px;
		}
		.gallery ul a {
			text-decoration: none;
		}
		.gallery ul a:hover img {
			border-color: #fff;
			color: #fff;
		}
		.gallery ul a:hover { color: #fff; }
		.columns:before,
		.columns:after {
			content: " ";
			display: table;
		}
		.columns:after {
			clear: both;
		}
		.columns {
			*zoom: 1;
			margin-left: -25px;
			margin-right: -25px;
		}
		
	</style>
	<!-- Add jQuery lightBox plugin stylesheet in the <head>. This styles the lightbox itself, not your gallery thumbnails. -->
	<link rel="stylesheet" type="text/css" href="css/jquery.lightbox.css" media="screen" />
	
	
	
	
	<?php
require 'config-hizmetler.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: hizmetler.php');
    exit;
}

$id = (int)$_GET['id'];

// Hizmet bilgilerini getir
$stmt = $pdo->prepare("SELECT * FROM services WHERE id = ? AND status = 'active'");
$stmt->execute([$id]);
$service = $stmt->fetch();

if (!$service) {
    header('Location: hizmetler.php');
    exit;
}


// Galeri resimlerini getir
$galleryStmt = $pdo->prepare("SELECT * FROM service_gallery WHERE service_id = ? ORDER BY display_order ASC");
$galleryStmt->execute([$id]);
$gallery = $galleryStmt->fetchAll();
?>


<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($service['title']); ?> - Hizmetler</title>
    <link rel="stylesheet" href="hizmetler-style.css">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	   <!-- <link rel="stylesheet" href="all.min.css"> -->
    <!-- Lightbox CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css"> 
	   <!-- <link rel="stylesheet" href="lightbox.min.css"> -->
</head>

<body>


    <div class="container">
        <a href="hizmetler.php" class="btn-back"><i class="fas fa-arrow-left"></i> Geri Dön</a>

        <div class="detail-header">
            <h1><?php echo htmlspecialchars($service['title']); ?></h1>
            <img src="images/thumb/<?php echo htmlspecialchars($service['thumbnail_image']); ?>" 
                 alt="<?php echo htmlspecialchars($service['title']); ?>" class="detail-main-image">
        </div>

        <div class="detail-content">
            <div class="long-description">
                <?php echo nl2br(htmlspecialchars($service['long_description'])); ?>
            </div>
        </div>



        <!-- Galeri Resimleri -->
 <center>
<div class="column galleries-set1">
<div id="gallery2" class="gallery">	 


        <?php if (!empty($gallery)): ?>
            <div class="gallery-section">
                <h2>Galeri</h2>
                <div class="gallery-grid">
                    <?php foreach ($gallery as $image): ?>
                        <div class="gallery-item">
                            <a href="images/gallery/<?php echo htmlspecialchars($image['image_path']); ?>" 
                               data-lightbox="service-gallery" 
                               data-title="<?php echo htmlspecialchars($image['image_title']); ?>">
                                <img src="images/gallery/<?php echo htmlspecialchars($image['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($image['image_title']); ?>">
                                <div class="gallery-overlay">
                                    <i class="fas fa-search-plus"></i>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>


</div><!-- /gallery2 -->
</div><!-- /columns -->
</center>



<script type="text/javascript" src="js/jquery.1.2.3.js"></script>
<script type="text/javascript">jQuery.noConflict();</script> 
<!-- Add jQuery lightBox plugin script to the end of the DOM -->
<!-- Make sure there is a jQuery framework, loaded, before the plugin script loads -->
<script type="text/javascript" src="js/jquery.lightbox.min.js"></script>
<!-- Activate the jQuery lightBox plugin -->
<script type="text/javascript">
var $cakisma =  jQuery.noConflict();

$cakisma(function() {
	// When DOM is ready, attach the lightBox to the proper elements

	// Left column
	$cakisma('.galleries-set1 .gallery a').lightBox();

	// Right column
	$cakisma('#gallery4 a').lightBox();
	$cakisma('#gallery5 a').lightBox();
	$cakisma('#gallery6 a').lightBox();
});
</script>




    <!-- Lightbox JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script> 
	  <!--    <script src="lightbox.min.js"></script> -->
	  
	  
	  
	  
	




</body>
</html>