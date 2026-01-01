<?php 
    $isAdmin = $params['isAdmin'] ?? false;
    $name = $params['siteName'] ? $params['siteName'] : 'BlogCMS';
    $logo = $params['siteLogo'] ?? '';
    $metaTitle = $params['metaTitle'] ?? $name;
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title><?= htmlentities($metaTitle) ?> | Administration panel</title>
    <link rel="stylesheet" href="/public/css/admin.min.css">
    <script src="./public/js/script.js"></script>
  </head>

  <body>
  <?php if ($isAdmin) : ?>
  <div class="container">
    <aside class="sidebar" role="navigation" aria-label="Sidebar">
      <div class="brand">
        <div class="logo">
          <?php if (!empty($logo)) : ?>
          <img src="./public/uploads/<?= htmlentities($logo) ?>"
          alt="<?= htmlentities($name) ?>">
          <?php else : ?>
            B
          <?php endif;?>  
        </div>
          <div>
            <p class="small"><?= htmlentities($name) ?></p>
          </div>
      </div>

      <nav>
        <a class="nav-item" href="./?controller=admin&action=dashboard">Dashboard</a>
        <div class="nav-dropdown open">
          <button class="nav-item dropdown-toggle">Entries ▾</button>
          <div class="dropdown-menu">
            <a href="./?controller=adminEntry&action=list">List of entries</a>
            <a href="./?controller=adminEntry&action=create">Add new</a>
          </div>
        </div>

        <div class="nav-dropdown open">
          <button class="nav-item dropdown-toggle">Categories ▾</button>
          <div class="dropdown-menu">
            <a href="./?controller=adminCategory&action=list">Category list</a>
            <a href="./?controller=adminCategory&action=create">Add category</a>
          </div>
        </div>

        <div class="nav-dropdown open">
          <button class="nav-item dropdown-toggle">Tags ▾</button>
          <div class="dropdown-menu">
            <a href="./?controller=adminTag&action=list">Tag list</a>
            <a href="./?controller=adminTag&action=create">Add tag</a>
          </div>
        </div>

        <a class="nav-item" href="./?controller=adminStatistics&action=show">Statistics</a>
        <a class="nav-item" href="./?controller=adminSettings&action=show">Settings</a>
      </nav>

      <div class="sidebar-bottom">
        <div class="sidebar-buttons">
          <a href="./?controller=adminSettings&action=show"><button class="icon-btn" title="Ustawienia">⚙️</button></a>
          <a href="./?controller=admin&action=logout"><button class="icon-btn" title="Wyloguj">🚪</button></a>
        </div>
      </div>
    </aside>


  <main class="main">
    <div class="topbar">
      <div class="topbar-left">
      <form action="./?controller=AdminSearch&action=list" method="GET" class="search-form" role="search">
        <input type="hidden" name="controller" value="AdminSearch" />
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
      </div>

      <div class="actions">
        <a href="./?controller=adminEntry&action=create"><button class="btn">New entry</button></a>
      </div>
    </div>

      <section class="grid">
        <div class="card col-span-12">
          <div class="card-header">
            <div class="card-header-full">
              <div><?php require_once $file; ?></div>
            </div>
          </div>
        <?php else : ?>
            <?php require_once $file; ?>
        <?php endif;?>
      </section>
    </main>    

    <script src="./public/js/tinymce/tinymce.min.js"></script>
    <script>
    tinymce.init({
      selector: '#editor',
      height: 400,
      menubar: false,

      plugins: [
        'link',
        'lists',
        'advlist',
        'code'
      ],

      toolbar: 'undo redo | blocks | bold italic underline | ' +
              'bullist numlist | link | code',

      statusbar: false, 
    });
    </script>
  </body>
</html>