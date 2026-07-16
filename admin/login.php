<?php
session_start();
require_once("../php/config.php");

if (isset($_SESSION["admin"])) {
    header("Location: dashboard.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $mot_de_passe = $_POST["mot_de_passe"];

    $sql = "SELECT * FROM admin WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":email" => $email
    ]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($mot_de_passe, $admin["mot_de_passe"])) {

        $_SESSION["admin"] = $admin["id"];

        header("Location: dashboard.php");
        exit;

    } else {

        $message = "Email ou mot de passe incorrect.";

    }

}
?>
<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Connexion Administrateur</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../css/style.css">

</head>

<body class="bg-light">

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-5">

<div class="card shadow-lg">

<div class="card-body p-5">

<h2 class="text-center mb-4">

Administration LessGo

</h2>

<?php if($message): ?>

<div class="alert alert-danger">

<?= htmlspecialchars($message) ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-4">

<label>Mot de passe</label>

<input
type="password"
name="mot_de_passe"
class="form-control"
required>

</div>

<button
class="btn btn-warning w-100">

Se connecter

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>