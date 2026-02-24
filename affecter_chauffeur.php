<?php
include "connexion.php";

// ==========================
// TRAITEMENT FORMULAIRE
// ==========================
if (isset($_POST['affecter'])) {

    $course_id = $_POST['course_id'];
    $chauffeur_id = $_POST['chauffeur_id'];

    $update = "UPDATE courses 
               SET chauffeur_id = '$chauffeur_id', 
                   statut = 'En cours' 
               WHERE course_id = '$course_id'";

    $result_update = mysqli_query($connexion, $update);

    if (!$result_update) {
        die("Erreur UPDATE : " . mysqli_error($connexion));
    } else {
        echo "<p style='color:green;'>Chauffeur affecté avec succès !</p>";
    }
}

// ==========================
// RECUPERER COURSES NON AFFECTEES
// ==========================
$requete_courses = "SELECT * FROM courses WHERE chauffeur_id IS NULL";
$result_courses = mysqli_query($connexion, $requete_courses);

if (!$result_courses) {
    die("Erreur SQL courses : " . mysqli_error($connexion));
}

// ==========================
// RECUPERER CHAUFFEURS
// ==========================
$requete_chauffeurs = "SELECT * FROM chauffeurs";
$result_chauffeurs = mysqli_query($connexion, $requete_chauffeurs);

if (!$result_chauffeurs) {
    die("Erreur SQL chauffeurs : " . mysqli_error($connexion));
}
?>

<h2>Affecter un Chauffeur</h2>

<form method="POST">

    <!-- SELECT COURSE -->
    <label>Choisir une course :</label><br>
    <select name="course_id" required>
        <option value="">-- Sélectionner --</option>

        <?php
        if (mysqli_num_rows($result_courses) > 0) {
            while ($course = mysqli_fetch_assoc($result_courses)) {
                echo "<option value='".$course['course_id']."'>
                        ".$course['point_depart']." → ".$course['point_arrivee']."
                      </option>";
            }
        } else {
            echo "<option>Aucune course disponible</option>";
        }
        ?>
    </select>

    <br><br>

    <!-- SELECT CHAUFFEUR -->
    <label>Choisir un chauffeur :</label><br>
    <select name="chauffeur_id" required>
        <option value="">-- Sélectionner --</option>

        <?php
        if (mysqli_num_rows($result_chauffeurs) > 0) {
            while ($chauffeur = mysqli_fetch_assoc($result_chauffeurs)) {
                echo "<option value='".$chauffeur['chauffeur_id']."'>
                        ".$chauffeur['prenoms']." ".$chauffeur['nom']."
                      </option>";
            }
        } else {
            echo "<option>Aucun chauffeur disponible</option>";
        }
        ?>
    </select>

    <br><br>

    <button type="submit" name="affecter">Affecter</button>

</form>