<?php
require __DIR__ . '/../src/session.php';

$stadiumId = (int) filter_input(INPUT_GET, 'stadium', FILTER_VALIDATE_INT);
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php' . ($stadiumId > 0 ? '?stadium=' . $stadiumId : ''));
    exit;
}

require __DIR__ . '/../src/config.php';
$userId = $_SESSION['user_id'];
$today = (new DateTimeImmutable('today', new DateTimeZone('Asia/Riyadh')))->format('Y-m-d');
$date = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkFormToken();

    if (isset($_POST['cancel'])) {
        $bookingId = (int) filter_input(INPUT_POST, 'cancel', FILTER_VALIDATE_INT);
        $stmt = $mysqli->prepare('DELETE FROM bookings WHERE id = ? AND user_id = ?');
        $stmt->bind_param('ii', $bookingId, $userId);
        $stmt->execute();
        header('Location: bookings.php', true, 303);
        exit;
    }

    $stadiumId = (int) filter_input(INPUT_POST, 'stadium', FILTER_VALIDATE_INT);
    $date = filter_input(INPUT_POST, 'visit_date') ?? '';
    $visitDate = preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date)
        ? DateTimeImmutable::createFromFormat('!Y-m-d', $date)
        : false;

    if ($stadiumId < 1 || !$visitDate || $visitDate->format('Y-m-d') !== $date || $date < $today || $date > '9999-12-31') {
        $error = 'Choose a stadium and enter a date starting from today.';
    } else {
        $stmt = $mysqli->prepare('INSERT INTO bookings (user_id, stadium_id, visit_date) VALUES (?, ?, ?)');
        $stmt->bind_param('iis', $userId, $stadiumId, $date);

        try {
            $stmt->execute();
            header('Location: bookings.php?saved=1', true, 303);
            exit;
        } catch (mysqli_sql_exception $exception) {
            if ($exception->getCode() === 1062) {
                $error = 'You already booked this stadium on that date.';
            } elseif ($exception->getCode() === 1452) {
                $error = 'That stadium is no longer available. Choose another stadium.';
            } else {
                throw $exception;
            }
        }
    }
}

$stadiums = $mysqli->query('SELECT id, name FROM stadiums ORDER BY name');
$stmt = $mysqli->prepare(
    'SELECT bookings.id, stadiums.name, visit_date
     FROM bookings JOIN stadiums ON bookings.stadium_id = stadiums.id
     WHERE user_id = ? ORDER BY visit_date, stadiums.name'
);
$stmt->bind_param('i', $userId);
$stmt->execute();
$bookings = $stmt->get_result();

$pageTitle = 'My bookings';
require __DIR__ . '/../src/header.php';
?>
<h1>My bookings</h1>
<p class="note">Demo bookings are saved to your account for this class project. No tickets or payments are issued.</p>
<?php if (isset($_GET['saved'])) { ?>
  <p role="status">Booking saved.</p>
<?php } ?>
<?php if ($error !== '') { ?>
  <p class="error" role="alert"><?= h($error) ?></p>
<?php } ?>
<form class="form-panel" method="post">
  <input type="hidden" name="token" value="<?= h(formToken()) ?>">
  <label for="booking-stadium">Stadium</label>
  <select id="booking-stadium" name="stadium" required>
    <option value="">Choose a stadium</option>
    <?php while ($stadium = $stadiums->fetch_assoc()) { ?>
      <option value="<?= $stadium['id'] ?>" <?= $stadium['id'] === $stadiumId ? 'selected' : '' ?>>
        <?= h($stadium['name']) ?>
      </option>
    <?php } ?>
  </select>
  <label for="visit-date">Visit date</label>
  <input id="visit-date" name="visit_date" type="date" min="<?= $today ?>" value="<?= h($date) ?>" required>
  <button type="submit">Save booking</button>
</form>

<h2>Saved bookings</h2>
<?php if ($bookings->num_rows === 0) { ?>
  <p>You have no bookings yet.</p>
<?php } else { ?>
  <div class="table-box">
    <table>
      <thead><tr><th>Stadium</th><th>Date</th><th>Action</th></tr></thead>
      <tbody>
        <?php while ($booking = $bookings->fetch_assoc()) { ?>
          <tr>
            <td><?= h($booking['name']) ?></td>
            <td><?= h($booking['visit_date']) ?></td>
            <td>
              <form method="post">
                <input type="hidden" name="token" value="<?= h(formToken()) ?>">
                <button name="cancel" value="<?= $booking['id'] ?>">Cancel</button>
              </form>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
<?php } ?>
<?php require __DIR__ . '/../src/footer.php'; ?>
