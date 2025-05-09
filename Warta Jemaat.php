<?php
session_start();
include "php/koneksi.php";

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Proses hapus data jika action = delete dan id tersedia
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Cek apakah ID valid
    if ($id > 0) {
        // Ambil nama file PDF sebelum hapus dari database
        $query = "SELECT file_pdf FROM warta_jemaat WHERE id = $id AND user_id = '$user_id'";
        $file_result = mysqli_query($conn, $query);

        if ($file_data = mysqli_fetch_assoc($file_result)) {
            $stmt = $conn->prepare("DELETE FROM warta_jemaat WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $id, $user_id);

            if ($stmt->execute()) {
                // Hapus file PDF dari folder uploads
                $file_path = "php/uploads/warta_jemaat/" . $file_data['file_pdf'];
                if (!empty($file_data['file_pdf']) && file_exists($file_path)) {
                    unlink($file_path);
                }
                header("Location: warta_jemaat.php?status=success&message=" . urlencode("Warta Jemaat berhasil dihapus"));
                exit;
            } else {
                die("Gagal menghapus data: " . $stmt->error);
            }
        } else {
            header("Location: warta_jemaat.php?status=error&message=" . urlencode("Data tidak ditemukan"));
            exit;
        }
    } else {
        header("Location: warta_jemaat.php?status=error&message=" . urlencode("ID tidak valid"));
        exit;
    }
}

$query = "SELECT * FROM warta_jemaat WHERE user_id = '$user_id' ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<!--
Template: Metronic Frontend Freebie - Responsive HTML Template Based On Twitter Bootstrap 3.3.4
Version: 1.0.0
Author: KeenThemes
Website: http://www.keenthemes.com/
Contact: support@keenthemes.com
Follow: www.twitter.com/keenthemes
Like: www.facebook.com/keenthemes
Purchase Premium Metronic Admin Theme: http://themeforest.net/item/metronic-responsive-admin-dashboard-template/4021469?ref=keenthemes
-->
<!--[if IE 8]> <html lang="en" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en">
<!--<![endif]-->

<!-- Head BEGIN -->
<head>
  <meta charset="utf-8">
  <title>HKBP TIberias </title>

  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

  <meta content="Metronic Shop UI description" name="description">
  <meta content="Metronic Shop UI keywords" name="keywords">
  <meta content="keenthemes" name="author">

  <meta property="og:site_name" content="-CUSTOMER VALUE-">
  <meta property="og:title" content="-CUSTOMER VALUE-">
  <meta property="og:description" content="-CUSTOMER VALUE-">
  <meta property="og:type" content="website">
  <meta property="og:image" content="-CUSTOMER VALUE-"><!-- link to image for socio -->
  <meta property="og:url" content="-CUSTOMER VALUE-">

  <link rel="shortcut icon" href="favicon.ico">

  <!-- Fonts START -->
  <link href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|PT+Sans+Narrow|Source+Sans+Pro:200,300,400,600,700,900&amp;subset=all" rel="stylesheet" type="text/css">
  <!-- Fonts END -->

  <!-- Global styles START -->          
  <link href="assets/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <!-- Global styles END --> 
   
  <!-- Page level plugin styles START -->
  <link href="assets/pages/css/animate.css" rel="stylesheet">
  <link href="assets/plugins/fancybox/source/jquery.fancybox.css" rel="stylesheet">
  <link href="assets/plugins/owl.carousel/assets/owl.carousel.css" rel="stylesheet">
  <!-- Page level plugin styles END -->

  <!-- Theme styles START -->
  <link href="assets/pages/css/components.css" rel="stylesheet">
  <link href="assets/pages/css/slider.css" rel="stylesheet">
  <link href="assets/corporate/css/style.css" rel="stylesheet">
  <link href="assets/corporate/css/style-responsive.css" rel="stylesheet">
  <link href="assets/corporate/css/themes/red.css" rel="stylesheet" id="style-color">
  <link href="assets/corporate/css/custom.css" rel="stylesheet">
  <!-- Theme styles END -->
  <style>
  
    .warta-container {
      background-color: #ffffff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    .warta-title {
      font-size: 24px;
      font-weight: bold;
      color: #333;
      margin-bottom: 20px;
    }
    .warta-date {
      font-size: 16px;
      color: #666;
      margin-bottom: 20px;
    }
    .warta-content {
      font-size: 14px;
      color: #444;
    }
    .warta-content ul {
      list-style-type: disc;
      padding-left: 20px;
    }
    .warta-content ul li {
      margin-bottom: 10px;
    }
    
    .menu-search {
      position: relative;
  }
  .search-box {
      display: none;
      position: absolute;
      right: 0;
      top: 30px;
      background: white;
      padding: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
      z-index: 1000;
  }
  .search-box.active {
      display: block;
  }
  .search-btn {
      cursor: pointer;
  }
  </style>
  
  <!-- JavaScript -->
  <script>
  document.querySelector('.search-btn').addEventListener('click', function() {
      document.querySelector('.search-box').classList.toggle('active');
  });
  </script>
