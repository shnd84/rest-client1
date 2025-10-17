<?php
//load config.php
include("config.php");
 
//untuk api_key newsapi.org
$api_key="5d07679cbcc649c38bccef1f111d687d";
 
//url api untuk ambil berita headline di Indonesia
$url="https://newsapi.org/v2/top-headlines?country=us&apiKey=".$api_key;
 
//menyimpan hasil dalam variabel
$data=http_request_get($url);
 
//konversi data json ke array
$hasil=json_decode($data,true);
 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Rest Client dengan cURL</title>
    <!-- CSS Bootstrap -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        .navbar-nav .nav-link:hover {
            transform: translateY(-2px);
            color: #f8f9fa !important;
        }
        .navbar-brand:hover {
            transform: scale(1.05);
            transition: transform 0.3s ease;
        }
    </style>
</head>
<body>
 
<!-- navbar -->
<nav class="navbar fixed-top navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #f39c12 0%, #f1c40f 100%); box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
  <div class="container">
    <a class="navbar-brand font-weight-bold" href="#" style="font-size: 1.5rem; color: #fff !important;">
      <i class="fas fa-newspaper mr-2"></i>RestClient
    </a>
    <button class="navbar-toggler border-0" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item mx-2">
          <a class="nav-link font-weight-medium" href="#" style="color: #fff !important; transition: all 0.3s ease;">
            <i class="fas fa-home mr-1"></i>Home
          </a>
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link font-weight-medium" href="#" style="color: #fff !important; transition: all 0.3s ease;">
            <i class="fas fa-newspaper mr-1"></i>News
          </a>
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link font-weight-medium" href="#" style="color: #fff !important; transition: all 0.3s ease;">
            <i class="fas fa-info-circle mr-1"></i>About
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<!-- navbar -->
<div class="container" style="margin-top: 75px;">
    <div class="row">
 
<!-- looping hasil data di array article -->
<?php foreach ($hasil['articles'] as $row) { ?>
 
        <div class="col-md" style="margin-top: 10px; margin-bottom: 10px;">
            <div class="card" style="width: 18rem;">
              <img src="<?php echo $row['urlToImage']; ?>" class="card-img-top" height="180px">
              <div class="card-body">
                <p class="card-text"><i>Oleh <?php echo $row['author']; ?></i> ~ <?php echo $row['title']; ?></p>
                <p class="text-right"><a href="<?php echo $row['urlToImage']; ?>" target="_blank">Selengkapnya..</a></p>
              </div>
            </div>
        </div>
 
<?php } ?>
 
    </div>
</div>
 
<!-- JS Bootstrap -->
<script src="js/jquery-3.4.1.slim.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>