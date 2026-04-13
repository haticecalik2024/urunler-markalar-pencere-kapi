  <!-- <div style="color:#AF1315;font-size:20px;margin:5px 0;text-align:center;margin-bottom:30px;width:100%;"> Arama </div> -->
  	<div style="color:#fff;background-color:#2C3E50;font-size:24px;margin:5px 0;text-align:center;padding:5px;margin-right:15px;margin-bottom:50px;"> Arama </div>
	
	
  <form method="get" class="search" id="searchForm" action="arama-sonuc-servis-bolgeleri.php">



  <!-- Location selects (province -> district -> neighborhood) -->
  <label style="display:inline-block; margin-left:8px;width:90%;">
    Şehir
    <select name="province" id="provinceFilter">
      <option value="">Tüm şehirler</option>
    </select>
  </label>

<br>

  <label style="display:inline-block; margin-left:8px;width:90%;">
    İlçe
    <select name="district" id="districtFilter" disabled>
      <option value="">Tüm ilçeler</option>
    </select>
  </label>

<br>

  <label style="display:inline-block; margin-left:8px;width:90%;">
    Mahalle
    <select name="neighborhood" id="neighborhoodFilter" disabled>
      <option value="">Tüm mahalleler</option>
    </select>
  </label>
  
<br>

  <button type="submit" style="margin-left:8px;">Arama</button>
  <!--<?php if ($search || min_servis_ucreti !== '' || min_montaj_ucreti !== ''): ?>-->
  
 
    <a href="index.php" style="margin-left:8px;">Temizle</a>
  <?php endif; ?>
</form>