<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kamnyoso Painter | Wildlife & Portrait Artist – Arusha, Tanzania</title>
   <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kamnyoso Painter | Portfolio</title>

  <!-- Basic SEO -->
  <meta name="description" content="Kamnyoso Painter - Professional painter showcasing creative works, wall art, and interior design projects. Explore portfolio and contact for commissions.">
  <meta name="keywords" content="Kamnyoso Painter, painting, portfolio, wall art, interior design, artist, Tanzania painter, creative art">
  <meta name="author" content="Kamnyoso Painter">

  <!-- Open Graph (Facebook, WhatsApp, LinkedIn) -->
  <meta property="og:title" content="Kamnyoso Painter | Portfolio">
  <meta property="og:description" content="Explore creative wall art and interior design projects by Kamnyoso Painter.">
  <meta property="og:image" content="https://yourdomain.com/images/hero.jpg">
  <meta property="og:url" content="https://yourdomain.com">
  <meta property="og:type" content="website">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Kamnyoso Painter | Portfolio">
  <meta name="twitter:description" content="Professional painter showcasing artworks and interior design projects.">
  <meta name="twitter:image" content="https://yourdomain.com/images/hero.jpg">

  <!-- JSON-LD Structured Data -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Person",
    "name": "Kamnyoso Painter",
    "url": "https://yourdomain.com",
    "image": "https://yourdomain.com/images/profile.jpg",
    "sameAs": [
      "https://www.facebook.com/yourprofile",
      "https://www.instagram.com/yourprofile",
      "https://www.linkedin.com/in/yourprofile"
    ],
    "jobTitle": "Painter & Artist",
    "worksFor": {
      "@type": "Organization",
      "name": "Kamnyoso Painter Studio"
    },
    "description": "Professional painter specializing in wall art, creative painting, and interior design.",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Dar es Salaam",
      "addressCountry": "Tanzania"
    }
  }
  </script>

  <!-- Google Analytics (GA4) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-XXXXXXXXXX');
  </script>
  <!-- Bootstrap 5 & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" /> 
   <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

   
  
  <!-- External Css -->
  <link rel="stylesheet" href="style.css">

  <!-- AOS CSS -->
   <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <!-- Favicon (optional) -->
  <link rel="icon" href="images/picture3.jpg" />

<!-- CSS -->
<style>
.video-section {
  min-height: 80vh;
  overflow: hidden;
  border-radius: 30px;
}
.video-section video {
  object-fit: cover;
  z-index: -2;
}
.video-section .overlay {
  z-index: -1;
}
@media (max-width: 768px) {
  .video-section {
    min-height: 60vh;
  }
  .video-section h2 {
    font-size: 1.8rem;
  }
  .video-section p {
    font-size: 1rem;
  }
}



/* Footer links hover animation */
.footer-link {
  position: relative;
  display: inline-block;
  transition: color 0.3s;
}

.footer-link::after {
  content: '';
  position: absolute;
  width: 0%;
  height: 2px;
  left: 0;
  bottom: -2px;
  background-color: #28a745;
  transition: width 0.3s;
}

.footer-link:hover {
  color: #28a745;
}

.footer-link:hover::after {
  width: 100%;
}

/* Social icons hover and bounce */
.social-icon {
  color: #ffffff;
  transition: transform 0.3s, color 0.3s;
}

.social-icon:hover {
  color: #28a745;
  transform: scale(1.3) rotate(-10deg);
  animation: bounce 0.6s;
}

.link li a {
  color: white
}

/* Bounce keyframes */
@keyframes bounce {
  0%, 20%, 50%, 80%, 100% {
    transform: translateY(0) scale(1.3) rotate(-10deg);
  }
  40% {
    transform: translateY(-10px) scale(1.3) rotate(-10deg);
  }
  60% {
    transform: translateY(-5px) scale(1.3) rotate(-10deg);
  }
}

</style>


