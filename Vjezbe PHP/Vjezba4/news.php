<?php
session_start();
?>

<?php include "includes/db.php"; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
		<title>VG vijesti</title>
		<meta http-equiv="content-type" content="text/html; charset=UTF-8">
		<meta name="description" content="">
		<meta name="keywords" content="">
		<meta name="author" content="Antonio Vladetić">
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
        <section class="news">
        <?php $result = mysqli_query($conn, "SELECT * FROM news ORDER BY id DESC");

        while ($row = mysqli_fetch_assoc($result)):
        ?>
        <br><br><br><br>
        <article>
            <h2 style="color:#f76f00"><?= htmlspecialchars($row['title']) ?></h2>
            <p style="color:white"><?= nl2br(htmlspecialchars($row['content'])) ?></p>
        </article>
        <?php endwhile; ?>
        
        </section>
    
	
	</main>
<?php include "includes/footer.php"; ?>
</body>
</html>