<?php
include 'connexion.php';
$req_en_cours = "SELECT * FROM consultations c LEFT JOIN medecins m ON c.medecin_id = m.medecin_id WHERE c.statut = 'en cours' ORDER BY c.date_heure DESC";
$res_en_cours = mysqli_query($connexion, $req_en_cours);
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
        <h4 class="pt-3 mb-3 text-primary fw-bold">Terminer une consultation</h4>
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Consultation terminée avec succès !
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                Une erreur est survenue. Veuillez réessayer.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if(mysqli_num_rows($res_en_cours) > 0): ?>
            <form action="tr_terminer.php" method="post">
                <div class="mb-3">
                    <label class="form-label fw-bold">Sélectionnez une consultation à terminer</label>
                    <select name="consultation_id" class="form-select" required>
                        <option value="">-- Choisissez une consultation --</option>
                        <?php while($consultation = mysqli_fetch_assoc($res_en_cours)): ?>
                            <option value="<?php echo $consultation['consultation_id']; ?>">
                                #<?php echo $consultation['consultation_id']; ?>
                                <?php echo htmlspecialchars($consultation['nom_patient']) . " → " . htmlspecialchars($consultation['motif']) . " (" . $consultation['date_heure'] . ")"; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <button type="submit" name="submit" class="btn btn-primary">Marquer comme terminée</button>
            </form>
        <?php else: ?>
            <div class="alert alert-info">
                Aucune consultation en cours n'est disponible.
            </div>
        <?php endif; ?>
    </div>
</body>
<script src="js/bootstrap.bundle.min.js"></script>
</html>