</head>
<body data-bs-spy="scroll" data-bs-target="#nav" data-bs-offset="80" tabindex="0">

<!-- Navbar -->
<nav id="nav" class="navbar navbar-expand-lg navbar-dark bg-transparent fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="#home">
      <span class="badge text-bg-success brand-badge rounded-pill px-3 py-2">KAMNYOSO</span>
      <small class="text-white-50">Painter</small>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#conservation">Conservation</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Bootstrap JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Hero -->
  <header id="home" class="hero d-flex align-items-center">
    <div class="container py-5">
      <div class="row align-items-center g-4">
        <div class="col-lg-7 text-center text-lg-start">
          <h1 class="display-5 fw-bold">Wildlife & Portrait Art from Tanzania</h1>
          <p class="lead mb-4">I'm <strong>Omary Luka Said</strong> — <em>Kamnyoso Painter</em> — an Arusha-based artist celebrating our national parks, wildlife, and people through fine art.</p>
          <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
            <a href="#gallery" class="btn btn-success btn-lg rounded-pill"><i class="bi bi-images me-2"></i> View Gallery</a>
            <a href="#contact" class="btn btn-outline-light btn-lg rounded-pill"><i class="bi bi-envelope me-2"></i> Commission a Piece</a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="bg-white rounded-4 p-3 shadow-soft">
            <img src="images/picture3.jpg" class="w-100 rounded-3 custom-img" alt="Kamnyoso Painter artwork feature" />
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- About Section with Hero Video -->
<section id="about" class="py-5 position-relative overflow-hidden">
  <div class="container position-relative z-2">
    <div class="row g-4 align-items-center">
      
      <!-- Video Column -->
      <div class="col-lg-6 order-lg-2">
        <div class="ratio ratio-16x9 rounded-4 shadow-soft overflow-hidden">
          <video class="w-100 h-100 object-fit-cover" autoplay muted loop playsinline>
            <source src="videos/kamnyoso.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
        </div>
      </div>

      <!-- Text Column -->
      <div class="col-lg-6 order-lg-1">
        <h2 class="section-title">About the Artist</h2>
        <p class="mb-3">I am a Tanzanian artist from <strong>Arusha</strong> specializing in <strong>wildlife</strong> and <strong>portrait</strong> paintings. My work honors the landscapes and animals of our national parks and advocates for <strong>anti-poaching</strong> and conservation awareness.</p>
        <p class="quote">“Art creates a lasting memory of the safari experience — a story guests take home.”</p>
        <div class="d-flex gap-3 mt-4 flex-wrap">
          <a href="#contact" class="btn btn-success rounded-pill"><i class="bi bi-calendar2-check me-2"></i> Book Live Painting</a>
          <a href="https://wa.me/+255711991638" target="_blank" class="btn btn-outline-success rounded-pill"><i class="bi bi-whatsapp me-2"></i> WhatsApp</a>
        </div>
      </div>

    </div>
  </div>
