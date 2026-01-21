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
        <div class="about">
            <h2>O nama</h2><br><br><br>
			<div style="display: flex; justify-content: center; align-items: center; width: 100%; max-width: 560px; margin: auto;">
				<iframe width="560" height="315" src="https://www.youtube.com/embed/spexV9NxQt4?si=xSZUszoayrK8Nylm" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
			</div>

            <p>
                Naša priča započela je iz jednostavne potrebe – da stanovnici Velike Gorice imaju jedno mjesto na kojem mogu brzo, jasno i pouzdano saznati što se događa u njihovom gradu. Ideja za ovu stranicu nastala je iz razgovora među prijateljima koji su primijetili da se važne lokalne vijesti često izgube među nacionalnim temama ili se šire sporo i nepotpuno.
            </p>
            <p>
               Pokrenuli smo platformu s ciljem da Velika Gorica dobije svoj digitalni prostor za aktualne vijesti, obavijesti i priče koje se tiču svakodnevnog života građana – od komunalnih tema i gradskih projekata do kulture, sporta i događanja u zajednici. Vjerujemo da lokalne informacije imaju najveću vrijednost kada su dostupne svima i kada dolaze iz pouzdanog izvora.
            </p>
            <p>
               Kroz suradnju s građanima, udrugama i lokalnim institucijama, stranica je s vremenom prerasla u mjesto gdje se čuje glas zajednice. Naš cilj nije samo prenositi vijesti, već i povezivati ljude, poticati transparentnost i jačati osjećaj pripadnosti gradu Velikoj Gorici.
            </p>
            <p>Danas nastavljamo raditi s istom idejom s kojom smo započeli – biti blizu ljudima i pratiti grad u njegovom svakodnevnom razvoju.
                
            </p>
			
	</main>

<?php include "includes/footer.php"; ?>
	
</body>
</html>