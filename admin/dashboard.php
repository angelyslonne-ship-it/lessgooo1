<?php

session_start();

if(!isset($_SESSION["admin"])){

    header("Location: login.php");

    exit;

}

require_once("../php/config.php");

/* Statistiques */

$totalInscriptions = $pdo->query("SELECT COUNT(*) FROM inscriptions")->fetchColumn();

$totalMessages = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();

$totalFormations = 7;

/* Dernières inscriptions */

$inscriptions = $pdo->query("
SELECT nom, prenom, formation, date_inscription
FROM inscriptions
ORDER BY date_inscription DESC
LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

/* Derniers messages */

$messages = $pdo->query("
SELECT nom, sujet, date_message
FROM contacts
ORDER BY date_message DESC
LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard | LessGo Community</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand">

Administration LessGo Community

</a>

<a href="logout.php"

class="btn btn-warning">

Déconnexion

</a>

</div>

</nav>

<div class="container py-5">

<div class="row g-4">

<div class="col-md-4">

<div class="card shadow text-center">

<div class="card-body">

<i class="fa-solid fa-user-graduate fa-3x text-primary"></i>

<h2>

<?= $totalInscriptions ?>

</h2>

<p>Inscriptions</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow text-center">

<div class="card-body">

<i class="fa-solid fa-envelope fa-3x text-warning"></i>

<h2>

<?= $totalMessages ?>

</h2>

<p>Messages</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow text-center">

<div class="card-body">

<i class="fa-solid fa-book fa-3x text-success"></i>

<h2>

<?= $totalFormations ?>

</h2>

<p>Formations</p>

</div>

</div>

</div>

</div>

<hr class="my-5">

<h3>

Dernières inscriptions

</h3>

<table class="table table-striped">

<thead>

<tr>

<th>Nom</th>

<th>Formation</th>

<th>Date</th>

</tr>

</thead>

<tbody>

<?php foreach($inscriptions as $i): ?>

<tr>

<td>

<?= htmlspecialchars($i["nom"]." ".$i["prenom"]) ?>

</td>

<td>

<?= htmlspecialchars($i["formation"]) ?>

</td>

<td>

<?= htmlspecialchars($i["date_inscription"]) ?>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<hr class="my-5">

<h3>

Derniers messages

</h3>

<table class="table table-striped">

<thead>

<tr>

<th>Nom</th>

<th>Sujet</th>

<th>Date</th>

</tr>

</thead>

<tbody>

<?php foreach($messages as $m): ?>

<tr>

<td>

<?= htmlspecialchars($m["nom"]) ?>

</td>

<td>

<?= htmlspecialchars($m["sujet"]) ?>

</td>

<td>

<?= htmlspecialchars($m["date_message"]) ?>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>