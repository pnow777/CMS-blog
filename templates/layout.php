<?php 
  $categories = $params['categories'] ?? [];
  $tags = $params['tags'] ?? [];
  $siteName = $params['siteName'] ?? '';
  $siteLogo = $params['siteLogo'] ?? '';
  $heading = $params['siteHeading'] ?? '';
  $description = $params['siteDescription'] ?? '';
  $metaTitle = $params['metaTags']['meta_title'] ?? 'Not Found';
  $metaDescription = $params['metaTags']['meta_description'] ?? '';
  $baseUrl = $params['baseUrl'] ?? '';
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlentities($metaTitle) ?> - <?= htmlentities($siteName) ?></title>
    <meta name="description" content="<?= htmlentities($metaDescription) ?>">
    <link rel="stylesheet" href="/public/css/style.min.css">
  </head>
  <body>
    <header class="site-header">
      <div class="container header-inner">

        <a class="url-style" href="/">
        <?php if ($siteLogo) : ?>
          <img class="site-logo" src="/public/uploads/<?= htmlentities($siteLogo) ?>" alt="<?= htmlentities($siteName) ?>">
        <?php else : ?>  
          <div class="logo">BlogCMS</div>
        <?php endif;?>  
        </a>

        <div class="nav-toggle" id="navToggle">
          <span></span>
          <span></span>
          <span></span>
        </div>

        <nav class="nav nav-desktop">
          <a href="/" class="nav-link">Home</a>
          <?php foreach ($categories as $category) : ?>
            <a class="nav-link" href="/category/<?= htmlentities($category['slug']) ?>"><?= htmlentities($category['name']) ?></a>
          <?php endforeach; ?>
        </nav>

        <form action="<?= htmlentities($baseUrl) ?>/?controller=search&action=list" method="GET" class="search-form search-desktop" role="search">
          <input type="hidden" name="controller" value="search" />
          <input type="hidden" name="action" value="list" />
          <input name="q" type="search" class="search-input" placeholder="Search..." aria-label="Szukaj" />
          <select name="type" class="search-select">
            <option value="entry">Entries</option>
            <option value="category">Categories</option>
            <option value="tag">Tags</option>
            <option value="all">All</option>
          </select>
          <button class="search-btn">Search</button>
        </form>

        <nav class="nav nav-mobile" id="navMenu">
          <a href="/" class="nav-link">Home</a>
          <?php foreach ($categories as $category) : ?>
            <a class="nav-link" href="/category/<?= htmlentities($category['slug']) ?>"><?= htmlentities($category['name']) ?></a>
          <?php endforeach; ?>

          <form action="/?controller=search&action=list" method="GET" class="search-form search-mobile" role="search">
            <input type="hidden" name="controller" value="search" />
            <input type="hidden" name="action" value="list" />
            <input name="q" type="search" class="search-input" placeholder="Search..." aria-label="Szukaj" />
            <select name="type" class="search-select">
              <option value="entry">Entries</option>
              <option value="category">Categories</option>
              <option value="tag">Tags</option>
              <option value="all">All</option>
            </select>
            <button class="search-btn">Search</button>
          </form>
        </nav>
      </div>
    </header>

    <section class="hero">
      <div class="container hero-inner">
        <div class="page-title"><?= htmlentities($heading) ?></div>
        <p class="page-subtitle"><?= htmlentities($description) ?></p>
        <a href="/category/list" class="btn hero-btn">Discover articles</a>
      </div>
    </section>

    <main class="main-content container" id="posts">
      <section class="posts-grid">
          <?php require_once $file;?>
      </section>

      <?php if ($tags) : ?>
      <aside class="sidebar">
        <div class="widget">
          <h3><a class="url-style" href="/tag/list">Tagi</a></h3>
          <div class="tags">
              <?php foreach ($tags as $tag) : ?>
                  <a href="/tag/<?= htmlentities($tag['slug']) ?>" class="tag"><?= htmlentities($tag['name']) ?></a> 
              <?php endforeach;?>  
          </div>
        </div>
      </aside>
      <?php endif;?>

    </main>

    <footer class="site-footer">
      <div class="container footer-inner">
        <p>© <?= date('Y') ?> <?= htmlentities($siteName) ?> — All rights reserved.</p>
      </div>
    </footer>

    <script async src="/public/js/script.js"></script>

  </body>
</html>