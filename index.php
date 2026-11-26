<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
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
  <main class="main-index">
    <div class="main-content main-small">
      <section>
        <h1>Laboration 2</h1>
        <p>av Ludvig Rosenqvist</p>
      </section>
      <section>
        <h2>Uppgiftsbeskrivning</h2>
        <p>
          Laboration 2 i kursen DT209G introducerar PHP, databaskopplingar och databashantering med phpMyAdmin. Uppgiften handlar även om att utforska hur AI kan användas som stöd i webbutveckling.
        </p>
      </section>
      <section>
        <h2>Arbetssätt</h2>
        <p>
          Denna webbplats är utvecklad med objektorienterad programmering i PHP. Funktionaliteten är uppdelad i separata filer som ligger i mappar utifrån sitt syfte. Under utvecklingen användes XAMPP för att köra lokala Apache- och MySQL-servrar, vilket gjorde det möjligt att testa databasfunktionen utan att vara uppkopplad mot MIUN:s server. För kopplingen mellan PHP och databasen valdes PDO framför mysqli, eftersom PDO fungerar med flera databassystem medan mysqli är begränsat till MySQL och MariaDB.
        </p>
      </section>

      <section>
        <h2>Reflektioner</h2>
        <p>
          Överlag har PHP inte varit väldigt smidigt att arbeta med, språket känns omodernt, speciellt efter att ha lärt sig skapa webbplatser med Next.js. Den stora skillnaden mellan de två alternativen är att man med PHP behöver byta programmeringspråk för de olika filerna jämfört med Next.js, som håller sig till antingen JavaScript eller TypeScript för alla filer.
        </p>
        <p>
          Däremot har det inte alls varit onödigt att lära sig grunderna i PHP, utan man har fått en överblick över hur stor del av webbutvecklingen PHP används inom och hur etablerat det är på marknaden. Stödet för PHP verkar också vara mycket större och det fungerar på majoriteten av webbhotell utan att behöva genomgå ett byggsteg som en Next.js-applikation behöver.
        </p>
      </section>
    </div>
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