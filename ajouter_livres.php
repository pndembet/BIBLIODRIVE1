<?php
session_start();
require_once 'connexion.php';

if (!isset($_SESSION['profil']) || $_SESSION['profil'] !== 'administrateur') {
    header('Location: accueil.php');
    exit;
}

$message = '';

if (isset($_POST['btnAjouterLivre'])) {
    $noauteur = (int) ($_POST['noauteur'] ?? 0);
    $titre = trim($_POST['titre'] ?? '');
    $isbn13 = trim($_POST['isbn13'] ?? '');
    $anneeparution = (int) ($_POST['anneeparution'] ?? 0);
    $resume = trim($_POST['resume'] ?? '');
    $nomImage = 'default.jpg';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $extensionsAutorisees = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($extension, $extensionsAutorisees)) {
            $nomImage = uniqid('livre_') . '.' . $extension;
            move_uploaded_file($_FILES['image']['tmp_name'], 'images/' . $nomImage);
        }
    }

    if ($noauteur > 0 && $titre !== '' && $isbn13 !== '' && $anneeparution > 0) {
        $req = $connexion->prepare("
            INSERT INTO livre (noauteur, titre, isbn13, anneeparution, resume, dateajout, image)
            VALUES (:noauteur, :titre, :isbn13, :anneeparution, :resume, CURDATE(), :image)
        ");
        $req->execute([
            ':noauteur' => $noauteur,
            ':titre' => $titre,
            ':isbn13' => $isbn13,
            ':anneeparution' => $anneeparution,
            ':resume' => $resume,
            ':image' => $nomImage
        ]);
        $message = '<div class="alert alert-success">Le livre « ' . htmlspecialchars($titre) . ' » a bien été ajouté au catalogue !</div>';
    } else {
        $message = '<div class="alert alert-danger">Veuillez remplir tous les champs obligatoires.</div>';
    }
}

$auteurs = $connexion->query("SELECT noauteur, nom, prenom FROM auteur ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter un livre — Biblio-Drive</title>
    <link href="https://jsdelivr.net" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link href="style.css?v=2" rel="stylesheet">

</head>
<body>
    <div class="container py-3">
        <?php include 'entete.php'; ?>

        <div class="row g-4">
            <div class="col-md-8">
                <h1 class="h4 mb-3">➕ Ajouter un livre au catalogue</h1>

                <?php echo $message; ?>

                <form method="POST" enctype="multipart/form-data" class="card p-3 shadow-sm">
                    <div class="mb-3">
                        <label for="noauteur" class="form-label">Auteur *</label>
                        <select class="form-select" id="noauteur" name="noauteur" required>
                            <option value="">-- Choisir un auteur --</option>
                            <?php foreach ($auteurs as $a): ?>
                                <option value="<?php echo (int) $a['noauteur']; ?>">
                                    <?php echo htmlspecialchars(trim($a['nom'] . ' ' . $a['prenom'])); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre du livre *</label>
                        <input type="text" class="form-control" id="titre" name="titre" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="isbn13" class="form-label">ISBN-13 (13 chiffres) *</label>
                            <input type="text" class="form-control" id="isbn13" name="isbn13" maxlength="13" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="anneeparution" class="form-label">Année de parution *</label>
                            <input type="number" class="form-control" id="anneeparution" name="anneeparution" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="resume" class="form-label">Résumé *</label>
                        <textarea class="form-control" id="resume" name="resume" rows="4" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Image de couverture (JPG, PNG)</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    </div>

                    <button type="submit" name="btnAjouterLivre" class="btn btn-primary">Enregistrer le livre</button>
                </form>
            </div>

            <div class="col-md-4">
                <?php include 'authentification.php'; ?>
            </div>
        </div>
    </div>

 <script src="https://jsdelivr.net" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://jsdelivr.net" integrity="sha384-89aa4glufciPv46aKltztWQEmk+Tu9W2RhzXr6VcnUUEub7F8+06RcL2RYLCOHUq" crossorigin="anonymous"></script>


</body>
</html>
