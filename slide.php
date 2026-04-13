<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <title>Full Width Responsive Hero Slider with Responsive Slider Navigation</title>
    <link rel="stylesheet" href="./slide-style.css">
	<link href="https://fonts.googleapis.com/css2?family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">

  </head>
    <?php include_once "slide-veri.php"; ?>
  <body>
  <div class="hero" style="border:0px solid red;margin-top:-110px;">

 <?php foreach ($properties as $p): ?>
            <div class="hero-slide">
                <div class="image">

<?php

  $id = h($p['id']);
  $images = get_property_images($pdo, $id);
  
/* $dbh2 = new PDO("mysql:host=$hostname;dbname=$db; charset=utf8", $username, $password); */
$dbh2sorgu=$pdo->query("SELECT * FROM property_images where property_id=$id order by id desc limit 1");

if (is_array($dbh2sorgu) || is_object($dbh2sorgu))
{
    
foreach($dbh2sorgu as $row3) {
    ?>
	

	

                    <img src="uploads/<?php echo $row3['filename']; ?>">
<?php } } ?>
                </div>
                <div class="content-left">
                   <div style="color:#AF1315;text-shadow: 2px 2px #2C3E50;border-radius:10px;padding:10px;margin:10px;"><h2><a href="view_property2.php?id=<?= $p['id'] ?>" class="vitrinbaslik"> <?= h($p['title']) ?></a></h2>
				   
				   <br>
				   
				    <a href="view_property2.php?id=<?= $p['id'] ?>" target="_top">
                        <button class="button-solid" style="margin-top:40px;">
                            <p>Detaylar</p>
                        </button>
                    </a>
					
					</div>
                   
                   


                </div>
            </div>

      <?php endforeach; ?>




        </div>
    <script  src="./slide-script.js"></script>

  </body>
  
</html>