</section>

  <!-- Gallery -->
  <section id="gallery" class="py-5 bg-light">
    <div class="container">
      <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 gap-2">
        <h2 class="section-title m-0">Gallery</h2>
        <div class="filter-btns btn-group" role="group" aria-label="Filter gallery">
          <button class="btn btn-outline-success active" data-filter="all">All</button>
          <button class="btn btn-outline-success" data-filter="wildlife">Wildlife</button>
          <button class="btn btn-outline-success" data-filter="portraits">Portraits</button>
          <button class="btn btn-outline-success" data-filter="landscapes">Landscapes</button>
        </div>
      </div>

      <div class="row g-4" id="artGrid">
        <!-- Item 1 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="wildlife">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/picture3.jpg" class="card-img-top" alt="Lion portrait" />
            <div class="card-body">
              <h6 class="card-title mb-1">King of Serengeti</h6>
              <span class="badge badge-category">Wildlife</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="King of Serengeti" data-art-img="images/picture3.jpg" data-art-cat="Wildlife" data-art-price="#" data-art-desc="Acrylic on canvas, 50x70 cm.">View</button>
            </div>
          </div>
        </div>
        <!-- Item 2 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="wildlife">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/birds.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Birds</h6>
              <span class="badge badge-category">Wildlife</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Maasai Grace" data-art-img="images/birds.jpg" data-art-cat="Wildlife" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>
        <!-- Item 3 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="wildlife">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/elephant.jpg" class="card-img-top" alt="Elephants" />
            <div class="card-body">
              <h6 class="card-title mb-1">Tusker Family</h6>
              <span class="badge badge-category">Wildlife</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Tusker Family" data-art-img="images/elephant.jpg" data-art-cat="Wildlife" data-art-price="#" data-art-desc="Acrylic on canvas, 60x80 cm.">View</button>
            </div>
          </div>
        </div>
        <!-- Item 4 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="landscapes">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/kilimanjaro.jpg" class="card-img-top" alt="Kilimanjaro landscape" />
            <div class="card-body">
              <h6 class="card-title mb-1">Kilimanjaro Dawn</h6>
              <span class="badge badge-category">Landscape</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Kilimanjaro Dawn" data-art-img="images/kilimanjaro.jpg" data-art-cat="Landscape" data-art-price="#" data-art-desc="Watercolor, 30x40 cm.">View</button>
            </div>
          </div>
        </div>

        <!-- Item 5 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="wildlife">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/tiger.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Tiger</h6>
              <span class="badge badge-category">Wildlife</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Tiger" data-art-img="images/tiger.jpg" data-art-cat="Wildlife" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>

        <!-- Item 6 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="wildlife">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/zebra.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Zebra</h6>
              <span class="badge badge-category">Wildlife</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Zebra" data-art-img="images/zebra.jpg" data-art-cat="Wildlife" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>

        <!-- Item 7 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="wildlife">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/Wild dog.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Wild Dog</h6>
              <span class="badge badge-category">Wildlife</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Wild dog" data-art-img="images/Wild dog.jpg" data-art-cat="Wildlife" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>

        <!-- Item 8 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="wildlife">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/Giraffe.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Giraffe</h6>
              <span class="badge badge-category">Wildlife</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Giraffe" data-art-img="images/Giraffe.jpg" data-art-cat="Wildlife" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>

        <!-- Item 9 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="portraits">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/realism portrait.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Realism Portrait</h6>
              <span class="badge badge-category">Portrait</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Realism Portrait" data-art-img="images/realism portrait.jpg" data-art-cat="realism portrait" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>


        <!-- Item 10 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="portraits">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/realism.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Realism Portrait</h6>
              <span class="badge badge-category">Portrait</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Realism Portrait" data-art-img="images/realism.jpg" data-art-cat="realism portrait" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>

        <!-- Item 11 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="portraits">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/realism1.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Realism Portrait</h6>
              <span class="badge badge-category">Portrait</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Realism Portrait" data-art-img="images/realism1.jpg" data-art-cat="realism portrait" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>

        <!-- Item 12 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="portraits">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/realism.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Realism Portrait</h6>
              <span class="badge badge-category">Portrait</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Realism Portrait" data-art-img="images/realism.jpg" data-art-cat="realism portrait" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>

         <!-- Item 13 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="wildlife">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/tigers.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Tiger</h6>
              <span class="badge badge-category">Wildlife</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Tiger" data-art-img="images/tigers.jpg" data-art-cat="Wildlife" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>

        <!-- Item 14 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="wildlife">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/zebras.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Zebra</h6>
              <span class="badge badge-category">Wildlife</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Zebra" data-art-img="images/zebras.jpg" data-art-cat="Wildlife" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>

        <!-- Item 15 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="wildlife">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/lion.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Lion</h6>
              <span class="badge badge-category">Wildlife</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Lion" data-art-img="images/lion.jpg" data-art-cat="Wildlife" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>

        <!-- Item 16 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="wildlife">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/tigerr.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Tiger</h6>
              <span class="badge badge-category">Wildlife</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Tiger" data-art-img="images/tigerr.jpg" data-art-cat="Wildlife" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>


        <!-- Item 17 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="portraits">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/african.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Realism Portrait</h6>
              <span class="badge badge-category">Portrait</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Realism Portrait" data-art-img="images/african.jpg" data-art-cat="realism portrait" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>

        <!-- Item 18 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="portraits">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/school.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Realism Portrait</h6>
              <span class="badge badge-category">Portrait</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Realism Portrait" data-art-img="images/school.jpg" data-art-cat="realism portrait" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>

         <!-- Item 19 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="wildlife">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/simba1.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Lion</h6>
              <span class="badge badge-category">Wildlife</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Lion" data-art-img="images/simba1.jpg" data-art-cat="Wildlife" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>

          <!-- Item 20 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="wildlife">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/simba2.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Lion</h6>
              <span class="badge badge-category">Wildlife</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Lion" data-art-img="images/simba2.jpg" data-art-cat="Wildlife" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>


        <!-- Item 21 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="wildlife">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/wild_dog.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Wild Dog</h6>
              <span class="badge badge-category">Wildlife</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Wild dog" data-art-img="images/wild_dog.jpg" data-art-cat="Wildlife" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>
         
         <!-- Item 22 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="wildlife">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/simba3.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Lion</h6>
              <span class="badge badge-category">Wildlife</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Lion" data-art-img="images/simba3.jpg" data-art-cat="Wildlife" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>

         <!-- Item 23 -->
        <div class="col-6 col-md-4 col-xl-3 art-item" data-category="portraits">
          <div class="card art-card h-100 border-0 shadow-soft">
            <img src="images/mama africa.jpg" class="card-img-top" alt="Portrait painting" />
            <div class="card-body">
              <h6 class="card-title mb-1">Realism Portrait</h6>
              <span class="badge badge-category">Portrait</span>
            </div>
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <span class="fw-semibold"></span>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#artModal" data-art-title="Realism Portrait" data-art-img="images/mama africa.jpg" data-art-cat="realism portrait" data-art-price="#" data-art-desc="Oil on canvas, 40x60 cm.">View</button>
            </div>
          </div>
        </div>

        <!-- Duplicate the above pattern for more artworks as needed -->
      </div>
    </div>
  </section>

 <!-- Services -->