</head>
<!-- Head END -->


<!-- Body BEGIN -->
<body class="corporate">
    <!-- BEGIN STYLE CUSTOMIZER -->
    <div class="color-panel hidden-sm">
      <div class="color-mode-icons icon-color"></div>
      <div class="color-mode-icons icon-color-close"></div>
      <div class="color-mode">
        <p>THEME COLOR</p>
        <ul class="inline">
          <li class="color-red current color-default" data-style="red"></li>
          <li class="color-blue" data-style="blue"></li>
          <li class="color-green" data-style="green"></li>
          <li class="color-orange" data-style="orange"></li>
          <li class="color-gray" data-style="gray"></li>
          <li class="color-turquoise" data-style="turquoise"></li>
        </ul>
      </div>
    </div>
    <!-- END BEGIN STYLE CUSTOMIZER --> 

    <!-- BEGIN TOP BAR -->
    <div class="pre-header">
        <div class="container">
            <div class="row">
                <!-- BEGIN TOP BAR LEFT PART -->
                <div class="col-md-6 col-sm-6 additional-shop-info">
                    <ul class="list-unstyled list-inline">
                        <li><i class="fa fa-phone"></i><span>+6282162118932</span></li>
                        <li><i class="fa fa-envelope-o"></i><span>info@keenthemes.com</span></li>
                    </ul>
                </div>
                <!-- END TOP BAR LEFT PART -->
                <!-- BEGIN TOP BAR MENU -->
                <div class="col-md-6 col-sm-6 additional-nav">
                    <ul class="list-unstyled list-inline pull-right">
                        <li><a href="page-login.html">Log In</a></li>
                        <li><a href="page-reg-page.html">Registration</a></li>
                    </ul>
                </div>
                <!-- END TOP BAR MENU -->
            </div>
        </div>        
    </div>
    <!-- END TOP BAR -->
    <!-- BEGIN HEADER -->
    <div class="header">
      <div class="container">
        <a href="javascript:void(0);" class="mobi-toggler"><i class="fa fa-bars"></i></a>
        <!-- BEGIN NAVIGATION -->
