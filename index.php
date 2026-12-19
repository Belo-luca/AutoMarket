<?php
include_once 'db.php';
session_start();

$_SESSION['loggato'] = true;
$_SESSION['nome'] = 'giulia';
$_SESSION['id'] = 2 ;

if (!isset($_SESSION['id'])) {
    $_SESSION['id'] = 0;
}

$query = "SELECT id FROM automobili WHERE utente_id <> ?";
$stmtId = mysqli_prepare($link, $query);
mysqli_stmt_bind_param($stmtId, 'i', $_SESSION['id']);
mysqli_stmt_execute($stmtId);
$risultato = mysqli_stmt_get_result($stmtId);   

$tuttiId = [];
while ($riga = mysqli_fetch_assoc($risultato)) {
    $tuttiId[] = (int) $riga['id'];
}
mysqli_stmt_close($stmtId);

$idCasuali = [];
if (count($tuttiId) >= 3) {
    $chiaviCasuali = array_rand($tuttiId, 3);
    foreach ($chiaviCasuali as $chiave) {
        $idCasuali[] = $tuttiId[$chiave];
    }
}

$automobili = [];
if (!empty($idCasuali)) {
    $placeholders = implode(',', array_fill(0, count($idCasuali), '?'));
    $tipi = str_repeat('i', count($idCasuali)) . 'i';

    $sql = "SELECT * FROM automobili WHERE id IN ($placeholders) AND utente_id <> ?";
    $stmt = mysqli_prepare($link, $sql);
    $params = array_values($idCasuali);
    $params[] = (int) $_SESSION['id'];
    mysqli_stmt_bind_param($stmt, $tipi, ...$params);
    mysqli_stmt_execute($stmt);
    $risultatoAuto = mysqli_stmt_get_result($stmt);

    while ($riga = mysqli_fetch_assoc($risultatoAuto)) {
        $automobili[] = $riga;
    }

    mysqli_stmt_close($stmt);
}

$preferiti = [];

if (isset($_SESSION['id'])) {
    $stringaQuery = "SELECT automobile_id FROM preferiti WHERE utente_id = ?";
    $trovaPreferiti = mysqli_prepare($link, $stringaQuery);
    
    mysqli_stmt_bind_param($trovaPreferiti, 'i', $_SESSION['id']);.
    mysqli_stmt_execute($trovaPreferiti);
    
    $risultatoPreferiti = mysqli_stmt_get_result($trovaPreferiti);
    $righe = mysqli_fetch_all($risultatoPreferiti, MYSQLI_ASSOC);
    
    $preferiti = array_column($righe, 'auto_id');
    
    mysqli_stmt_close($trovaPreferiti);
}


?>
<!DOCTYPE html>
<html lang="it">

<head>
    <link rel="icon" type="image/png" href="assets/img/Logo_automarket.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoMarket</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>
    <main class="container">
        <section class="hero">
            <div class="hero-text">
                <span class="eyebrow">AUTO USATE, SCELTE CON CURA</span>
                <h1>Trova la tua<br>prossima auto.</h1>
                <p>Sfoglia le auto disponibili e trova quella giusta per te.</p>
                <a href="catalogo.php" class="btn btn-main">Esplora il catalogo <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=1200" alt="Automobile in evidenza">
            </div>
        </section>
        <?php if (isset($_SESSION["loggato"]) && $_SESSION["loggato"] === true  && count($preferiti)>0):?>
            <section class="home-columns">
                <div class="section-block favorites-block">
                    <div class="section-heading">
                        <div>
                            <h2>I tuoi preferiti</h2>
                            <p>Le auto che hai salvato</p>
                        </div>
                        <a href="preferiti.php" class="small-link">Vedi tutti <i class="bi bi-arrow-right"></i></a>
                    </div>
                    <div class="favorites-list">
                    <article class="vehicle-card">
                        <div class="vehicle-card__media">
                            <img src="peugeot-208.jpg" alt="Peugeot 208" class="vehicle-card__img">
                        </div>
                    <?php foreach ($automobili as $auto): ?>
                        <div class="vehicle-card__body">
                            <h3 class="vehicle-card__title"><?= htmlspecialchars($_SESSION["marca"]) ?></h3>
                            <p class="vehicle-card__trim"><?= htmlspecialchars($_SESSION["modello"]) ?></p>
                            <p class="vehicle-card__meta"><?= htmlspecialchars($_SESSION["immatricolazione"]) ?> · <?= htmlspecialchars($_SESSION["chilometri"]) ?></p>
                            <p class="vehicle-card__price"><?= htmlspecialchars($_SESSION["prezzo"]) ?></p>
                        </div>

                        <div class="vehicle-card__actions">
                            <a href="#" class="vehicle-card__btn">
                                <span>Vedi veicolo</span>
                                <svg class="vehicle-card__arrow" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>

                            <button type="button" class="vehicle-card__fav" aria-label="Salva nei preferiti" aria-pressed="true">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="currentColor"/>
                                </svg>
                            </button>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
                </div>
                <div class="section-block personal-block">
                    <div class="section-heading">
                        <div>
                            <h2>Benvenuto\a <?= htmlspecialchars($_SESSION["nome"]) ?></h2>
                            <p>Gestisci il tuo account</p>
                        </div>
                    </div>
                    <a href="login.php" class="personal-link">
                        <span><i class="bi bi-person"></i> Il mio account</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="login.php" class="personal-link">
                        <span><i class="bi bi-plus-circle"></i> Aggiungi veicolo</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </section>
        <?php endif;     ?>

        <section class="catalog-preview">
            <div class="section-heading">
                <div>
                    <h2>Dal catalogo</h2>
                    <p>Scopri alcune delle auto disponibili.</p>
                </div>
                <a href="catalogo.php" class="small-link">Vedi tutto il catalogo <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="row g-4">
                <?php foreach ($automobili as $auto): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="car-card">
                            <div class="car-photo">
                                <img
                                    src="<?= htmlspecialchars($auto["foto"]) ?>"
                                    alt="<?= htmlspecialchars($auto["marca"] . " " . $auto["modello"]) ?>"
                                    loading="lazy">
                                <button class="favorite-button" type="button" aria-label="Aggiungi ai preferiti">
                                    <i class="bi bi-heart"></i>
                                </button>
                            </div>
                            <div class="car-info">
                                <h3><?= htmlspecialchars($auto["marca"] . " " . $auto["modello"]) ?></h3>
                                <div class="car-details">
                                    <span><i class="bi bi-calendar3"></i> <?= (int)$auto["immatricolazione"] ?></span>
                                    <span><i class="bi bi-speedometer2"></i> <?= htmlspecialchars($auto["chilometri"]) ?> km</span>
                                    <?php if ($auto["Alimentazione"] === "Elettrica"): ?>
                                        <span><i class="bi bi-lightning"></i> <?= htmlspecialchars($auto["Alimentazione"]) ?></span>
                                    <?php elseif ($auto["Alimentazione"] === "Ibrida"): ?>
                                        <span><i class="bi bi-fuel-pump"></i><i class="bi bi-lightning"></i> <?= htmlspecialchars($auto["Alimentazione"]) ?></span>
                                    <?php else: ?>
                                        <span><i class="bi bi-fuel-pump"></i> <?= htmlspecialchars($auto["Alimentazione"]) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="car-bottom">
                                    <strong class="prezzo">€ <?= htmlspecialchars($auto["prezzo"]) ?></strong>
                                </div>
                                <div class="car-bottom">
                                    <a href="dettaglio.php?id=<?= (int)$auto["id"] ?>" class="btn btn-dettaglio">Vedi veicolo <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>

</html>