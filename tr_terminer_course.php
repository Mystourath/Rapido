<?php
include 'connexion.php';

// Récupérer les courses en cours
$req_courses = "SELECT course_id, point_depart, point_arrivee, date_heure 
                FROM courses 
                WHERE statut = 'en cours' 
                ORDER BY date_heure ASC";
$res_courses = mysqli_query($connexion, $req_courses);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Terminer une Course - RAPIDO</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

<div class="fixed-top mb-3">
    <?php include('menu.php'); ?>
</div>

<div class="container mt-5 pt-5">
    <h4 class="pt-3 mb-3 text-primary fw-bold">Terminer une Course</h4>

    <!-- Message succès -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            La course a été terminée avec succès !
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Message erreur -->
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            Une erreur est survenue. Veuillez réessayer.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($res_courses) > 0): ?>

        <form action="tr_terminer_course.php" method="post">
            <div class="mb-3">
                <label class="form-label fw-bold">Sélectionner la course à terminer</label>
                <select class="form-select" name="course_id" required>
                    <option value="">-- Choisir une course --</option>
                    <?php while ($course = mysqli_fetch_assoc