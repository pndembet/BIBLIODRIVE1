<nav class="navbar navbar-expand-lg border-bottom mb-4 p-3">
    <div class="container-fluid">
        <div class="w-75">
            <p class="mb-2 text-muted small">
                La Bibliothèque de Moulinsart est fermée au public jusqu'à nouvel ordre. Mais il vous est possible de réserver et retirer vos livres via notre service Biblio Drive !
            </p>
            <form class="d-flex" action="lister_livres.php" method="GET">
                <input class="form-control me-2" type="search" name="auteur" placeholder="Rechercher dans le catalogue (saisissez le nom de l'auteur)" required>
                <button class="btn btn-outline-success" type="submit">🔍</button>
            </form>
        </div>

        <div class="d-flex flex-column align-items-end">
            <a href="accueil.php" class="text-decoration-none text-dark fw-bold mb-2">
                🏰 Biblio-Drive Moulinsart
            </a>
            <a href="panier.php" class="btn btn-primary btn-sm">
                🛒 Panier (<?php echo isset($_SESSION['panier']) ? count($_SESSION['panier']) : 0; ?>)
            </a>
        </div>
    </div>
</nav>