<section id="services" class="py-5">
  <div class="container">
    <h2 class="section-title text-center mb-5">Services</h2>
    <div class="row g-4">
      
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100 border-0 shadow-soft">
          <div class="card-body text-center">
            <i class="bi bi-easel display-6 text-success"></i>
            <h5 class="mt-3">Live Painting for Lodges/Hotels</h5>
            <p>Engage guests with on-site live painting sessions that create an unforgettable experience and unique keepsakes.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card h-100 border-0 shadow-soft">
          <div class="card-body text-center">
            <i class="bi bi-person-bounding-box display-6 text-success"></i>
            <h5 class="mt-3">Custom Portrait Commissions</h5>
            <p>High-quality portrait paintings capturing personality and story. Options in oil, acrylic, and watercolor.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card h-100 border-0 shadow-soft">
          <div class="card-body text-center">
            <i class="bi bi-images display-6 text-success"></i>
            <h5 class="mt-3">Gallery Exhibitions & Sales</h5>
            <p>Curated displays for lodges/camps that elevate ambiance and offer guests premium, authentic art to purchase.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- Conservation -->
<section id="conservation" class="py-5 bg-light">
  <div class="container">
    <!-- Heading -->
    <div class="text-center mb-5">
      <h2 class="fw-bold text-success">
        🌍 Conservation Pledge
      </h2>
      <p class="text-muted">
        Protecting wildlife through art, awareness, and community engagement.
      </p>
      <hr class="w-25 mx-auto border-success">
    </div>

    <div class="row align-items-center g-4">
      <!-- Text Content -->
      <div class="col-lg-7">
        <div class="p-3 p-lg-4 bg-white rounded-4 shadow-sm hover-shadow transition">
          <p class="mb-3 fs-5 text-dark">
            My art champions Tanzania’s wildlife. I actively promote 
            <span class="fw-semibold text-success">anti-poaching awareness</span> 
            and collaborate with eco-conscious partners.
          </p>
          <ul class="list-unstyled fs-6">
            <li class="mb-3 d-flex align-items-start">
              <i class="bi bi-check-circle-fill text-success me-3 fs-5"></i>
              <span>Ethical storytelling of wildlife</span>
            </li>
            <li class="mb-3 d-flex align-items-start">
              <i class="bi bi-check-circle-fill text-success me-3 fs-5"></i>
              <span>Community education & workshops</span>
            </li>
            <li class="mb-3 d-flex align-items-start">
              <i class="bi bi-check-circle-fill text-success me-3 fs-5"></i>
              <span>Potential charity print releases</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- Image -->
      <div class="col-lg-5">
        <div class="position-relative conservation">
          <img src="images/conservations.jpg" 
               class="w-100 rounded-4 shadow-lg conservation-img" 
               alt="Conservation and anti-poaching">
          <span class="badge bg-success position-absolute top-0 end-0 m-3 px-3 py-2 shadow">
            Save Wildlife
          </span>
        </div>
      </div>
    </div>
  </div>
