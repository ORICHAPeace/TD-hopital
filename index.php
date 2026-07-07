<?php
include('connexion.php');

$req = "SELECT * 
        FROM consultations c 
        LEFT JOIN medecins m ON c.medecin_id = m.medecin_id 
        ORDER BY c.date_heure DESC";

$execution = mysqli_query($connexion, $req);
echo mysqli_error($connexion);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>HOPITAL - Liste des consultations</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/custom.css">
</head>
<body>

<div class="fixed-top mb-3">
    <?php include('menu.php'); ?>
</div>

<div class="container mt-5 pt-5">
    <h4 class="pt-3 mb-3 text-primary fw-bold">
        Liste de toutes les Consultations
    </h4>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Opération effectuée avec succès !</div>
    <?php endif; ?>

    <?php if (isset($_GET['delete'])): ?>
        <div class="alert alert-warning">Consultations supprimée avec succès !</div>
    <?php endif; ?>

    <table class="table table-bordered table-hover mt-3">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Nom du patient</th>
                <th>Date et Heure</th>
                <th>Motif</th>
                <th>Médecin</th>
                <th>Statut</th>
                <th>Actions</th>
                
            </tr>
        </thead>

        <tbody>
        <?php if (mysqli_num_rows($execution) > 0): ?>
            <?php while ($consultation = mysqli_fetch_assoc($execution)): ?>
                <tr>
                    <td><?= $consultation['consultation_id']; ?></td>

                    <td><?= htmlspecialchars($consultation['nom_patient']); ?></td>
                    <td><?= $consultation['date_heure']; ?></td>

                    <td><?= htmlspecialchars($consultation['motif']); ?></td>
                    <td>
                        <?= $consultation['medecin_id'] 
                            ? htmlspecialchars($consultation['medecin_id']) 
                            : '<span class="text-muted">Non affecté</span>'; ?>
                    </td>

                    <td>
                        <?php if ($consultation['statut'] == 'en cours'): ?>
                            <span class="badge bg-warning text-dark">En cours</span>
                        <?php elseif ($consultation['statut'] == 'terminée'): ?>
                            <span class="badge bg-success">Terminée</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">En attente</span>
                        <?php endif; ?>
                    </td>
                    <td>
                         <a class="btn btn-warning btn-sm"
                           href="modifier.php?id=<?= $consultation['consultation_id']; ?>">
                            Modifier
                        </a>
                       
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" class="text-center text-muted">
                    Aucune consultation enrégistré.
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>