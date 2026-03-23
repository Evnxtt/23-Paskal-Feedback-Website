<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>23 Paskal Shopping Center</title>
    <link rel="stylesheet" href="cetak.css">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">
  </head>
  <body>

  <header>
      <a href="Operator.php" class="brand">23 Paskal</a>
      <div class="menu-btn"></div>
      <div class="navigation">
        <div class="navigation-items">
          <a href="Operator.php">Home</a>
          <a href="OInput.php">Input Data</a>
          <a href="OLihat.php">Lihat Data</a>
          <a href="Logout.php">Logout</a>
        </div>
      </div>
    </header>

    <section class="home">
      <video class="video-slide active" src="1.mp4" autoplay muted loop></video>
      <video class="video-slide" src="2.mp4" autoplay muted loop></video>
      <video class="video-slide" src="3.mp4" autoplay muted loop></video>

      <div class="content active">
      <a href="Olt1p2.php">Toilet Pria Lantai 1 Zona 2</a><br><br><br>
      <a href="Olt1p4.php">Toilet Pria Lantai 1 Zona 4</a><br><br><br>
      <a href="Olt1w2.php">Toilet Wanita Lantai 1 Zona 2</a><br><br><br>
      <a href="Olt1w4.php">Toilet Wanita Lantai 1 Zona 2</a><br><br><br>
      </div>
      <div class="content ">
      <a href="Olt2p2.php">Toilet Pria Lantai 2 Zona 2</a><br><br><br>
      <a href="Olt2p4.php">Toilet Pria Lantai 2 Zona 4</a><br><br><br>
      <a href="Olt2w2.php">Toilet Wanita Lantai 2 Zona 2</a><br><br><br>
      <a href="Olt2w4.php">Toilet Wanita Lantai 2 Zona 2</a><br><br><br>
      </div>
      <div class="content ">
      <a href="Olt3p2.php">Toilet Pria Lantai 3 Zona 2</a><br><br><br>
      <a href="Olt3p4.php">Toilet Pria Lantai 3 Zona 4</a><br><br><br>
      <a href="Olt3w2.php">Toilet Wanita Lantai 3 Zona 2</a><br><br><br>
      <a href="Olt3w4.php">Toilet Wanita Lantai 3 Zona 4</a><br><br><br>
      </div>

      <div class="slider-navigation">
        <div class="nav-btn active"></div>
        <div class="nav-btn"></div>
        <div class="nav-btn"></div>
      </div>
    </section>

    <script type="text/javascript">
    //Javacript for responsive navigation menu
    const menuBtn = document.querySelector(".menu-btn");
    const navigation = document.querySelector(".navigation");

    menuBtn.addEventListener("click", () => {
      menuBtn.classList.toggle("active");
      navigation.classList.toggle("active");
    });

    //Javacript for video slider navigation
    const btns = document.querySelectorAll(".nav-btn");
    const slides = document.querySelectorAll(".video-slide");
    const contents = document.querySelectorAll(".content");

    var sliderNav = function(manual){
      btns.forEach((btn) => {
        btn.classList.remove("active");
      });

      slides.forEach((slide) => {
        slide.classList.remove("active");
      });

      contents.forEach((content) => {
        content.classList.remove("active");
      });

      btns[manual].classList.add("active");
      slides[manual].classList.add("active");
      contents[manual].classList.add("active");
    }

    btns.forEach((btn, i) => {
      btn.addEventListener("click", () => {
        sliderNav(i);
      });
    });
    </script>

  </body>
</html>
      