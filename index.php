
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portfolio - Sagesse Ibanda</title>
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->

<!-- RAJOUT ANIMATION -->
<div id="vanta-bg">
  <header>
  <nav class="navbar">
   <div class="navbar-container">
     <a href="#home" class="logo">Portfolio.</a>

    <!-- Burger Icon -->
    <div class="burger" id="burger">
      <div></div>
      <div></div>
      <div></div>
    </div>

    <!-- Navigation links -->
    <ul class="nav-links" id="navLinks">
      <li><a href="#home">Accueil</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="#projets">Projets</a></li>
      <li><a href="#temoignages">Témoignages</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
   </div>
  </nav>
</header>

<div class="bars-animation">
  <div class="bar" style="--i:6"></div>
  <div class="bar" style="--i:5"></div>
  <div class="bar" style="--i:4"></div>
  <div class="bar" style="--i:3"></div>
  <div class="bar" style="--i:2"></div>
  <div class="bar" style="--i:1"></div>
</div>

<!-- home Section -->
  <section class="home" id="home">
    <div class="home-info">
      <h1>Sagesse Ibanda</h1>
      <h2>Je suis un
        <span style="--i:4" data-text="Développeur web">Développeur web</span>
        <span style="--i:3" data-text="Graphique designer">Graphique designer</span>
        <span style="--i:2" data-text="IT support tech">IT support tech</span>
        <span style="--i:1" data-text="Com. manager">Com. manager</span>
      </h2>
      <p>Découvrez un univers de possibilités illimitées, Je vous accompagne dans la réalisation de tous vos <span class="projet">projets numériques et web,</span> de la conception à la mise en ligne.</p>
      <div class="btn-sci">
        <a href="assets/CV sagesse ibanda.pdf" class="btn">Télécharger mon CV</a>
        <div class="sci">
          <a href="https://web.facebook.com/sagesse.ibanda.2025/" target="_blank"><i class='bx bxl-facebook'></i></a>
          <a href="https://www.instagram.com/sagesse_ibanda/" target="_blank"><i class='bx bxl-instagram-alt' ></i></a>
          <a href="https://www.linkedin.com/in/sagesse-ibanda-172bb5226/" target="_blank"><i class='bx bxl-linkedin' ></i></a>
          <a href="https://x.com/IbandaSagesse3" target="_blank"><i class='bx bxl-twitter' ></i></a>
          <a href="https://github.com/Sagessedev/Sagessedev" target="_blank"><i class='bx bxl-github' ></i></a>
          <a href="https://www.behance.net/sagesseibanda1" target="_blank"><i class='bx bxl-behance' ></i></a>
        </div>
      </div>
    </div>

   <div class="home-img">
    <div class="img-box">
      <div class="img-item">
        <img src="images/IMG_6244-removebg-preview (1).png" alt="Ma photo de profil">
      </div>
    </div>
   </div>

  </section>
</div>
<div class="overlay"></div>


  

  <!-- Services Section -->
<section class="services" id="services">
  <h2>Mes Services</h2>
  <div class="service-list">
    <div class="service">
      <a href="cm.html">
        <h3>Community Management</h3>
      <p>Gestion stratégique de vos réseaux sociaux pour booster votre visibilité et engagement.</p>
      </a>
    </div>
    <div class="service">
      <a href="design.html">
        <h3>Graphic Design</h3>
      <p>Création de visuels percutants (logos, flyers, affiches, etc.) adaptés à votre identité.</p>
      </a>
    </div>
    <div class="service">
      <a href="maintenance.html">
        <a href="maintenance.html">
          <h3>Athena Academy</h3>
      <p>Formation en ligne et en présentiel sur le digital, le design, et le développement web.</p>
        </a>
      </a>
    </div>
    <div class="service">
      <a href="dev.html">
        <h3>Développement Web</h3>
      <p>Sites web modernes, performants et responsives, adaptés à tous les écrans.</p>
      </a>
    </div>
  </div>

  <!-- POPUP MARKETING 360 -->
<div class="popup-overlay" id="popupMarketing">
  <div class="popup-content">
    <span class="close-btn" onclick="closePopup()">&times;</span>
    <h4>💡 Pack Marketing 360°</h4>
    <p>Je propose un pack complet : design graphique, création de site web et gestion de réseaux sociaux.</p>
    <p><a href="https://wa.me/243899121773" target="_blank">📲 En discuter sur WhatsApp</a></p>
  </div>
</div>
</section>

<!-- Projects Section -->
<section class="projects" id="projets">
  <h2>Mes Projets</h2>

  <!-- Designer Projects -->
  <div class="project-category">
    <h3>🎨 Designer</h3>
    <div class="project-grid">
    <div class="project-card">
  <img src="images/CHEF DE PROJET DIGITAL FORMATION.jpg" alt="Design 1">
  <p>Affiche promotionnelle pour événements</p>
  <a href="design-details.html?id=1" class="voir-plus-btn">Voir plus</a>
