<?php

require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../contact.html");
    exit;
}

function nettoyer($valeur) {
    return trim(htmlspecialchars($valeur));
}

$nom = nettoyer($_POST['nom'] ?? '');
$prenom = nettoyer($_POST['prenom'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$telephone = nettoyer($_POST['telephone'] ?? '');
$sujet = nettoyer($_POST['sujet'] ?? '');
$message = nettoyer($_POST['message'] ?? '');

if (
    empty($nom) ||
    empty($email) ||
    empty($sujet) ||
    empty($message)
) {
    die("Veuillez remplir tous les champs obligatoires.");
}

$sql = "INSERT INTO contacts
(nom, prenom, email, telephone, sujet, message)
VALUES
(:nom, :prenom, :email, :telephone, :sujet, :message)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':nom' => $nom,
    ':prenom' => $prenom,
    ':email' => $email,
    ':telephone' => $telephone,
    ':sujet' => $sujet,
    ':message' => $message
]);

header("Location: ../contact.html?success=1");
exit;

?>