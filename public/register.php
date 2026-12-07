<?php
require __DIR__ . '/../src/session.php';

$stadiumId = (int) filter_input(INPUT_GET, 'stadium', FILTER_VALIDATE_INT);
$loginUrl = 'login.php?registered=1' . ($stadiumId > 0 ? '&stadium=' . $stadiumId : '');
$email = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkFormToken();
    $email = strtolower(trim(filter_input(INPUT_POST, 'email') ?? ''));
    $password = filter_input(INPUT_POST, 'password') ?? '';
    $passwordLength = strlen($password);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $error = 'Enter a valid email address.';
    } elseif ($passwordLength < 8 || $passwordLength > 72 || str_contains($password, "\0") || trim($password) === '') {
        $error = 'Enter a password between 8 and 72 bytes.';
    } else {
        require __DIR__ . '/../src/config.php';
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)');
        $stmt->bind_param('ss', $email, $hash);

        try {
            $stmt->execute();
            header('Location: ' . $loginUrl, true, 303);
            exit;
        } catch (mysqli_sql_exception $exception) {
            if ($exception->getCode() !== 1062) {
                throw $exception;
            }
            $error = 'An account already uses that email address.';
        }
    }
}

$pageTitle = 'Create an account';
require __DIR__ . '/../src/header.php';
?>
<h1>Create an account</h1>
<form id="account-form" class="form-panel" method="post">
  <input type="hidden" name="token" value="<?= h(formToken()) ?>">
  <label for="email">Email</label>
  <input id="email" name="email" type="email" maxlength="254" autocomplete="email"
         value="<?= h($email) ?>" required>
  <label for="password">Password</label>
  <input id="password" name="password" type="password" minlength="8" maxlength="72"
         autocomplete="new-password" required>
  <p id="form-message" class="error" role="alert"><?= h($error) ?></p>
  <button type="submit">Create account</button>
</form>
<p><a href="login.php<?= $stadiumId > 0 ? '?stadium=' . $stadiumId : '' ?>">Log in</a></p>
<?php require __DIR__ . '/../src/footer.php'; ?>