</div>

      <div class="project-card">
        <img src="images/design2.jpg" alt="Design 2">
        <p>Affiche pour assurer la communication pour les réseaux sociaux</p>
        <a href="design-details.html?id=1" class="voir-plus-btn">Voir plus</a>
      </div>
      <!-- Tu peux en ajouter d'autres -->
    </div>
  </div>

  <!-- Developer Projects -->
  <div class="project-category">
    <h3>💻 Développeur</h3>
    <div class="project-grid">
      <div class="project-card">
        <img src="images/web1.png" alt="Web Project 1">
        <p><strong>API Météo</strong> – Affichage météo de plusieurs provinces</p>
        <a href="maintenance.html">Voir le projet</a>
      </div>
      <div class="project-card">
        <img src="images/web2.jpg" alt="Web Project 2">
        <p><strong>SaaS Financier</strong> – Suivi de budget personnel</p>
        <a href="maintenance.html">Voir le projet</a>
      </div>
      <!-- Tu peux en ajouter d'autres -->
    </div>
  </div>
</section>

<section id="temoignages" class="testimonials">
  <h2>Témoignages</h2>
  <div class="testimonial-container">
    <div class="testimonial active">
      <div class="testimonial-content">
        <img src="images/terry (2).jpg" alt="Client 1" class="testimonial-photo" />
        <div class="testimonial-text">
          <p>"Sagesse est un professionnel très engagé. Son travail a grandement contribué à notre succès !"</p>
          <h4>- Terry Massinda</h4>
        </div>
      </div>
    </div>
    <div class="testimonial">
      <div class="testimonial-content">
        <img src="images/863817.png" alt="Client 2" class="testimonial-photo" />
        <div class="testimonial-text">
          <p>"Excellent designer et développeur. Je recommande vivement ses services."</p>
          <h4>- Jonathan</h4>
        </div>
      </div>
    </div>
    <div class="testimonial">
      <div class="testimonial-content">
        <img src="images/Sage.png" alt="Client 3" class="testimonial-photo" />
        <div class="testimonial-text">
          <p>"Toujours à l'écoute, rapide et efficace. Merci pour ce super travail !"</p>
          <h4>- Bruna</h4>
        </div>
      </div>
    </div>
  </div>

  <div class="testimonial-buttons">
    <button id="prev">&#10094;</button>
    <button id="next">&#10095;</button>
  </div>
</section>
<section id="contact" class="contact-section">
  <h2>Contactez-moi</h2>
  <form id="contactForm" class="contact-form">
    <input type="text" name="nom" placeholder="Votre nom" required>
    <input type="email" name="email" placeholder="Votre email" required>
    <input type="text" name="sujet" placeholder="Sujet du message" required>
    <textarea name="message" placeholder="Votre message" rows="5" required></textarea>
    <button type="submit" id="submitBtn">Envoyer</button>
  </form>

  <div id="confirmationMessage" style="display:none; color: lightgreen; margin-top: 15px;">
    ✅ Formulaire envoyé avec succès !
  </div>
</section>



<script src="https://cdn.jsdelivr.net/npm/three@0.146.0/build/three.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/vanta/dist/vanta.net.min.js"></script>
  <script>
    VANTA.NET({
      el: "#vanta-bg",
      mouseControls: true,
      touchControls: true,
      minHeight: 200.00,
      minWidth: 200.00,
      scale: 1.00,
      scaleMobile: 1.00,
      color: 0x33ccff,         // couleur des lignes
      backgroundColor: 0x0a0a0a, // fond sombre
      points: 10.00,
      maxDistance: 22.00,
      spacing: 15.00
    })
  </script>

<script>
  function closePopup() {
  document.getElementById("popupMarketing").style.display = "none";
}

document.addEventListener("DOMContentLoaded", function () {
  const popup = document.getElementById("popupMarketing");
  const targetSection = document.querySelector('.section-services');
  let popupShown = false;

  function isInViewport(el) {
    const rect = el.getBoundingClientRect();
    return rect.top < window.innerHeight && rect.bottom >= 0;
  }

  window.addEventListener('scroll', function () {
    if (!popupShown && isInViewport(targetSection)) {
      popup.classList.add('show');
      popupShown = true;
    }
  });
});
</script>


<script src="script.js"></script>

  <!-- Footer -->
<footer class="footer">
  <p>Retrouvez-moi sur :</p>
  <div class="social-links">
    <a href="https://web.facebook.com/sagesse.ibanda.2025/" target="_blank"><i class="fab fa-facebook-f"></i></a>
    <a href="https://www.instagram.com/sagesse_ibanda/" target="_blank"><i class="fab fa-instagram"></i></a>
    <a href="https://www.linkedin.com/in/sagesse-ibanda-172bb5226/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
    <a href="https://x.com/IbandaSagesse3" target="_blank"><i class="fab fa-twitter"></i></a>
    <a href="https://github.com/Sagessedev/Sagessedev" target="_blank"><i class="fab fa-github"></i></a>
    <a href="https://www.behance.net/sagesseibanda1" target="_blank"><i class="fab fa-behance"></i></a>
  </div>

  <p class="copyright">
    &copy; <span id="#home">Sagesse 2025</span> | Tous droits réservés.
  </p>
</footer>


</body>
</html>
