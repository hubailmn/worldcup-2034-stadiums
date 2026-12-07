<?php
require __DIR__ . '/../src/session.php';
require __DIR__ . '/../src/config.php';

$id = (int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $mysqli->prepare('SELECT * FROM stadiums WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$stadium = $stmt->get_result()->fetch_assoc();

if (!$stadium) {
    http_response_code(404);
    $pageTitle = 'Stadium not found';
    require __DIR__ . '/../src/header.php';
    echo '<h1>Stadium not found</h1><p><a href="index.php#stadiums">Back to stadiums</a></p>';
    require __DIR__ . '/../src/footer.php';
    exit;
}

$pageTitle = $stadium['name'];
require __DIR__ . '/../src/header.php';
?>
<p><a href="index.php#stadiums">Back to stadiums</a></p>
<h1><?= h($stadium['name']) ?></h1>
<?php if ($stadium['image'] !== '') { ?>
  <img class="main-image" src="<?= h($stadium['image']) ?>" alt="<?= h($stadium['name']) ?>">
<?php } ?>
<p><?= h($stadium['description']) ?></p>
<ul>
  <li><strong>City:</strong> <?= h($stadium['city']) ?></li>
  <li><strong>Proposed World Cup capacity:</strong> <?= number_format($stadium['capacity']) ?></li>
  <li><strong>Project status:</strong> <?= h($stadium['status']) ?></li>
  <li><strong>Proposed rounds:</strong> <?= h($stadium['rounds']) ?></li>
</ul>
<p><a class="button" href="bookings.php?stadium=<?= $id ?>">Make a demo booking</a></p>
<p><a href="about.php#sources">Sources and venue updates</a></p>
<?php require __DIR__ . '/../src/footer.php'; ?>
