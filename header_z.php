<?php
// header.php – yhteinen yläosa kaikille sivuille
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Zahra Shirani – Oma sivu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 3 (sama kuin alkuperäisellä sivulla) -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <!-- Oma tyylitiedosto -->
    <link rel="stylesheet" href="style66.css">
</head>
<body>

<nav class="navbar navbar-default">
  <div class="container-fluid">
    <div class="navbar-header">
      <a class="navbar-brand" href="home.php">Zahra Shirani</a>
    </div>
    <ul class="nav navbar-nav">
      <li><a href="home.php">Etusivu</a></li>
      <li><a href="health.php">Terveys</a></li>
      <li><a href="quiz.php">Tietovisa</a></li>
      <li><a href="skills.php">Taidot</a></li>
      <li><a href="interests.php">Kiinnostuksen kohteet</a></li>
      <li><a href="portfolio.php">Portfolio</a></li>
      <li><a href="contact.php">Yhteystiedot</a></li>
    </ul>
  </div>
  <div class="banner">
    <img src="Images/banner.jpg" alt="Banner" class="img-responsive center-block">
  </div>
</nav>

<!-- Tämää on pää container. Se avaa Bottstrap container ja jäi avaa ja kestää että footer.php suljettu sen -->

<div class="container">
