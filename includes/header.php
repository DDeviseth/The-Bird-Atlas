<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($title) ?></title>
    <meta name="description" content="<?= html_escape($description) ?>">
    <link rel="stylesheet" type="text/css" href="css/styles.css">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Lora:ital,wght@0,400;0,500;1,400&display=swap">
    <link rel="shortcut icon" type="image/png" href="img/favicon.ico">
  </head>
  <body>
    <header>
      <div class="container">
        <a class="skip-link" href="#content">Skip to content</a>
        <div class="logo">
          <a href="index.php" class="logo-link">
            <img src="uploads/birdatlass.png" alt="Bird Atlas Logo" class="logo-img">
          </a>
          <div class="logo-text">
            <span class="logo-main">The Bird Atlas</span>
            <span class="logo-sub">Every continent. Every feather. Every story.</span>
          </div>
        </div>
        <nav>
          <button id="toggle-navigation" aria-expanded="false">
            <span class="icon-menu"></span><span class="hidden">Menu</span>
          </button>
          <ul id="menu">
            <?php foreach ($navigation as $link) { ?>
            <li><a href="category.php?id=<?= $link['id'] ?>" 
              <?= ($section == $link['id'] ) ? 'class="on" aria-current="page"' : '' ?>>
              <?= html_escape($link['name']) ?>
            </a></li>
            <?php } ?>
            <li><a href="search.php">
              <span class="icon-search"></span><span class="search-text">Search</span>
            </a></li>
          </ul>
        </nav>
      </div><!-- /.container -->
    </header>