<div class="header-navigation-container">
  <div class="header-navigation">
    <ul class="nav-menu">
      <!-- Logo ditempatkan sebelum menu "Home" -->
      <li class="site-logo">
        <a href="index.html">
          <img src="assets/corporate/img/logos/LOGO HKBP.png" width="80" alt="Logo" class="logo-img">
        </a>
      </li>
       
        <!-- BEGIN NAVIGATION -->
        <div class="header-navigation pull-right font-transform-inherit">
          <ul>
            <li class="dropdown">
              <a href="index.php">Home</a>
            </li>
                
              
            <li class="dropdown">
              <a class="dropdown-toggle" data-toggle="dropdown" data-target="#" href="javascript:;"> Beranda </a>
              <ul class="dropdown-menu">
                <li><a href="Visi&misi.html">Visi & Misi</a></li>
                <li><a href="sejarah gereja.html">Sejarah gereja</a></li>
                <li><a href="program pelayanan.php">Program Pelayanan</a></li>
                <li><a href="Galeri.php">Galeri</a></li>
              </ul>
            </li>

            <li class="dropdown"><a href="jemaat.php">Jemaat</a></li>

            <li class="dropdown"><a href="Warta Jemaat.php">Warta Jemaat</a></li>
            <li class="dropdown"><a href="Struktur Gereja.php">Struktur Gereja</a></li>
              
      
            <li class="dropdown dropdown-megamenu">
              <a class="dropdown-toggle" data-toggle="dropdown" data-target="#" href="javascript:;"> Kegiatan Gereja </a>
              <ul class="dropdown-menu">
                <li><a href="Koor.php">Koor</a></li>
                <li><a href="Event.php">Event</a></li>
                <li><a href="Remaja Naposo.php">Remaja Naposo</a></li>
              </ul>
            </li>
            <li class="dropdown"><a href="Peta.html">Peta/Maps</a></li>
      
            <!-- BEGIN TOP SEARCH -->
            <li class="menu-search">
              <span class="sep"></span>
              <i class="fa fa-search search-btn"></i>
              <div class="search-box">
                  <form action="search-results.html" method="GET">
                      <div class="input-group">
                          <input type="text" name="q" placeholder="Search..." class="form-control" required>
                          <span class="input-group-btn">
                              <button class="btn btn-primary" type="submit">Search</button>
                          </span>
                      </div>
                  </form>
              </div>
          </li>
            <!-- END TOP SEARCH -->
          </ul>
        </div>
      </div>
      <!-- END NAVIGATION -->
      </div>
    </div>
    <!-- Header END -->
     <!-- BEGIN SLIDER -->
    <div class="page-slider margin-bottom-40">
      <div id="carousel-example-generic" class="carousel slide carousel-slider">
          <!-- Indicators -->
          <ol class="carousel-indicators carousel-indicators-frontend">
              <li data-target="#carousel-example-generic" data-slide-to="0" class="active"></li>
              <li data-target="#carousel-example-generic" data-slide-to="1"></li>
              <li data-target="#carousel-example-generic" data-slide-to="2"></li>
          </ol>

          <!-- Wrapper for slides -->
          <div class="carousel-inner" role="listbox">
              <!-- First slide -->
              <div class="item carousel-item-eight active">
                  <div class="container">
                      <div class="carousel-position-six text-uppercase text-center">
                          <h2 class="margin-bottom-20 animate-delay carousel-title-v5" data-animation="animated fadeInDown">
                              HKBP TIBERIAS <br/>
                              <span class="carousel-title-normal">LUMBAN BUL-BUL</span>
                          </h2>
                          <p class="carousel-subtitle-v5 border-top-bottom margin-bottom-30" data-animation="animated fadeInDown">"SEGALA KEMULIAAN HANYA BAGI ALLAH" </p>
                      </div>
                  </div>
              </div>
              
              <!-- Second slide -->
              <div class="item carousel-item-nine">
                  <div class="container">
                      <div class="carousel-position-six text-center">
                           <h2 class="margin-bottom-20 animate-delay carousel-title-v5" data-animation="animated fadeInDown">
                              HKBP TIBERIAS <br/>
                              <span class="carousel-title-normal">LUMBAN BUL-BUL</span>
                          </h2>
                          <p class="carousel-subtitle-v5 border-top-bottom margin-bottom-30" data-animation="animated fadeInDown">"SEGALA KEMULIAAN HANYA BAGI ALLAH" </p>
                      </div>
                  </div>
              </div>

              <!-- Third slide -->
              <div class="item carousel-item-ten">
                  <div class="container">
                      <div class="carousel-position-six text-center">
                        <h2 class="margin-bottom-20 animate-delay carousel-title-v5" data-animation="animated fadeInDown">
                          HKBP TIBERIAS <br/>
                          <span class="carousel-title-normal">LUMBAN BUL-BUL</span>
                      </h2>
                      <p class="carousel-subtitle-v5 border-top-bottom margin-bottom-30" data-animation="animated fadeInDown">"SEGALA KEMULIAAN HANYA BAGI ALLAH" </p>
                      </div>
                  </div>
              </div>
          </div>
          <a class="left carousel-control carousel-control-shop carousel-control-frontend" href="#carousel-example-generic" role="button" data-slide="prev">
            <i class="fa fa-angle-left" aria-hidden="true"></i>
        </a>
        <a class="right carousel-control carousel-control-shop carousel-control-frontend" href="#carousel-example-generic" role="button" data-slide="next">
            <i class="fa fa-angle-right" aria-hidden="true"></i>
        </a>
    </div>
