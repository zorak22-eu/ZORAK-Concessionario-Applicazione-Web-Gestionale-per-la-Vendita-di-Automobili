<?php
require_once "db.php";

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
            INSERT INTO auto (modello, anno, colore, kilometri, foto)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$modello, $anno, $colore, $kilometri, $foto]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Aggiungi Auto - ZORAK</title>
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
            <span class="eyebrow">Nuovo inserimento</span>
            <h2>Aggiungi auto in vendita</h2>
            <p class="form-subtitle">Inserisci i dati della vettura. Nel campo foto puoi mettere un link immagine reale.</p>

            <?php if ($error): ?>
                <div class="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">

                <div class="input-group">
                    <label>Modello auto</label>
                    <input type="text" name="modello" placeholder="Es. BMW Serie 3" required>
                </div>

                <div class="two-cols">
                    <div class="input-group">
                        <label>Anno</label>
                        <input type="number" name="anno" placeholder="Es. 2021" required>
                    </div>

                    <div class="input-group">
                        <label>Colore</label>
                        <input type="text" name="colore" placeholder="Es. Nero" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Kilometri</label>
                    <input type="number" name="kilometri" placeholder="Es. 45000" required>
                </div>

                <div class="input-group">
                    <label>URL foto reale</label>
                    <input type="url" name="foto" placeholder="https://...">
                </div>

                <button class="submit-btn" type="submit">Salva auto</button>

            </form>

            <a class="back-link" href="index.php">← Torna alla dashboard</a>
        </div>

    </div>

</div>

</body>
</html>
