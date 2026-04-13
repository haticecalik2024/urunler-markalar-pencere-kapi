<?php
include 'header.php';
?>

<div class="container">



<h2>İletişim</h2>

<table><tr><td>
<div class="row">
<div class="col-md-6 dikeyortala">

  <table>
    <tr>
	<td colspan="2">Örnek Emlak Firması</td>
	</tr><tr>
	<td>Adres: </td> <td>Abcd Cad. Fghijk Sok. No:123 İlçe ŞEHİR</td>
	</tr><tr>
	<td>Tel:</td><td>0312 000 00 00 <td></td>
	</tr><tr>
	<td>GSM</td><td>0535 000 00 00</td>
	</tr><tr>
	<td>Yetki Belge No:</td><td>ORN-12345678</td></tr>
	<tr>
	<td>Email:</td><td>ornekfirma@gmail.com</td></tr>
  </table>

</div><div class="col-md-6">


Her konuda görüş ve önerileriniz için bize irtibata geçebilirsiniz.
<br><br>

<form action="formlar/gonder.php" class="contact_form" method="post">
							<div class="row">								
								<div class="col-md-6" style="min-height:80px;">
									<input type="text" class="input_item" name="adiniz" placeholder="Adınız Soyadınız" required="required" style="width:90%;">
								</div>
								<div class="col-md-6" style="min-height:80px;">
									<input type="email" class="input_item" name="email" placeholder="E-mail" required="required" style="width:90%;">
								</div>
								<div class="col-md-6" style="min-height:8px;">
									<input type="text" class="input_item" name="telefon" placeholder="Telefon" style="width:90%;">
								</div>
								<div class="col-md-6" style="min-height:80px;">
								<input type="text" class="input_item" name="adres" placeholder="Adres" style="width:90%;">
								</div>
								<div class="col-md-12">
									<textarea id="contact_message" class="input_item contact_message" name="mesaj" placeholder="Mesajınız" required="required" data-error="Please, write us a message."></textarea>
								</div>
								<div class="col-md-12">

<br><br>
    <button data-res="<?php echo $sum; ?>" type="submit" id="contact_btn" class="contact_button trans_200 btn btn-dark w-100 fw-bold" disabled>Gönder</button>
    
    
								</div>
							</div>
						</form>

						
						
						
</div>

</div>
</td></tr></table>

</div> <!-- contaier kapatma-->




<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d220.95574889715897!2d32.85397883920801!3d39.920712684205355!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d34effd6b9930b%3A0x6fa79cbeeeec0bac!2zS8SxesSxbGF5LCAwNjQyMCDDh2Fua2F5YS9BbmthcmE!5e0!3m2!1str!2str!4v1770201280113!5m2!1str!2str" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>




<?php include 'footer.php'; ?>