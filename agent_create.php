<?php
require_once __DIR__ . '/functions.php';
require_login();

$agents = $pdo->query("SELECT id, name FROM agents ORDER BY name")->fetchAll();


$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');   
    $email = trim($_POST['email'] ?? '');  
    $phone = trim($_POST['phone'] ?? '');  
   


    if ($name === '') $errors[] = 'Satış/Servis Sorumlusu adı gerekli.';
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO agents (name,email, phone)
            VALUES (:name, :email, :phone)");
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,            
        ]);
        $propertyId = $pdo->lastInsertId();

      
        flash_set('success', 'Satış/Servis Sorumlusu eklendi.');
        header('Location: servis-montaj-sorumlusu.php');
        exit;
    }
}

include 'header.php';
?>

<div class="container">


<h2>Satış/Servis Sorumlusu Ekle</h2>

<?php if (!empty($errors)): ?>
  <div class="flash error"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
  <label>Satış/Servis Sorumlusu Adı
    <input type="text" name="name" value="<?= h($_POST['name'] ?? '') ?>">
  </label>

  <label>Email
    <input type="text" name="email" value="<?= h($_POST['email'] ?? '') ?>">
  </label>

  <label>Telefon
    <input type="text" name="phone" value="<?= h($_POST['phone'] ?? '') ?>">
  </label>

  <button type="submit">Satış/Servis Sorumlusu Ekle</button>
  <a href="index.php">İptal</a>
</form>

</div> <!-- container kapatma -->


<?php include 'footer.php'; ?>