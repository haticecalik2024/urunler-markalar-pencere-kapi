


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
require_once __DIR__ . '/functions.php';
$id = $_GET['id'] ?? null;
if (!$id) { header('Location: index.php'); exit; }
$prop = find_property($pdo, $id);
if (!$prop) { flash_set('error','Ürün bulunmadı.'); header('Location: index.php'); exit; }
$images = get_property_images($pdo, $id);
include 'header.php';
?>



 
<div style="background-color:white;height:100vh;">

<h2 style="margin:110px 0px 30px 0;"><?= h($prop['title']) ?></h2>


<div class="row">
<div class="col-md-7" style="border:0px solid green;">


 <center>
<div class="column galleries-set1">
<div id="gallery2" class="gallery">	


<?php if (!empty($images)): ?>
  <div class="gallery">
    <?php foreach ($images as $img):
        $thumbFile = 'uploads/thumb_' . $img['filename'];
        $fullFile = 'uploads/' . $img['filename'];
        $thumbExists = is_file(__DIR__ . '/' . $thumbFile);
        $thumbSrc = $thumbExists ? $thumbFile : $fullFile;
    ?>
      <a href="<?= h($fullFile) ?>" rel='lightbox[gallery2]' title='<?= h($prop['title']) ?>'>
        <img src="<?= h($thumbSrc) ?>" alt="<?= h($img['original_name']) ?>" class="thumb">
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>





</div><!-- /gallery2 -->
</div><!--  /columns -->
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



</div>
<div class="col-md-5" style="border:0px solid red;">

<br>
<p>
<?php if ($user): ?>
  <a href="urun-duzenle.php?id=<?= $prop['id'] ?>"><span style="color:green;font-size:18px;font-weight:400;">Düzenle</span></a>
  <a href="urun-sil.php?id=<?= $prop['id'] ?>" onclick="return confirm('Ürün Silinsin mi?')"><span style="color:red;font-size:18px;font-weight:400;">Sil</span></a>
<?php endif; ?>  
  <a href="index.php"><span style="color:#1E88E5;font-size:18px;font-weight:400;">Listeye Dön</span></a>
</p>

<p><strong>Id:</strong> <?= h($prop['id'] ?? '—') ?></p>
<p><strong>Başlık:</strong> <?= h($prop['title'] ?? '—') ?></p>
<p><strong>Kategori:</strong> <?= h($prop['category'] ?? '—') ?></p>
<p><strong>Renk:</strong> <?= h($prop['renkler'] ?? '—') ?></p>
<p><strong>Fiyat:</strong>  <?= number_format($prop['price'],0,',','.'); ?> TL </p>
<p><strong>Marka:</strong> <?= h($prop['marka']) ?></p>
<?php if ($user): ?><p><strong>Durumu:</strong> <?= h($prop['status']) ?></p><?php endif; ?>
<p><strong>Teknik Bilgi:</strong> <?= h($prop['teknikbilgi']) ?></p>
<!--<p><strong>Satış/Servis Sorumlusu:</strong> <?= h($prop['agent_name'] ?: '—') ?></p>-->
<?php if ($user): ?><p><strong>Ekleme Tarihi:</strong> <?= h($prop['created_at'] ?? '—') ?></p>
<p><strong>Güncelleme Tarihi:</strong> <?= h($prop['updated_at'] ?? '—') ?></p>
<p><strong>Vitrin (Öne Çıkanlar):</strong> <?= h($prop['slide']) ?></p> <?php endif; ?>
<p><strong>Fırsat:</strong> <?= h($prop['firsat']) ?></p>
<hr>
<p><?= nl2br(h($prop['description'])) ?></p>


</div>
</div>


</div>



<?php include 'footer.php'; ?>