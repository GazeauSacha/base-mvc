<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= ($title ?? '') . ' ' . $_ENV['SITE_NAME'] ?></title>
    <link rel="stylesheet" href="/css/main.css?v=<?php if( $_ENV['DEV_MODE'] == "true" ) { echo time(); }; ?>">
</head>
<body>
    <header class="site-header">
  <div class="logo">Marvel Superhelden</div>
  <nav class="nav-links">
    <a href="/">Home</a>
    <a href="/heros">Superhelden</a>
    <a href="/heros/add">Form</a>
    <a href="/">Contact</a>
  </nav>
</header>
    

    <main>
        <?= $content; ?>
    </main>
    
    <footer>
        &copy; <?= date('Y'); ?> - Sacha Gazeau
    </footer>
</body>
</html>