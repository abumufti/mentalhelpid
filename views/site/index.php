<?php

/** @var yii\web\View $this */
use yii\helpers\Url;
use app\models\MuvtiContact;
use app\models\MuvtiAbout;

$this->title = 'Mentalhelpid';

?>

<!-- ======= Hero Section ======= -->
<section id="hero">
  <div class="hero-container" data-aos="fade-up" data-aos-delay="100">
    <p class="arabic">بسم الله الرحمن الرحيم</p>
    <h1>MentalHelp Indonesia</h1>
    <h2>Platform Kesehatan Jiwa & Pemberdayaan Diri Muslim</h2>
  </div>
</section>
<!-- End Hero -->

<main id="main">
  <?php $about = MuvtiAbout::findOne(["id" =>"1"]);?>
  <!-- ======= About Section ======= -->
  <section id="about" class="about">
    <img src="assets/img/biglogo.png" data-aos="fade-up">
    <div class="container">
      <div class="row no-gutters">
        <div class="content col-xl-4 d-flex align-items-stretch" data-aos="fade-up">
          <div class="content">
            <h3>Tentang Kami</h3>
            <p style="text-align: justify;padding:10px">
              <?= $about->description;?>
            </p>
          </div>
        </div>
        <div class="content col-xl-4 d-flex align-items-stretch" data-aos="fade-up">
          <div class="content">
            <h3>Visi</h3>
            <p style="text-align: justify;padding:10px">
              <?= $about->vision;?>
            </p>
        </div>
      </div>
      <div class="content col-xl-4 d-flex align-items-stretch" data-aos="fade-up">
        <div class="content">
          <h3>Misi</h3>
          <p style="text-align: justify;padding:10px">
            <?= $about->mission;?>
          </p>
        </div>
      </div>
    </div>
  <!-- End .content-->
  </section><!-- End About Section -->
    
  <!-- Doctors Section -->
  <section id="doctors" class="doctors section">
    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up" data-aos-delay="100">
      <h2>Tim Ahli</h2>
    </div><!-- End Section Title -->

    <div class="row" data-aos="fade-up">
      <div class="col-lg-12 d-flex justify-content-center">
        <ul id="doctors-flters">
          <li data-filter="*" class="filter-active">All</li>
          <?php foreach ($teams_menu as $p =>$value) { ?>
          <li data-filter=".filter-<?= str_replace(" ","",strtolower($value['name']));?>"><?=$value['name']?></li>
          <?php }?>
        </ul>
      </div>
    </div>

    <div class="container">
      <div class="row gy-4 doctors-container" data-aos="fade-up" data-aos-delay="100">
        <?php foreach ($teams as $p =>$value) { ?>
        <div class="col-lg-6 doctors-item filter-<?= strtolower($value['title']);?>">
          <div class="team-member d-flex align-items-start">
            <div class="pic"><img src="<?= $value['image'];?>" class="img-fluid" alt="<?= $value['name'];?>"></div>
              <div class="member-info">
                <h4><?= $value['name'];?></h4>
                <span><?= $value['title'];?></span>
                <p><?= $value['description'];?></p>
              </div>
            </div>
          </div><!-- End Team Member -->
        <?php } ?>
        </div>
      </div>
    </div>
  </section>
  <!-- /Doctors Section -->

  <!-- Services Section -->
  <section id="services" class="services section-bg">
    <!-- Section Title -->
    <div class="container section-title"data-aos="fade-up" data-aos-delay="100">
      <h2>Layanan</h2>    
    </div><!-- End Section Title -->
    
    <div class="container">
      <div class="row gy-4">
      <?php foreach ($services as $p =>$value) { ?>
        <div class="col-lg-6 " data-aos="fade-up" data-aos-delay="100">
          <div class="service-item d-flex">
            <div class="icon flex-shrink-0"><i class="<?=$value['icon'];?>"></i></div>
            <div class="description">
              <h4 class="title"><?=$value['title'];?></h4>
              <?=$value['description'];?>
            </div>
          </div>
        </div><!-- End Service Item -->
      <?php } ?>
    </div>
  </section><!-- /Services Section -->

  <!-- ======= Testimonials Section ======= -->
  <section id="testimonials" class="testimonials section">
    <div class="container">
      <div class="section-title" data-aos="fade-up" data-aos-delay="100">
        <h2>Testimoni dan Kutipan</h2>
      </div>

      <div class="testimonials-slider swiper" data-aos="fade-up" data-aos-delay="100">
        <div class="swiper-wrapper">
          <?php foreach ($testimonies as $p =>$value) { ?>
          <div class="swiper-slide">
            <div class="testimonial-item">
              <p>
                <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                <?= $value['comment'] ?>
                <i class="bx bxs-quote-alt-right quote-icon-right"></i>
              </p>
              <img src="<?= $value['image'] ?>" class="testimonial-img" alt="<?= $value['credits'] ?>">
              <h3><?=$value['alias']?></h3>
              <h4><?=$value['title']?></h4>
            </div>
          </div>
          <!-- End testimonial item -->
          <?php } ?>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </section><!-- End Testimonials Section -->

  <!-- ======= Portfolio Section ======= -->
  <section id="portfolio" class="portfolio section-bg">
    <div class="container">
      <div class="section-title" data-aos="fade-in" data-aos-delay="100">
        <h2>Acara</h2>
      </div>
      <div class="row" data-aos="fade-in">
        <div class="col-lg-12 d-flex justify-content-center">
          <ul id="portfolio-flters">
            <li data-filter="*" class="filter-active">All</li>
            <?php foreach ($events_menu as $p =>$value) { ?>
            <li data-filter=".filter-<?= str_replace(" ","",strtolower($value['name']));?>"><?=$value['name']?></li>
            <?php }?>
          </ul>
        </div>
      </div>
      <div class="row portfolio-container" data-aos="fade-up">
      <?php foreach ($events as $p =>$value) { ?>
        <div class="col-lg-4 col-md-6 portfolio-item filter-<?= strtolower($value['type']);?>">
          <div class="portfolio-wrap">
            <img src="<?=$value['image']?>" class="img-fluid" alt="<?=$value['title']?>">
            <div class="portfolio-links">
              <a href="<?=$value['image']?>" data-gallery="portfolioGallery" class="portfolio-lightbox" title="<?=$value['title']?>"><i class="bi bi-zoom-in"></i></a>
              <?php if (date('Y-m-d', strtotime($value['closed'])) > date("Y-m-d")){ ?>
                <?php if ($value['platform'] =='Whatsapp'){ ?>
                  <?php $contact = MuvtiContact::findOne(["id" =>"1"]);?>
                  <a href="https://api.whatsapp.com/send?phone=<?=preg_replace('/^./', '+62', str_replace("-","",$contact->phone));?>&amp;text=Assalamu'alaykum Mentalhelpid. Saya ingin daftar <?=$value['type']?> '<?=$value['title']?>'. " title="Daftar">Daftar</a>
                
                  <?php }else{?>
                    <a href="<?=$value['register']?>" title="Daftar" target="_blank">Daftar</a>
                  <?php }?>
                <?php }else{ ?>
                <span>Closed</span>  
              <?php } ?>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
  </section><!-- End Portfolio Section -->

  <!-- ======= Contact Section ======= -->
  <section id="contact" class="contact section">
    <div class="container">
      <div class="section-title" data-aos="fade-up" data-aos-delay="100">
        <h2>Kontak</h2>
      </div>
      <div class="row">

        <?php $contact = MuvtiContact::findOne(["id" =>"1"]);?>
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="info-box  mb-4">
            <a href="https://api.whatsapp.com/send?phone=+62<?= substr(str_replace("-","",$contact->phone), 1); ?>&amp;text=Assalamu'alaykum mentalhelpid.com" target="_blank">
              <i class="bi bi-phone"></i>
              <h3>Phone</h3>
              <p><?= $contact->name !='' ? $contact->phone.' ('.$contact->name.')' : $contact->phone ?></p>
            </a>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="info-box  mb-4">
            <a href="<?=$contact->instagram;?>" target="_blank">
              <i class="bi bi-instagram"></i>
              <h3>Instagram</h3>
              <p>@mentalhelpid</p>
            </a>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="info-box  mb-4">
            <a href="mailto:<?=$contact->email;?>">
              <i class="bi bi-envelope"></i>
              <h3>Email</h3>
              <p><?=$contact->email;?></p>
            </a>
          </div>
        </div>

        <div class="col-lg-12" data-aos="fade-up" data-aos-delay="100">
          <div class="info-box mb-4">
              <i class="bi bi-house-heart"></i>
              <h3>Alamat</h3>
              <p><b><?=$contact->company;?></b><br><?=$contact->address;?></p>
          </div>
        </div>
      </div>
    </div>
  </section><!-- End Contact Section -->

</main>
<!-- End #main -->

<div class="whatsapp">
  <a href="https://api.whatsapp.com/send?phone=+6285133317987&amp;text=Assalamu'alaykum mentalhelpid.com" target="_blank">
    <img src="assets/img/whatsapp-kami.png">
  </a>
</div>
<!-- <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a> -->