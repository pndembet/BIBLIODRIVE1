<div class="card shadow-sm">
    <div class="card-body">
        <?php if (!isset($_SESSION['mel'])): ?>
            <h5 class="card-title text-center mb-3">Se connecter</h5>

            <?php if (!empty($erreurConnexion)): ?>
                <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($erreurConnexion); ?></div>
            <?php endif; ?>

            <form action="accueil.php" method="POST">
                <div class="mb-3">
                    <label for="mel" class="form-label">Identifiant (email)</label>
                    <input type="email" class="form-control" id="mel" name="mel" required>
                </div>
                <div class="mb-3">
                    <label for="motdepasse" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="motdepasse" name="motdepasse" required>
                </div>
                <button type="submit" name="btnConnexion" class="btn btn-primary w-100">Connexion</button>
            </form>
        <?php else: ?>
            <h5 class="card-title text-center"><?php echo htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']); ?></h5>
            <p class="text-center text-muted small mb-2"><?php echo htmlspecialchars($_SESSION['mel']); ?></p>
            <p class="text-center">
                <span class="badge bg-info text-dark"><?php echo htmlspecialchars($_SESSION['profil']); ?></span>
            </p>
            <hr>
            <?php if ($_SESSION['profil'] === 'administrateur'): ?>
                <div class="d-grid gap-2 mb-3">
                    <a href="ajouter_auteur.php" class="btn btn-outline-primary btn-sm">✍️ Ajouter un auteur</a>
                    <a href="ajouter_livres.php" class="btn btn-outline-primary btn-sm">➕ Ajouter un livre</a>
                    <a href="ajouter_membre.php" class="btn btn-outline-secondary btn-sm">👤 Créer un membre</a>
                </div>
            <?php endif; ?>
            <form action="accueil.php" method="POST">
                <button type="submit" name="btnDeconnexion" class="btn btn-danger w-100">Se déconnecter</button>
            </form>
        <?php endif; ?>
    </div>
</div>
