<?php
session_start();
require_once 'connexion.php';

$recherche = trim($_GET['auteur'] ?? '');
$livres = [];

if ($recherche !== '') {
    $requete = $connexion->prepare("
        SELECT l.nolivre, l.titre, l.anneeparution, l.image, a.nom, a.prenom
        FROM livre l
        INNER JOIN auteur a ON l.noauteur = a.noauteur
        WHERE a.nom LIKE :recherche OR a.prenom LIKE :recherche
        ORDER BY l.titre ASC
    ");
    $requete->execute([':recherche' => '%' . $recherche . '%']);
    $livres = $requete->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recherche — Biblio-Drive</title>
    <link href="bootstrap.min.css" rel="stylesheet">
    <link href="style.css?v=2" rel="stylesheet">

</head>
<body>
    <div class="container py-3">
        <?php include 'entete.php'; ?>

        <div class="row g-4">
            <div class="col-md-8">
                <h1 class="h4 mb-3">
                    Résultats pour « <?php echo htmlspecialchars($recherche); ?> »
                </h1>

                <?php if ($recherche === ''): ?>
                    <div class="alert alert-warning">Saisissez le nom d'un auteur dans la barre de recherche.</div>
                <?php elseif (empty($livres)): ?>
                    <div class="alert alert-info">Aucun livre trouvé pour cet auteur.</div>
                <?php else: ?>
                    <div class="list-group">
                        <?php foreach ($livres as $livre): ?>
                            <a
                                href="detail.php?nolivre=<?php echo (int) $livre['nolivre']; ?>"
                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                            >
                                <div>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($livre['titre']); ?></div>
                                    <small class="text-muted">
                                        <?php echo htmlspecialchars(trim($livre['prenom'] . ' ' . $livre['nom'])); ?>
                                    </small>
                                </div>
                                <span class="badge bg-secondary"><?php echo (int) $livre['anneeparution']; ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-md-4">
                <?php include 'authentification.php'; ?>
            </div>
        </div>
    </div>

   <script src="https://jsdelivr.net" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://jsdelivr.net" integrity="sha384-89aa4glufciPv46aKltztWQEmk+Tu9W2RhzXr6VcnUUEub7F8+06RcL2RYLCOHUq" crossorigin="anonymous"></script>


    <?php include 'cookies.php'; ?>
</body>
</html>