</div>

    <!-- isi -->
    <div class="container">
      <div class="warta-container">
        <div class="warta-title">Warta Jemaat HKBP Tiberias</div>
        <div class="warta-date">Minggu, 15 Oktober 2023</div>
        <div class="warta-content">
          <p>Berikut adalah pengumuman dan informasi terkini untuk jemaat HKBP Tiberias:</p>
          <ul>
            <li><strong>Ibadah Minggu:</strong> Akan dilaksanakan pada pukul 07.00 WIB dan 10.00 WIB.</li>
            <li><strong>Persekutuan Doa Pemuda:</strong> Akan diadakan pada hari Jumat, 20 Oktober 2023, pukul 18.00 WIB.</li>
            <li><strong>Pelayanan Sosial:</strong> Bakti sosial akan dilaksanakan pada hari Sabtu, 21 Oktober 2023, di daerah sekitar gereja.</li>
            <li><strong>Pendaftaran Katekisasi:</strong> Bagi yang ingin mengikuti katekisasi, pendaftaran dibuka hingga 25 Oktober 2023.</li>
          </ul>
    
        </div>
      </div>
    </div>
      
      
           
    <div class="col-md-12 col-sm-12">
      <div class="container mt-4">
         <h2 class="text-primary"><center><strong>Warta Jemaat / Tingting</strong></center></h2>
         <div class="table-responsive">
             <table class="table table-bordered table-striped">
                 <thead class="table-warning">
                     <tr>
                        <th class="text-center">No.</th>
                       <th class="text-center">Judul</th>
                       <th class="text-center">Keterangan</th>
                       <th class="text-center">FILE PDF</th>
                     </tr>
                 </thead>
                 <tbody>
                            <?php if (mysqli_num_rows($result) > 0): ?>
                                <?php $id = 1; ?>
                                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                                    <tr>
                                        <td><?= $id++; ?></td>
                                        <td><?= htmlspecialchars($row['judul']); ?></td>
                                        <td><?= htmlspecialchars($row['keterangan']); ?></td>
                                        <td>
                                            <?php if (!empty($row['file_pdf'])): ?>
                                                <a href="php/uploads/warta_jemaat/<?= htmlspecialchars($row['file_pdf']); ?>" target="_blank">Lihat PDF</a>
                                            <?php else: ?>
                                                Tidak ada
                                            <?php endif; ?>
                                        </td>    
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5">Tidak ada data warta jemaat.</td></tr>
                            <?php endif; ?>
                        </tbody>

             </table>
          </div>
      </div>
   


<!-- BEGIN PRE-FOOTER -->
<div class="pre-footer">
  <div class="container">
    <div class="row">
      <!-- BEGIN BOTTOM ABOUT BLOCK -->
      <div class="col-md-4 col-sm-6 pre-footer-col">
        <h2>Alamat</h2>
        <p>Jl. Ujung 22351, Jl. D.I Panjaitan, Lumban Bulbul, Kec. Balige, Toba, Sumatera Utara 22312</p>

        <div class="photo-stream">
          <h2>Album Foto</h2>
          <ul class="list-unstyled">
            <li><a href="javascript:;"><img alt="" src="assets/pages/img/frontend-slider/Kegiatan/Gambar 1.10.jpg"></a></li>
            <li><a href="javascript:;"><img alt="" src="assets/pages/img/frontend-slider/Kegiatan/Gambar 1.11.jpg"></a></li>
            <li><a href="javascript:;"><img alt="" src="assets/pages/img/frontend-slider/Kegiatan/Gambar 1.12.jpg"></a></li>
            <li><a href="javascript:;"><img alt="" src="assets/pages/img/frontend-slider/Kegiatan/Gambar 1.13.jpg"></a></li>
            <li><a href="javascript:;"><img alt="" src="assets/pages/img/frontend-slider/Kegiatan/Gambar 1.14.jpg"></a></li>
            <li><a href="javascript:;"><img alt="" src="assets/pages/img/frontend-slider/Kegiatan/Gambar 1.15.jpg"></a></li>
            <li><a href="javascript:;"><img alt="" src="assets/pages/img/frontend-slider/Kegiatan/Gambar 1.16.jpg"></a></li>
            <li><a href="javascript:;"><img alt="" src="assets/pages/img/frontend-slider/Kegiatan/Gambar 1.6.jpg"></a></li>
            <li><a href="javascript:;"><img alt="" src="assets/pages/img/frontend-slider/Kegiatan/Gambar 1.7.jpg"></a></li>
            <li><a href="javascript:;"><img alt="" src="assets/pages/img/frontend-slider/Kegiatan/Gambar 1.3.jpg"></a></li>
            <li><a href="javascript:;"><img alt="" src="assets/pages/img/frontend-slider/Kegiatan/Gambar 1.4.jpg"></a></li>
            <li><a href="javascript:;"><img alt="" src="assets/pages/img/frontend-slider/Kegiatan/Gambar 1.5.jpg"></a></li>
            <li><a href="javascript:;"><img alt="" src="assets/pages/img/frontend-slider/Kegiatan/Gambar 1.1.jpg"></a></li>
            <li><a href="javascript:;"><img alt="" src="assets/pages/img/frontend-slider/Kegiatan/Gambar 1.2.jpg"></a></li>
            <li><a href="javascript:;"><img alt="" src="assets/pages/img/frontend-slider/Kegiatan/Gambar 1.8.jpg"></a></li>
          </ul>                    
        </div>
      </div>
      <!-- END BOTTOM ABOUT BLOCK -->

      <!-- BEGIN BOTTOM CONTACTS -->
      <div class="col-md-4 col-sm-6 pre-footer-col">
        <h2>Our Contacts</h2>
        <address class="margin-bottom-40">
          Pdt Hasannudin
          (081361589112)<br>
          St. H Siahaan
        (082162118932)<br>
        St. F Simangunsong
        (082161746898)<br>
      </div>
      <!-- END BOTTOM CONTACTS -->

      <!-- BEGIN TWITTER BLOCK --> 
      <div class="col-md-4">
        <div>
          <img alt="Gambar HKBP Tiberias Lumban Bulbul" src="assets/corporate/img/logos/LOGO HKBP.png" style="width: 330px; height: 330px;">
        </div>
      <!-- END TWITTER BLOCK -->
    </div>
  </div>
