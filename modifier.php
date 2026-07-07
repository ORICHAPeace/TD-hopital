<?php
include 'connexion.php';

if(isset($_GET['id'])){
    $id = mysqli_real_escape_string($connexion, $_GET['id']);

    $req = "SELECT * FROM consultations WHERE consultation_id = '$id'";
    $resultat = mysqli_query($connexion, $req);
    $consultation = mysqli_fetch_assoc($resultat);
}

if(isset($_POST['modifier'])){

    $id = mysqli_real_escape_string($connexion, $_POST['id']);
    $nom = mysqli_real_escape_string($connexion, $_POST['nom']);
    $date_heure = mysqli_escape_string($connexion, $_POST['date_heure']);
    $motif = mysqli_real_escape_string($connexion, $_POST['motif']);

    $req = "UPDATE consultations
            SET nom_patient='$nom', date_heure='$date_heure' , motif='$motif'
            WHERE consultation_id='$id'";

    $execution = mysqli_query($connexion,$req);

    if($execution){
        header('Location: index.php?update=1');
        exit();
    }else{
        echo "Erreur de modification : ".mysqli_error($connexion);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hopital - Ajouter une Consultation</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

    <div class="fixed-top mb-3">
        <?php include('menu.php'); ?>
    </div>

    <div class="container mt-5 pt-5">
        <h4 class="pt-3 mb-3 text-primary fw-bold"> Modifier une Consultation</h4>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Consultation modifiée avec succès !
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Une erreur est survenue. Veuillez réessayer.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Formulaire d'ajout -->
        <form action="" method="post">
            <input type="hidden" name="id" value="<?php echo $consultation['consultation_id']; ?>">
            <div class="mb-3">
                <label for="nom" class="form-label fw-bold">Nom du patient</label>
                <input value="<?php echo htmlspecialchars($consultation['nom_patient']); ?>" type="text" class="form-control" name="nom" id="nom" required>
            </div>
            <div class="mb-3">
                <label for="date_heure" class="form-label fw-bold">Date et heure</label>
                <input value="<?php echo htmlspecialchars($consultation['date_heure']); ?>" type="datetime-local" class="form-control" name="date_heure" id="date_heure" required>
            </div>
            <div class="mb-3">
                <label for="motif" class="form-label fw-bold">Motif de la consultation</label>
                <input value="<?php echo htmlspecialchars($consultation['motif']); ?>" type="text" class="form-control" name="motif" id="motif" required>
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary" name="modifier">
                    Modifier la Consultation
                </button>
            </div>
        </form>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
