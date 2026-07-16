<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact | LessGo Community</title>

    <meta name="description"
        content="Contactez LessGo Community pour toute information sur nos formations.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- ========================= -->
<!-- NAVBAR -->
<!-- ========================= -->

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">

<div class="container">

<a class="navbar-brand fw-bold"
href="index.html">

<img src="images/logo.png"
width="45">

LessGo Community

</a>

<button
class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div
class="collapse navbar-collapse"
id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<a class="nav-link"
href="index.html">

Accueil

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="about.html">

À propos

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="formations.html">

Formations

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="galerie.html">

Galerie

</a>

</li>

<li class="nav-item">

<a class="nav-link active"
href="contact.html">

Contact

</a>

</li>

</ul>

<a
href="inscription.html"
class="btn btn-warning rounded-pill ms-lg-4">

S'inscrire

</a>

</div>

</div>

</nav>

<!-- ========================= -->
<!-- HERO -->
<!-- ========================= -->

<section class="hero">

<div class="container">

<div class="row align-items-center min-vh-100">

<div class="col-lg-6 text-white">

<h1 class="display-4 fw-bold">

Contactez-nous

</h1>

<p class="lead">

Notre équipe est à votre disposition pour répondre à toutes vos questions.

</p>

<a href="#formulaire"
class="btn btn-warning btn-lg rounded-pill">

Envoyer un message

</a>

</div>

<div class="col-lg-6">

<img src="images/contact-banner.png"
class="img-fluid">

</div>

</div>

</div>

</section>

<!-- ========================= -->
<!-- INFORMATIONS -->
<!-- ========================= -->

<section class="py-5">

<div class="container">

<div class="row g-4">

<div class="col-md-3">

<div class="card shadow border-0 text-center p-4 h-100">

<i class="fa-solid fa-location-dot fa-3x text-warning mb-3"></i>

<h5>Adresse</h5>

<p>

Douala, Cameroun

</p>

</div>

</div>

<div class="col-md-3">

<div class="card shadow border-0 text-center p-4 h-100">

<i class="fa-solid fa-phone fa-3x text-warning mb-3"></i>

<h5>Téléphone</h5>

<p>

+237 XXX XX XX XX

</p>

</div>

</div>

<div class="col-md-3">

<div class="card shadow border-0 text-center p-4 h-100">

<i class="fa-solid fa-envelope fa-3x text-warning mb-3"></i>

<h5>Email</h5>

<p>

contact@lessgo-community.com

</p>

</div>

</div>

<div class="col-md-3">

<div class="card shadow border-0 text-center p-4 h-100">

<i class="fa-solid fa-clock fa-3x text-warning mb-3"></i>

<h5>Horaires</h5>

<p>

Lun - Sam<br>

08h00 - 18h00

</p>

</div>

</div>

</div>

</div>

</section>

<!-- ========================= -->
<!-- FORMULAIRE -->
<!-- ========================= -->

<section
id="formulaire"
class="py-5 bg-light">

<div class="container">

<div class="row">

<div class="col-lg-7">

<h2 class="mb-4">

Envoyez-nous un message

</h2>
<?php if(isset($_GET['success'])): ?>

<div class="alert alert-success">

Votre message a été envoyé avec succès.
Nous vous répondrons dans les plus brefs délais.

</div>

<?php endif; ?>
<form
    action="php/contact.php"
    method="POST"
    id="contactForm">

<div class="row">

<div class="col-md-6 mb-3">

<label>

Nom

</label>

<input
type="text"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>

Prénom

</label>

<input
type="text"
class="form-control"
required>

</div>

<div class="col-12 mb-3">

<label>

Email

</label>

<input
type="email"
class="form-control"
required>

</div>
<!-- Téléphone -->

<div class="col-md-6 mb-3">

    <label class="form-label">

        Téléphone

    </label>

    <input
        type="tel"
        class="form-control"
        placeholder="+237 XXX XX XX XX"
        required>

</div>

<!-- Sujet -->

<div class="col-md-6 mb-3">

    <label class="form-label">

        Sujet

    </label>

    <input
        type="text"
        class="form-control"
        placeholder="Objet de votre message"
        required>

</div>

<!-- Message -->

<div class="col-12 mb-4">

    <label class="form-label">

        Votre message

    </label>

    <textarea
        class="form-control"
        rows="6"
        placeholder="Écrivez votre message..."
        required>

    </textarea>

</div>

<!-- Bouton -->

<div class="col-12">

    <button
        type="submit"
        class="btn btn-warning btn-lg rounded-pill px-5">

        <i class="fa-solid fa-paper-plane me-2"></i>

        Envoyer le message

    </button>

</div>

</div>

</form>

</div>

<!-- ========================= -->
<!-- GOOGLE MAPS -->
<!-- ========================= -->

<div class="col-lg-5">

    <div class="card border-0 shadow-lg h-100">

        <div class="card-body">

            <h3 class="mb-4">

                Notre localisation

            </h3>

            <div class="ratio ratio-4x3">

                <!-- Remplacez l'URL ci-dessous par celle de votre établissement -->

                <iframe
                    src="https://www.google.com/maps/embed?pb="
                    style="border:0;"
                    loading="lazy"
                    allowfullscreen>

                </iframe>

            </div>

            <hr>

            <h5 class="mt-4">

                Suivez-nous

            </h5>

            <div class="mt-3">

                <a href="#"
                    class="btn btn-outline-primary me-2">

                    <i class="fab fa-facebook-f"></i>

                </a>

                <a href="#"
                    class="btn btn-outline-danger me-2">

                    <i class="fab fa-instagram"></i>

                </a>

                <a href="#"
                    class="btn btn-outline-success me-2">

                    <i class="fab fa-whatsapp"></i>

                </a>

                <a href="#"
                    class="btn btn-outline-info">

                    <i class="fab fa-linkedin-in"></i>

                </a>

            </div>

        </div>

    </div>

