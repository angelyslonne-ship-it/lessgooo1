<?php

require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../inscription.html");
    exit;
}

function nettoyer($valeur) {
    return trim(htmlspecialchars($valeur));
}

$nom = nettoyer($_POST['nom'] ?? '');
$prenom = nettoyer($_POST['prenom'] ?? '');
$sexe = nettoyer($_POST['sexe'] ?? '');
$date_naissance = $_POST['date_naissance'] ?? '';
$telephone = nettoyer($_POST['telephone'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$adresse = nettoyer($_POST['adresse'] ?? '');
$niveau = nettoyer($_POST['niveau'] ?? '');
$formation = nettoyer($_POST['formation'] ?? '');
$date_debut = $_POST['date_debut'] ?? '';
$message = nettoyer($_POST['message'] ?? '');

if (
    empty($nom) ||
    empty($prenom) ||
    empty($telephone) ||
    !$email ||
    empty($formation)
) {
    die("Veuillez remplir tous les champs obligatoires.");
}

$sql = "INSERT INTO inscriptions
(nom, prenom, sexe, date_naissance, telephone, email, adresse, niveau, formation, date_debut, message)
VALUES
(:nom,:prenom,:sexe,:date_naissance,:telephone,:email,:adresse,:niveau,:formation,:date_debut,:message)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':nom'=>$nom,
    ':prenom'=>$prenom,
    ':sexe'=>$sexe,
    ':date_naissance'=>$date_naissance,
    ':telephone'=>$telephone,
    ':email'=>$email,
    ':adresse'=>$adresse,
    ':niveau'=>$niveau,
    ':formation'=>$formation,
    ':date_debut'=>$date_debut,
    ':message'=>$message
]);

header("Location: ../inscription.html?success=1");
exit;
?>