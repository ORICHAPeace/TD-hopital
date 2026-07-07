<?php
include 'connexion.php';
$req_consultation = "SELECT consultation_id, nom_patient, motif, date_heure FROM consultations WHERE statut = 'en attente' AND medecin_id IS NULL ORDER BY date_heure ASC";
$res_consultation = mysqli_query($connexion, $req_consultation);

$req_medecin = "SELECT medecin_id, nom, prenoms, telephone FROM medecins WHERE disponible = 1 ORDER BY nom ASC";
$res_medecin = mysqli_query($connexion, $req_medecin);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOPITAL</title>
</head>
<body>
    <div class="fixed-top mb-3">
        <?php include('menu.php'); ?>
    </div>
    <div class="container mt-5 pt-5">
        <h4 class="pt-3 mb-3 text-primary fw-bold">Affecter un médecin</h4>
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Médecin affecté avec succès !
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                Une erreur est survenue. Veuillez réessayer.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php
        if(mysqli_num_rows($res_consultation) > 0 && mysqli_num_rows($res_medecin) > 0): ?>
            <form action="tr_affecter.php" method="post">
                <div class="mb-3">
                    <label class="form-label fw-bold">Sélectionnez une consultation(en attente)</label>
                    <select name="consultation_id" class="form-select" required>
                        <option value="">-- Choisissez une consultation --</option>
                        <?php while($consultation = mysqli_fetch_assoc($res_consultation)): ?>
                            <option value="<?php echo $consultation['consultation_id']; ?>">
                                #<?php echo $consultation['consultation_id']; ?>
                                <?php echo htmlspecialchars($consultation['nom_patient']) . ", " . htmlspecialchars($consultation['motif']) . " (" . $consultation['date_heure'] . ")"; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="medecin_id" class="form-label fw-bold">Sélectionnez un médecin(disponible)</label>
                    <select name="medecin_id"  class="form-select" required>
                        <option value="">-- Choisissez un médecin --</option>
                        <?php while($medecin = mysqli_fetch_assoc($res_medecin)): ?>
                            <option value="<?php echo $medecin['medecin_id']; ?>">
                                <?php echo htmlspecialchars($medecin['nom']) . " " . htmlspecialchars($medecin['prenoms']) . " (" . $medecin['telephone'] . ")"; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <button type="submit" name="submit" class="btn btn-primary">Affecter le médecin</button>
            </form>
        <?php elseif(mysqli_num_rows($res_consultation) == 0): ?>
            <div class="alert alert-info">
                Aucune consultation en attente n'est disponible.
            </div>
        <?php elseif(mysqli_num_rows($res_medecin) == 0): ?>
            <div class="alert alert-warning">
                Aucun médécin n'est disponible.
            </div>
        <?php endif; ?>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>