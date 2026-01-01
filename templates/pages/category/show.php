
<?php
$name = $params['category']['name'] ?? '';
$slug = $params['category']['slug'] ?? '';
$list = $params['entries'] ?? [];
$pages = $params['page']['pages'] ?? 1;
$pageNumber = $params['page']['number'] ?? 1;
?>

<h1><?= htmlentities($name) ?></h1>

<?php if ($list) : ?>
  <?php foreach ($list as $entry) : ?>
    <?php
      $image = !empty($entry['file_name']) 
        ? htmlentities($entry['file_name'])
        : 'placeholder.jpg';
    ?>
  <article class="post-card">
    <a href="/post/<?= htmlentities($entry['slug']) ?>">
    <img loading="lazy" src="/public/uploads/<?= $image ?>" class="post-img"
      alt="<?= htmlentities($entry['title']) ?>">
    </a>
    <div class="post-body">
      <h2 class="post-title">
        <a class="url-style" href="/post/<?= htmlentities($entry['slug']) ?>">
          <?= htmlentities($entry['title']) ?>
        </a>
      </h2>
      <div class="post-meta">
        <span><?= htmlentities(date($entry['created'])) ?></span>
        <a class="url-style" href="/post/<?= htmlentities($entry['slug']) ?>">Read more</a>
      </div>
    </div>
  </article>         
  </article>
  <?php endforeach;?>
  <?php if ($pages > 1) : ?>
  <ul class="pagination">
    <?php for ($i = 1; $i <= $pages; $i++) : ?>
        <li>
            <a 
                href="/category/<?= htmlentities($slug) ?>?page=<?= $i ?>"
                class="<?= $i == $pageNumber ? 'active' : '' ?>"
            ><?= $i ?></a>
        </li>
    <?php endfor; ?>
  </ul>
<?php endif; ?>  
<?php else : ?>
  <p>No entries have been published.</p>      
<?php endif;?>    