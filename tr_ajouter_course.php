<?php
include 'connexion.php';

if (isset($_POST['submit'])) {

    // Sécurisation des champs
    $point_depart = mysqli_real_escape_string($connexion, $_POST['point_depart']);
    $point_arrivee = mysqli_real_escape_string($connexion, $_POST['point_arrivee']);
    $date_heure = $_POST['date_heure'];

    // Gestion image
    $image_name = $_FILES['image_vehicule']['name'];
    $image_tmp = $_FILES['image_vehicule']['tmp_name'];

    // Vérifier ou créer le dossier uploads
    $upload_dir = "uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Ajouter timestamp pour éviter doublons
    $upload_path = $upload_dir . time() . "_" . $image_name;

    if (move_uploaded_file($image_tmp, $upload_path)) {

        $requete = "INSERT INTO courses (point_depart, point_arrivee, date_heure, image_vehicule, statut)
                    VALUES ('$point_depart', '$point_arrivee', '$date_heure', '$upload_path', 'en attente')";

        $execution = mysqli_query($connexion, $requete);

        if ($execution) {
            header("location: ajouter_course.php?success=1");
            exit();
        } else {
            die("Erreur SQL : " . mysqli_error($connexion)); // Pour voir l'erreur exacte
        }

    } else {
        die("Erreur upload image"); // Pour vérifier le problème de déplacement
    }

} else {
    header("location: ajouter_course.php");
    exit();
}
?>