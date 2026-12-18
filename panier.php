<?php
session_start();
require_once 'connexion.php';

$message = '';


if (isset($_GET['supprimer'])) {
    $idSuppr = (int) $_GET['supprimer'];
    if (isset($_SESSION['panier'])) {
        $_SESSION['panier'] = array_values(array_diff($_SESSION['panier'], [$idSuppr]));
    }
    header('Location: panier.php');
    exit;
}


if (isset($_POST['btnValiderPanier']) && isset($_SESSION['mel']) && !empty($_SESSION['panier'])) {
    $reqInsert = $connexion->prepare("
        INSERT INTO emprunter (mel, nolivre, dateemprunt, dateretour)
        VALUES (:mel, :nolivre, CURDATE(), NULL)
    ");

    foreach ($_SESSION['panier'] as $idLivre) {
        $reqInsert->execute([
            ':mel' => $_SESSION['mel'],
            ':nolivre' => (int) $idLivre
        ]);
    }

    $_SESSION['panier'] = [];
    $message = '<div class="alert alert-success">Votre emprunt a bien été enregistré ! Vous pouvez venir retirer vos livres.</div>';
}


$livresPanier = [];
if (!empty($_SESSION['panier'])) {
    $placeholders = implode(',', array_fill(0, count($_SESSION['panier']), '?'));
    $reqLivres = $connexion->prepare("
        SELECT l.nolivre, l.titre, l.anneeparution, a.nom, a.prenom
        FROM livre l
        INNER JOIN auteur a ON l.noauteur = a.noauteur
        WHERE l.nolivre IN ($placeholders)
    ");
    $reqLivres->execute($_SESSION['panier']);
    $livresPanier = $reqLivres->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon Panier — Biblio-Drive</title>
    <link href="https://jsdelivr.net" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
   <link href="style.css?v=2" rel="stylesheet">

</head>
<body>
    <div class="container py-3">
        <?php include 'entete.php'; ?>

        <div class="row g-4">
            <div class="col-md-8">
                <h1 class="h4 mb-3">Mon panier d'emprunt</h1>

                <?php echo $message; ?>

                <?php if (!isset($_SESSION['mel'])): ?>
                    <div class="alert alert-warning">Veuillez vous connecter à droite pour gérer et valider votre panier.</div>
                <?php elseif (empty($livresPanier)): ?>
                    <div class="alert alert-info">Votre panier est vide.</div>
                <?php else: ?>
                    <ul class="list-group mb-3">
                        <?php foreach ($livresPanier as $item): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?php echo htmlspecialchars($item['titre']); ?></strong>
                                    <span class="text-muted small">
                                        — <?php echo htmlspecialchars(trim($item['prenom'] . ' ' . $item['nom'])); ?> (<?php echo (int) $item['anneeparution']; ?>)
                                    </span>
                                </div>
                                <a href="panier.php?supprimer=<?php echo (int) $item['nolivre']; ?>" class="btn btn-outline-danger btn-sm">
                                    Supprimer
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <form method="POST">
                        <button type="submit" name="btnValiderPanier" class="btn btn-success">
                            ✅ Valider l'emprunt (<?php echo count($livresPanier); ?> livre(s))
                        </button>
                    </form>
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
