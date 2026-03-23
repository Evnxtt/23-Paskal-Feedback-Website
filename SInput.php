<?php
session_start();
if(!isset ($_SESSION['nama'])){
	header ("location: index.php");
	}else{
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>23 Paskal Shopping Center</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
  </head>
  <body>

    <header>
      <a href="Admin.php" class="brand">23 Paskal</a>
      <div class="menu-btn"></div>
      <div class="navigation">
        <div class="navigation-items">
          <a href="Super.php">Home</a>
          <a href="SInput.php">Input Data</a>
          <a href="STabel1.php">Lihat Data</a>
          <a href="Logout.php" onclick="return confirm('Yakin Ingin Logout?')">Logout</a>
          <a href="TAkun.php">Tambah Akun</a>
          <a href="DAkun.php">Data Akun</a>
        </div>
      </div>
    </header>

    <section class="home">
      <video class="video-slide active" src="1.mp4" autoplay muted loop></video>
      <video class="video-slide" src="2.mp4" autoplay muted loop></video>
      <video class="video-slide" src="3.mp4" autoplay muted loop></video>

      <div class="content active">
        <h1>Lantai 1</h1>
      <a href="lt1p2.php">Lantai 1 Pria 2</a><br><br><br>
      <a href="lt1p4.php">Lantai 1 Pria 4</a><br><br><br>
      <a href="lt1w2.php">Lantai 1 Wanita 2</a><br><br><br>
      <a href="lt1w4.php">Lantai 1 Wanita 4</a><br><br><br>
      </div>
      <div class="content active">
      <h1>Lantai 2</h1>
      <a href="lt2p2.php">Lantai 2 Pria 2</a><br><br><br>
      <a href="lt2p4.php">Lantai 2 Pria 4</a><br><br><br>
      <a href="lt2w2.php">Lantai 2 Wanita 2</a><br><br><br>
      <a href="lt2w4.php">Lantai 2 Wanita 4</a><br><br><br>
      </div>
      <div class="content active">
      <h1>Lantai 3</h1>
      <a href="lt3p2.php">Lantai 3 Pria 2</a><br><br><br>
      <a href="lt3p4.php">Lantai 3 Pria 4</a><br><br><br>
      <a href="lt3w2.php">Lantai 3 Wanita 2</a><br><br><br>
      <a href="lt3w4.php">Lantai 3 Wanita 4</a><br><br><br>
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
<?php } ?>