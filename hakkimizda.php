<?php
include 'header.php';
?>

<style>


.article-header-text {
  position: absolute;
  top: 1rem;
  right: 1rem;
  text-align: right;
  max-width: 40%;

}
.article-header-text h1,
.article-header-text h2 {
  color: white;
}


.article-header-title {
  text-transform: uppercase;
  font-size: 2rem;
  line-height: 1;
  margin-bottom: 0;
}


.article-header-byline {
  font-weight: 400;
  font-size: 0.9rem;
}


.article-text {
  padding: 1rem;
  max-width: 850px;
  margin: auto;  
}

.article-text-lead {
  padding: 2rem 1rem;
  
}
.article-text-lead h3 {
  font-weight: 300;
  text-align: center;
  margin: 0;
  line-height: 1.5;
}



.article-header {
  background-image: url(assets/img/wolfields-family-home-475879_1920.jpg);
  background-position: center;
  background-size: cover;
  height: 40vh;
  position: relative;  
}





@media (min-width: 1200px) {
  #app {
    display: flex;
  }

  @supports (display: grid) {
    #app {
      display: grid;
      grid-template-columns: 1fr 1fr;
    }
  }
  
  .article-header {
	/* height: 100vh; */
    height: 80vh;
    width: 20vw;

  }
  
  .article-text-lead h3 {
    font-size: 1.1rem;
  }
  
  
  .article-text-lead {
    padding: 2rem 0 5rem 3rem;
	
  }
  
  
  .article-text-content {
    -moz-columns: 2;
         columns: 2;
    -moz-column-width: 300px;
         column-width: 300px;		   	  		    
  }
  .article-text-content p {
    font-size: 0.85rem;
  }
  
  
}

















@media (min-width: 600px) {
  .article-header {
    height: 80vh;

  }
  
    .article-header-text {
    max-width: 70%;
  }
  
  
  .article-header-title {
    font-size: 5.25rem;
  }
  
  
 .article-header-byline {
    font-size: 1.5rem;
  }


  .article-text-lead {
    padding: 3rem 0 3rem 2rem;
  }
  
  
  .article-text-lead h3 {
    text-align: right;
    font-size: 1.1rem;
  }
  
  
  .article-text-content {
    -moz-columns: 2;
         columns: 2;
    -moz-column-width: 300px;
         column-width: 300px;
  }
  .article-text-content p:first-of-type {
    margin-top: 0;
  }
  
  
}

</style>



   <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0px;
            background-color: #f4f4f4;
        }
        .container-hakkimizda {
            /* max-width: 800px; */
			max-width:100%;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2c3e50;
            text-align: center;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        h2 {
            color: #2980b9;
            margin-top: 25px;
        }
        .service-list-hakkimizda {
            list-style: none;
            padding: 0;
        }
        .service-list-hakkimizda li {
            background: #ecf0f1;
            margin-bottom: 10px;
            padding: 15px;
            border-left: 5px solid #3498db;
            border-radius: 3px;
        }
        .service-list-hakkimizda strong {
            color: #2c3e50;
        }
        .features-hakkimizda {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }
        .feature-box-hakkimizda {
            padding: 15px;
            background: #fff8e1;
            border: 1px dashed #ffc107;
            border-radius: 5px;
        }
        .cta-section-hakkimizda {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            background: #2c3e50;
            color: #fff;
            border-radius: 5px;
        }
        .cta-section-hakkimizda a {
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }
        .quote-hakkimizda {
            font-style: italic;
            text-align: center;
            display: block;
            margin: 20px 0;
            color: #7f8c8d;
        }
    </style>
	
	
	
<h2>Hakkımızda</h2>




<!-- partial:index.partial.html -->
<div id="app" style="border:0px solid green;">
  <header class="article-header" style="width:100%;">
    <div class="article-header-text">
      <h1 class="article-header-title">DENİZ </h1>
      <h2 class="article-header-byline">Kapı ve Pencere Şirketi</h2>
    </div>
  </header>
  <article class="article-text" style="width:100%;border:0px solid red;">
    <aside class="article-text-lead"> 
      <h3>Yaşam Alanlarınıza Konfor ve Estetik Dokunuş!

Evinizin ve iş yerinizin ihtiyacı olan tüm yapı çözümlerinde, uzman kadromuz ve kaliteli malzeme anlayışımızla yanınızdayız. Sadece bir montaj ekibi değil, yaşam alanlarınızın konforunu artıran çözüm ortağınız olmayı hedefliyoruz.</h3>
    </aside>
    <article class="article-text-content">

<div class="container-hakkimizda">
   
    <h2>🛠️ Hizmetlerimiz</h2>
    <ul class="service-list-hakkimizda">
        <li><strong>PVC Kapı ve Pencere:</strong> Yüksek ısı ve ses yalıtımı sağlayan, enerji tasarrufu dostu modern profillerle evinizi dış dünyadan koruyoruz.</li>
        <li><strong>Cam Balkon Çözümleri:</strong> Balkonlarınızı her mevsim kullanılabilir yaşam alanlarına dönüştürüyoruz.</li>
        <li><strong>Modern Duşakabinler:</strong> Sızdırmazlık garantili ve kolay temizlenen temperli cam seçenekleri sunuyoruz.</li>
        <li><strong>Sineklik Sistemleri:</strong> Plise, sürgülü veya menteşeli modellerle haşerelere karşı kesin çözüm.</li>
        <li><strong>Tamirat ve Bakım:</strong> Kilit arızası, fitil değişimi ve su sızıntısı sorunlarını hızlıca gideriyoruz.</li>
    </ul>

    <h2>🌟 Neden Biz?</h2>
    <div class="features-hakkimizda">
        <div class="feature-box-hakkimizda">
            <strong>Ücretsiz Keşif:</strong> İhtiyacınızı yerinde tespit ediyor, doğru ölçü ve fiyatlandırma yapıyoruz.
        </div>
        <div class="feature-box-hakkimizda">
            <strong>Uzman Montaj:</strong> Deneyimli ekibimizle kusursuz ve temiz kurulum sağlıyoruz.
        </div>
    </div>

    <span class="quote-hakkimizda">"Kalite detaylarda gizlidir, biz o detaylara hakimiz."</span>

    <div class="cta-section-hakkimizda">
        <h3>Hemen Ücretsiz Keşif Randevusu Alın</h3>
        <p>📞 Telefon: [Telefon Numaranız]</p>
        <p>🌐 Web: <a href="#">[Web Siteniz]</a></p>
    </div>
</div>

    </article>
  </article>
</div>
<!-- partial -->

<?php include 'footer.php'; ?>