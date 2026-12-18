<?php
session_start();
require_once 'connexion.php';

if (!isset($_SESSION['profil']) || $_SESSION['profil'] !== 'administrateur') {
    header('Location: accueil.php');
    exit;
}

$message = '';

if (isset($_POST['btnAjouterMembre'])) {
    $mel = trim($_POST['mel'] ?? '');
    $mdp = $_POST['motdepasse'] ?? '';
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $ville = trim($_POST['ville'] ?? '');
    $codepostal = (int) ($_POST['codepostal'] ?? 0);

    if ($mel !== '' && $mdp !== '' && $nom !== '' && $prenom !== '') {
      
        $verif = $connexion->prepare("SELECT COUNT(*) FROM utilisateur WHERE mel = :mel");
        $verif->execute([':mel' => $mel]);

        if ((int) $verif->fetchColumn() > 0) {
            $message = '<div class="alert alert-warning">Cet identifiant (email) existe déjà.</div>';
        } else {
            $mdpHash = password_hash($mdp, PASSWORD_DEFAULT);
            $req = $connexion->prepare("
                INSERT INTO utilisateur (mel, motdepasse, nom, prenom, adresse, ville, codepostal, profil)
                VALUES (:mel, :motdepasse, :nom, :prenom, :adresse, :ville, :codepostal, 'membre')
            ");
            $req->execute([
                ':mel' => $mel,
                ':motdepasse' => $mdpHash,
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':adresse' => $adresse,
                ':ville' => $ville,
                ':codepostal' => $codepostal
            ]);
            $message = '<div class="alert alert-success">Le membre « ' . htmlspecialchars($prenom . ' ' . $nom) . ' » a bien été créé !</div>';
        }
    } else {
        $message = '<div class="alert alert-danger">Veuillez remplir tous les champs obligatoires.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer un membre — Biblio-Drive</title>
    <link href="https://jsdelivr.net" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
 <link href="style.css?v=2" rel="stylesheet">

</head>
<body>
    <div class="container py-3">
        <?php include 'entete.php'; ?>

        <div class="row g-4">
            <div class="col-md-8">
                <h1 class="h4 mb-3">👤 Créer un compte membre</h1>

                <?php echo $message; ?>

                <form method="POST" class="card p-3 shadow-sm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="mel" class="form-label">Email (identifiant) *</label>
                            <input type="email" class="form-control" id="mel" name="mel" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="motdepasse" class="form-label">Mot de passe *</label>
                            <input type="password" class="form-control" id="motdepasse" name="motdepasse" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nom" class="form-label">Nom *</label>
                            <input type="text" class="form-control" id="nom" name="nom" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prenom" class="form-label">Prénom *</label>
                            <input type="text" class="form-control" id="prenom" name="prenom" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="adresse" class="form-label">Adresse *</label>
                        <input type="text" class="form-control" id="adresse" name="adresse" required>
                    </div>

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="ville" class="form-label">Ville *</label>
                            <input type="text" class="form-control" id="ville" name="ville" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="codepostal" class="form-label">Code postal *</label>
                            <input type="number" class="form-control" id="codepostal" name="codepostal" required>
                        </div>
                    </div>

                    <button type="submit" name="btnAjouterMembre" class="btn btn-primary">Créer le membre</button>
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
