<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
require_once __DIR__ . '/bootstrap/init.php';
require_once __DIR__ . '/config.php';

$database = new Database($dbConfig);
$bucketList = new BucketList($database->connect());
$nameValue = '';
$descriptionValue = '';
$errorName = '';
$errorDescription = '';

if (isset($_POST['delete_id'])) {
  $id = filter_input(INPUT_POST, 'delete_id', FILTER_VALIDATE_INT);
  
  if ($id !== null && $id !== false && $id > 0) {
    $bucketList->delete($id);
    header('Location: bucketList.php');
    exit;
  }
}

if (isset($_POST['reset'])) {
  $nameValue = '';
  $descriptionValue = '';
}

if (isset($_POST['add-item'])) {
  $name = trim($_POST['name'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $priority = filter_input(INPUT_POST, 'priority', FILTER_VALIDATE_INT) ?: 2;
  $priority = (int) max(1, min(3, $priority));

  if ($name === '') {
    $errorName = 'Namn får inte vara tomt!';
    $nameValue = $name;
    $descriptionValue = $description;
  }

  if ($description === '') {
    $errorDescription = 'Beskrivning får inte vara tomt!';
    $nameValue = $name;
    $descriptionValue = $description;
  }

  if ($name !== '' && $description !== '') {
    $item = new BucketListItem();
    $item->name = $name;
    $item->description = $description;
    $item->priority = $priority;
    $bucketList->add($item);

    header('Location: bucketList.php');
    exit;
  }
}

$listItems = $bucketList->getAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/milligram/1.4.1/milligram.min.css" />
  <link rel="stylesheet" href="styles.css" />
  <title>DT209G - Laboration 2</title>
</head>
<body>
  <header>
    <div class="header-content">
      <nav>
        <ul class="list">
          <li>
            <a href="index.php">Hem</a>
          </li>
          <li>
            <a href="bucketList.php">Bucket List</a>
          </li>
          <li>
            <a href="ai.php">AI</a>
          </li>
        </ul>
      </nav>
    </div>
  </header>
  <main>
    <section class="main-content">
      <h1>Bucket List</h1>
      <table>
        <thead>
          <tr>
            <th>Namn</th>
            <th>Beskrivning</th>
            <th>Prioritet</th>
            <th>Skapad</th>
            <th>Åtgärd</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($listItems as $item): ?>
            <tr>
              <td><?=  htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?=  htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?=  htmlspecialchars((string) $item['priority'], ENT_QUOTES, 'UTF-8') ?></td>
              <td>
                <?php
                  $rawDate = $item['created_at'] ?? '';
                  $timestamp = $rawDate !== '' ? strtotime((string) $rawDate) : false;
                  $formattedDate = $timestamp !== false ? date('Y-m-d', $timestamp) : '';
                ?>
                <?= htmlspecialchars($formattedDate, ENT_QUOTES, 'UTF-8') ?>
              </td>
              <td>
                <form method="POST">
                  <input type="hidden" name="delete_id" value="<?= (int) $item['id'] ?>">
                  <button type="submit">Ta bort</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <section class="form-container">
        <h2>Lägg till i listan</h2>
        <form method="POST">
            <div>
              <label for="name">Namn</label>
              <input type="text" id="name" name="name" autocomplete="off" value="<?= $nameValue ?>">
              <?php if ($errorName !== ''): ?>
                <p class="warning"><?= $errorName ?></p>
              <?php endif; ?>
            </div>

            <div>
              <label for="description">Beskrivning</label>
              <textarea id="description" name="description" rows="3"><?= $descriptionValue ?></textarea>
              <?php if ($errorDescription !== ''): ?>
                <p class="warning"><?= $errorDescription ?></p>
              <?php endif; ?>
            </div>

            <div>
              <label for="priority">Prioritet</label>
              <select id="priority" name="priority">
                <option value="1">1 - Låg</option>
                <option value="2" selected>2 - Medel</option>
                <option value="3">3 - Hög</option>
              </select>
            </div>

            <div class="button-container">
              <button type="submit" name="add-item">Lägg till</button>
              <button type="submit" name="reset">Rensa</button>
            </div>
        </form>
      </section>
    </section>
  </main>
  <footer>
    <div class="footer-content">
      <ul class="list">
        <li>Ludvig Rosenqvist</li>
        <li>2026</li>
        <li>Laboration 2</li>
      </ul>
    </div>
  </footer>
</body>
</html>