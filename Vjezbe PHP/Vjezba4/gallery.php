<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
		<title>VG vijesti</title>
		<meta http-equiv="content-type" content="text/html; charset=UTF-8">
		<meta name="description" content="">
		<meta name="keywords" content="">
		<meta name="author" content="Marko Vladetić">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link rel="shortcut icon" type="image/x-icon" href="favicon.ico">
		<link rel="stylesheet" href="./css/main.css">
		<!-- CSS only -->
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
	</head>
<body>
    <?php include "includes/header.php"; ?>
    <nav class="mobile-nav">
		<a href="home.php">Home</a>
		<a href="news.php">News</a>
		<a href="contact.php">Contact</a>
		<a href="about.php">About</a>
		<a href="gallery.php">Gallery</a>
	</nav>
	<main>	
        <div class="gallery">
            <h1 class="news__p">Galerija</h1>
            <figure class="gallery__fig">
                <a href="img/pump.jpg" target="_blank"><img src="img/pump.jpg" alt="Pump track" title="Pump track"></a>
                <figcaption>Pump track<figcaption>
            </figure>
            <figure class="gallery__fig">
                <a href="img/muzej.jpg" target="_blank"><img src="img/muzej.jpg" alt="Muzej Turopolja" title="Muzej Turopolja"></a>
                <figcaption>Muzej Turopolja<figcaption>
            </figure>
            <figure class="gallery__fig">
                <a href="img/tlocrt.jpg" target="_blank"><img src="img/tlocrt.jpg" alt="Velika Gorica" title="Velika Gorica"></a>
                <figcaption>Velika Gorica<figcaption>
            </figure>
            <figure class="gallery__fig">
                <a href="img/trznica.jpg" target="_blank"><img src="img/trznica.jpg" alt="Tržnica" title="Tržnica"></a>
                <figcaption>Tržnica<figcaption>
            </figure>
            <figure class="gallery__fig">
                <a href="img/tudman.jpg" target="_blank"><img src="img/tudman.jpg" alt="Park doktora Franje Tudmana" title="Park doktora Franje Tudmana"></a>
                <figcaption>Park doktora Franje Tudmana<figcaption>
            </figure>
            <figure class="gallery__fig">
                <a href="img/dvorana.jpg" target="_blank"><img src="img/dvorana.jpg" alt="Gradska sportska dvorana" title="Gradska sportska dvorana"></a>
                <figcaption>Gradska sportska dvorana<figcaption>
            </figure>
            <figure class="gallery__fig">
                <a href="img/bazen.jpg" target="_blank"><img src="img/bazen.jpg" alt="Gradski bazen" title="Gradski bazen"></a>
                <figcaption>Gradski bazen<figcaption>
            </figure>
            <figure class="gallery__fig">
                <a href="img/aerodrom.jpg" target="_blank"><img src="img/aerodrom.jpg" alt="Aerodrom doktora Franje Tudmana" title="Aerodrom doktora Franje Tudmana"></a>
                <figcaption>Aerodrom doktora Franje Tudmana<figcaption>
            </figure>

            
        </div>
    </main>
<?php include "includes/footer.php"; ?>
</body>
</html>