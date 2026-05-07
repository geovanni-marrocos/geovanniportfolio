<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Portfolio - FolioOne Bootstrap Template</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon/favicon.png" rel="icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100;200;300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

</head>

<body class="portfolio-page">

  <?php include __DIR__ . '/../assets/includes/header.php'; ?>

  <main class="main">

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Portfólio</h2>
        <p>Projetos que desenvolvi, demonstrando minhas habilidades em back-end, front-end e soluções web completas.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
          <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="200">
            <li data-filter="*" class="filter-active">Todos</li>
            <li data-filter=".filter-backend">Back-end</li>
            <li data-filter=".filter-frontend">Front-end</li>
            <li data-filter=".filter-fullstack">Full Stack</li>
            <li data-filter=".filter-ecommerce">E-commerce</li>
          </ul><!-- End Portfolio Filters -->

          <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="300">
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-backend">
              <div class="portfolio-card">
                <div class="portfolio-img portfolio-slider">
                  <div class="portfolio-slides">
                    <img src="assets/img/portfolio/faturawatt/faturawatt-1.PNG" alt="Faturawatt 1" class="img-fluid slide-img active">
                    <img src="assets/img/portfolio/faturawatt/faturawatt-2.PNG" alt="Faturawatt 2" class="img-fluid slide-img">
                    <img src="assets/img/portfolio/faturawatt/faturawatt-3.PNG" alt="Faturawatt 3" class="img-fluid slide-img">
                  </div>
                  <div class="portfolio-overlay">
                    <a href="#" class="portfolio-lightbox-btn"><i class="bi bi-plus"></i></a>
                    <a href="https://faturawatt.vercel.app/" target="_blank" class="portfolio-details-link"><i class="bi bi-link"></i></a>
                  </div>
                </div>
                <div class="portfolio-info">
                  <h4>Faturawatt</h4>
                  <p>Desenvolvimento Back-end</p>
                  <p class="portfolio-description">Calculadora online gratuita de conta de luz para o mercado brasileiro. Converte kWh em reais e simula cenários de consumo para identificar oportunidades de economia.</p>
                  <div class="portfolio-tags">
                    <span>PHP</span>
                    <span>JavaScript</span>
                    <span>Tailwind CSS</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-frontend">
              <div class="portfolio-card">
                <div class="portfolio-img">
                  <img src="assets/img/portfolio/portfolio-2.webp" alt="Projeto 2" class="img-fluid">
                  <div class="portfolio-overlay">
                    <a href="assets/img/portfolio/portfolio-2.webp" class="glightbox portfolio-lightbox"><i class="bi bi-plus"></i></a>
                    <a href="#" class="portfolio-details-link"><i class="bi bi-link"></i></a>
                  </div>
                </div>
                <div class="portfolio-info">
                  <h4>Adicione seu projeto aqui</h4>
                  <p>Desenvolvimento Front-end</p>
                  <div class="portfolio-tags">
                    <span>JavaScript</span>
                    <span>Tailwind CSS</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-fullstack">
              <div class="portfolio-card">
                <div class="portfolio-img">
                  <img src="assets/img/portfolio/portfolio-3.webp" alt="Projeto 3" class="img-fluid">
                  <div class="portfolio-overlay">
                    <a href="assets/img/portfolio/portfolio-3.webp" class="glightbox portfolio-lightbox"><i class="bi bi-plus"></i></a>
                    <a href="#" class="portfolio-details-link"><i class="bi bi-link"></i></a>
                  </div>
                </div>
                <div class="portfolio-info">
                  <h4>Adicione seu projeto aqui</h4>
                  <p>Aplicação Full Stack</p>
                  <div class="portfolio-tags">
                    <span>PHP</span>
                    <span>MySQL</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-ecommerce">
              <div class="portfolio-card">
                <div class="portfolio-img">
                  <img src="assets/img/portfolio/portfolio-4.webp" alt="Projeto 4" class="img-fluid">
                  <div class="portfolio-overlay">
                    <a href="assets/img/portfolio/portfolio-4.webp" class="glightbox portfolio-lightbox"><i class="bi bi-plus"></i></a>
                    <a href="#" class="portfolio-details-link"><i class="bi bi-link"></i></a>
                  </div>
                </div>
                <div class="portfolio-info">
                  <h4>Adicione seu projeto aqui</h4>
                  <p>Loja Virtual</p>
                  <div class="portfolio-tags">
                    <span>E-commerce</span>
                    <span>Laravel</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-backend">
              <div class="portfolio-card">
                <div class="portfolio-img">
                  <img src="assets/img/portfolio/portfolio-5.webp" alt="Projeto 5" class="img-fluid">
                  <div class="portfolio-overlay">
                    <a href="assets/img/portfolio/portfolio-5.webp" class="glightbox portfolio-lightbox"><i class="bi bi-plus"></i></a>
                    <a href="#" class="portfolio-details-link"><i class="bi bi-link"></i></a>
                  </div>
                </div>
                <div class="portfolio-info">
                  <h4>Adicione seu projeto aqui</h4>
                  <p>API REST</p>
                  <div class="portfolio-tags">
                    <span>PHP</span>
                    <span>Docker</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-fullstack">
              <div class="portfolio-card">
                <div class="portfolio-img">
                  <img src="assets/img/portfolio/portfolio-6.webp" alt="Projeto 6" class="img-fluid">
                  <div class="portfolio-overlay">
                    <a href="assets/img/portfolio/portfolio-6.webp" class="glightbox portfolio-lightbox"><i class="bi bi-plus"></i></a>
                    <a href="#" class="portfolio-details-link"><i class="bi bi-link"></i></a>
                  </div>
                </div>
                <div class="portfolio-info">
                  <h4>Adicione seu projeto aqui</h4>
                  <p>Sistema Web</p>
                  <div class="portfolio-tags">
                    <span>Laravel</span>
                    <span>MySQL</span>
                  </div>
                </div>
              </div>
            </div>
          </div><!-- End Portfolio Items Container -->

        </div>

        <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="400">
          <a href="#portfolio" class="btn btn-primary">Ver Todos os Projetos</a>
        </div>

      </div>

    </section><!-- /Portfolio Section -->

  </main>

  <?php include __DIR__ . '/../assets/includes/footer.php'; ?>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/typed.js/typed.umd.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>