</section>


  <!-- For Delivery Section -->
<section id="delivery" class="py-5 text-dark" style="position: relative;">
  <!-- Background Image with Overlay -->
  <div class="position-absolute w-100 h-100 top-0 start-0" 
       style="background: url('images/picture1.jpg') center/cover no-repeat; 
              opacity: 0.15; z-index: 1;">
  </div>

  <div class="container position-relative" style="z-index: 2;">
    <div class="row align-items-center g-4">

         <!-- Video upande wa kushoto -->
          <div class="col-md-6" data-aos="fade-right">
          <div class="ratio ratio-16x9 shadow rounded">
          <video autoplay muted loop playsinline class="w-100 h-100 position-absolute top-0 start-0 object-fit-cover">
             <source src="videos/delivary.mp4" type="video/mp4">
            Your browser does not support the video tag.
            </video>
  
          </div>
          </div>

      <!-- Maelezo upande wa kulia -->
      <div class="col-md-6" data-aos="fade-left">
        <h3 class="fw-bold text-success mb-3">Art Delivery Service</h3>
        <p class="text-muted mb-3">
          Kamnyoso Painter ensures that your commissioned artworks are delivered safely, promptly, and with care. 
          Our delivery service guarantees that your paintings reach you in perfect condition, wherever you are.
        </p>
        <ul class="list-unstyled mb-3">
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Safe and secure delivery</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Track your delivery in real-time</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Easy and reliable process</li>
        </ul>
        <a href="#contact" class="btn btn-outline-success rounded-pill">Order Now</a>
       </div>
 
     </div>
   </div>
   </section>


   <!-- Testimonial Section -->
