<?php
require __DIR__ . '/../src/session.php';

$stadiumId = (int) filter_input(INPUT_GET, 'stadium', FILTER_VALIDATE_INT);
$destination = $stadiumId > 0 ? 'bookings.php?stadium=' . $stadiumId : 'bookings.php';
$email = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkFormToken();

    if (isset($_POST['logout'])) {
        $_SESSION = [];
        session_regenerate_id(true);
        header('Location: index.php', true, 303);
        exit;
    }

    require __DIR__ . '/../src/config.php';
    $email = strtolower(trim(filter_input(INPUT_POST, 'email') ?? ''));
    $password = filter_input(INPUT_POST, 'password') ?? '';
    $user = null;

    if (filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($email) <= 254 && strlen($password) <= 72) {
        $stmt = $mysqli->prepare('SELECT id, password_hash, is_admin FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
    }

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION = ['user_id' => $user['id'], 'is_admin' => (bool) $user['is_admin']];
        header('Location: ' . $destination, true, 303);
        exit;
    }

    $error = 'Check your email and password.';
}

$pageTitle = 'Log in';
require __DIR__ . '/../src/header.php';
?>
<h1>Log in</h1>
<?php if (isset($_GET['registered'])) { ?>
  <p class="note">Account created. You can log in now.</p>
<?php } ?>
<form id="account-form" class="form-panel" method="post">
  <input type="hidden" name="token" value="<?= h(formToken()) ?>">
  <label for="email">Email</label>
  <input id="email" name="email" type="email" maxlength="254" autocomplete="email"
         value="<?= h($email) ?>" required>
  <label for="password">Password</label>
  <input id="password" name="password" type="password" maxlength="72" autocomplete="current-password" required>
  <p id="form-message" class="error" role="alert"><?= h($error) ?></p>
  <button type="submit">Log in</button>
</form>
<p><a href="register.php<?= $stadiumId > 0 ? '?stadium=' . $stadiumId : '' ?>">Create an account</a></p>
<?php require __DIR__ . '/../src/footer.php'; ?>
