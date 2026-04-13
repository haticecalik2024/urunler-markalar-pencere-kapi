<?php
require_once __DIR__ . '/functions.php';
$user = get_user();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= h(APP_NAME) ?></title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="boots.css">  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  
  <link href="https://fonts.googleapis.com/css2?family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">
  
    <link rel="stylesheet" href="menu-styles.css">
  
  
  
  	<link href="https://fonts.googleapis.com/css2?family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">
	
<!--	
	<style>
.d-1 {
  --c: #1095c1; /* the color */
  --b: .03em;    /* border length*/
  --d: 20px;    /* the cube depth */
  padding:20px;

 
  
  --_s: calc(var(--d) + var(--b));
  
  color: var(--c);
  border: solid #0000;
  border-width: var(--b) var(--b) var(--_s) var(--_s);
  background:
    conic-gradient(at left var(--d)  bottom var(--d),
      #0000 90deg, rgb(255 255 255 /0.3) 0 225deg,rgb(255 255 255 /0.6) 0) border-box,
    conic-gradient(at left var(--_s) bottom var(--_s),
      #0000 90deg,var(--c) 0) 0 100%/calc(100% - var(--b)) calc(100% - var(--b))  border-box;
  transform: translate(calc(var(--d)/-1),var(--d));
  clip-path: 
    polygon(
     var(--d) 0%, 
     var(--d) 0%, 
     100% 0%, 
     100% calc(100% - var(--d)),
     100% calc(100% - var(--d)),
     var(--d) calc(100% - var(--d))
    );
  transition: 0.5s;
}
.d-1:hover {
  transform: translate(0,0);
  clip-path: 
    polygon(
     0% var(--d), 
     var(--d) 0%, 
     100% 0%, 
     100% calc(100% - var(--d)), 
     calc(100% - var(--d)) 100%, 
     0% 100%
   );
}

.d-2 {
  --c: #FB8C0F; /* the color */
  --b: .03em;  /* border length*/
  --d: 20px;    /* the cube depth */
    padding:7px;

	
	
  --_s: calc(var(--d) + var(--b));
  color: var(--c);
  border: solid #0000;
  border-width: var(--b) var(--_s) var(--_s) var(--b);
  background:
    conic-gradient(from -90deg at right var(--d)  bottom var(--d),
      #0000 90deg, rgb(255 255 255 /0.3) 0 225deg,rgb(255 255 255 /0.6) 0) border-box,
    conic-gradient(at right var(--_s) bottom var(--_s),
      var(--c) 270deg,#0000 0) 100% 100%/calc(100% - var(--b)) calc(100% - var(--b))  border-box;
  transform: translate(var(--d),var(--d));
  clip-path: 
    polygon(
      0% 0%,
      calc(100% - var(--d)) 0%,
      calc(100% - var(--d)) 0%,
      calc(100% - var(--d)) calc(100% - var(--d)),
      0 calc(100% - var(--d)),
      0 calc(100% - var(--d))
    );
  transition: 0.5s;
}
.d-2:hover {
  transform: translate(0,0);
  clip-path: 
    polygon(
      0% 0%,
      calc(100% - var(--d)) 0%,
      100% var(--d),
      100% 100%,
      var(--d) 100%,
      0 calc(100% - var(--d))
    );
}

/*
body {
  height: 100vh;
  margin: 0;
  display: grid;
  grid-template-columns: auto auto;
  gap: 20px;
  place-content: center;
  align-items: center;
}
*/


h4 {
  font-family: system-ui, sans-serif;
  font-size: 1.3rem;
  margin:0; 
  cursor: pointer;
  padding: 0 .1em;
}

h5 {
  font-family: system-ui, sans-serif;
  font-size: 1.3rem;
  margin:0; 
  cursor: pointer;
  padding: 0 .02em;
}
</style>
-->





<style>
.image-container {
  width: 100%;
  height: 560px;
  border: 0px solid black;
  margin-bottom: 0px;
}

.image-container img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
</style>



<style>
.dikeyyazi {
writing-mode: tb-rl;
filter: flipv fliph;
font-size:68px;
/* font-family: system-ui, sans-serif;  */
 font-family: "Alumni Sans Pinstripe", sans-serif;
  font-weight: 400;
  font-style: normal;
text-align:center;
display:flex; align-items:center; justify-content: center;
width:100%;
margin-top:50px;
height:450px;
color:#4FB1D1;
}

</style>



<style>
.card {
  width: 180px;
  height: 90px;
  margin: 1rem auto;
  perspective: 1000px;
  cursor: pointer;
  border:1px solid lightgrey;
  padding:4px;
  border-radius:10px;
}

.card-inner {
  position: relative;
  width: 100%;
  height: 100%;
  transition: transform 0.6s;
  transform-style: preserve-3d;
}

.card:hover .card-inner {
  transform: rotateY(180deg);
}

.card-front,
.card-back {
  position: absolute;
  width: 100%;
  height: 100%;
  backface-visibility: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 0.5rem; 
}

.card-front {
  background: white;
  border: 1px solid #e5e7eb;
  text-transform: uppercase;
}

.card-back {
  background: #2C3E50;
  color: white;
  transform: rotateY(180deg);
  text-transform: uppercase;
}

<!--
a.cardlink:link { color: #2C3E50; }    /* Ziyaret edilmemiş */
a.cardlink:visited { color: #2C3E50; } /* Ziyaret edilmiş */
a.cardlink:hover { color: white; }    /* Üzerine gelince */
a.cardlink:active { color: white; } /* Tıklanma anı */
-->


</style>






<style>
.card-marka {
  width: 180px;
  height: 60px;
  margin: 1rem auto;
  perspective: 1000px;
  cursor: pointer;
  border:1px solid lightgrey;
  padding:4px;
  border-radius:10px;
}

.card-inner-marka {
  position: relative;
  width: 100%;
  height: 100%;
  transition: transform 0.6s;
  transform-style: preserve-3d;
}

.card-marka:hover .card-inner-marka {
  transform: rotateY(180deg);
}

.card-marka-front,
.card-marka-back {
  position: absolute;
  width: 100%;
  height: 100%;
  backface-visibility: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 0.5rem; 
}

.card-marka-front {
  background: white;
  border: 1px solid #e5e7eb;
  text-transform: uppercase;
}

.card-marka-back {
  background: #2C3E50;
  color: white;
  transform: rotateY(180deg);
  text-transform: uppercase;
}
</style>



<link href="https://fonts.googleapis.com/css2?family=Alumni+Sans+Pinstripe:ital@0;1&family=Birthstone&family=Qwitcher+Grypen:wght@400;700&display=swap" rel="stylesheet">

</head>
<body>
  <header>
  
  
  <!--
    <div class="container">
      <h1><a href="index.php"><?= h(APP_NAME) ?></a></h1>
      <nav>
        <a href="index.php">Anasayfa</a>	  
		<a href="hakkimizda.php">Hakkımızda</a>      
		<a href="kiralik.php">Ürünler </a>
		<a href="satilik.php">Hizmetler</a>
		<a href="arsa.php">Danışmanlık </a>		
         <?php if ($user): ?>
   	    <a href="servis-montaj-sorumlusu.php">Kullanıcılar</a>
		 <?php endif; ?>
		<a href="iletisim.php">İletişim</a>		
        <?php if ($user): ?>
        <a href="urun-ekle.php">Ürün Ekle</a>		
          <span class="muted">Merhaba, <?= h($user['username']) ?></span>
          <a href="logout.php">Çıkış</a>
        <?php else: ?>
          <a href="login.php">Giriş</a>
          <a href="register.php">Kayıt Ol</a>
        <?php endif; ?>
      </nav>
    </div>
	-->
	
	






    <nav class="navbar" style="width:100%;">
        <div class="navbar-container">
            <div class="navbar-brand">
               <a href="index.php"> <table style="margin-top:-20px;"><tr><td><img src="images/logo.png" height="70"></td><td style="display:flex; align-items:center; justify-content: center;margin-top:20px;
"><?= h(APP_NAME) ?></td></table></a>
            </div>
            
            <!-- Hamburger Menu Button -->
            <button class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <!-- Navigation Menu -->
            <ul class="nav-menu" id="navMenu">
                <li class="nav-item">
                    <a href="index.php" class="nav-link">Anasayfa</a>
                </li>
                
				 <li class="nav-item">
                    <a href="hakkimizda.php" class="nav-link">Hakkımızda</a>
                </li>
				
	
				 <li class="nav-item dropdown">
                    <a href="urungetir-hepsi.php" class="nav-link dropdown-toggle">Ürünler  <span class="arrow">▼</span> </a>
					
					<ul class="dropdown-menu">     


					
						<!-- Pensa Listele Başla -->
						<li class="dropdown-submenu">
                            <a href="urungetir.php?markagetir=Pensa" class="submenu-toggle">
                               <img src="assets/img/pensa.png" width="40"> Pensa
                                <span class="arrow">▼</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="urungetir.php?markagetir=Pensa&kategorigetir=Kapı">Kapı</a></li>
                                <li><a href="urungetir.php?markagetir=Pensa&kategorigetir=Pencere">Pencere</a></li>
                              <!--  <li class="dropdown-submenu">
                                    <a href="#leather-bags">
                                        Leather Bags
                                    </a>
                                    <ul class="submenu">
                                        <li><a href="#shoulder-bags">Shoulder Bags</a></li>
                                        <li><a href="#tote-bags">Tote Bags</a></li>
                                        <li><a href="#backpacks">Backpacks</a></li>
                                    </ul>
                                </li>-->
                                <li><a href="urungetir.php?markagetir=Pensa&kategorigetir=Duşakabin">Duşakabin</a></li>
								<li><a href="urungetir.php?markagetir=Pensa&kategorigetir=Cambalkon">Cambalkon</a></li>
								<li><a href="urungetir.php?markagetir=Pensa&kategorigetir=Sineklik">Sineklik</a></li>
                            </ul>
                        </li>
						<!-- Pensa Listele Son -->

						
						
						
						
						<!-- Nanopen Listele Başla -->
						<li class="dropdown-submenu">
                            <a href="urungetir.php?markagetir=Nanopen" class="submenu-toggle">
                               <img src="assets/img/nanopen.png" width="40"> Nanopen
                                <span class="arrow">▼</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="urungetir.php?markagetir=Nanopen&kategorigetir=Kapı">Kapı</a></li>
                                <li><a href="urungetir.php?markagetir=Nanopen&kategorigetir=Pencere">Pencere</a></li>
                              <!--  <li class="dropdown-submenu">
                                    <a href="#leather-bags">
                                        Leather Bags
                                    </a>
                                    <ul class="submenu">
                                        <li><a href="#shoulder-bags">Shoulder Bags</a></li>
                                        <li><a href="#tote-bags">Tote Bags</a></li>
                                        <li><a href="#backpacks">Backpacks</a></li>
                                    </ul>
                                </li>-->
                                <li><a href="urungetir.php?markagetir=Nanopen&kategorigetir=Duşakabin">Duşakabin</a></li>
								<li><a href="urungetir.php?markagetir=Nanopen&kategorigetir=Cambalkon">Cambalkon</a></li>
								<li><a href="urungetir.php?markagetir=Nanopen&kategorigetir=Sineklik">Sineklik</a></li>
                            </ul>
                        </li>
						<!-- Nanopen Listele Son -->
						
						
						
		

						<!-- Süratpen Listele Başla -->
						<li class="dropdown-submenu">
                            <a href="urungetir.php?markagetir=Süratpen" class="submenu-toggle">
                               <img src="assets/img/suratpen.png" width="40"> Süratpen
                                <span class="arrow">▼</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="urungetir.php?markagetir=Süratpen&kategorigetir=Kapı">Kapı</a></li>
                                <li><a href="urungetir.php?markagetir=Süratpen&kategorigetir=Pencere">Pencere</a></li>
                              <!--  <li class="dropdown-submenu">
                                    <a href="#leather-bags">
                                        Leather Bags
                                    </a>
                                    <ul class="submenu">
                                        <li><a href="#shoulder-bags">Shoulder Bags</a></li>
                                        <li><a href="#tote-bags">Tote Bags</a></li>
                                        <li><a href="#backpacks">Backpacks</a></li>
                                    </ul>
                                </li>-->
                                <li><a href="urungetir.php?markagetir=Süratpen&kategorigetir=Duşakabin">Duşakabin</a></li>
								<li><a href="urungetir.php?markagetir=Süratpen&kategorigetir=Cambalkon">Cambalkon</a></li>
								<li><a href="urungetir.php?markagetir=Süratpen&kategorigetir=Sineklik">Sineklik</a></li>
                            </ul>
                        </li>
						<!-- Süratpen Listele Son -->



						
						
 

 						<!-- Sagepen Listele Başla -->
						<li class="dropdown-submenu">
                            <a href="urungetir.php?markagetir=Sagepen" class="submenu-toggle">
                               <img src="assets/img/sagepen.png" width="40"> Sagepen
                                <span class="arrow">▼</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="urungetir.php?markagetir=Sagepen&kategorigetir=Kapı">Kapı</a></li>
                                <li><a href="urungetir.php?markagetir=Sagepen&kategorigetir=Pencere">Pencere</a></li>
                              <!--  <li class="dropdown-submenu">
                                    <a href="#leather-bags">
                                        Leather Bags
                                    </a>
                                    <ul class="submenu">
                                        <li><a href="#shoulder-bags">Shoulder Bags</a></li>
                                        <li><a href="#tote-bags">Tote Bags</a></li>
                                        <li><a href="#backpacks">Backpacks</a></li>
                                    </ul>
                                </li>-->
                                <li><a href="urungetir.php?markagetir=Sagepen&kategorigetir=Duşakabin">Duşakabin</a></li>
								<li><a href="urungetir.php?markagetir=Sagepen&kategorigetir=Cambalkon">Cambalkon</a></li>
								<li><a href="urungetir.php?markagetir=Sagepen&kategorigetir=Sineklik">Sineklik</a></li>
                            </ul>
                        </li>
						<!-- Sagepen Listele Son -->
						
						
						
						




 						<!-- Hakpen Listele Başla -->
						<li class="dropdown-submenu">
                            <a href="urungetir.php?markagetir=Hakpen" class="submenu-toggle">
                              <img src="assets/img/hakpen.png" width="40"> Hakpen
                                <span class="arrow">▼</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="urungetir.php?markagetir=Hakpen&kategorigetir=Kapı">Kapı</a></li>
                                <li><a href="urungetir.php?markagetir=Hakpen&kategorigetir=Pencere">Pencere</a></li>
                              <!--  <li class="dropdown-submenu">
                                    <a href="#leather-bags">
                                        Leather Bags
                                    </a>
                                    <ul class="submenu">
                                        <li><a href="#shoulder-bags">Shoulder Bags</a></li>
                                        <li><a href="#tote-bags">Tote Bags</a></li>
                                        <li><a href="#backpacks">Backpacks</a></li>
                                    </ul>
                                </li>-->
                                <li><a href="urungetir.php?markagetir=Hakpen&kategorigetir=Duşakabin">Duşakabin</a></li>
								<li><a href="urungetir.php?markagetir=Hakpen&kategorigetir=Cambalkon">Cambalkon</a></li>
								<li><a href="urungetir.php?markagetir=Hakpen&kategorigetir=Sineklik">Sineklik</a></li>
                            </ul>
                        </li>
						<!-- Hakpen Listele Son -->
						
						
						


 						<!-- Yenipen Listele Başla -->
						<li class="dropdown-submenu">
                            <a href="urungetir.php?markagetir=Yenipen" class="submenu-toggle">
                               <img src="assets/img/yenipen.png" width="40"> Yenipen
                                <span class="arrow">▼</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="urungetir.php?markagetir=Yenipen&kategorigetir=Kapı">Kapı</a></li>
                                <li><a href="urungetir.php?markagetir=Yenipen&kategorigetir=Pencere">Pencere</a></li>
                              <!--  <li class="dropdown-submenu">
                                    <a href="#leather-bags">
                                        Leather Bags
                                    </a>
                                    <ul class="submenu">
                                        <li><a href="#shoulder-bags">Shoulder Bags</a></li>
                                        <li><a href="#tote-bags">Tote Bags</a></li>
                                        <li><a href="#backpacks">Backpacks</a></li>
                                    </ul>
                                </li>-->
                                <li><a href="urungetir.php?markagetir=Yenipen&kategorigetir=Duşakabin">Duşakabin</a></li>
								<li><a href="urungetir.php?markagetir=Yenipen&kategorigetir=Cambalkon">Cambalkon</a></li>
								<li><a href="urungetir.php?markagetir=Yenipen&kategorigetir=Sineklik">Sineklik</a></li>
                            </ul>
                        </li>
						<!-- Yenipen Listele Son -->



						


 						<!-- Saypen Listele Başla -->
						<li class="dropdown-submenu">
                            <a href="urungetir.php?markagetir=Saypen" class="submenu-toggle">
                               <img src="assets/img/saypen.png" width="40"> Saypen
                                <span class="arrow">▼</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="urungetir.php?markagetir=Saypen&kategorigetir=Kapı">Kapı</a></li>
                                <li><a href="urungetir.php?markagetir=Saypen&kategorigetir=Pencere">Pencere</a></li>
                              <!--  <li class="dropdown-submenu">
                                    <a href="#leather-bags">
                                        Leather Bags
                                    </a>
                                    <ul class="submenu">
                                        <li><a href="#shoulder-bags">Shoulder Bags</a></li>
                                        <li><a href="#tote-bags">Tote Bags</a></li>
                                        <li><a href="#backpacks">Backpacks</a></li>
                                    </ul>
                                </li>-->
                                <li><a href="urungetir.php?markagetir=Saypen&kategorigetir=Duşakabin">Duşakabin</a></li>
								<li><a href="urungetir.php?markagetir=Saypen&kategorigetir=Cambalkon">Cambalkon</a></li>
								<li><a href="urungetir.php?markagetir=Saypen&kategorigetir=Sineklik">Sineklik</a></li>
                            </ul>
                        </li>
						<!-- Saypen Listele Son -->
						
				





 						<!-- Konopen Listele Başla -->
						<li class="dropdown-submenu">
                            <a href="urungetir.php?markagetir=Konopen" class="submenu-toggle">
                               <img src="assets/img/konopen.png" width="40"> Konopen
                                <span class="arrow">▼</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="urungetir.php?markagetir=Konopen&kategorigetir=Kapı">Kapı</a></li>
                                <li><a href="urungetir.php?markagetir=Konopen&kategorigetir=Pencere">Pencere</a></li>
                              <!--  <li class="dropdown-submenu">
                                    <a href="#leather-bags">
                                        Leather Bags
                                    </a>
                                    <ul class="submenu">
                                        <li><a href="#shoulder-bags">Shoulder Bags</a></li>
                                        <li><a href="#tote-bags">Tote Bags</a></li>
                                        <li><a href="#backpacks">Backpacks</a></li>
                                    </ul>
                                </li>-->
                                <li><a href="urungetir.php?markagetir=Konopen&kategorigetir=Duşakabin">Duşakabin</a></li>
								<li><a href="urungetir.php?markagetir=Konopen&kategorigetir=Cambalkon">Cambalkon</a></li>
								<li><a href="urungetir.php?markagetir=Konopen&kategorigetir=Sineklik">Sineklik</a></li>
                            </ul>
                        </li>
						<!-- Konopen Listele Son -->



						
						
						
						
						
						
						

						
				
						
                       <!-- <li class="dropdown-submenu">
                            <a href="#accessories" class="submenu-toggle">
                                Accessories
                                <span class="arrow">▼</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="#watches">Watches</a></li>
                                <li><a href="#bags">Bags</a></li>
                                <li class="dropdown-submenu">
                                    <a href="#leather-bags">
                                        Leather Bags
                                    </a>
                                    <ul class="submenu">
                                        <li><a href="#shoulder-bags">Shoulder Bags</a></li>
                                        <li><a href="#tote-bags">Tote Bags</a></li>
                                        <li><a href="#backpacks">Backpacks</a></li>
                                    </ul>
                                </li>
                                <li><a href="#jewelry">Jewelry</a></li>
                            </ul>
                        </li>-->
                    </ul>


					
                </li>
				



               <li class="nav-item">
                    <a href="hizmetler.php" class="nav-link">Hizmetler</a>
                </li>
                
				 <li class="nav-item dropdown">
                    <a href="servis-bolgeleri.php" class="nav-link dropdown-toggle">Servis Bölgeleri <?php if ($user): ?><span class="arrow">▼</span> <?php endif; ?> </a>
					<?php if ($user): ?>
					<ul class="dropdown-menu">
					<li><a href="servis-bolgeleri_edit-toplu-il.php"> İl Bazında Servis / Montaj Ücreti Toplu Güncelle</a></li>
					<li><a href="servis-bolgeleri_edit-toplu-ilce.php"> İlçe Bazında Servis / Montaj Ücreti Toplu Güncelle</a></li>
					</ul>
					<?php endif; ?>
                </li>
				
				
				 <li class="nav-item">
                    <a href="iletisim.php" class="nav-link">İletişim</a>
                </li>
				
				
	      
				 <li class="nav-item">
                    <a href="servis-montaj-sorumlusu.php" class="nav-link">Satış/Servis </a>
                </li>
			
			
			
	        <?php if ($user): ?>
				 <li class="nav-item">
                    <a href="urun-ekle.php" class="nav-link">Ürün Ekle</a>					
				</li>
				<span class="muted loginmenu">Merhaba, <?= h($user['username']) ?></span>
          <a href="logout.php" class="loginmenu">Çıkış</a>
        <?php else: ?>
				 <li class="nav-item">		
          <a href="login.php" class="nav-link">Giriş</a>
                </li>
				<li class="nav-item">	
          <a href="register.php" class="nav-link">Kayıt Ol</a>		                  
                </li>
			<?php endif; ?>	

			
			
				<!--
                <li class="nav-item dropdown">
                    <a href="#products" class="nav-link dropdown-toggle">
                        Products
                        <span class="arrow">▼</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="#electronics">Electronics</a></li>
                        <li><a href="#clothing">Clothing</a></li>
                        <li class="dropdown-submenu">
                            <a href="#accessories" class="submenu-toggle">
                                Accessories
                                <span class="arrow">▼</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="#watches">Watches</a></li>
                                <li><a href="#bags">Bags</a></li>
                                <li class="dropdown-submenu">
                                    <a href="#leather-bags">
                                        Leather Bags
                                    </a>
                                    <ul class="submenu">
                                        <li><a href="#shoulder-bags">Shoulder Bags</a></li>
                                        <li><a href="#tote-bags">Tote Bags</a></li>
                                        <li><a href="#backpacks">Backpacks</a></li>
                                    </ul>
                                </li>
                                <li><a href="#jewelry">Jewelry</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                
                <li class="nav-item dropdown">
                    <a href="#services" class="nav-link dropdown-toggle">
                        Services
                        <span class="arrow">▼</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="#consulting">Consulting</a></li>
                        <li class="dropdown-submenu">
                            <a href="#support">
                                Support
                            </a>
                            <ul class="submenu">
                                <li><a href="#technical">Technical Support</a></li>
                                <li><a href="#billing">Billing Support</a></li>
                            </ul>
                        </li>
                        <li><a href="#training">Training</a></li>
                    </ul>
                </li>
                -->
               
                
               
            </ul>
        </div>
    </nav>

<!--
     <main>
        <section id="home" class="hero">
            <h1>Welcome to Responsive Menu</h1>
            <p>This is a responsive horizontal menu with nested categories and hamburger menu for mobile devices.</p>
        </section>
    </main>
-->	
	
	
	

    <script src="menu-script.js"></script>










  </header>

  <main>
    <?php if ($msg = flash_get('success')): ?>
      <div class="flash success" style="margin-top:80px;"><?= h($msg) ?></div>
    <?php endif; ?>
    <?php if ($msg = flash_get('error')): ?>
      <div class="flash error"><?= h($msg) ?></div>
    <?php endif; ?>