</div>
<!-- END PRE-FOOTER -->

<!-- BEGIN FOOTER -->
<div class="footer">
  <div class="container">
    <div class="row">
      <!-- BEGIN COPYRIGHT -->
      <div class="col-md-4 col-sm-4 padding-top-10">
        2015 © Keenthemes. ALL Rights Reserved. <a href="javascript:;">Privacy Policy</a> | <a href="javascript:;">Terms of Service</a>
      </div>
      <!-- END COPYRIGHT -->
      <!-- BEGIN PAYMENTS -->
      <div class="col-md-4 col-sm-4">
        <ul class="social-footer list-unstyled list-inline pull-right">
          <li><a href="javascript:;"><i class="fa fa-facebook"></i></a></li>
          <li><a href="javascript:;"><i class="fa fa-google-plus"></i></a></li>
          <li><a href="javascript:;"><i class="fa fa-dribbble"></i></a></li>
          <li><a href="javascript:;"><i class="fa fa-linkedin"></i></a></li>
          <li><a href="javascript:;"><i class="fa fa-twitter"></i></a></li>
          <li><a href="javascript:;"><i class="fa fa-skype"></i></a></li>
          <li><a href="javascript:;"><i class="fa fa-github"></i></a></li>
          <li><a href="javascript:;"><i class="fa fa-youtube"></i></a></li>
          <li><a href="javascript:;"><i class="fa fa-dropbox"></i></a></li>
        </ul>  
      </div>
      <!-- END PAYMENTS -->
      <!-- BEGIN POWERED -->
     
      <!-- END POWERED -->
    </div>
  </div>
</div>
<!-- END FOOTER -->

<!-- Load javascripts at bottom, this will reduce page load time -->
<!-- BEGIN CORE PLUGINS (REQUIRED FOR ALL PAGES) -->
<!--[if lt IE 9]>
<script src="assets/plugins/respond.min.js"></script>
<![endif]--> 
<script src="assets/plugins/jquery.min.js" type="text/javascript"></script>
<script src="assets/plugins/jquery-migrate.min.js" type="text/javascript"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>      
<script src="assets/corporate/scripts/back-to-top.js" type="text/javascript"></script>
<!-- END CORE PLUGINS -->

<!-- BEGIN PAGE LEVEL JAVASCRIPTS (REQUIRED ONLY FOR CURRENT PAGE) -->
<script src="assets/plugins/fancybox/source/jquery.fancybox.pack.js" type="text/javascript"></script><!-- pop up -->

<script src="assets/corporate/scripts/layout.js" type="text/javascript"></script>
<script type="text/javascript">
    jQuery(document).ready(function() {
        Layout.init();    
        Layout.initTwitter();
    });
</script>
<!-- END PAGE LEVEL JAVASCRIPTS -->
</body>
<!-- END BODY -->
</html>