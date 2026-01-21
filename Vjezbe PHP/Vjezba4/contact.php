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
		<div class="contact">
			<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d11143.583552325737!2d16.07428838518066!3d45.713125428678545!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1shr!2shr!4v1768921764055!5m2!1shr!2shr" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
			<div class="contact__div">
				<form class="contact__div--form" action="" method="push">
					<div>
						<label for="fname">First Name *</label>
						<input type="text" id="fname" name="firstname" placeholder="Your first name..." class="form-control" required>
					</div>
					<div>
						<label for="lname">Last Name *</label>
						<input type="text" id="lname" name="lastname" placeholder="Your last name..." class="form-control" required>
					</div>
					<div>	
						<label for="email">Your E-mail *</label>
						<input type="email" id="email" name="email" placeholder="Your e-mail..." class="form-control" required>
					</div>
					<div>
						<label for="country">Country</label>
						<select id="country" name="country" class="form-control">
						<option value="" selected>Please select</option>
						<option value="BE">Japan</option>
						<option value="HR" >Croatia</option>
						<option value="LU">USA</option>
						<option value="HU">Germany</option>
						</select>
					</div>
					<div>
						<label for="message">Message</label>
						<textarea id="message" name="message" placeholder="Write something..." class="form-control"></textarea>
					</div>
					<label>
    					<input type="checkbox" name="newsletter" required>
    						I want to receive the newsletter
					</label>
					<div>
						<input type="submit" class="btn btn-default" value="Send"> 
						<input type="reset" class="btn btn-default" value="Reset">
					</div>
					
				</form>
			</div>
        </div>			
	</main>
<?php include "includes/footer.php"; ?>
</body>
</html>