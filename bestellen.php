<?php
require_once __DIR__ . '/menu.php';

$pageTitle = 'BugBistro - Bestellen';
$selectedItem = null;
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedId = (int) ($_POST['item_id'] ?? 0);

    foreach ($menuItems as $item) {
        if ($item['id'] === $selectedId) {
            $selectedItem = $item;
            break;
        }
    }

    if ($selectedItem !== null) {
        $message = 'Je bestelling voor ' . $selectedItem['name'] . ' is ontvangen!'
    } else {
        $message = 'Kies eerst een geldig menu-item.';
    }
}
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
    <header class="small-header">
        <nav>
            <strong>🐞 BugBistro</strong>
            <a href="index.php">Home</a>
            <a href="bestellen.php">Bestellen</a>
        </nav>
    </header>

    <main class="container">
        <h1>Lunch bestellen</h1>
        <p>Kies hieronder je lunch. Let op: deze demo-app bevat expres één kleine fout.</p>

        <?php if ($message !== ''): ?>
            <p class="notice"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="post" class="grid">
            <?php foreach ($menuItems as $item): ?>
                <label class="card menu-item">
                    <input type="radio" name="item_id" value="<?= $item['id'] ?>">
                    <span class="menu-title"><?= htmlspecialchars($item['name']) ?></span>
                    <span><?= htmlspecialchars($item['description']) ?></span>
                    <span class="price">€<?= number_format($item['price'], 2, ',', '.') ?></span>
                    <?php if ($item['vegetarian']): ?>
                        <span class="tag">Vegetarisch</span>
                    <?php endif; ?>
                </label>
            <?php endforeach; ?>

            <button class="button" type="submit">Bestelling plaatsen</button>
        </form>
    </main>
</body>
</html>
