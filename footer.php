  </main>
  <footer class="container altbilgi">
   


	<div class="row" style="margin-left:100px;margin-right:100px;">
	
	
	<div class="col-md-3" style="text-align:center;line-height:24px;">
	Örnek Şirketi <br>
	Abcd Cad. Fghijk Sok. No:123 İlçe ŞEHİR <br>
	Tel: 0312 000 00 00 <br>
	GSM: 0535 000 00 00 <br>	
	</div>
	<div class="col-md-5" style="text-align:center;">
<div style="text-align:center;">
	<a href="index.php" style="color:white;"> Anasayfa </a> &nbsp | &nbsp
	<a href="hakkimizda.php" style="color:white;"> Hakkımızda </a> &nbsp | &nbsp
	<a href="urungetir-hepsi.php" style="color:white;"> Ürünler  </a> &nbsp | &nbsp	
	<a href="hizmetler.php" style="color:white;"> Hizmetler  </a> &nbsp | &nbsp
	<a href="arsa.php" style="color:white;"> Danışmanlık  </a> &nbsp | &nbsp	
	<!-- <a href="emlak-listesi.php" style="color:white;"> Tüm Ürünler  </a> &nbsp | &nbsp -->
	  <?php if ($user): ?> <a href="urun-ekle.php" style="color:white;"> Ürün Ekle </a> &nbsp | &nbsp  <?php endif; ?>
	<?php if ($user): ?> <a href="servis-montaj-sorumlusu.php" style="color:white;"> Kullanıcılar </a> &nbsp | &nbsp	 <?php endif; ?>
	<a href="iletişim.php" style="color:white;"> İletişim </a> &nbsp | &nbsp
	
	
	
	
</div>
	</div>

	<div class="col-md-4" style="text-align:center;border:0px solid red;">
	<p>Bizi Sosyal Medya'dan Takip Edin.</p>
                       
                            
                           <a href="https://www.facebook.com/" title="Facebook" target="_blank"><img src="assets/img/facebook.png" height="30"></a>
                            &nbsp&nbsp&nbsp
                           <a href="https://twitter.com/" title="twitter" target="_blank"><img src="assets/img/twitter.png" height="30"></a>
						    &nbsp&nbsp&nbsp
						   <a href="https://www.youtube.com/" title="youtube" target="_blank"><img src="assets/img/youtube.png" height="30"></a>
						    &nbsp&nbsp&nbsp
						   <a href="https://www.tiktok.com/" title="tiktok" target="_blank"><img src="assets/img/tiktok.png" height="30"></a>
						    &nbsp&nbsp&nbsp
						   <a href="https://www.whatsapp.com/" title="whatsapp" target="_blank"><img src="assets/img/whatsapp.png" height="30"></a>
                      
						<br><br>
						<?php include "bugunku-kur.php"; echo 	"<font color=white> $ = ".$bugunku_kur_dolar." TL </font>";	 ?>
						&nbsp&nbsp&nbsp
						<?php echo 	"<font color=white> &#8364; = ".$bugunku_kur_euro." TL </font>";	 ?>
	
	</div>
	
	</div>

	
	
	
	 <div style="clear:both;margin-top:150px;">
	 <p>&copy; <?= date('Y') ?> <?= h(APP_NAME) ?></p>
	 </div>
	 
  </footer>
  
  
  
</body>
</html>