<?php
include 'connexion.php';
if(isset($_POST['submit'])){
    $consultation_id = (int) $_POST['consultation_id'];
    $medecin_id = (int) $_POST['medecin_id'];
    if($consultation_id >0 && $medecin_id > 0){
        $req = "update consultations set medecin_id = $medecin_id, statut = 'en cours' where consultation_id = $consultation_id AND statut = 'en attente'";
        $req2 = "UPDATE `medecins` SET `disponible` = 0 WHERE `medecin_id` = $medecin_id";
        $execution = mysqli_query($connexion, $req);
        $execution2 = mysqli_query($connexion, $req2);
        if($execution){
            $execution = mysqli_query($connexion, $req);
            if($execution){
                header('Location: affecter.php?success=1');
            }else{
            
                header('Location: affecter.php?error=2');
            }
        }else{
            header('Location: affecter.php?error=3');
        }
    }else{
        header('Location: affecter.php?error=4');
    }        
}else{
    header('Location: affecter.php');
}
?>
