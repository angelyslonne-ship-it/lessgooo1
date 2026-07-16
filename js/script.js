/*==================================================
LESSGO COMMUNITY
SCRIPT.JS
Version 2.0 Premium
==================================================*/

"use strict";

/*==================================================
PRELOADER
==================================================*/

window.addEventListener("load", () => {

    const preloader = document.getElementById("preloader");

    if(preloader){

        preloader.style.opacity = "0";

        setTimeout(() => {

            preloader.style.display = "none";

        },500);

    }

});

/*==================================================
ANNÉE DU FOOTER
==================================================*/

const year = document.getElementById("year");

if(year){

    year.textContent = new Date().getFullYear();

}

/*==================================================
NAVBAR SCROLL
==================================================*/

const navbar = document.querySelector(".navbar");

window.addEventListener("scroll",()=>{

    if(window.scrollY > 80){

        navbar.classList.add("scrolled");

    }else{

        navbar.classList.remove("scrolled");

    }

});

/*==================================================
BOUTON RETOUR EN HAUT
==================================================*/

const backToTop = document.getElementById("backToTop");

window.addEventListener("scroll",()=>{

    if(backToTop){

        if(window.scrollY > 500){

            backToTop.classList.add("show");

        }else{

            backToTop.classList.remove("show");

        }

    }

});

if(backToTop){

    backToTop.addEventListener("click",()=>{

        window.scrollTo({

            top:0,

            behavior:"smooth"

        });

    });

}

/*==================================================
APPARITION DES SECTIONS
==================================================*/

const reveals = document.querySelectorAll(".reveal");

function revealSection(){

    reveals.forEach(item=>{

        const top = item.getBoundingClientRect().top;

        const windowHeight = window.innerHeight;

        if(top < windowHeight-120){

            item.classList.add("active");

        }

    });

}

window.addEventListener("scroll",revealSection);

revealSection();

/*==================================================
COMPTEURS ANIMÉS
==================================================*/

const counters = document.querySelectorAll(".counter");

const speed = 120;

function startCounters(){

    counters.forEach(counter=>{

        const target = +counter.dataset.target;

        const update = ()=>{

            const value = +counter.innerText;

            const increment = Math.ceil(target/speed);

            if(value < target){

                counter.innerText = value + increment;

                setTimeout(update,20);

            }else{

                counter.innerText = target;

            }

        };

        update();

    });

}

let counterStarted = false;

window.addEventListener("scroll",()=>{

    const section = document.querySelector(".stats");

    if(section && !counterStarted){

        const top = section.getBoundingClientRect().top;

        if(top < window.innerHeight){

            counterStarted = true;

            startCounters();

        }

    }

});
/*==================================================
RECHERCHE DES FORMATIONS
==================================================*/

const searchInput = document.getElementById("searchInput");

if(searchInput){

    searchInput.addEventListener("keyup", function(){

        const value = this.value.toLowerCase();

        const cards = document.querySelectorAll(".formation-card");

        cards.forEach(card=>{

            card.style.display =
            card.innerText.toLowerCase().includes(value)
            ? "block"
            : "none";

        });

    });

}

/*==================================================
MODE SOMBRE
==================================================*/

const darkBtn = document.getElementById("darkModeBtn");

if(darkBtn){

    if(localStorage.getItem("theme")==="dark"){

        document.body.classList.add("dark-mode");

    }

    darkBtn.addEventListener("click",()=>{

        document.body.classList.toggle("dark-mode");

        if(document.body.classList.contains("dark-mode")){

            localStorage.setItem("theme","dark");

        }else{

            localStorage.setItem("theme","light");

        }

    });

}

/*==================================================
VALIDATION FORMULAIRE CONTACT
==================================================*/

const contactForm = document.getElementById("contactForm");

if(contactForm){

    contactForm.addEventListener("submit",function(e){

        e.preventDefault();

        alert("✅ Merci ! Votre message a été envoyé avec succès.");

        this.reset();

    });

}

/*==================================================
VALIDATION FORMULAIRE INSCRIPTION
==================================================*/

const inscriptionForm = document.getElementById("inscriptionForm");

if(inscriptionForm){

    inscriptionForm.addEventListener("submit",function(e){

        e.preventDefault();

        alert("🎉 Votre inscription a été enregistrée avec succès.");

        this.reset();

    });

}

/*==================================================
LIGHTBOX GALERIE
==================================================*/

const galleryImages = document.querySelectorAll(".gallery-item img");

galleryImages.forEach(img=>{

    img.addEventListener("click",()=>{

        const overlay = document.createElement("div");

        overlay.style.position="fixed";
        overlay.style.top="0";
        overlay.style.left="0";
        overlay.style.width="100%";
        overlay.style.height="100%";
        overlay.style.background="rgba(0,0,0,.9)";
        overlay.style.display="flex";
        overlay.style.justifyContent="center";
        overlay.style.alignItems="center";
        overlay.style.zIndex="99999";

        const image = document.createElement("img");

        image.src=img.src;
        image.style.maxWidth="90%";
        image.style.maxHeight="90%";
        image.style.borderRadius="15px";

        overlay.appendChild(image);

        document.body.appendChild(overlay);

        overlay.addEventListener("click",()=>{

            overlay.remove();

        });

    });

});

