<?php
require __DIR__ . '/../src/session.php';
require __DIR__ . '/../src/config.php';

$search = trim(filter_input(INPUT_GET, 'q') ?? '');
$stmt = $mysqli->prepare(
    'SELECT * FROM stadiums WHERE LOCATE(?, name) > 0 OR LOCATE(?, city) > 0 ORDER BY id'
);
$stmt->bind_param('ss', $search, $search);
$stmt->execute();
$stadiums = $stmt->get_result();

$pageTitle = 'Home';
require __DIR__ . '/../src/header.php';
?>
<section>
  <h1>Saudi Arabia World Cup 2034 Stadiums</h1>
  <p>Explore the 15 stadiums proposed across Riyadh, Jeddah, Al Khobar, Abha and NEOM.</p>
  <div id="slideshow">
    <img id="slide-image" class="main-image" src="images/stadium-01-king-salman.jpg"
         alt="King Salman International Stadium">
    <p id="slide-caption" aria-live="polite">King Salman International Stadium</p>
    <div id="slide-controls" hidden>
      <button id="previous-slide" type="button">Previous</button>
      <button id="next-slide" type="button">Next</button>
    </div>
  </div>
  <p><a href="#stadiums">Browse stadiums</a></p>
  <p><label for="intro-audio">Audio introduction</label></p>
  <audio id="intro-audio" controls preload="none" src="audio/stadiums-intro.mp3">
    <a href="audio/stadiums-intro.mp3">Download the audio introduction</a>
  </audio>
</section>

<section id="stadiums">
  <h2>Stadiums</h2>
  <p>Capacities and rounds are from the official bid. See each stadium page for project updates.</p>
  <form class="search" action="index.php#stadiums" method="get">
    <label for="stadium-search">Search by stadium or city</label>
    <input id="stadium-search" name="q" type="search" value="<?= h($search) ?>">
    <button type="submit">Search</button>
    <?php if ($search !== '') { ?>
      <a href="index.php#stadiums">Clear</a>
    <?php } ?>
  </form>
  <?php if ($stadiums->num_rows === 0) { ?>
    <p>No stadiums found.</p>
  <?php } ?>
  <div class="stadiums">
    <?php while ($stadium = $stadiums->fetch_assoc()) { ?>
      <article class="card">
        <a href="stadium.php?id=<?= $stadium['id'] ?>">
          <?php if ($stadium['image'] !== '') { ?>
            <img src="<?= h($stadium['image']) ?>" alt="" loading="lazy">
          <?php } ?>
          <h3><?= h($stadium['name']) ?></h3>
        </a>
        <p><?= h($stadium['city']) ?></p>
        <button class="details-button" type="button" aria-expanded="false"
                aria-controls="details-<?= $stadium['id'] ?>" hidden>Quick details</button>
        <p id="details-<?= $stadium['id'] ?>" hidden>
          <?= number_format($stadium['capacity']) ?> seats · <?= h($stadium['status']) ?>
        </p>
      </article>
    <?php } ?>
  </div>
</section>
<?php require __DIR__ . '/../src/footer.php'; ?>
