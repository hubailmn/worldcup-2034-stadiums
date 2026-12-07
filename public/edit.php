<?php
require __DIR__ . '/../src/session.php';
requireAdmin();
require __DIR__ . '/../src/config.php';

$id = (int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stadium = ['name' => '', 'city' => '', 'capacity' => '', 'status' => '', 'rounds' => '', 'description' => '', 'image' => ''];
$images = str_replace(__DIR__ . '/', '', glob(__DIR__ . '/images/stadium-*.jpg'));
$error = '';

if (isset($_GET['id'])) {
    $stmt = $mysqli->prepare('SELECT * FROM stadiums WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stadium = $stmt->get_result()->fetch_assoc();

    if (!$stadium) {
        http_response_code(404);
        exit('Stadium not found.');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkFormToken();
    foreach ($stadium as $field => $value) {
        if ($field !== 'id') {
            $stadium[$field] = trim(filter_input(INPUT_POST, $field) ?? '');
        }
    }

    $capacity = filter_var($stadium['capacity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000000]]);
    if ($stadium['name'] === '' || $stadium['city'] === '' || $stadium['status'] === '' ||
        $stadium['rounds'] === '' || $stadium['description'] === '' || $capacity === false) {
        $error = 'Fill in all required fields and enter a capacity from 1 to 1,000,000.';
    } elseif (mb_strlen($stadium['name']) > 100 || mb_strlen($stadium['city']) > 50 ||
        mb_strlen($stadium['status']) > 50 || mb_strlen($stadium['rounds']) > 255 ||
        mb_strlen($stadium['description']) > 2000 ||
        ($stadium['image'] !== '' && !in_array($stadium['image'], $images, true))) {
        $error = 'Check the field lengths and select an image from the list.';
    } else {
        if ($id > 0) {
            $stmt = $mysqli->prepare(
                'UPDATE stadiums SET name = ?, city = ?, capacity = ?, status = ?, rounds = ?, description = ?, image = ? WHERE id = ?'
            );
            $stmt->bind_param('ssissssi', $stadium['name'], $stadium['city'], $capacity, $stadium['status'],
                $stadium['rounds'], $stadium['description'], $stadium['image'], $id);
        } else {
            $stmt = $mysqli->prepare(
                'INSERT INTO stadiums (name, city, capacity, status, rounds, description, image) VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->bind_param('ssissss', $stadium['name'], $stadium['city'], $capacity, $stadium['status'],
                $stadium['rounds'], $stadium['description'], $stadium['image']);
        }

        $stmt->execute();
        header('Location: dashboard.php?saved=1', true, 303);
        exit;
    }
}

$pageTitle = $id > 0 ? 'Edit stadium' : 'Add a stadium';
require __DIR__ . '/../src/header.php';
?>
<h1><?= h($pageTitle) ?></h1>
<?php if ($error !== '') { ?>
  <p class="error" role="alert"><?= h($error) ?></p>
<?php } ?>
<form class="form-panel" method="post">
  <input type="hidden" name="token" value="<?= h(formToken()) ?>">
  <label for="name">Name</label>
  <input id="name" name="name" value="<?= h($stadium['name']) ?>" maxlength="100" required>
  <label for="city">City</label>
  <input id="city" name="city" value="<?= h($stadium['city']) ?>" maxlength="50" required>
  <label for="capacity">Proposed capacity</label>
  <input id="capacity" name="capacity" type="number" min="1" max="1000000" value="<?= h($stadium['capacity']) ?>" required>
  <label for="status">Status</label>
  <input id="status" name="status" value="<?= h($stadium['status']) ?>" maxlength="50" required>
  <label for="rounds">Proposed rounds</label>
  <input id="rounds" name="rounds" value="<?= h($stadium['rounds']) ?>" maxlength="255" required>
  <label for="description">Description</label>
  <textarea id="description" name="description" rows="5" maxlength="2000" required><?= h($stadium['description']) ?></textarea>
  <label for="image">Image</label>
  <select id="image" name="image">
    <option value="">No image</option>
    <?php foreach ($images as $image) { ?>
      <option value="<?= h($image) ?>" <?= $image === $stadium['image'] ? 'selected' : '' ?>>
        <?= h(basename($image)) ?>
      </option>
    <?php } ?>
  </select>
  <button type="submit">Save stadium</button>
  <a href="dashboard.php">Cancel</a>
</form>
<?php require __DIR__ . '/../src/footer.php'; ?>