</div>

</div>

</div>

</section>

<!-- ========================= -->
<!-- WHATSAPP FLOTTANT -->
<!-- ========================= -->

<a href="https://wa.me/237XXXXXXXXX"

class="whatsapp-btn"

target="_blank"

title="Discuter sur WhatsApp">

<i class="fab fa-whatsapp"></i>

</a>
<!-- ========================= -->
<!-- FAQ -->
<!-- ========================= -->

<section class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold text-primary">

                Questions fréquentes

            </h2>

            <p class="text-muted">

                Retrouvez rapidement les réponses aux questions les plus posées.

            </p>

        </div>

        <div class="accordion" id="faqAccordion">

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faq1">

                        Comment s'inscrire ?

                    </button>

                </h2>

                <div id="faq1"
                     class="accordion-collapse collapse show"
                     data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        Remplissez simplement le formulaire d'inscription en ligne
                        ou contactez notre équipe.

                    </div>

                </div>

            </div>

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button collapsed"
                            data-bs-toggle="collapse"
                            data-bs-target="#faq2">

                        Les formations sont-elles certifiantes ?

                    </button>

                </h2>

                <div id="faq2"
                     class="accordion-collapse collapse"
                     data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        Oui. Une attestation ou un certificat est remis à la fin
                        de la formation.

                    </div>

                </div>

            </div>

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button collapsed"
                            data-bs-toggle="collapse"
                            data-bs-target="#faq3">

                        Puis-je payer en plusieurs fois ?

                    </button>

                </h2>

                <div id="faq3"
                     class="accordion-collapse collapse"
                     data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        Selon la formation, un paiement échelonné peut être proposé.
                        Contactez-nous pour plus d'informations.

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ========================= -->
<!-- APPEL À L'ACTION -->
<!-- ========================= -->

<section class="py-5 bg-primary text-white text-center">

    <div class="container">

        <h2 class="fw-bold">

            Prêt à démarrer votre carrière ?

        </h2>

        <p class="lead">

            Rejoignez LessGo Community et développez des compétences
            recherchées dans les métiers du numérique.

        </p>

        <a href="inscription.html"
           class="btn btn-warning btn-lg rounded-pill px-5">

            Je m'inscris maintenant

        </a>

    </div>

</section>

<!-- ========================= -->
<!-- FOOTER -->
<!-- ========================= -->

<footer class="bg-dark text-white pt-5 pb-3">

    <div class="container">

        <div class="row">

            <div class="col-lg-4 mb-4">

                <h3 class="text-warning">

                    LessGo Community

                </h3>

                <p>

                    Développez • Créez • Impactez

                </p>

                <p>

                    Centre de formation spécialisé dans les métiers
                    du numérique.

                </p>

            </div>

            <div class="col-lg-2 mb-4">

                <h5>Navigation</h5>

                <ul class="list-unstyled">

                    <li><a href="index.html" class="text-white text-decoration-none">Accueil</a></li>
                    <li><a href="about.html" class="text-white text-decoration-none">À propos</a></li>
                    <li><a href="formations.html" class="text-white text-decoration-none">Formations</a></li>
                    <li><a href="inscription.html" class="text-white text-decoration-none">Inscription</a></li>
                    <li><a href="galerie.html" class="text-white text-decoration-none">Galerie</a></li>
                    <li><a href="contact.html" class="text-warning text-decoration-none">Contact</a></li>

                </ul>

            </div>

            <div class="col-lg-3 mb-4">

                <h5>Contact</h5>

                <p>

                    <i class="fa-solid fa-location-dot text-warning"></i>

                    Douala - Cameroun

                </p>

                <p>

                    <i class="fa-solid fa-phone text-warning"></i>

                    +237 XXX XX XX XX

                </p>

                <p>

                    <i class="fa-solid fa-envelope text-warning"></i>

                    contact@lessgo-community.com

                </p>

            </div>

            <div class="col-lg-3 mb-4">

                <h5>Suivez-nous</h5>

                <a href="#" class="text-white me-3">
                    <i class="fab fa-facebook fa-lg"></i>
                </a>

                <a href="#" class="text-white me-3">
                    <i class="fab fa-instagram fa-lg"></i>
                </a>

                <a href="#" class="text-white me-3">
                    <i class="fab fa-linkedin fa-lg"></i>
                </a>

                <a href="#" class="text-white">
                    <i class="fab fa-youtube fa-lg"></i>
                </a>

            </div>

        </div>

        <hr>

        <div class="text-center">

            © <span id="year"></span> LessGo Community.
            Tous droits réservés.

        </div>

    </div>

</footer>

<!-- ========================= -->
<!-- Bootstrap -->
<!-- ========================= -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script principal -->

<script src="js/script.js"></script>

<script>

document.getElementById("year").textContent =
new Date().getFullYear();

const contactForm = document.getElementById("contactForm");

contactForm.addEventListener("submit", function(e){

    e.preventDefault();

    alert("Merci ! Votre message a été envoyé avec succès.");

    contactForm.reset();

});

</script>

</body>

</html>