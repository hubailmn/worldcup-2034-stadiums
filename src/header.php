<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?> | Stadiums 2034</title>
  <link rel="icon" type="image/png" href="images/favicon.png">
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>
<body>
<header>
  <a class="logo" href="index.php">
    <img src="images/logo.png" alt="">
    <span class="site-name">Stadiums 2034</span>
  </a>
  <nav aria-label="Main navigation">
    <ul>
      <li><a href="index.php#stadiums">Stadiums</a></li>
      <li><a href="rounds.php">Rounds</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="dashboard.php">Dashboard</a></li>
      <?php if (!empty($_SESSION['is_admin'])) { ?>
        <li><a href="dashboard.php#bookings">All bookings</a></li>
      <?php } ?>
      <?php if (isset($_SESSION['user_id'])) { ?>
        <li><a href="bookings.php">My bookings</a></li>
        <li>
          <form method="post" action="login.php">
            <input type="hidden" name="token" value="<?= h(formToken()) ?>">
            <button class="nav-button" name="logout" value="1">Log out</button>
          </form>
        </li>
      <?php } else { ?>
        <li><a href="login.php">Log in</a></li>
      <?php } ?>
    </ul>
  </nav>
</header>
<main>
