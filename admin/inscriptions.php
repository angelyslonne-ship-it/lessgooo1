<?php

session_start();

if(!isset($_SESSION["admin"])){

    header("Location: login.php");
    exit;

}

require_once("../php/config.php");

/* Recherche */

$recherche = $_GET['q'] ?? '';

if(!empty($recherche)){

    $sql = "SELECT * FROM inscriptions
            WHERE nom LIKE :q
               OR prenom LIKE :q
               OR formation LIKE :q
            ORDER BY date_inscription DESC";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':q' => "%".$recherche."%"
    ]);

}else{

    $stmt = $pdo->query("
        SELECT *
        FROM inscriptions
        ORDER BY date_inscription DESC
    ");

}

$inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Gestion des inscriptions</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand">

LessGo Community

</a>

<div>

<a href="dashboard.php" class="btn btn-outline-light">

Dashboard

</a>

<a href="logout.php" class="btn btn-warning">

Déconnexion

</a>

</div>

</div>

</nav>

<div class="container py-5">

<h2 class="mb-4">

Gestion des inscriptions

</h2>

<form class="row mb-4">

<div class="col-md-10">

<input
type="text"
name="q"
class="form-control"
placeholder="Rechercher un étudiant..."

value="<?= htmlspecialchars($recherche) ?>">

</div>

<div class="col-md-2">

<button class="btn btn-warning w-100">

Rechercher

</button>

</div>

</form>

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>#</th>

<th>Nom</th>

<th>Téléphone</th>

<th>Email</th>

<th>Formation</th>

<th>Date</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

<?php foreach($inscriptions as $inscription): ?>

<tr>

<td><?= $inscription["id"] ?></td>

<td>

<?= htmlspecialchars($inscription["nom"]." ".$inscription["prenom"]) ?>

</td>

<td><?= htmlspecialchars($inscription["telephone"]) ?></td>

<td><?= htmlspecialchars($inscription["email"]) ?></td>

<td><?= htmlspecialchars($inscription["formation"]) ?></td>

<td><?= htmlspecialchars($inscription["date_inscription"]) ?></td>

<td>

<a
href="modifier-inscription.php?id=<?= $inscription["id"] ?>"
class="btn btn-primary btn-sm">

Modifier

</a>

<a
href="supprimer-inscription.php?id=<?= $inscription["id"] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Supprimer cette inscription ?')">

Supprimer

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</body>

</html>