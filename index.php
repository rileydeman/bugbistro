<?php
require_once __DIR__ . '/menu.php';

$pageTitle = 'BugBistro - Lunchbestelling';
$featured = getFeaturedItem($menuItems);
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="hero">
        <nav>
            <strong>🐞 BugBistro</strong>
            <a href="index.php">Home</a>
            <a href="bestellen.php">Bestellen</a>
        </nav>
        <div>
            <p class="eyebrow">Interne demo-app</p>
            <h1>Lunch bestellen zonder bugs in je broodje.</h1>
            <p>Een kleine PHP-website voor medewerkers die snel een lunch willen kiezen.</p>
            <a class="button" href="bestellen.php">Bekijk menu</a>
        </div>
    </header>

    <main class="container">
        <section class="card highlight">
            <div>
                <p class="eyebrow">Aanrader van vandaag</p>
                <h2><?= htmlspecialchars($featured['name']) ?></h2>
                <p><?= htmlspecialchars($featured['description']) ?></p>
            </div>
            <p class="price">€<?= number_format($featured['price'], 2, ',', '.') ?></p>
        </section>

        <section>
            <h2>Waarom BugBistro?</h2>
            <div class="grid">
                <article class="card"><h3>Snel</h3><p>Kies een lunch in minder dan één minuut.</p></article>
                <article class="card"><h3>Overzichtelijk</h3><p>Alle opties staan netjes op één pagina.</p></article>
                <article class="card"><h3>Leerzaam</h3><p>Perfect om een kleine fout in PHP te leren debuggen.</p></article>
            </div>
        </section>
    </main>
</body>
</html>
