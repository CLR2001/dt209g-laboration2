<?php
require_once __DIR__ . '/bootstrap/init.php';
require_once __DIR__ . '/config.php';

$database = new Database($dbConfig);
$bucketList = new BucketList($database->connect());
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
  </header>
  <main>
    <h1>Hello</h1>
  </main>
  <footer>
    <ul class="list">
      <li>Ludvig Rosenqvist</li>
      <li>2026</li>
      <li>Laboration 2</li>
    </ul>
  </footer>
</body>
</html>