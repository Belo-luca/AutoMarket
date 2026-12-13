<?php
Session_start();
/*
$_SESSION["loggato"] = true;
$_SESSION["nome"] = "Mario";
*/
if (isset($_SESSION["loggato"]) && $_SESSION["loggato"] === true) {
}
$automobili = [
    [
        "id" => 1,
        "marca" => "Fiat",
        "modello" => "500",
        "versione" => "1.0 Hybrid Dolcevita",
        "anno" => 2023,
        "km" => "24.800",
        "alimentazione" => "Hybrid",
        "prezzo" => "13.490",
        "foto" => "https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=900"
    ],
    [
        "id" => 2,
        "marca" => "Peugeot",
        "modello" => "208",
        "versione" => "PureTech 100 Allure",
        "anno" => 2024,
        "km" => "15.500",
        "alimentazione" => "Benzina",
        "prezzo" => "17.900",
        "foto" => "https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=900"
    ],
    [
        "id" => 3,
        "marca" => "Jeep",
        "modello" => "Avenger",
        "versione" => "1.2 Turbo Longitude",
        "anno" => 2025,
        "km" => "8.200",
        "alimentazione" => "Benzina",
        "prezzo" => "21.900",
        "foto" => "https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=900"
    ]
];
?>
<!DOCTYPE html>
<html lang="it">

<head>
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

    <header class="site-header">
        <nav class="navbar navbar-expand-lg container">
            <a class="navbar-brand logo" href="index.php">
                Auto<span>Market</span>
                <small>by Luca Belometti</small>
            </a>

            <button
                id="burgerBtn"
                class="piston-btn"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu"
                aria-label="Apri menu di navigazione"
                aria-controls="menu"
                aria-expanded="false">
                <svg class="piston-svg" viewBox="0 0 32 32" aria-hidden="true">
                    <path class="piston-head" d="M8 6.5h16a2 2 0 0 1 2 2V18c0 2.5-1.6 4.5-3.8 5.2L20.5 24h-9l-1.7-.8C7.6 22.5 6 20.5 6 18V8.5a2 2 0 0 1 2-2Z" />
                    <line class="piston-ring-1" x1="6.5" y1="10.5" x2="25.5" y2="10.5" />
                    <line class="piston-ring-2" x1="6.5" y1="14" x2="25.5" y2="14" />
                    <circle class="piston-rod" cx="16" cy="18.5" r="2.2" />
                    <line class="piston-rod" x1="16" y1="24" x2="16" y2="29.5" />
                    <g class="close-cross">
                        <line x1="8" y1="8" x2="24" y2="24" />
                        <line x1="24" y1="8" x2="8" y2="24" />
                    </g>
                </svg>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php"><i class="bi bi-house-door me-1"></i>Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="catalogo.php">Catalogo</a>
                    </li>
                </ul>
                <div class="header-actions d-flex align-items-center gap-3">
                    <a href="preferiti.php" class="header-link"><i class="bi bi-heart"></i> Preferiti</a>
                    <a href="login.php" class="header-link"><i class="bi bi-person"></i>
                        <?php if (isset($_SESSION["loggato"]) && $_SESSION["loggato"] === true): ?>
                            <?php echo htmlspecialchars($_SESSION["nome"]); ?>
                        <?php else: ?>
                            Accedi
                        <?php endif; ?>
                    </a>
                    <a href="login.php" class="btn btn-main btn-sm aggiungi"><i class="bi bi-plus-lg"></i> Aggiungi veicolo</a>
                </div>
            </div>
        </nav>
    </header>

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
        <?php if (isset($_SESSION["loggato"]) && $_SESSION["loggato"] === true): ?>
            <section class="home-columns">
                <div class="section-block favorites-block">
                    <div class="section-heading">
                        <div>
                            <h2>I tuoi preferiti</h2>
                            <p>Le auto che hai salvato</p>
                        </div>
                        <a href="preferiti.php" class="small-link">Vedi tutti <i class="bi bi-arrow-right"></i></a>
                    </div>
                    <div class="empty-favorites">
                        <i class="bi bi-heart"></i>
                        <div>
                            <strong>Non hai ancora preferiti</strong>
                            <p>Accedi e salva le auto che ti interessano.</p>
                        </div>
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
        <?php endif; ?>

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
                                <span class="car-tag">Disponibile</span>
                                <button class="favorite-button" type="button" aria-label="Aggiungi ai preferiti">
                                    <i class="bi bi-heart"></i>
                                </button>
                            </div>

                            <div class="car-info">
                                <h3><?= htmlspecialchars($auto["marca"] . " " . $auto["modello"]) ?></h3>
                                <p class="car-version"><?= htmlspecialchars($auto["versione"]) ?></p>

                                <div class="car-details">
                                    <span><i class="bi bi-calendar3"></i> <?= (int)$auto["anno"] ?></span>
                                    <span><i class="bi bi-speedometer2"></i> <?= htmlspecialchars($auto["km"]) ?> km</span>
                                    <span><i class="bi bi-fuel-pump"></i> <?= htmlspecialchars($auto["alimentazione"]) ?></span>
                                </div>

                                <div class="car-bottom">
                                    <strong>€ <?= htmlspecialchars($auto["prezzo"]) ?></strong>
                                    <a href="dettaglio.php?id=<?= (int)$auto["id"] ?>" class="view-link">Vedi auto <i class="bi bi-arrow-right"></i></a>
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