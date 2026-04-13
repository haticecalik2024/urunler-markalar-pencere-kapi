<?php
require_once __DIR__ . '/functions.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Username and password are required.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            // remove password before storing in session
            unset($user['password']);
            $_SESSION['user'] = $user;
            flash_set('success', 'Logged in successfully.');
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Invalid username or password.';
        }
    }
}

include 'header.php';
?>


<div class="container">


<h2>Login</h2>

<?php if ($errors): ?>
  <div class="flash error">
    <ul>
      <?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post">
  <label>Username
    <input type="text" name="username" value="<?= h($_POST['username'] ?? '') ?>">
  </label>

  <label>Password
    <input type="password" name="password">
  </label>

  <button type="submit">Login</button>
  <a href="register.php">Register</a>
</form>


</div> <!-- container kapatma -->

<?php include 'footer.php'; ?>