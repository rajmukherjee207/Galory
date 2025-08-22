<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Hairnic - Single Product Website Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

     <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Poppins:wght@200;600;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <link href="css/gallery.css" rel="stylesheet">

</head>

<body>
   
    <?php include 'includes/header.php'; ?>


    <!-- Hero Start -->
    <div class="container-fluid bg-primary hero-header mb-5">
        <div class="container text-center">
            <h1 class="display-4 text-white mb-3 animated slideInDown">Services</h1>
        </div>
    </div>
    <!-- Hero End -->


    <!-- Product Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="mx-auto text-center wow fadeIn" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1 class="text-primary mb-3"><span class="fw-light text-dark">Our Premium</span> Photo Frames</h1>
                <p class="mb-5">Discover our exclusive range of handcrafted photo frames, designed to beautifully showcase your cherished memories. Each frame is made with quality materials and attention to detail, perfect for adding a personal touch to your home or gifting to loved ones.</p>
            </div>
            <!-- add Gallery section here -->
             <div class="container">

             <!-- Gallery Filter Buttons -->
<div class="text-center mb-4">
  <div class="d-flex flex-wrap justify-content-center gap-2">
    <button class="btn btn-outline-primary filter-btn" data-filter="all">All Works</button>
    <button class="btn btn-outline-primary filter-btn" data-filter="led">Led Photo Frame</button>
    <button class="btn btn-outline-primary filter-btn" data-filter="passport">Passport/Visa Photo</button>
    <button class="btn btn-outline-primary filter-btn" data-filter="custom">Customized Frames</button>
    <button class="btn btn-outline-primary filter-btn" data-filter="video">Videography</button>
    <button class="btn btn-outline-primary filter-btn" data-filter="restore">Photo Restoration</button>
    <button class="btn btn-outline-primary filter-btn" data-filter="wood">Wooden Frames</button>
    <button class="btn btn-outline-primary filter-btn" data-filter="metal">Metal Frames</button>
    <button class="btn btn-outline-primary filter-btn" data-filter="mirror">Mirror Frames</button>
  </div>
</div>

 <!-- Gallery Grid -->
  <div class="row gallery-grid">
    <!-- Example Item -->
    <div class="col-md-4 mb-4 gallery-item led">
      <div class="card shadow-sm">
        <img src="images/1.jpg" class="card-img-top" alt="Led Frame">
        <div class="card-body text-center">
          <h5 class="card-title">LED Photo Frame</h5>
          <p class="card-text">Beautifully lit frame for your memories.</p>
        </div>
      </div>
    </div>

    <div class="col-md-4 mb-4 gallery-item passport">
      <div class="card shadow-sm">
        <img src="images/2.jpg" class="card-img-top" alt="Passport Photo">
        <div class="card-body text-center">
          <h5 class="card-title">Passport/Visa Photo</h5>
          <p class="card-text">Perfectly sized and high-quality photos.</p>
        </div>
      </div>
    </div>

    <div class="col-md-4 mb-4 gallery-item custom">
      <div class="card shadow-sm">
        <img src="images/3.jpg" class="card-img-top" alt="Custom Frame">
        <div class="card-body text-center">
          <h5 class="card-title">Customized Frame</h5>
          <p class="card-text">Frame it your way – fully personalized!</p>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4 gallery-item video">
      <div class="card shadow-sm">
        <img src="images/video1.jpg" class="card-img-top" alt="Videography">
        <div class="card-body text-center">
          <h5 class="card-title">Videography</h5>
          <p class="card-text">Capture your moments in stunning video.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4 gallery-item restore">
      <div class="card shadow-sm">
        <img src="images/restore1.jpg" class="card-img-top" alt="Photo Restoration">
        <div class="card-body text-center">
          <h5 class="card-title">Photo Restoration</h5>
          <p class="card-text">Bring your old photos back to life.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4 gallery-item wood">
      <div class="card shadow-sm">
        <img src="images/wood1.jpg" class="card-img-top" alt="Wooden Frames">
        <div class="card-body text-center">
          <h5 class="card-title">Wooden Frames</h5>
          <p class="card-text">Elegant wooden frames for a classic look.</p>
        </div>
      </div>
    </div>  
    <div class="col-md-4 mb-4 gallery-item metal">
      <div class="card shadow-sm">
        <img src="images/metal1.jpg" class="card-img-top" alt="Metal Frames">
        <div class="card-body text-center">
          <h5 class="card-title">Metal Frames</h5>
          <p class="card-text">Sleek and modern metal frames.</p>
        </div>
    </div>
</div>
<div class="col-md-4 mb-4 gallery-item mirror">
    <div class="card shadow-sm">
        <img src="images/mirror1.jpg" class="card-img-top" alt="Mirror Frames">
        <div class="card-body text-center">
            <h5 class="card-title">Mirror Frames</h5>
            <p class="card-text">Stylish mirror frames to enhance your decor.</p>
        </div>
    </div>
</div>  
<div class="col-md-4 mb-4 gallery-item led">
      <div class="card shadow-sm">
        <img src="images/4.jpg" class="card-img-top" alt="Led Frame 2">
        <div class="card-body text-center">
          <h5 class="card-title">LED Photo Frame</h5>
          <p class="card-text">Another beautiful LED frame for your memories.</p>
        </div>
      </div>
    </div>
</div>
</div>

<div class="row g-4">
    <div class="col-12 text-center">
        <button id="loadMoreBtn" class="btn btn-primary py-2 px-4" type="button">Load More Products</button>
    </div>
</div>
</div>
</div>

    <!-- Newsletter End -->


     <?php include 'includes/footer.php'; ?>


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
    <script src="js/gallery.js"></script>

</body>

</html>