<?php
require_once __DIR__ . '/functions.php';
require_login();

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: servis-montaj-sorumlusu.php'); exit; }
$prop_agent = find_agent($pdo, $id);
if (!$prop_agent) { flash_set('error','Ürün bulunamadı.'); header('Location: index.php'); exit; }



$agents = $pdo->query("SELECT id, name FROM agents ORDER BY name")->fetchAll();


$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');   
    $email = trim($_POST['email'] ?? '');  
    $phone = trim($_POST['phone'] ?? '');  


    if ($name === '') $errors[] = 'Satış/Servis Sorumlusu adı gerekli.';


    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE agents SET
            name = :name,
            email = :email,
            phone = :phone          
            WHERE id = :id");
         $stmt->execute([
            ':name'=>$name, ':email'=>$email, ':phone'=>$phone, ':id'=>$id
        ]);



        flash_set('success','Satış/Servis Sorumlusu güncellendi.');
        header('Location: servis-montaj-sorumlusu.php');
        exit;
		
		 }
} else {
    // populate form values from DB
    $_POST = $prop_agent;

}

include 'header.php';
?>

<h2>Satış/Servis Sorumlusu Düzenle</h2>

<?php if (!empty($errors)): ?>
  <div class="flash error"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post">
  <label>Satış/Servis Sorumlusu Adı
    <input type="text" name="name" value="<?= h($_POST['name'] ?? '') ?>">
  </label>

  <label>Email
    <input type="text" name="email" value="<?= h($_POST['email'] ?? '') ?>">
  </label>
  <label>Telefon
    <input type="text" name="phone" value="<?= h($_POST['phone'] ?? '') ?>">
  </label>

  



  <button type="submit">Kaydet</button>
  <a href="servis-montaj-sorumlusu.php">İptal</a>
</form>

<?php include 'footer.php'; ?>