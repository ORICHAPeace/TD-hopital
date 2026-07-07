<?php
include 'connexion.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    if(isset($_POST['consultation_id'])){

        $consultation_id = (int) $_POST['consultation_id'];

        // Vérifier que la course est en cours
        $res = mysqli_query($connexion, "SELECT medecin_id FROM consultations WHERE consultation_id = $consultation_id AND statut = 'en cours'");
        $req2 = "UPDATE `medecins` SET `disponible` = 1 WHERE `medecin_id` = $medecin_id";
        if(mysqli_num_rows($res) > 0){

            $data = mysqli_fetch_assoc($res);
            $medecin_id = (int)$data['medecin_id'];

            // Mettre la course en terminée
            $req = "UPDATE consultations SET statut = 'terminée' WHERE consultation_id = $consultation_id";
            mysqli_query($connexion, $req);

            // Rendre le chauffeur disponible
            if($medecin_id > 0){
                mysqli_query($connexion, "UPDATE medecins SET disponible = 1 WHERE medecin_id = $medecin_id");
            }

            header('Location: terminer.php?success=1');
            exit();
        }
    }

    // Si course_id manquant ou course pas en cours
    header('Location: terminer.php?error=2');
    exit();
}
?>