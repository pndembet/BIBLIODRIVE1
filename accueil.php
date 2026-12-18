<?php
session_start();
require_once 'connexion.php';

$erreurConnexion = '';

if (isset($_POST['btnConnexion'])) {
    $mel = trim($_POST['mel'] ?? '');
    $mdp = $_POST['motdepasse'] ?? '';

    $req = $connexion->prepare("SELECT * FROM utilisateur WHERE mel = :mel");
    $req->execute([':mel' => $mel]);
    $user = $req->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($mdp, $user['motdepasse'])) {
        $_SESSION['mel'] = $user['mel'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['prenom'] = $user['prenom'];
        $_SESSION['profil'] = $user['profil'];
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }
        header('Location: accueil.php');
        exit;
    } else {
        $erreurConnexion = "Identifiant ou mot de passe incorrect.";
    }
}

if (isset($_POST['btnDeconnexion'])) {
    session_unset();
    session_destroy();
    header('Location: accueil.php');
    exit;
}

$requete = $connexion->prepare("
    SELECT l.nolivre, l.titre, l.anneeparution, l.image, a.nom, a.prenom
    FROM livre l
    INNER JOIN auteur a ON l.noauteur = a.noauteur
    ORDER BY l.dateajout DESC, l.nolivre DESC
    LIMIT 3
");
$requete->execute();
$derniersLivres = $requete->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Biblio-Drive Moulinsart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
   <link href="style.css?v=2" rel="stylesheet">
       <style>
        body {
            background-color: #ffffff !important;
        }
    </style>
</head>

</head>
<body>
    <div class="container py-3">
        <?php include 'entete.php'; ?>

        <div class="row g-4">
            <div class="col-md-8">
                <h2 class="h4 mb-3">Dernières acquisitions</h2>

                <?php if (empty($derniersLivres)): ?>
                    <div class="alert alert-info">Aucun livre dans le catalogue pour le moment.</div>
                <?php else: ?>
                    <div id="carouselAcquisitions" class="carousel slide bg-dark rounded overflow-hidden" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php foreach ($derniersLivres as $index => $livre): ?>
                                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                    <img
                                        src="images/<?php echo htmlspecialchars($livre['image'] ?: 'default.jpg'); ?>"
                                        class="d-block w-100"
                                        style="height: 420px; object-fit: cover;"
                                        alt="<?php echo htmlspecialchars($livre['titre']); ?>"
                                    >
                                    <div class="carousel-caption bg-dark bg-opacity-75 rounded p-2">
                                        <h3 class="h5 mb-1">
                                            <a class="text-white text-decoration-none" href="detail.php?nolivre=<?php echo (int) $livre['nolivre']; ?>">
                                                <?php echo htmlspecialchars($livre['titre']); ?>
                                            </a>
                                        </h3>
                                        <p class="mb-0 small">
                                            <?php echo htmlspecialchars(trim($livre['prenom'] . ' ' . $livre['nom'])); ?>
                                            (<?php echo (int) $livre['anneeparution']; ?>)
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselAcquisitions" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Précédent</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselAcquisitions" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Suivant</span>
                        </button>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-md-4">
                <?php include 'authentification.php'; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js" integrity="sha384-89aa4glufciPv46aKltztWQEmk+Tu9W2RhzXr6VcnUUEub7F8+06RcL2RYLCOHUq" crossorigin="anonymous"></script>
    <?php include 'cookies.php'; ?>
</body>
</html>
