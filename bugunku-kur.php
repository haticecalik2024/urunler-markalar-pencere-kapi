<?php

$icerik = file_get_contents("https://www.tcmb.gov.tr/kurlar/today.xml");
$connect_web = simplexml_load_string($icerik);

$usd_buying = $connect_web->Currency[0]->BanknoteBuying;
$usd_selling = $connect_web->Currency[0]->BanknoteSelling;

$euro_buying = $connect_web->Currency[0]->BanknoteBuying;
$euro_selling = $connect_web->Currency[0]->BanknoteSelling;

?>



<?php


$bugunku_kur_dolar=number_format((float)$usd_selling, 4, '.', '');
$bugunku_kur_euro=number_format((float)$euro_selling, 4, '.', '');
?>