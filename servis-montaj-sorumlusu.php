<?php
require_once __DIR__ . '/functions.php';
$agents = $pdo->query("SELECT * FROM agents ORDER BY name")->fetchAll();
include 'header.php';
?>

<div class="container">

<h2 style="margin-top:100px;">Satış/Servis Sorumluları</h2>

<?php if ($user): ?>
<br><br>
 <p><a href="agent_create.php"><b> Yeni Satış/Servis Sorumlusu Ekle</b> </a></p>
<?php endif; ?>	


<br><br>

<?php if (empty($agents)): ?>
  <p>Hiç Satış/Servis Sorumlusu bulunamadı.</p>
<?php else: ?>
  <table class="list">
    <thead><tr><th>Satış/Servis Sorumlusu Adı</th><th>Email</th><th>Telefon</th><?php if ($user): ?><th>İşlemler</th><?php endif; ?>	</tr></thead>
    <tbody>
      <?php foreach ($agents as $a): ?>
        <tr>
          <td><?= h($a['name']) ?></td>
          <td><?= h($a['email']) ?></td>
          <td><?= h($a['phone']) ?></td>
		  
		  <?php if ($user): ?>
          <td>
            <a href="agent_edit.php?id=<?= $a['id'] ?>">Düzenle</a> |
            <a href="agent_delete.php?id=<?= $a['id'] ?>" onclick="return confirm('Satış/Servis Sorumlusu silinsin mi?')">Sil</a>
          </td>
		  <?php endif; ?>	
		  
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>


</div> <!-- contaier kapatma-->
<?php include 'footer.php'; ?>