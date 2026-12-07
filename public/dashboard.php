<?php
require __DIR__ . '/../src/session.php';
require __DIR__ . '/../src/config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireAdmin();
    checkFormToken();
    $id = (int) filter_input(INPUT_POST, 'delete', FILTER_VALIDATE_INT);
    $stmt = $mysqli->prepare('DELETE FROM stadiums WHERE id = ?');
    $stmt->bind_param('i', $id);

    try {
        $stmt->execute();
        header('Location: dashboard.php?' . ($stmt->affected_rows ? 'deleted=1' : 'missing=1'), true, 303);
        exit;
    } catch (mysqli_sql_exception $exception) {
        if ($exception->getCode() !== 1451) {
            throw $exception;
        }
        $error = 'This stadium has saved bookings and cannot be deleted.';
    }
}

$stadiums = $mysqli->query('SELECT id, name, city, capacity, description FROM stadiums ORDER BY id');
$pageTitle = 'Stadium dashboard';
require __DIR__ . '/../src/header.php';
?>
<h1>Stadium dashboard</h1>
<?php if (isset($_GET['saved'])) { ?>
  <p role="status">Stadium saved.</p>
<?php } elseif (isset($_GET['deleted'])) { ?>
  <p role="status">Stadium deleted.</p>
<?php } elseif (isset($_GET['missing'])) { ?>
  <p role="status">Stadium was already removed.</p>
<?php } ?>
<?php if ($error !== '') { ?>
  <p class="error" role="alert"><?= h($error) ?></p>
<?php } ?>
<?php if (!empty($_SESSION['is_admin'])) { ?>
  <p><a class="button" href="edit.php">Add a stadium</a></p>
<?php } ?>
<div class="table-box">
  <table>
    <caption>Stadiums in the database</caption>
    <thead>
      <tr>
        <th>ID</th><th>Name</th><th>City</th><th>Capacity</th><th>Description</th>
        <?php if (!empty($_SESSION['is_admin'])) { ?><th>Actions</th><?php } ?>
      </tr>
    </thead>
    <tbody>
      <?php while ($stadium = $stadiums->fetch_assoc()) { ?>
        <tr>
          <td><?= $stadium['id'] ?></td>
          <td><a href="stadium.php?id=<?= $stadium['id'] ?>"><?= h($stadium['name']) ?></a></td>
          <td><?= h($stadium['city']) ?></td>
          <td><?= number_format($stadium['capacity']) ?></td>
          <td><?= h($stadium['description']) ?></td>
          <?php if (!empty($_SESSION['is_admin'])) { ?>
            <td>
              <a href="edit.php?id=<?= $stadium['id'] ?>">Edit</a>
              <form method="post">
                <input type="hidden" name="token" value="<?= h(formToken()) ?>">
                <button name="delete" value="<?= $stadium['id'] ?>">Delete</button>
              </form>
            </td>
          <?php } ?>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../src/footer.php'; ?>
