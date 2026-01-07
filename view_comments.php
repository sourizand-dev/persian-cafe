
<html lang="fa">
  <head>
    <title>کافه داما</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .comments-section {
    margin-top: -200px; 

    .comments-section .comment-title {
    font-family: dama;
    color: #fd7e14;
    margin-top: 1px;  
    margin-bottom: 15px; 
}
}


    </style>
  </head>

  <body style="font-family: dama; ">
    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar" style="direction: rtl;">
      <div class="container">
        <a class="navbar-brand" href="index.html" style="font-family: dama;">کافه <span>داما</span></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="oi oi-menu"></span> منو
        </button>
        <div class="collapse navbar-collapse" id="ftco-nav">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item active"><a href="index.html" class="nav-link">خانه</a></li>
            <li class="nav-item"><a href="menu.html" class="nav-link">منو</a></li>
            <li class="nav-item"><a href="view_comments.php" class="nav-link">نظرات</a></li>				
            <li class="nav-item"><a href="about.html" class="nav-link">درباره ما</a></li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="shop.html" id="dropdown04" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">خرید</a>
              <div class="dropdown-menu" aria-labelledby="dropdown04">
                <a class="dropdown-item" href="shop.html">خرید</a>					
                <a class="dropdown-item" href="cart.html">سبد خرید</a>
                <a class="dropdown-item" href="checkout.html">تسویه حساب</a>
              </div>
            </li>					
            <li class="nav-item cart"><a href="cart.html" class="nav-link">
              <span class="icon icon-shopping_cart"></span>
              <span class="bag d-flex justify-content-center align-items-center"><small id="cart-count" class="cart-count">0</small></span></a></li>
          </ul>
        </div>
      </div>
    </nav>

    <section class="home-slider owl-carousel">
      <div class="slider-item" style="background-image: url('images/ماکیاتو.jpg'); background-size: cover; background-position: center; height: 500px;" data-stellar-background-ratio="0.5">
        <div class="container h-100">
          <div class="row slider-text justify-content-center align-items-center h-100">
            <div class="col-md-7 col-sm-12 text-center ftco-animate">
              <h1 class="mb-3 mt-5 bread" style="font-family: dama; color:#fd7e14;">نظرات شما </h1>
              <p class="breadcrumbs">
                <span class="mr-2">
                  <a href="index.html" style="color:#fd7e14;">خانه</a>
                </span> 
                <span>نظرات</span>
              </p>
            </div>
          </div> 
        </div>
      </div>
    </section>

    <div class="comments-section">
    <h2 class="text-center comment-title" style="font-family: dama; color:#fd7e14; margin-top: 10px;">نظرات</h2>
      <?php
// اتصال به دیتابیس
$servername = "localhost";
$username = "damaacaf_hosein27";
$password = "hosein5627";
$dbname = "damaacaf_damacafe"; 

$conn = new mysqli($servername, $username, $password, $dbname);

// چک کردن اتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// گرفتن کامنت‌ها از دیتابیس
$sql = "SELECT * FROM comments ORDER BY reg_date DESC";
$result = $conn->query($sql);

// بررسی اینکه آیا کامنتی پیدا شده است یا نه
if ($result->num_rows > 0) {
    // نمایش کامنت‌ها
    while($row = $result->fetch_assoc()) {
        echo "<div class='comment-card mb-4 p-3 rounded' style='background-color:rgba(196, 156, 99, 0.4); border: 1px solid #ddd; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); max-width: 600px; margin: 0 auto; text-align: right; direction: rtl;'>";
        echo "<div class='comment-header' style='font-size: 1.2rem; font-weight: bold; color: #fd7e14;'>" . htmlspecialchars($row['name']) . "</div>";
        echo "<div class='comment-body' style='margin-top: 10px;'>" . nl2br(htmlspecialchars($row['comment'])) . "</div>";
        echo "<div class='comment-footer' style='margin-top: 10px; font-size: 0.9rem; color: #888;'><small>ثبت شده در: " . $row['reg_date'] . "</small></div>";
        echo "</div>";
    }
} else {
    echo "<p>هیچ کامنتی یافت نشد.</p>";
}

$conn->close();
?>
    </div>

    
    <footer class="ftco-footer ftco-section img" >    	
			<div class="container">
			  <div class="row mb-3">
				<div class="col-lg-4 col-md-6 mb-3 mb-md-3">
				  <div class="ftco-footer-widget mb-4" style="text-align: center;">
					<h2 class="ftco-heading-2" style="font-family: dama;">درباره ما</h2>
					<p>می‌خواهیم هر فنجان قهوه، لبخندی بر لب‌های شما بنشاند.تلاش می‌کنیم تا بهترین تجربه را برای شما رقم بزنیم.</p>
					<ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
					  <li class="ftco-animate"><a href="https://www.instagram.com/damaacafe?igsh=azE1YThtdHU2NW54&utm_source=qr"><span class="icon-instagram"></span></a></li>
					</ul>
				  </div>
				</div>
				<div class="col-lg-4 col-md-6 mb-3 mb-md-3">
				  <div class="ftco-footer-widget mb-4">           
					<div class="block-21 mb-4 d-flex">
					  <img src="images/gavazn.png" style="width: 400px; height: 400px; text-align: center;">  
					</div> 
				  </div>
				</div>
				<div class="col-lg-4 col-md-6 mb-3 mb-md-3">
				  <div class="ftco-footer-widget mb-4"style="text-align: center;" >
					  <h2 class="ftco-heading-2" style="font-family: dama;">ارتباط با ما</h2>
					  <div class="block-23 mb-3">	              
						  <p>پردیس / بلوار ملاصدرا / بلوار ابن سینا </p><p> رو به روی پارک شهریار / مجتمع قائم / طبقه اول </p>
						  <span class="icon icon-phone" > 021_76290018 </span>                	              
					  </div>
				  </div> 
			  <div class="row">
				<div class="col-md-12 text-center">
				  <p>
					 <i class="icon-heart" aria-hidden="true"> Design  by :</i> <a href="https://sourizand.com" target="_blank">souri.zand</a>
					</p>
				</div>
			  </div>
			</div>
		  </div>
		  </div>
		  </footer>
 
          <script src="js/jquery.min.js"></script>
    <script src="js/jquery-migrate-3.0.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.easing.1.3.js"></script>
    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/jquery.stellar.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/aos.js"></script>
    <script src="js/jquery.animateNumber.min.js"></script>
    <script src="js/bootstrap-datepicker.js"></script>
    <script src="js/jquery.timepicker.min.js"></script>
    <script src="js/scrollax.min.js"></script> 
    <script src="js/main.js"></script>

  

  </body>
  
</html>