<?php 
include ("ayarlar.php");
$a1 = $_POST['adiniz'];
$a2 = $_POST['email'];
$a3 = $_POST['telefon'];
$a4 = $_POST['adres'];
$a5 = $_POST['mesaj'];
$tarih = date("d-m-Y");


require 'mail/PHPMailerAutoload.php';

$mail = new PHPMailer;
$mail->IsSMTP();
$mail->isHTML(true);
$mail->From = $mailFrom;
$mail->FromName = $mailFromName;
$mail->Username = $mailFrom;
$mail->Password = $mailPassword;
$mail->Host = $mailServer;
$mail->AddAddress(''.$admin_mail.'', '');
$mail->addReplyTo(''.$a2.'', ''); // formdaki mail kutucuğu olarak düzelt
$mail->addBCC(''.$mailFrom.'', '');
$mail->Subject = 'Mocan LPG - Web Sayfanızdan İletişim Formu Gönderisi';
$mail->Body     = '
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<style type="text/css">
body,td,th {
	font-family: arial;
	font-size: 12px;
}
</style>
</head>
<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>Adınız Soyadınız</td>
	<td>'.$a1.'</td>
  </tr>
   <tr>
    <td>Email</td>
	<td>'.$a2.'</td>
  </tr>
   <tr>
    <td>Telefon</td>
	<td>'.$a3.'</td>
  </tr>
   <tr>
    <td>Adres</td>
	<td>'.$a4.'</td>
  </tr>
  <tr>
    <td>Mesaj</td>
	<td>'.$a5.'</td>
  </tr>
</table>
</body>
</html>';
$mail->send(); 
echo '<meta charset="utf-8"> <script> window.location.href = "tesekkur.php"; </script>';
?>