<section id="testimonials" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center fw-bold mb-5" style="color:#198754;">What Our Clients Say</h2>

    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">

        <!-- Testimonial 1 -->
        <div class="carousel-item active">
          <div class="row justify-content-center">
            <div class="col-md-8 text-center">
              <img src="images/conservation.jpg" alt="Client 1" class="rounded-circle mb-3" width="100" height="100">
              <i class="fas fa-quote-left fa-2x text-success mb-3"></i>
              <p class="lead fst-italic">"Kamnyoso Painter's service is exceptional. I received my loan quickly and effortlessly!"</p>
              <h5 class="fw-bold mb-0">Omary Luka</h5>
              <small class="text-muted">Arusha, Tanzania</small>
            </div>
          </div>
        </div>

        <!-- Testimonial 2 -->
        <div class="carousel-item">
          <div class="row justify-content-center">
            <div class="col-md-8 text-center">
              <img src="images/conservation.jpg" alt="Client 2" class="rounded-circle mb-3" width="100" height="100">
              <i class="fas fa-quote-left fa-2x text-success mb-3"></i>
              <p class="lead fst-italic">"The loan process was very smooth. I got the funds I needed on time."</p>
              <h5 class="fw-bold mb-0">Asha Mohamed</h5>
              <small class="text-muted">Moshi, Tanzania</small>
            </div>
          </div>
        </div>

        <!-- Testimonial 3 -->
        <div class="carousel-item">
          <div class="row justify-content-center">
            <div class="col-md-8 text-center">
              <img src="images/conservation.jpg" alt="Client 3" class="rounded-circle mb-3" width="100" height="100">
              <i class="fas fa-quote-left fa-2x text-success mb-3"></i>
              <p class="lead fst-italic">"I received excellent support from Kamnyoso Painter. Their service is friendly and fast."</p>
              <h5 class="fw-bold mb-0">Juma Hassan</h5>
              <small class="text-muted">Dar es Salaam, Tanzania</small>
            </div>
          </div>
        </div>

      </div>

      <!-- Carousel Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon bg-success rounded-circle p-2" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon bg-success rounded-circle p-2" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>

      

    </div>
  </div>
</section>



 <!-- Contact -->
  <section id="contact" class="py-5">
    <div class="container">
      <h2 class="section-title">Contact</h2>
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="p-4 bg-light rounded-4 shadow-soft h-100">
            <h5 class="mb-3">Let’s work together</h5>
            <p class="mb-4">For commissions, exhibitions, or partnerships, reach out via email or WhatsApp. I respond promptly.</p>
           <div class="d-flex flex-column gap-3 contact-block p-3 rounded-4 shadow-soft bg-light">

         <div class="contact-item d-flex align-items-center gap-2">
         <i class="bi bi-geo-alt text-success fs-5"></i>
         <span>Arusha, Tanzania</span>
        </div>

       <div class="contact-item d-flex align-items-center gap-2">
       <i class="bi bi-envelope text-success fs-5"></i>
      <a href="mailto:kamnyosopainter505@gmail.com" class="link-success">kamnyosopainter505@gmail.com</a>
      </div>

       <div class="contact-item d-flex align-items-center gap-2">
       <i class="bi bi-telephone text-success fs-5"></i>
       <a href="tel:+255711991638" class="link-success">+255711991638</a>
       </div>

      <div class="contact-item d-flex align-items-center gap-2">
      <i class="bi bi-whatsapp text-success fs-5"></i>
      <a href="https://wa.me/+255711991638" class="link-success" target="_blank">WhatsApp</a>
      </div>

     <div class="contact-item d-flex align-items-center gap-2">
     <i class="bi bi-instagram text-success fs-5"></i>
     <a href="https://www.instagram.com/kamnyoso_painter/" class="link-success" target="_blank">Instagram</a>
     </div>

     </div>

          </div>
        </div>
        <div class="col-lg-6">
          <div class="p-4 rounded-4 shadow-soft border h-100">
            <form  id="contactForm" action="#" method="post">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Name</label>
                  <input type="text"  id="name" class="form-control" placeholder="Your name">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Email</label>
                  <input type="email" id="email" class="form-control" placeholder="you@example.com">
                </div>
                <div class="col-12">
                  <label class="form-label">Subject</label>
                  <input type="text" id="subject" class="form-control" placeholder="Commission / Exhibition / Inquiry" />
                </div>
                <div class="col-12">
                  <label class="form-label">Message</label>
                  <textarea class="form-control" id="message" rows="5" placeholder="Tell me about your idea…"></textarea>
                </div>
                <div class="col-12 d-grid">
                  <button class="btn btn-success btn-lg rounded-pill" type="submit"><i class="bi bi-send me-2"></i>Send Message</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Painter Background Video Section -->
  <section class="video-section position-relative" style="height: 300px;">
  <video id="myVideo" autoplay muted loop playsinline class="w-100 h-100 position-absolute top-0 start-0 object-fit-cover">
  <source src="videos/background.mp4" type="video/mp4">
 </video>


  <!-- Overlay -->
  <div class="overlay position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"></div>

  <!-- Content -->
  <div class="container position-relative text-center text-white py-5">
    <h2 class="display-5 fw-bold mb-3">🎨 Kamnyoso Painter</h2>
    <p class="lead mb-4">
      Inspired by nature and culture of Tanzania, I create timeless art that tells stories of wildlife, 
      landscapes, and community spirit.
    </p>
    <a href="#gallery" class="btn btn-success btn-lg rounded-pill shadow">
      <i class="bi bi-brush me-2"></i> Explore My Art
    </a>
  </div>
