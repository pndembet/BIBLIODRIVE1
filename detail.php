<?php
session_start();
require_once 'connexion.php';

$nolivre = isset($_GET['nolivre']) ? (int) $_GET['nolivre'] : 0;
$messagePanier = '';


if (isset($_POST['btnEmprunter']) && isset($_SESSION['mel']) && $nolivre > 0) {
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }


    $reqEnCours = $connexion->prepare("SELECT COUNT(*) FROM emprunter WHERE mel = :mel AND dateretour IS NULL");
    $reqEnCours->execute([':mel' => $_SESSION['mel']]);
    $nbEnCours = (int) $reqEnCours->fetchColumn();

    if (in_array($nolivre, $_SESSION['panier'])) {
        $messagePanier = '<div class="alert alert-warning mt-3">Ce livre est déjà dans votre panier.</div>';
    } elseif (($nbEnCours + count($_SESSION['panier'])) >= 5) {
        $messagePanier = '<div class="alert alert-danger mt-3">Limite atteinte : 5 emprunts maximum (en cours + panier).</div>';
    } else {
        $_SESSION['panier'][] = $nolivre;
        $messagePanier = '<div class="alert alert-success mt-3">Livre ajouté à votre panier ! <a href="panier.php" class="alert-link">Voir le panier</a></div>';
    }
}

$livre = null;
$disponible = false;

if ($nolivre > 0) {
    $requete = $connexion->prepare("
        SELECT l.nolivre, l.titre, l.isbn13, l.anneeparution, l.resume, l.image, a.nom, a.prenom
        FROM livre l
        INNER JOIN auteur a ON l.noauteur = a.noauteur
        WHERE l.nolivre = :nolivre
    ");
    $requete->execute([':nolivre' => $nolivre]);
    $livre = $requete->fetch(PDO::FETCH_ASSOC);

    if ($livre) {
        $dispoReq = $connexion->prepare("SELECT COUNT(*) FROM emprunter WHERE nolivre = :nolivre AND dateretour IS NULL");
        $dispoReq->execute([':nolivre' => $nolivre]);
        $disponible = ((int) $dispoReq->fetchColumn()) === 0;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail — Biblio-Drive</title>
    <link href="https://jsdelivr.net" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link href="style.css?v=2" rel="stylesheet">

</head>
<body>
    <div class="container py-3">
        <?php include 'entete.php'; ?>

        <div class="row g-4">
            <div class="col-md-8">
                <?php if (!$livre): ?>
                    <div class="alert alert-warning">Livre introuvable.</div>
                <?php else: ?>
                    <div class="card">
                        <div class="row g-0">
                            <div class="col-md-4 p-3 text-center">
                                <img
                                    src="images/<?php echo htmlspecialchars($livre['image'] ?: 'default.jpg'); ?>"
                                    class="img-fluid rounded"
                                    alt="<?php echo htmlspecialchars($livre['titre']); ?>"
                                >
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h1 class="h4"><?php echo htmlspecialchars($livre['titre']); ?></h1>
                                    <p class="text-muted mb-2">
                                        <?php echo htmlspecialchars(trim($livre['prenom'] . ' ' . $livre['nom'])); ?>
                                        — <?php echo (int) $livre['anneeparution']; ?>
                                    </p>
                                    <p class="small text-muted">ISBN-13 : <?php echo htmlspecialchars($livre['isbn13']); ?></p>
                                    <p><?php echo nl2br(htmlspecialchars($livre['resume'])); ?></p>

                                    <?php if ($disponible): ?>
                                        <span class="badge bg-success mb-3">Disponible</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger mb-3">Indisponible</span>
                                    <?php endif; ?>

                                    <?php if (!isset($_SESSION['mel'])): ?>
                                        <p class="text-muted small mb-0">Connectez-vous à droite pour pouvoir emprunter ce livre.</p>
                                    <?php elseif ($disponible): ?>
                                        <form method="POST">
                                            <button type="submit" name="btnEmprunter" class="btn btn-success">
                                                📥 Emprunter (ajouter au panier)
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php echo $messagePanier; ?>
                                </div>
                            </div>
                        </div>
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
