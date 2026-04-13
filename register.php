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
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($username === '') $errors[] = 'Username is required.';
    if ($password === '') $errors[] = 'Password is required.';
    if ($password !== $password_confirm) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        // check username
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $errors[] = 'Username already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $hash]);
            flash_set('success', 'Registration complete. Please log in.');
            header('Location: login.php');
            exit;
        }
    }
}

include 'header.php';
?>

<h2>Register</h2>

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

  <label>Confirm Password
    <input type="password" name="password_confirm">
  </label>

  <button type="submit">Register</button>
  <a href="login.php">Back to login</a>
</form>

<?php include 'footer.php'; ?>