<?php
include 'connexion.php';
if (isset($_POST['submit'])) {
    $nom = mysqli_real_escape_string($connexion, trim($_POST['nom']));
    $date_heure = mysqli_real_escape_string($connexion, trim($_POST['date_heure']));
    $motif = mysqli_real_escape_string($connexion, trim($_POST['motif']));
    if(!empty($nom) && !empty($date_heure) && !empty($motif)) {
        $req = "INSERT INTO consultations (nom_patient, date_heure, motif, statut)
                 VALUES ('$nom', '$date_heure', '$motif', 'en attente')";
        $execution = mysqli_query($connexion, $req);
        if ($execution) {
            header("Location: ajouter.php?success=1");
        } else {
            header("Location: ajouter.php?error=2");
        }
    } else {
        header("Location: ajouter.php?error=3");
    }
}else {
        header("Location: ajouter.php");
}
?>