</section>

<!-- Footer -->
<footer class="py-5 text-white mt-4" style="background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);">
  <div class="container">
    <div class="row gy-4">

      <!-- About Section -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <h5 class="text-success fw-bold">About Kamnyoso Painter</h5>
        <p class="text-white-50">
          Kamnyoso Painter is a professional artist based in Arusha, Tanzania, specializing in high-quality wildlife and portrait paintings. Bringing unique artwork to homes, lodges, and galleries.
        </p>
      </div>

      <!-- Quick Links -->
<div class="col-md-4 text-center" data-aos="fade-up" data-aos-delay="200">
  <h5 class="text-success fw-bold">Quick Links</h5>
  <ul class="list-unstyled link text-white-50 d-inline-block text-start">
    <li><a href="#home" class="text-decoration-none footer-link">Home</a></li>
    <li><a href="#about" class="text-decoration-none footer-link">About</a></li>
    <li><a href="#gallery" class="text-decoration-none footer-link">Gallery</a></li>
    <li><a href="#services" class="text-decoration-none footer-link">Services</a></li>
    <li><a href="#contact" class="text-decoration-none footer-link">Contact</a></li>
  </ul>
</div>


 <!-- Contact & Social Icons -->
<div class="col-md-4 text-center text-md-center" data-aos="fade-up" data-aos-delay="300">
  <h5 class="text-success fw-bold">Contact & Follow</h5>
  <p class="text-white-50 mb-2">Arusha, Tanzania</p>
  <div class="d-flex justify-content-center gap-3 fs-5">
    <a href="mailto:youremail@example.com" class="social-icon"><i class="bi bi-envelope"></i></a>
    <a href="https://wa.me/+25571199638" target="_blank" class="social-icon"><i class="bi bi-whatsapp"></i></a>
    <a href="https://www.instagram.com/kamnyoso_painter/" target="_blank" class="social-icon"><i class="bi bi-instagram"></i></a>
  </div>
</div>

   <!-- Bottom Line -->
    <div class="text-center mt-4 small text-white-50" data-aos="fade-up" data-aos-delay="400">
      © <span id="year"></span> Kamnyoso Painter. Design by <span class="fw-bold text-success">MZIMBILI SQL</span>
    </div>
  </div>
</footer>

<!-- JS (Auto Year) -->
<script>
  document.getElementById("year").textContent = new Date().getFullYear();
