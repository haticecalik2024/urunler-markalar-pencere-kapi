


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
$id_servis = $_GET['id_servis'] ?? null;
if (!$id_servis) { header('Location: servis-bolgeleri.php'); exit; }
$prop = find_servis($pdo, $id_servis);
if (!$prop) { flash_set('error','Servis Bölgesi bulunamadı.'); header('Location: servis-bolgeleri.php'); exit; }
include 'header.php';
?>



 
<div class="container" style="background-color:white;height:100vh;">

<h2 style="margin:110px 0px 30px 0;"><?= h($prop['province']) ?> --> <?= h($prop['district']) ?> --> <?= h($prop['neighborhood']) ?> </h2>


<div class="row">

<div class="col-md-12" style="border:0px solid red;">

<br>
<p>
<?php if ($user): ?>
  <a href="servis-bolgeleri_edit.php?id_servis=<?= $prop['id_servis'] ?>"><span style="color:green;font-size:18px;font-weight:400;">Düzenle</span></a>
  <a href="servis_bolgeleri_delete.php?id_servis=<?= $prop['id_servis'] ?>" onclick="return confirm('Servis bölgesi silinsin mi?')"><span style="color:red;font-size:18px;font-weight:400;">Sil</span></a>
<?php endif; ?>  
  <a href="servis-bolgeleri.php"><span style="color:#1E88E5;font-size:18px;font-weight:400;">Listeye Dön</span></a>
</p>

<!--<p><strong>Id:</strong> <?= h($prop['id_servis'] ?? '—') ?></p>-->
<p><strong>Satış:</strong> <?= h($prop['satis'] ?? '—') ?></p>
<p><strong>Servis:</strong> <?= h($prop['servis'] ?? '—') ?></p>
<p><strong>Montaj:</strong> <?= h($prop['montaj'] ?? '—') ?></p>
<p><strong>Minimum Servis Ücreti:</strong>  <?= number_format($prop['min_servis_ucreti'],0,',','.'); ?> TL </p>
<p><strong>Minimum Montaj Ücreti:</strong> <?= number_format($prop['min_montaj_ucreti'],0,',','.'); ?> TL </p>
<p><strong>Satış/Servis Sorumlusu:</strong> <?= h($prop['agent_name'] ?: '—') ?></p>

<p><strong>Şehir:</strong> <?= h($prop['province']) ?></p>
<p><strong>İlçe:</strong> <?= h($prop['district']) ?></p>
<p><strong>Mahalle:</strong> <?= h($prop['neighborhood']) ?></p>
<p><strong>Durum:</strong> <?= h($prop['durum'] ?? '—') ?></p>
<p style="font-size:11px;font-family:calibri;color:grey;"><strong>Oluşturulma:</strong>

<?php 
$oDate = new DateTime(h($prop['created_at'] ?: '—'));
/* $sDate = $oDate->format("Y-m-d H:i:s"); */ 
$o2Date = $oDate->format("Y-m-d");
?>
<?/*= h($p['created_at'] ?: '—') */ ?>
<?php echo $o2Date; ?>

<!--<?/*= h($prop['created_at'] ?? '—')*/ ?>-->

</p>
<p style="font-size:11px;font-family:calibri;color:grey;"><strong>Güncelleme:</strong>

<?php 
$gDate = new DateTime(h($prop['updated_at'] ?: '—'));
/* $sDate = $oDate->format("Y-m-d H:i:s"); */ 
$g2Date = $gDate->format("Y-m-d");
?>
<?/*= h($p['updated_at'] ?: '—') */ ?>
<?php echo $g2Date; ?>

<!--<?/*= h($prop['updated_at'] ?? '—')*/ ?>-->
</p>
<hr>
<p><strong>Notlar:</strong> <?= h($prop['notlar'] ?? '—') ?></p>






</div>
</div>


</div>



<?php include 'footer.php'; ?>