/*==================================================
FILTRES GALERIE
==================================================*/

const filterButtons=document.querySelectorAll(".filter-btn");

filterButtons.forEach(button=>{

button.addEventListener("click",()=>{

const value=button.dataset.filter;

document.querySelectorAll(".gallery-item").forEach(item=>{

if(value==="all"){

item.style.display="block";

}else{

item.style.display=item.classList.contains(value)
?"block":"none";

}

});

});

});

/*==================================================
SCROLL DOUX
==================================================*/

document.querySelectorAll('a[href^="#"]').forEach(anchor=>{

anchor.addEventListener("click",function(e){

e.preventDefault();

const cible=document.querySelector(this.getAttribute("href"));

if(cible){

cible.scrollIntoView({

behavior:"smooth"

});

}

});

});
/*==================================================
EFFET MACHINE À ÉCRIRE (HERO)
==================================================*/

const typingElement = document.querySelector(".typing");

if (typingElement) {

    const text = typingElement.dataset.text || typingElement.textContent;

    typingElement.textContent = "";

    let i = 0;

    function typeWriter() {

        if (i < text.length) {

            typingElement.textContent += text.charAt(i);

            i++;

            setTimeout(typeWriter, 80);

        }

    }

    typeWriter();

}

/*==================================================
BARRE DE PROGRESSION DU SCROLL
==================================================*/

const progressBar = document.getElementById("progressBar");

window.addEventListener("scroll", () => {

    if (progressBar) {

        const totalHeight = document.documentElement.scrollHeight - window.innerHeight;

        const progress = (window.scrollY / totalHeight) * 100;

        progressBar.style.width = progress + "%";

    }

});

/*==================================================
ANIMATION DES CARTES
==================================================*/

document.querySelectorAll(".card").forEach(card => {

    card.addEventListener("mouseenter", () => {

        card.style.transform = "translateY(-12px) scale(1.02)";

    });

    card.addEventListener("mouseleave", () => {

        card.style.transform = "";

    });

});

/*==================================================
COMPTE À REBOURS (OPTIONNEL)
==================================================*/

const countdown = document.getElementById("countdown");

if (countdown) {

    const targetDate = new Date("2026-09-01T08:00:00").getTime();

    function updateCountdown() {

        const now = new Date().getTime();

        const distance = targetDate - now;

        if (distance <= 0) {

            countdown.innerHTML = "Les inscriptions sont ouvertes !";

            return;

        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));

        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));

        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));

        countdown.innerHTML = `${days}j ${hours}h ${minutes}min`;

    }

    updateCountdown();

    setInterval(updateCountdown, 60000);

}

/*==================================================
MENU MOBILE
==================================================*/

const navLinks = document.querySelectorAll(".navbar-collapse .nav-link");

const navbarCollapse = document.querySelector(".navbar-collapse");

navLinks.forEach(link => {

    link.addEventListener("click", () => {

        if (navbarCollapse.classList.contains("show")) {

            bootstrap.Collapse.getInstance(navbarCollapse)?.hide();

        }

    });

});

/*==================================================
LAZY LOADING DES IMAGES
==================================================*/

const lazyImages = document.querySelectorAll("img[data-src]");

const imageObserver = new IntersectionObserver(entries => {

    entries.forEach(entry => {

        if (entry.isIntersecting) {

            const img = entry.target;

            img.src = img.dataset.src;

            img.removeAttribute("data-src");

            imageObserver.unobserve(img);

        }

    });

});

lazyImages.forEach(img => imageObserver.observe(img));

/*==================================================
NOTIFICATION
==================================================*/

function showNotification(message, type = "success") {

    const notification = document.createElement("div");

    notification.className = `alert alert-${type}`;

    notification.style.position = "fixed";

    notification.style.top = "20px";

    notification.style.right = "20px";

    notification.style.zIndex = "99999";

    notification.style.minWidth = "300px";

    notification.innerHTML = message;

    document.body.appendChild(notification);

    setTimeout(() => {

        notification.remove();

    }, 4000);

}

/*==================================================
RÉVÉLATION DES ÉLÉMENTS AU SCROLL
==================================================*/

const observer = new IntersectionObserver((entries) => {

    entries.forEach(entry => {

        if (entry.isIntersecting) {

            entry.target.classList.add("active");

        }

    });

}, {

    threshold: 0.15

});

document.querySelectorAll(".reveal").forEach(el => {

    observer.observe(el);

});

/*==================================================
INITIALISATION AOS
==================================================*/

if (typeof AOS !== "undefined") {

    AOS.init({

        duration: 1000,

        once: true,

        offset: 120

    });

}

/*==================================================
CONSOLE
==================================================*/

console.log("%cLessGo Community", "color:#F7941D;font-size:24px;font-weight:bold;");

console.log("%cSite développé avec HTML5, CSS3, JavaScript ES6 et Bootstrap 5.", "color:#0A2E6D;font-size:14px;");