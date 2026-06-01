<?php
require_once "db.php";

$search = $_GET["search"] ?? "";

if ($search !== "") {
    $stmt = $pdo->prepare("
        SELECT * FROM auto
        WHERE modello LIKE ? OR colore LIKE ? OR anno LIKE ?
        ORDER BY id DESC
    ");
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM auto ORDER BY id DESC");
}

$auto = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalAuto = $pdo->query("SELECT COUNT(*) FROM auto")->fetchColumn();
$kmMedi = $pdo->query("SELECT ROUND(AVG(kilometri)) FROM auto")->fetchColumn();
$annoRecente = $pdo->query("SELECT MAX(anno) FROM auto")->fetchColumn();

function fotoAuto($foto)
{
    if (!$foto) return "";
    if (str_starts_with($foto, "http")) return $foto;
    return "uploads/" . $foto;
}
?>

<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <title>ZORAK Concessionario</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>

<body>

    <div class="layout">

        <aside class="sidebar">
            <div>
                <div class="zorak-logo">
                    <img src="assets/logo-zorak.png" alt="ZORAK Logo">
                </div>

                <nav>
                    <a class="active" href="index.php">Dashboard</a>
                    <a href="create.php">Aggiungi Auto</a>
                    <a href="index.php">Auto in Vendita</a>
                </nav>
            </div>

            <div class="sidebar-card">
                <h3>ZORAK Premium</h3>
                <p>Gestione professionale delle auto in vendita con immagini realistiche e database MySQL.</p>
            </div>
        </aside>

        <main class="main">

            <section class="hero">
                <div>
                    <span class="eyebrow">Benvenuto in</span>
                    <h2>ZORAK</h2>
                    <h3>Concessionario</h3>
                    <p>Gestisci il parco auto della concessionaria con un pannello elegante, moderno e completo.</p>
                    <a class="hero-btn" href="create.php">+ Inserisci nuova auto</a>
                </div>
            </section>

            <section class="stats">
                <div class="stat-card">
                    <span>Auto totali</span>
                    <strong><?= $totalAuto ?></strong>
                </div>
                <div class="stat-card">
                    <span>Km medi</span>
                    <strong><?= $kmMedi ? number_format($kmMedi, 0, ",", ".") : 0 ?></strong>
                </div>
                <div class="stat-card">
                    <span>Anno più recente</span>
                    <strong><?= $annoRecente ?: "-" ?></strong>
                </div>
            </section>

            <section class="content-card">

                <div class="section-header">
                    <div>
                        <h2>Auto in Vendita</h2>
                        <p>Elenco completo delle vetture disponibili nel database.</p>
                    </div>

                    <a class="btn primary" href="create.php">+ Aggiungi Auto</a>
                </div>

                <form class="search-form" method="GET">
                    <input type="text" name="search" placeholder="Cerca modello, colore o anno..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit">Cerca</button>
                </form>

                <div class="cars-grid">
                    <?php if (count($auto) > 0): ?>
                        <?php foreach ($auto as $car): ?>
                            <article class="car-card">
                                <div class="car-image-box">
                                    <?php $foto = fotoAuto($car["foto"]); ?>
                                    <?php if ($foto): ?>
                                        <img src="<?= htmlspecialchars($foto) ?>" alt="<?= htmlspecialchars($car["modello"]) ?>">
                                    <?php else: ?>
                                        <div class="photo-placeholder">🚗</div>
                                    <?php endif; ?>
                                </div>

                                <div class="car-card-body">
                                    <div class="car-title-row">
                                        <h3><?= htmlspecialchars($car["modello"]) ?></h3>
                                        <span>#<?= $car["id"] ?></span>
                                    </div>

                                    <div class="car-info">
                                        <div>
                                            <small>Anno</small>
                                            <strong><?= htmlspecialchars($car["anno"]) ?></strong>
                                        </div>
                                        <div>
                                            <small>Colore</small>
                                            <strong><?= htmlspecialchars($car["colore"]) ?></strong>
                                        </div>
                                        <div>
                                            <small>Kilometri</small>
                                            <strong><?= number_format($car["kilometri"], 0, ",", ".") ?> km</strong>
                                        </div>
                                    </div>

                                    <div class="actions">
                                        <a class="btn edit" href="edit.php?id=<?= $car["id"] ?>">Modifica</a>
                                        <a class="btn delete" href="delete.php?id=<?= $car["id"] ?>" onclick="return confirm('Vuoi davvero eliminare questa auto?')">Elimina</a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty">Nessuna auto trovata.</div>
                    <?php endif; ?>
                </div>

            </section>

            <footer>
                Realizzato da Giovanni Barone e Salvatore Attardi 5Ai
            </footer>

        </main>

    </div>

</body>

</html>