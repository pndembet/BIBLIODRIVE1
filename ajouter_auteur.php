<?php
session_start();
require_once 'connexion.php';

if (!isset($_SESSION['profil']) || $_SESSION['profil'] !== 'administrateur') {
    header('Location: accueil.php');
    exit;
}

$message = '';

if (isset($_POST['btnAjouterAuteur'])) {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');

    if ($nom !== '' && $prenom !== '') {
        $req = $connexion->prepare("INSERT INTO auteur (nom, prenom) VALUES (:nom, :prenom)");
        $req->execute([':nom' => $nom, ':prenom' => $prenom]);
        $message = '<div class="alert alert-success">L\'auteur « ' . htmlspecialchars($prenom . ' ' . $nom) . ' » a bien été ajouté !</div>';
    } else {
        $message = '<div class="alert alert-danger">Veuillez saisir le nom et le prénom.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter un auteur — Biblio-Drive</title>
    <link href="https://jsdelivr.net" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
   <link href="style.css?v=2" rel="stylesheet">

</head>
<body>
    <div class="container py-3">
        <?php include 'entete.php'; ?>

        <div class="row g-4">
            <div class="col-md-8">
                <h1 class="h4 mb-3">✍️ Ajouter un auteur</h1>
                <?php echo $message; ?>

                <form method="POST" class="card p-3 shadow-sm">
                    <div class="mb-3">
                        <label for="prenom" class="form-label">Prénom *</label>
                        <input type="text" class="form-control" id="prenom" name="prenom" placeholder="Ex: Coco, Ai, Patrick..." required>
                    </div>
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom *</label>
                        <input type="text" class="form-control" id="nom" name="nom" placeholder="Ex: Chanel, Yazawa, Süskind..." required>
                    </div>
                    <button type="submit" name="btnAjouterAuteur" class="btn btn-primary">Enregistrer l'auteur</button>
                </form>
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
