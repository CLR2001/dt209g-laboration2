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
  <main>
    <div class="main-content main-small">
      <h1>AI</h1>
      <p class="hero-text">
        Denna webbplats är skapad med skriptspråket PHP där Google Geminis AI-assistent har underlättat arbetet för att utveckla en bättre och mer komplett webbplats inom tidsramarna.
      </p>
      <section>
        <h2>Hjälp under utveckling</h2>
        <p>
          Majoriteten av användningen av AI-verktyget har inte varit att generera stora mängder kod, utan i stället att optimera och utvärdera redan skrivna kodsnuttar. Möjligheten att se vad i den egna koden som skapar redundans eller gör den svårläst har varit oerhört hjälpsamt. Den insikten kunde sedan appliceras på kod som skrevs senare i utvecklingen för att skapa en bra struktur från början och slippa skriva om stora delar i efterhand.
        </p>
      </section>
      <section>
        <h2>Generering av kod</h2>
        <p>
          Den kod som genererats för webbplatsen har begränsats till sådant som sparar tid utan att kräva komplexa lösningar. I HTML efterfrågades till exempel en tabell med ett visst antal th-, tr- och td-taggar för att få en färdig mall och lägga fokus på logiken i stället. Ett annat exempel är när en tabell skrevs i SQL och skickades in för att få ut en PHP-klass som speglar strukturen. Nedan visas den egenskrivna SQL-tabellen och därefter den genererade PHP-klassen:
        </p>
        <div class="code-container">
          <blockquote class="code-quote">
            <span class="kw">CREATE TABLE IF NOT EXISTS</span> bucket_list (<br>
            &nbsp;&nbsp;<span class="prop">id</span> <span class="type">SMALLINT UNSIGNED</span> <span class="kw">AUTO_INCREMENT PRIMARY KEY</span>,<br>
            &nbsp;&nbsp;<span class="prop">name</span> <span class="type">VARCHAR</span>(<span class="num">255</span>) <span class="kw">NOT NULL</span>,<br>
            &nbsp;&nbsp;<span class="prop">description</span> <span class="type">TEXT</span> <span class="kw">NOT NULL</span>,<br>
            &nbsp;&nbsp;<span class="prop">priority</span> <span class="type">TINYINT</span> <span class="kw">NOT NULL DEFAULT</span> <span class="num">1</span>,<br>
            &nbsp;&nbsp;<span class="prop">created_at</span> <span class="type">TIMESTAMP</span> <span class="kw">NOT NULL DEFAULT</span> <span class="kw">CURRENT_TIMESTAMP</span><br>
            );
            </blockquote>
    
            <blockquote class="code-quote">
            <span class="kw">class</span> BucketListItem {<br>
            &nbsp;&nbsp;<span class="kw">public</span> ?<span class="type">int</span> <span class="prop">$id</span> = <span class="num">null</span>;<br>
            &nbsp;&nbsp;<span class="kw">public</span> <span class="type">string</span> <span class="prop">$name</span> = <span class="str">''</span>;<br>
            &nbsp;&nbsp;<span class="kw">public</span> <span class="type">string</span> <span class="prop">$description</span> = <span class="str">''</span>;<br>
            &nbsp;&nbsp;<span class="kw">public</span> <span class="type">int</span> <span class="prop">$priority</span> = <span class="num">1</span>;<br>
            &nbsp;&nbsp;<span class="kw">public</span> ?<span class="type">string</span> <span class="prop">$createdAt</span> = <span class="num">null</span>;<br>
            }
          </blockquote>
        </div>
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