</script>



  <!-- Sticky WhatsApp CTA -->
  <div class="sticky-cta">
    <a href="https://wa.me/+255711991638?text=Hello%20Kamnyoso%20Painter%2C%20I%20am%20interested%20in%20your%20art." target="_blank" class="btn btn-success btn-lg rounded-pill shadow">
      <i class="bi bi-whatsapp me-2"></i> Chat on WhatsApp
    </a>
  </div>

  <!-- Artwork Modal -->
  <div class="modal fade" id="artModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-body p-0">
          <div class="row g-0">
            <div class="col-lg-6">
              <img id="artImg" src="" alt="Artwork preview" class="w-100 h-100 object-fit-cover rounded-start" />
            </div>
            <div class="col-lg-6 p-4">
              <span id="artCat" class="badge text-bg-success mb-2"></span>
              <h4 id="artTitle" class="mb-2"></h4>
              <p id="artDesc" class="mb-3 small text-secondary"></p>
              <div class="d-flex align-items-center justify-content-between mb-4">
                <strong id="artPrice" class="fs-5"></strong>
                <a href="#contact" class="btn btn-success rounded-pill"><i class="bi bi-bag me-2"></i>Purchase / Commission</a>
              </div>
              <div class="small text-muted">All works are original. High-quality prints available on request.</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!------ javascript validation for form------>

 <script>
 document.getElementById("contactForm").addEventListener("submit", function(e) {
  e.preventDefault(); // zuia form isisubmit mara moja

  // Pata values
  let name = document.getElementById("name").value.trim();
  let email = document.getElementById("email").value.trim();
  let subject = document.getElementById("subject").value.trim();
  let message = document.getElementById("message").value.trim();

  // Basic validation
  if (name === "" || email === "" || message === "") {
    Swal.fire({
      icon: "error",
      title: "Oops...",
      text: "Please fill all required fields (Name, Email, and Message)."
    });
    return;
  }

  // Email validation regex
  let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
  if (!email.match(emailPattern)) {
    Swal.fire({
      icon: "warning",
      title: "Invalid Email",
      text: "Please enter a valid email address."
    });
    return;
  }

  // Success message
  Swal.fire({
    icon: "success",
    title: "Message Sent!",
    text: "Thank you for contacting me. I will get back to you soon.",
    confirmButtonColor: "#198754"
  });

  // Reset form
  document.getElementById("contactForm").reset();
});
</script>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    // Year in footer
    document.getElementById('year').textContent = new Date().getFullYear();

    // Navbar bg on scroll
    const nav = document.querySelector('.navbar');
    const toggleNavBg = () => {
      if (window.scrollY > 40) nav.classList.add('scrolled'); else nav.classList.remove('scrolled');
    };
    toggleNavBg();
    window.addEventListener('scroll', toggleNavBg);

    // Gallery filter
    const buttons = document.querySelectorAll('.filter-btns .btn');
    const items = document.querySelectorAll('.art-item');
    buttons.forEach(btn => {
      btn.addEventListener('click', () => {
        buttons.forEach(b=>b.classList.remove('active'));
        btn.classList.add('active');
        const filter = btn.getAttribute('data-filter');
        items.forEach(item => {
          const show = filter === 'all' || item.dataset.category === filter;
          item.style.display = show ? '' : 'none';
        });
      });
    });

    // Modal data binding
    const artModal = document.getElementById('artModal');
    artModal.addEventListener('show.bs.modal', event => {
      const trigger = event.relatedTarget;
      const data = {
        title: trigger.getAttribute('data-art-title'),
        img: trigger.getAttribute('data-art-img'),
        cat: trigger.getAttribute('data-art-cat'),
        price: trigger.getAttribute('data-art-price'),
        desc: trigger.getAttribute('data-art-desc'),
      };
      document.getElementById('artTitle').textContent = data.title;
      document.getElementById('artImg').src = data.img;
      document.getElementById('artCat').textContent = data.cat;
      document.getElementById('artPrice').textContent = data.price;
      document.getElementById('artDesc').textContent = data.desc;
    });
  </script>
  

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Bootstrap 5 JS Bundle (ina Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 1000, // muda wa animation (ms)
    once: true      // animates only once
  });
</script>

<!-- Optional: JS ya kufunga navbar baada ya kubonyeza link -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
  const navbarCollapse = document.getElementById('navMenu');
  const bsCollapse = new bootstrap.Collapse(navbarCollapse, { toggle: false });

  navLinks.forEach(link => {
    link.addEventListener('click', () => {
      if (navbarCollapse.classList.contains('show')) {
        bsCollapse.hide();
      }
    });
  });
});
</script>

</body>
</html>




