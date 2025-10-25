<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use app\models\MuvtiSeo;
use yii\helpers\Url;

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <?php $seo = MuvtiSeo::findOne(["id" =>"1"]);?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="image_src" content="https://mentalhelpid.com/assets/img/hero-bg.png"/>
    <meta name="title" content="<?= $seo->title ?>">
    <meta name="description" content="<?= $seo->description ?>" >
    <meta name="keywords" content="<?= $seo->keywords ?>">
    <meta name="robots" content="index, follow">
    <meta name="msapplication-TileImage" content="ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="language" content="English">
    <title><?= Html::encode($this->title) ?></title>

    <!-- Favicons -->
    <link rel="icon" href="favicon.ico">
    <link rel="icon" type="image/png" sizes="192x192"  href="android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="57x57" href="apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="apple-icon-76x76.png">  
    <link rel="apple-touch-icon" sizes="114x114" href="apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="apple-icon-180x180.png">
    <link rel="manifest" href="/manifest.json">
    <link rel="manifest" href="/site.webmanifest" crossorigin="use-credentials" />
    <link rel="amphtml" href="https://mentalhelpid.com"/> 
    <link rel="mask-icon" href="safari-pinned-tab.svg" color="#5bbad5">
    <link rel="canonical" href="https://mentalhelpid.com"/> 

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu:wght@400..700&family=Reem+Kufi:wght@400..700&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- FB -->
    <meta property="og:title" content="<?= $seo->title ?>" />
    <meta property="og:url" content="https://mentalhelpid.com" />
    <meta property="og:type" content="website" />
    <meta property="og:description" content="<?= $seo->description ?>" />
    <meta property="og:image" content="https://mentalhelpid.com/assets/img/hero-bg.png" />
    <meta property="og:image:type" content="image/png" />
    <meta property="og:site_name" content="mentalhelpid.com"/>
    <meta property="fb:app_id" content=""/>  
    <meta property="fb:pages" content=""/> 

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image"/>
    <meta name="twitter:site" content="mentalhelpid.com"/>
    <meta name="twitter:url" content="https://mentalhelpid.com"/>
    <meta name="twitter:creator" content="Mental Help Indonesia"/>
    <meta name="twitter:title" content="<?= $seo->title ?>"/>
    <meta name="twitter:description" content="<?= $seo->description ?>"/>
    <meta name="twitter:image" content="https://mentalhelpid.com/assets/img/hero-bg.png"> 
   
    

</head>
<body>
<?php $this->beginBody() ?>

<!-- ======= Header ======= -->
<header id="header" class="fixed-top header-transparent">
  <div class="container d-flex align-items-center justify-content-between position-relative">
    <div class="logo">
      <a href="<?= Url::toRoute('site/index'); ?>"><img src="assets/img/logo.png" alt="mentalhelpid.com" class="img-fluid"></a>
    </div>

    <nav id="navbar" class="navbar">
      <ul>
        <li><a class="nav-link scrollto active" href="#hero">Beranda</a></li>
        <li><a class="nav-link scrollto" href="<?= Url::home(); ?>#about">Tentang Kami</a></li>
        <li><a class="nav-link scrollto" href="<?= Url::home(); ?>#doctors">Tim Ahli</a></li>
        <li><a class="nav-link scrollto" href="<?= Url::home(); ?>#services">Layanan</a></li>
        <li><a class="nav-link scrollto" href="<?= Url::home(); ?>#testimonials">Testimoni</a></li>
        <li><a class="nav-link scrollto" href="<?= Url::home(); ?>#portfolio">Acara</a></li>
        <li><a class="nav-link scrollto" href="<?= Url::home(); ?>#contact">Kontak</a></li>
      </ul>
      <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

  </div>
</header><!-- End Header -->

    
  <?= $content ?>

  <!-- ======= Footer ======= -->
  <footer id="footer">
    <div class="container">
      <div class="copyright">
        &copy; Copyright <strong>Mentalhelp Indonesia</strong> 2024. All Rights Reserved
      </div>
    </div>
  </footer><!-- End Footer -->
  <!-- Preloader -->
  <div id="preloader"></div>
  <!-- Vendor JS Files -->
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
