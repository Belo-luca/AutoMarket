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
            <?php
            $pagina_corrente = basename($_SERVER['PHP_SELF']);
            ?>
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= ($pagina_corrente == 'index.php') ? 'active' : ''; ?>" 
                        aria-current="<?= ($pagina_corrente == 'index.php') ? 'page' : 'false'; ?>" 
                        href="/../index.php">
                        <i class="bi bi-house-door me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($pagina_corrente == 'catalogo.php') ? 'active' : ''; ?>" 
                        aria-current="<?= ($pagina_corrente == 'catalogo.php') ? 'page' : 'false'; ?>" 
                        href="/../catalogo.php">
                        Catalogo
                        </a>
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
    <body>
        <script>
            const currentLocation = location.href;
            const menuItems = document.querySelectorAll('#navbar a');
            menuItems.forEach(item => {
            if (item.href === currentLocation) {
                item.classList.add('active');
            }
            });
        </script>
    </body>
        