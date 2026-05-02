<?php $current = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)); ?>
<script>
(function(){
  var t = localStorage.getItem('theme') || 'dark';
  document.documentElement.setAttribute('data-theme', t);
})();
</script>
<header id="header" class="header d-flex align-items-center light-background sticky-top">
  <div class="container position-relative d-flex align-items-center justify-content-between">

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="index.php"<?= $current === 'index.php' ? ' class="active"' : '' ?>>Início</a></li>
        <li><a href="about.php"<?= $current === 'about.php' ? ' class="active"' : '' ?>>Sobre</a></li>
        <li><a href="resume.php"<?= $current === 'resume.php' ? ' class="active"' : '' ?>>Currículo</a></li>
        <li><a href="portfolio.php"<?= $current === 'portfolio.php' ? ' class="active"' : '' ?>>Portfólio</a></li>
        <li><a href="contact.php"<?= $current === 'contact.php' ? ' class="active"' : '' ?>>Contato</a></li>
      </ul>
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>

    <div class="header-social-links d-flex align-items-center">
      <a href="https://github.com/GeovanniMarrocos" target="_blank" class="github"><i class="bi bi-github"></i></a>
      <a href="https://www.linkedin.com/in/geovanni-marrocos" target="_blank" class="linkedin"><i class="bi bi-linkedin"></i></a>
      <button id="theme-toggle" class="theme-toggle" aria-label="Alternar tema">
        <i class="bi bi-sun"></i>
      </button>
    </div>

  </div>
</header>
