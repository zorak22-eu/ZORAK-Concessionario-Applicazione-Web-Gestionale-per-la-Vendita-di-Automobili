<?php
require_once "db.php";

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM auto WHERE id = ?");
$stmt->execute([$id]);
$car = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$car) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $modello = trim($_POST["modello"]);
    $anno = trim($_POST["anno"]);
    $colore = trim($_POST["colore"]);
    $kilometri = trim($_POST["kilometri"]);
    $foto = trim($_POST["foto"]);

    if ($modello === "" || $anno === "" || $colore === "" || $kilometri === "") {
        $error = "Compila tutti i campi obbligatori.";
    } else {
        $stmt = $pdo->prepare("
            UPDATE auto
            SET modello = ?, anno = ?, colore = ?, kilometri = ?, foto = ?
            WHERE id = ?
        ");
        $stmt->execute([$modello, $anno, $colore, $kilometri, $foto, $id]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <title>Modifica Auto - ZORAK</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>

<body>

    <div class="form-page">

        <div class="form-shell">

            <div class="form-brand">
                <div class="brand-logo">
                    <div class="logo-icon">
                        <div class="logo-car-roof"></div>
                        <div class="logo-car-body"></div>
                        <div class="logo-wheel wheel-left"></div>
                        <div class="logo-wheel wheel-right"></div>
                    </div>
                    <div>
                        <h1>ZORAK</h1>
                        <p>CONCESSIONARIO</p>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <span class="eyebrow">Modifica record</span>
                <h2>Modifica auto</h2>
                <p class="form-subtitle">Aggiorna i dati e il link della foto reale della vettura.</p>

                <?php if (!empty($car["foto"])): ?>
                    <img class="preview-photo" src="<?= htmlspecialchars($car["foto"]) ?>" alt="Foto auto">
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST">

                    <div class="input-group">
                        <label>Modello auto</label>
                        <input type="text" name="modello" value="<?= htmlspecialchars($car["modello"]) ?>" required>
                    </div>

                    <div class="two-cols">
                        <div class="input-group">
                            <label>Anno</label>
                            <input type="number" name="anno" value="<?= htmlspecialchars($car["anno"]) ?>" required>
                        </div>

                        <div class="input-group">
                            <label>Colore</label>
                            <input type="text" name="colore" value="<?= htmlspecialchars($car["colore"]) ?>" required>
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Kilometri</label>
                        <input type="number" name="kilometri" value="<?= htmlspecialchars($car["kilometri"]) ?>" required>
                    </div>

                    <div class="input-group">
                        <label>URL foto reale</label>
                        <input type="url" name="foto" value="<?= htmlspecialchars($car["foto"]) ?>">
                    </div>

                    <button class="submit-btn" type="submit">Aggiorna auto</button>

                </form>

                <a class="back-link" href="index.php">← Torna alla dashboard</a>
            </div>

        </div>

    </div>

</body>

</html>