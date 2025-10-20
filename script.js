// Burger menu responsive
const burger = document.getElementById('burger');
const nav = document.getElementById('navLinks');

burger.addEventListener('click', () => {
  nav.classList.toggle('active');
});

const testimonials = document.querySelectorAll(".testimonial");
const prevBtn = document.getElementById("prev");
const nextBtn = document.getElementById("next");

let currentIndex = 0;

function showTestimonial(index) {
  testimonials.forEach((testimonial, i) => {
    testimonial.classList.remove("active");
    if (i === index) {
      testimonial.classList.add("active");
    }
  });
}

nextBtn.addEventListener("click", () => {
  currentIndex = (currentIndex + 1) % testimonials.length;
  showTestimonial(currentIndex);
});

prevBtn.addEventListener("click", () => {
  currentIndex = (currentIndex - 1 + testimonials.length) % testimonials.length;
  showTestimonial(currentIndex);
});

// Afficher le premier témoignage par défaut
showTestimonial(currentIndex);

document.getElementById("contactForm").addEventListener("submit", function(e) {
  e.preventDefault(); // Empêche le rechargement

  const form = e.target;
  const formData = new FormData(form);
  const submitBtn = document.getElementById("submitBtn");
  const confirmation = document.getElementById("confirmationMessage");

  // Effet de chargement
  submitBtn.disabled = true;
  submitBtn.innerText = "Envoi en cours...";

  fetch("contact.php", {
    method: "POST",
    body: formData
  })
  .then(response => response.text())
  .then(response => {
    // Message de confirmation
    confirmation.style.display = "block";
    form.reset(); // Vide le formulaire
    submitBtn.disabled = false;
    submitBtn.innerText = "Envoyer";

    // Masquer après 4 secondes
    setTimeout(() => {
      confirmation.style.display = "none";
    }, 4000);
  })
  .catch(error => {
    console.error("Erreur lors de l'envoi :", error);
    submitBtn.disabled = false;
    submitBtn.innerText = "Envoyer";
  });
});





