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
		<!-- CSS only -->
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
		<link rel="stylesheet" href="./css/main.css">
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
		<section class="home">
			<h1 class="home__title">Velika Gorica</h1>
			<p class="home__p">Velika Gorica je desetljećima bila najveće naselje u Hrvatskoj koje formalno nije imalo status grada, iako je po broju stanovnika to odavno zaslužila. Status grada dobila je tek 1995. godine.</p>
			<p class="home__p">U neposrednoj blizini Velike Gorice nalazi se Zračna luka Franjo Tuđman, najveća i najprometnija u Hrvatskoj. Zbog toga se Gorica često naziva “zračnim vratima Hrvatske”.</p>
			<p class="home__p">Velika Gorica je središte Turopolja, regije poznate po drvenim turopoljskim hižama, posebnom turopoljskom govoru i autohtonoj pasmini turopoljske svinje. Turopolje ima snažan kulturni identitet koji se i danas aktivno čuva.
</p>
			<div class="home__div">
				<figure class="home__fig">
					<img src="img/hiza.jpg" alt="Turopoljska hiža" title="slika">
					<figcaption class="home__fig--cap">Turopoljska hiža</figcaption>
				</figure>
			</div>
			<p class="home__p">Velika Gorica i Turopolje poznati su i po bogatim tradicionalnim običajima, među kojima se posebno ističu Turopoljski fašnik i Jurjevo, stari pučki običaji povezani s dolaskom proljeća, zaštitom zajednice i plodnošću, koji se i danas obilježavaju uz narodne nošnje, pjesmu i ples.</p>
			<div class="home__div">
				<figure class="home__fig">
					<img src="img/fasnik.jpg" alt="Turopoljski fašnik" title="slika">
					<figcaption class="home__fig--cap">Turopoljski fašnik</figcaption>
				</figure>
			</div>
		</section>		
	</main>
<?php include "includes/footer.php"; ?>
</body>
</html>